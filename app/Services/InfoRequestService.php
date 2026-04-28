<?php

namespace App\Services;

use App\Mail\InfoRequestMail;
use App\Models\Chat;
use App\Models\Doctor;
use App\Models\InfoRequest;
use App\Models\Message;
use App\Models\Order;
use App\Models\OrderAuditLog;
use App\Services\DoctorAvailabilityService;
use App\Services\OrderAssignmentService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Coordinates the "prescriber asks patient for more info" workflow.
 *
 * open(Order, Doctor, string)
 *   - Moves the order to awaiting_customer_info.
 *   - Persists an InfoRequest row.
 *   - Posts a chat message from the doctor into the order's chat.
 *   - Queues an email to the patient pointing them back to the portal.
 *   - Writes an audit log row.
 *
 * resolve(InfoRequest, string)
 *   - Records the patient's response on the InfoRequest.
 *   - If no other open InfoRequests exist for the order, moves it back to
 *     'pending' so the prescriber's queue picks it up for re-review.
 */
class InfoRequestService
{
    protected OrderStateMachine $stateMachine;
    protected DoctorAvailabilityService $availability;
    protected OrderAssignmentService $assignment;

    public function __construct(
        OrderStateMachine $stateMachine,
        DoctorAvailabilityService $availability,
        OrderAssignmentService $assignment
    ) {
        $this->stateMachine = $stateMachine;
        $this->availability = $availability;
        $this->assignment = $assignment;
    }

    public function open(Order $order, Doctor $doctor, string $question): InfoRequest
    {
        return DB::transaction(function () use ($order, $doctor, $question) {
            $infoRequest = InfoRequest::create([
                'order_id'  => $order->id,
                'doctor_id' => $doctor->id,
                'question'  => $question,
                'status'    => InfoRequest::STATUS_OPEN,
            ]);

            if ($order->status !== 'awaiting_customer_info') {
                $this->stateMachine->transition($order, 'awaiting_customer_info', [
                    'info_request_id' => $infoRequest->id,
                ]);
            } else {
                // Already awaiting — just log the new question.
                OrderAuditLog::record(
                    $order->id,
                    'info_request.opened',
                    $order->status,
                    $order->status,
                    ['info_request_id' => $infoRequest->id]
                );
            }

            $this->postChatMessage($order, $doctor, $question);
            $this->sendEmail($infoRequest);

            return $infoRequest;
        });
    }

    public function resolve(InfoRequest $infoRequest, string $response): InfoRequest
    {
        return DB::transaction(function () use ($infoRequest, $response) {
            $infoRequest->markResolved($response);

            $order = $infoRequest->order;
            $stillOpen = $order->openInfoRequests()->exists();

            OrderAuditLog::record(
                $order->id,
                'info_request.resolved',
                $order->status,
                $stillOpen ? $order->status : 'pending',
                [
                    'info_request_id' => $infoRequest->id,
                    'response'        => $response,
                ]
            );

            if (!$stillOpen && $order->status === 'awaiting_customer_info') {
                // Bypass the actor check here — this is running in a
                // customer request but the transition is a natural
                // system consequence of their reply, not a direct action.
                $order->status = 'pending';
                $order->save();

                // If the originally-assigned prescriber is no longer online,
                // release the order so the live pool picks it up. Otherwise
                // the customer's reply would sit unread behind an offline
                // doctor.
                $assignedDoctor = $order->doctor;
                if ($assignedDoctor && !$this->availability->isOnline($assignedDoctor)) {
                    $previousId = $order->doctor_id;
                    $order->doctor_id = null;
                    $order->save();

                    OrderAuditLog::record(
                        $order->id,
                        'released',
                        'pending',
                        'pending',
                        [
                            'released_from_doctor_id' => $previousId,
                            'reason'                  => 'assigned_doctor_offline_on_reply',
                        ]
                    );

                    $this->assignment->assignNewOrder($order->fresh());
                }
            }

            return $infoRequest->fresh();
        });
    }

    protected function postChatMessage(Order $order, Doctor $doctor, string $question): void
    {
        try {
            $chat = Chat::getForOrder($order->user_id, $doctor->id, $order->id);

            Message::create([
                'chat_id'     => $chat->id,
                'sender_id'   => $doctor->id,
                'sender_type' => Doctor::class,
                'message'     => "Your prescriber needs more information:\n\n" . $question,
                'type'        => 'text',
                'is_read'     => false,
            ]);
        } catch (\Throwable $e) {
            Log::error('Failed to post info-request chat message', [
                'order_id' => $order->id,
                'error'    => $e->getMessage(),
            ]);
        }
    }

    protected function sendEmail(InfoRequest $infoRequest): void
    {
        try {
            $customerEmail = optional($infoRequest->order->user)->email;
            if (!$customerEmail) {
                return;
            }
            Mail::to($customerEmail)->queue(new InfoRequestMail($infoRequest));
        } catch (\Throwable $e) {
            Log::error('Failed to queue info-request email', [
                'info_request_id' => $infoRequest->id,
                'error'           => $e->getMessage(),
            ]);
        }
    }
}
