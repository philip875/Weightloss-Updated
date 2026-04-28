<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\RxRecipient;
use Illuminate\Http\Request;

/**
 * Super-admin management of the Rx-recipient inbox list.
 *
 * Every active row receives a copy of every prescription PDF when the
 * prescriber clicks "Issue prescription". Typical setup is one address
 * (the central dispensing pharmacy) but multiple are supported — e.g.
 * add an audit / archive mailbox during a compliance review, then
 * toggle it off afterwards without losing the address.
 */
class RxRecipientController extends Controller
{
    public function index()
    {
        $recipients = RxRecipient::orderByDesc('is_active')->orderBy('email')->get();
        return view('superadmin.rx-recipients.index', compact('recipients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
            'label' => 'nullable|string|max:100',
        ]);

        RxRecipient::create([
            'email'     => $request->email,
            'label'     => $request->label,
            'is_active' => true,
        ]);

        return redirect()->route('super-admin.rx-recipients.index')
            ->with('success', 'Recipient added. New prescriptions will be emailed there.');
    }

    public function update(Request $request, RxRecipient $rxRecipient)
    {
        $request->validate([
            'email' => 'required|email|max:255',
            'label' => 'nullable|string|max:100',
        ]);

        $rxRecipient->update([
            'email' => $request->email,
            'label' => $request->label,
        ]);

        return back()->with('success', 'Recipient updated.');
    }

    public function toggle(RxRecipient $rxRecipient)
    {
        $rxRecipient->update(['is_active' => !$rxRecipient->is_active]);
        $state = $rxRecipient->is_active ? 'enabled' : 'disabled';
        return back()->with('success', "Recipient {$state}.");
    }

    public function destroy(RxRecipient $rxRecipient)
    {
        $rxRecipient->delete();
        return back()->with('success', 'Recipient removed. Prescriptions will no longer be sent there.');
    }
}
