@vite(['resources/js/app.js'])
<link rel="stylesheet" href="{{ asset('assets/css/doctor-chat.css') }}">


<div class="col-lg-6 col-md-8 col-12" id="chat">
   <div class="p-3 d-flex align-items-center justify-content-between border-bottom">
    <div class="d-flex align-items-center" style="width: 100%; justify-content: space-between;">

        <!-- Left Section -->
        <div class="d-flex align-items-center" style="gap: 10px;">
            <a href="{{ route('doctor.patients.awaiting', $userId) }}"
               style="display: inline-flex; align-items: center; background: #f0f0f0; border: 1px solid #ccc; border-radius: 6px; padding: 4px 10px; text-decoration: none; color: #333; font-size: 14px; font-weight: 600; transition: all 0.3s ease;">
                <img src="{{ asset('assets/images/icons/arrowleft.png') }}" style="width: 16px; height: 16px; margin-right: 6px;">
                Back
            </a>
            <span style="font-weight: 600; font-size: 16px;">Consultation</span>
        </div>

        <!-- Right Section -->
        @if(isset($orderDetails) && $orderDetails)
            <div class="d-flex align-items-center" style="gap: 8px;">
                <a href="{{ route('doctor.orders.show', $orderDetails->id) }}"
                   style="background: linear-gradient(135deg, #45A9B6, #45A9B6); color: white; border: none; padding: 6px 14px; border-radius: 6px; font-size: 14px; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                    <i class="fas fa-eye"></i> View Order
                </a>
                @if($orderDetails->status === 'pending')
                    <form method="POST" action="{{ route('doctor.orders.approve', $orderDetails->id) }}" style="display: inline;">
                        @csrf
                        @method('PUT')
                        <button type="submit"
                            style="background: linear-gradient(135deg, #28a745, #28a745); color: white; border: none; padding: 6px 14px; border-radius: 6px; font-size: 14px; display: inline-flex; align-items: center; gap: 4px; cursor: pointer;"
                            onclick="return confirm('Are you sure you want to approve this order?')">
                            <i class="fas fa-check-circle"></i> Approve Order
                        </button>
                    </form>
                @endif
            </div>
        @endif
    </div>

       <div class="d-md-none">
           <a href=""><img src="{{ asset('assets/images/icons/arrowleft.png') }}"></a>
       </div>
   </div>

   <div class="chat-tabs">
       <div class="header-tab active" data-tab="chat">Chat</div>
       <div class="header-tab" data-tab="questionnaire">Consultation</div>
       <div class="header-tab" data-tab="history">History</div>
       <div class="header-tab" data-tab="tracking">Tracking</div>
   </div>
   <hr>

   <div class="tab-content">
       <div class="chat-container" id="chatTab">
          <div class="chat-history">
              @if($messages->isEmpty())
                  <div class="empty-chat">
                      <p style="font-family: Poppins; font-weight: 500; font-size: 32px; line-height: 100%; color: hsla(0, 0%, 31%, 1);">
                          No previous Conversation
                      </p>
                      <div class="empty-chat-icon">
                          <img src="{{ asset('assets/images/icons/nochat.png') }}">
                      </div>
                  </div>
              @else
                  <div class="message-divider">
                      Today, {{ now()->format('F d Y') }}, at {{ now()->format('h:iA') }}
                  </div>

                  @foreach($messages as $message)
                  @php
                      $senderName = $message->sender->name ?? 'Unknown';
                      $formattedTime = $message->created_at->format('M d h:iA');
                      $isDoctor = Str::contains(strtolower($message->sender_type), 'doctor');
                      $isUser = Str::contains(strtolower($message->sender_type), 'user');

                      // Check if this message is from the currently logged-in doctor
                      $isOwnMessage = $isDoctor && $message->sender_id == auth()->guard('doctor')->id();
                  @endphp

                  @if($isDoctor || $isUser)
                      <div class="message {{ $isOwnMessage ? 'sent' : 'received' }}" data-message-id="{{ $message->id }}">
                          <div class="message-header">
                              <span>{{ $isOwnMessage ? 'You' : $senderName }}</span>
                              <span class="message-time">{{ $formattedTime }}</span>
                          </div>
                          <div>
                              @if($message->type === 'text')
                                  {!! nl2br(e($message->message)) !!}
                              @elseif($message->attachment)
                                  @php $ext = pathinfo($message->attachment, PATHINFO_EXTENSION); @endphp
                                  @if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif']))
                                      <img src="{{ asset('storage/' . $message->attachment) }}" alt="Image" style="max-width: 200px; border-radius: 8px;">
                                  @elseif(in_array($ext, ['mp3', 'wav']))
                                      <audio controls>
                                          <source src="{{ asset('storage/' . $message->attachment) }}" type="audio/{{ $ext }}">
                                      </audio>
                                  @elseif(in_array($ext, ['mp4', 'webm', 'ogg']))
                                      <video controls style="max-width: 200px; border-radius: 8px;">
                                          <source src="{{ asset('storage/' . $message->attachment) }}" type="video/{{ $ext }}">
                                      </video>
                                  @else
                                      <a href="{{ asset('storage/' . $message->attachment) }}" download>Download Attachment</a>
                                  @endif
                              @endif
                          </div>
                      </div>
                  @endif
              @endforeach
              @endif
          </div>

           <input type="hidden" id="doctor-id" value="{{ auth()->guard('doctor')->id() }}">
           <input type="hidden" id="chat-id" value="{{ $chat->id }}">
           <audio id="notification-sound" style="display: none;">
              <source src="{{ asset('assets/sounds/notification.mp3') }}" type="audio/mpeg">
           </audio>

           <div class="chat-input">
               <div class="rich-editor">
                   <div class="editor-toolbar">
                       <select class="tool-dropdown me-2" id="formatDropdown">
                           <option value="div">Normal text</option>
                           <option value="h1">Heading 1</option>
                           <option value="h2">Heading 2</option>
                           <option value="h3">Heading 3</option>
                       </select>
                       <div class="editor-divider"></div>
                       <button class="tool-button" data-command="bold" type="button" title="Bold">
                           <i class="bi bi-type-bold"></i>
                       </button>
                       <button class="tool-button" data-command="italic" type="button" title="Italic">
                           <i class="bi bi-type-italic"></i>
                       </button>
                       <button class="tool-button" data-command="underline" type="button" title="Underline">
                           <i class="bi bi-type-underline"></i>
                       </button>
                       <button class="tool-button" data-command="strikeThrough" type="button" title="Strike Through">
                           <i class="bi bi-type-strikethrough"></i>
                       </button>
                       <div class="editor-divider"></div>
                       <button class="tool-button" data-command="insertOrderedList" type="button" title="Numbered List">
                           <i class="bi bi-list-ol"></i>
                       </button>
                       <button class="tool-button" data-command="insertUnorderedList" type="button" title="Bullet List">
                           <i class="bi bi-list-ul"></i>
                       </button>
                       <div class="editor-divider"></div>
                       <button class="tool-button" id="linkButton" type="button" title="Insert Link">
                           <i class="bi bi-link-45deg"></i>
                       </button>
                       <button class="tool-button" data-command="removeFormat" type="button" title="Clear Formatting">
                           <i class="bi bi-eraser"></i>
                       </button>
                   </div>

                   <form action="{{ route('doctor.chats.send') }}" method="POST" enctype="multipart/form-data" id="messageForm">
                      @csrf
                      <input type="hidden" name="chat_id" value="{{ $chat->id }}">
                      <input type="hidden" name="user_id" value="{{ $chat->user_id }}">

                      <div class="message-input-area">
                          <div id="richMessageInput" class="rich-editor-content" contenteditable="true" placeholder="Enter a message..."></div>
                          <input type="hidden" id="hiddenMessageInput" name="message">

                          <!-- File preview container -->
                          <div id="filePreviewContainer" class="file-preview-container" style="display: none;"></div>

                          <!-- Typing indicator inside input area -->
                          <div id="typingIndicator" class="typing-indicator-inline" style="display: none;">
                              <span class="typing-text">Patient is typing</span>
                              <div class="typing-dots">
                                  <span class="dot"></span>
                                  <span class="dot"></span>
                                  <span class="dot"></span>
                              </div>
                          </div>
                      </div>

                      <div class="input-actions">
                          <div class="attachment-actions">
                              <button type="button" class="attachment-btn" id="fileUploadBtn">
                                  <i class="bi bi-plus"></i>
                              </button>
                              <button type="button" class="attachment-btn" id="videoRecordBtn" title="Record Video">
                                  <i class="bi bi-camera-video"></i>
                              </button>
                              <button type="button" class="attachment-btn" id="voiceRecordBtn" title="Record Voice">
                                  <i class="bi bi-mic"></i>
                              </button>
                              <input type="file" name="attachment" id="fileInput" style="display: none;" accept="image/*,video/*,audio/*,.pdf,.doc,.docx">
                          </div>
                          <button type="submit" class="send-btn">
                              <img src="{{ asset('assets/images/icons/send.png') }}">
                          </button>
                      </div>
                   </form>
               </div>
           </div>
       </div>

       <div class="questionnaire-container" id="questionnaireTab" style="display: none; margin-left:30px;">
           <div class="consultation-questions-section">
               <div class="row">
                   <div class="col-md-12">
                       <div class="card">   
                           <div class="card-header" style="background: linear-gradient(135deg, #45A9B6, #45A9B6); color: white;">
                               <div class="d-flex justify-content-between align-items-center">
                                   <h5 class="mb-0" style="font-weight: 600;">
                                       <i class="fas fa-clipboard-check me-2"></i>Initial Consultation
                                   </h5>
                                   <span class="badge bg-white" style="color: #45A9B6; border-radius: 12px; padding: 0.5rem 1rem; font-size: 0.9rem;">
                                       {{ $responses->where('question_type', '!=', 'info')->count() ?? 0 }} Questions
                                   </span>
                               </div>
                               @if($responses->isNotEmpty() && $responses->first()->created_at)
                                   <p class="mb-0 mt-2" style="font-size: 0.85rem; opacity: 0.9;">
                                       <i class="fas fa-calendar me-1"></i>
                                       Submitted: {{ $responses->first()->created_at->format('F d, Y') }} at {{ $responses->first()->created_at->format('h:i A') }}
                                   </p>
                               @endif
                           </div>
                           <div class="card-body">
                              <div id="consultationContent">
                                  @if(isset($responses) && $responses->count() > 0)
                                      <div class="consultation-answers" style="max-height: 400px; overflow-y: auto; padding-right: 10px;">
                                          @foreach($responses as $response)
                                              @if($response->question_type === 'info')
                                                  @continue {{-- Skip info-type questions, they're just informational --}}
                                              @endif
                                              
                                               @php
                                                   $rejectionStatus = $response->rejection_status;
                                                   $rejectionReason = $response->rejection_reason;

                                                   // Determine styling based on rejection status
                                                   $borderColor = '#45A9B6'; // Default brand color
                                                   $backgroundColor = 'rgba(69, 169, 182, 0.02)';
                                                   $answerBorderColor = '#45A9B6';
                                                   $statusIcon = '';
                                                   $statusText = '';

                                                   if ($rejectionStatus === 'auto_reject') {
                                                       $borderColor = '#dc3545'; // Red
                                                       $backgroundColor = 'rgba(220, 53, 69, 0.05)';
                                                       $answerBorderColor = '#dc3545';
                                                       $statusIcon = 'fas fa-times-circle text-danger';
                                                       $statusText = 'AUTO REJECT';
                                                   } elseif ($rejectionStatus === 'proposed_reject') {
                                                       $borderColor = '#ffc107'; // Yellow
                                                       $backgroundColor = 'rgba(255, 193, 7, 0.05)';
                                                       $answerBorderColor = '#ffc107';
                                                       $statusIcon = 'fas fa-exclamation-triangle text-warning';
                                                       $statusText = 'REVIEW REQUIRED';
                                                   } else {
                                                       $statusIcon = 'fas fa-check-circle text-success';
                                                       $statusText = 'APPROVED';
                                                   }
                                               @endphp

                                               <div class="p-3 mb-3" style="background: {{ $backgroundColor }}; border-left: 4px solid {{ $borderColor }}; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); position: relative;">
                                                   <!-- Status Badge -->
                                                   <div class="position-absolute top-0 end-0 p-1" style="transform: translate(25%, -25%); margin-right: 15px;">
                                                       <span class="badge {{ $rejectionStatus === 'auto_reject' ? 'bg-danger' : ($rejectionStatus === 'proposed_reject' ? 'bg-warning' : 'bg-success') }} text-white" style="font-size: 0.7rem; font-weight: bold;">
                                                           <i class="{{ $statusIcon }}" style="font-size: 0.6rem;"></i> {{ $statusText }}
                                                       </span>
                                                   </div>

                                                   <div class="mb-2">
                                                       <h6 style="color: {{ $borderColor }}; font-weight: 600; margin-bottom: 10px; font-size: 1rem;">
                                                           {{ $response->question_text }}
                                                       </h6>
                                                   </div>
                                                   <div class="p-3" style="background-color: white; border-radius: 6px; border-left: 3px solid {{ $answerBorderColor }};">
                                                       <i class="fas fa-comment-dots me-2" style="color: {{ $borderColor }};"></i>
                                                       <strong style="color: #555;">Answer:</strong> 
                                                       <span style="color: #333;">{{ $response->formatted_answer }}</span>
                                                   </div>

                                                   <!-- Rejection Reason (if applicable) -->
                                                   @if($rejectionReason)
                                                       <div class="mt-2 p-2" style="background-color: {{ $rejectionStatus === 'auto_reject' ? 'rgba(220, 53, 69, 0.1)' : 'rgba(255, 193, 7, 0.1)' }}; border-radius: 4px; border-left: 3px solid {{ $answerBorderColor }}; font-size: 0.8rem;">
                                                           <small>
                                                               <i class="{{ $statusIcon }}" style="font-size: 0.8rem;"></i>
                                                               <strong>Reason:</strong> {{ $rejectionReason }}
                                                           </small>
                                                       </div>
                                                   @endif
                                               </div>
                                           @endforeach
                                       </div>
                                   @else
                                       <div class="py-5 text-center no-answers">
                                           <div class="mb-3">
                                               <i class="fas fa-clipboard-check" style="font-size: 64px; color: #45A9B6; opacity: 0.3;"></i>
                                           </div>
                                           <h5 style="color: #45A9B6; font-weight: 600;">No Initial Consultation Found</h5>
                                           <p class="text-muted">Patient hasn't completed their first consultation yet.</p>
                                       </div>
                                   @endif
                               </div>
                           </div>
                       </div>
                   </div>
               </div>
           </div>
       </div>

       <div class="history-container" id="historyTab" style="display: none; margin-left:30px;">
           <div class="consultation-history-section">
               <div class="row">
                   <div class="col-md-12">
                       <div class="card" style="border: 2px solid #45A9B6;">
                           <div class="card-header" style="background: linear-gradient(135deg, #45A9B6, #6BC5D1); color: white;">
                               <div class="d-flex justify-content-between align-items-center">
                                   <h5 class="mb-0" style="font-weight: 600;">
                                       <i class="fas fa-history me-2"></i>Consultation History & Reviews
                                   </h5>
                                   <span class="badge bg-white" style="color: #45A9B6; border-radius: 12px; padding: 0.5rem 1rem; font-size: 0.9rem;">
                                       {{ isset($allSubmissions) ? $allSubmissions->count() : 0 }} Total
                                   </span>
                               </div>
                               <p class="mb-0 mt-2" style="font-size: 0.85rem; opacity: 0.9;">
                                   <i class="fas fa-info-circle me-1"></i>
                                   View all patient consultation submissions on reorder
                               </p>
                           </div>
                           <div class="card-body">
                               @if(isset($allSubmissions) && $allSubmissions->count() > 0)
                                   <div class="accordion" id="consultationHistoryAccordion">
                                       @foreach($allSubmissions as $index => $submission)
                                           @php
                                               // Get submission data
                                               $submissionTimestamp = $submission['timestamp'];
                                               $submissionDate = \Carbon\Carbon::createFromTimestamp($submissionTimestamp);
                                               $submissionType = $submission['type'] ?? 'initial';
                                               
                                               // Get all answers for this submission
                                               $submissionAnswers = \App\Models\ConsultationUserAnswer::where('user_id', $userId)
                                                   ->where('created_at', '>=', $submissionDate->copy()->subMinutes(1))
                                                   ->where('created_at', '<=', $submissionDate->copy()->addMinutes(1))
                                                   ->orderBy('question_id')
                                                   ->get();
                                               
                                               // Determine submission type display
                                               if ($submissionType === 'initial') {
                                                   $submissionTypeDisplay = 'Initial Consultation';
                                                   $submissionIcon = 'fas fa-clipboard-check';
                                                   $submissionColor = '#45A9B6';  // Primary brand color
                                               } elseif ($submissionType === 'health_review') {
                                                   $submissionTypeDisplay = 'Consultation Review';
                                                   $submissionIcon = 'fas fa-heartbeat';
                                                   $submissionColor = '#28a745';  // Green for health reviews
                                               } elseif ($submissionType === 'reorder_review') {
                                                   $submissionTypeDisplay = 'Re-Order Consultation';
                                                   $submissionIcon = 'fas fa-redo-alt';
                                                   $submissionColor = '#6BC5D1';  // Lighter shade of brand color
                                               } else {
                                                   $submissionTypeDisplay = 'Consultation';
                                                   $submissionIcon = 'fas fa-clipboard-list';
                                                   $submissionColor = '#45A9B6';  // Default brand color
                                               }
                                           @endphp
                                           
                                           <div class="accordion-item mb-3" style="border: 2px solid {{ $submissionColor }}; border-radius: 10px; box-shadow: 0 2px 8px rgba(69, 169, 182, 0.1);">
                                               <h2 class="accordion-header" id="heading{{ $index }}">
                                                   <button class="accordion-button {{ $index > 0 ? 'collapsed' : '' }}" type="button" 
                                                           data-bs-toggle="collapse" data-bs-target="#collapse{{ $index }}" 
                                                           aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" aria-controls="collapse{{ $index }}"
                                                           style="background: {{ $submissionColor }}; color: white; border-radius: 8px 8px 0 0;">
                                                       <div class="d-flex justify-content-between align-items-center w-100">
                                                           <div>
                                                               <i class="{{ $submissionIcon }} me-2"></i>
                                                               <strong>{{ $submissionTypeDisplay }}</strong>
                                                           </div>
                                                           <div class="text-end me-3">
                                                               <small>{{ $submission['date'] }} • {{ $submission['time'] }}</small>
                                                               @if($index === 0)
                                                                   <span class="badge bg-white text-primary ms-2" style="color: {{ $submissionColor }} !important;">Latest</span>
                                                               @endif
                                                           </div>
                                                       </div>
                                                   </button>
                                               </h2>
                                               <div id="collapse{{ $index }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" 
                                                    aria-labelledby="heading{{ $index }}" data-bs-parent="#consultationHistoryAccordion">
                                                   <div class="accordion-body" style="background: #f8f9fa;">
                                                       <div class="mb-3 p-3" style="background: white; border-left: 4px solid {{ $submissionColor }}; border-radius: 6px;">
                                                           <div class="row align-items-center">
                                                               <div class="col-md-8">
                                                                   <p class="mb-1"><i class="fas fa-calendar me-2" style="color: {{ $submissionColor }};"></i><strong>Submitted:</strong> {{ $submissionDate->format('F d, Y') }} at {{ $submissionDate->format('h:i A') }}</p>
                                                                   <p class="mb-0"><i class="fas fa-clock me-2" style="color: {{ $submissionColor }};"></i>{{ $submissionDate->diffForHumans() }}</p>
                                                               </div>
                                                               <div class="col-md-4 text-end">
                                                                   <span class="badge" style="background: {{ $submissionColor }}; font-size: 1rem; padding: 0.5rem 1rem;">
                                                                       {{ $submissionAnswers->where('question_type', '!=', 'info')->count() }} Questions
                                                                   </span>
                                                               </div>
                                                           </div>
                                                       </div>
                                                       
                                                       <hr>
                                                       
                                                       <h6 style="color: #45A9B6; font-weight: 600; margin-bottom: 1rem;">
                                                           <i class="fas fa-list me-2"></i>Questions & Answers
                                                       </h6>
                                                       
                                                       <div style="max-height: 400px; overflow-y: auto; padding-right: 10px;">
                                                           @foreach($submissionAnswers as $answerIndex => $answer)
                                                               @if($answer->question_type === 'info')
                                                                   @continue
                                                               @endif
                                                               
                                                               @php
                                                                   $rejectionStatus = $answer->rejection_status;
                                                                   $rejectionReason = $answer->rejection_reason;
                                                                   
                                                                   $borderColor = '#45A9B6';
                                                                   $backgroundColor = 'rgba(69, 169, 182, 0.02)';
                                                                   $answerBorderColor = '#45A9B6';
                                                                   $statusIcon = 'fas fa-check-circle';
                                                                   $statusText = 'APPROVED';
                                                                   $badgeClass = 'bg-success';
                                                                   
                                                                   if ($rejectionStatus === 'auto_reject') {
                                                                       $borderColor = '#dc3545';
                                                                       $backgroundColor = 'rgba(220, 53, 69, 0.05)';
                                                                       $answerBorderColor = '#dc3545';
                                                                       $statusIcon = 'fas fa-times-circle';
                                                                       $statusText = 'AUTO REJECT';
                                                                       $badgeClass = 'bg-danger';
                                                                   } elseif ($rejectionStatus === 'proposed_reject') {
                                                                       $borderColor = '#ffc107';
                                                                       $backgroundColor = 'rgba(255, 193, 7, 0.05)';
                                                                       $answerBorderColor = '#ffc107';
                                                                       $statusIcon = 'fas fa-exclamation-triangle';
                                                                       $statusText = 'REVIEW REQUIRED';
                                                                       $badgeClass = 'bg-warning';
                                                                   }
                                                               @endphp
                                                               
                                                               <div class="mb-3 p-3" style="background: {{ $backgroundColor }}; border-left: 4px solid {{ $borderColor }}; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); position: relative;">
                                                                   <!-- Status Badge -->
                                                                   <div class="position-absolute top-0 end-0 p-1" style="transform: translate(25%, -25%); margin-right: 15px;">
                                                                       <span class="badge {{ $badgeClass }} text-white" style="font-size: 0.7rem; font-weight: bold;">
                                                                           <i class="{{ $statusIcon }}" style="font-size: 0.6rem;"></i> {{ $statusText }}
                                                                       </span>
                                                                   </div>
                                                                   
                                                                   <div class="mb-2">
                                                                       <h6 style="color: {{ $borderColor }}; font-weight: 600; margin-bottom: 8px; font-size: 0.95rem;">
                                                                           {{ $answer->question_text }}
                                                                       </h6>
                                                                   </div>
                                                                   <div class="p-2" style="background-color: white; border-radius: 4px; border-left: 3px solid {{ $answerBorderColor }}; font-size: 0.9rem;">
                                                                       <i class="fas fa-comment-dots me-2" style="color: {{ $borderColor }};"></i>
                                                                       <strong style="color: #555;">Answer:</strong> 
                                                                       <span style="color: #333;">{{ $answer->formatted_answer }}</span>
                                                                   </div>
                                                                   
                                                                   @if($rejectionReason)
                                                                       <div class="mt-2 p-2" style="background-color: {{ $rejectionStatus === 'auto_reject' ? 'rgba(220, 53, 69, 0.1)' : 'rgba(255, 193, 7, 0.1)' }}; border-radius: 4px; border-left: 3px solid {{ $answerBorderColor }}; font-size: 0.8rem;">
                                                                           <small>
                                                                               <i class="{{ $statusIcon }}" style="font-size: 0.75rem;"></i>
                                                                               <strong>Reason:</strong> {{ $rejectionReason }}
                                                                           </small>
                                                                       </div>
                                                                   @endif
                                                               </div>
                                                           @endforeach
                                                       </div>
                                                   </div>
                                               </div>
                                           </div>
                                       @endforeach
                                   </div>
                               @else
                                   <div class="py-5 text-center">
                                       <div class="mb-3">
                                           <i class="fas fa-history" style="font-size: 48px; color: #45A9B6;"></i>
                                       </div>
                                       <h5 style="color: #45A9B6;">No Consultation History Available</h5>
                                       <p class="text-muted">Patient hasn't submitted any consultations yet.</p>
                                   </div>
                               @endif
                           </div>
                       </div>
                   </div>
               </div>
           </div>
       </div>

       <div class="tracking-container" id="trackingTab" style="display: none;">
           <div class="weight-tracking-section">
               <div class="row">
                   <div class="col-md-12">
                       <div class="card">
                           <div class="card-header d-flex justify-content-between align-items-center">
                               <h5 class="mb-0" style="color: #45A9B6; font-weight: 600;">
                                   <i class="fas fa-chart-line me-2"></i>Weight Tracking
                               </h5>
                               <span class="badge" style="background: linear-gradient(135deg, #45A9B6, #45A9B6); color: white; border-radius: 12px;">
                                   {{ $weightData['totalRecords'] ?? 0 }} Records
                               </span>
                           </div>
                           <div class="card-body">
                               @if(isset($weightData) && !empty($weightData))
                                   {{-- Weight Stats --}}
                                   <div class="mb-4 row">
                                       <div class="mb-3 col-md-3 col-6">
                                           <div class="p-3 text-center stat-item" style="background-color: rgba(69, 169, 182, 0.1); border-radius: 8px; border: 1px solid rgba(69, 169, 182, 0.1); transition: all 0.3s ease;">
                                               <div class="stat-value" style="font-size: 1.1rem; font-weight: bold; color: #45A9B6;">{{ $weightData['currentWeight'] ?? 0 }} kg</div>
                                               <div class="stat-label" style="font-size: 0.8rem; color: #666;">Current Weight</div>
                                           </div>
                                       </div>
                                       <div class="mb-3 col-md-3 col-6">
                                           <div class="p-3 text-center stat-item" style="background-color: rgba(69, 169, 182, 0.1); border-radius: 8px; border: 1px solid rgba(69, 169, 182, 0.1); transition: all 0.3s ease;">
                                               <div class="stat-value" style="font-size: 1.1rem; font-weight: bold; color: #45A9B6;">{{ $weightData['totalRecords'] ?? 0 }}</div>
                                               <div class="stat-label" style="font-size: 0.8rem; color: #666;">Total Records</div>
                                           </div>
                                       </div>
                                       <div class="mb-3 col-md-3 col-6">
                                           <div class="p-3 text-center stat-item" style="background-color: rgba(69, 169, 182, 0.1); border-radius: 8px; border: 1px solid rgba(69, 169, 182, 0.1); transition: all 0.3s ease;">
                                               <div class="stat-value" style="font-size: 1.1rem; font-weight: bold; color: #45A9B6;">{{ $weightData['totalWeightLoss'] ?? 0 }} kg</div>
                                               <div class="stat-label" style="font-size: 0.8rem; color: #666;">Total Loss</div>
                                           </div>
                                       </div>
                                       <div class="mb-3 col-md-3 col-6">
                                           <div class="p-3 text-center stat-item" style="background-color: rgba(69, 169, 182, 0.1); border-radius: 8px; border: 1px solid rgba(69, 169, 182, 0.1); transition: all 0.3s ease;">
                                               <div class="stat-value" style="font-size: 1.1rem; font-weight: bold; color: #45A9B6;">{{ $weightData['initialWeight'] ?? 0 }} </div>
                                               <div class="stat-label" style="font-size: 0.8rem; color: #666;">Starting Weight</div>
       </div>
   </div>
</div>

                                   {{-- Weight Chart --}}
                                   <div class="mb-4 chart-container" style="height: 300px;">
                                       <canvas id="doctorWeightChart"></canvas>
                                   </div>

                                   {{-- Recent Records --}}
                                   <div class="recent-records">
                                       <h6 class="mb-3" style="color: #45A9B6; font-weight: 600;">
                                           <i class="fas fa-history me-2"></i>Recent Weight Records
                                       </h6>
                                       <div id="doctorRecentRecords">
                                           @if(isset($weightData['recentRecords']) && $weightData['recentRecords']->count() > 0)
                                               <div class="row g-3">
                                                   @foreach($weightData['recentRecords'] as $record)
                                                       <div class="col-md-6 col-lg-4">
                                                           <div class="p-3 border rounded record-card" style="border: 1px solid rgba(69, 169, 182, 0.1) !important; transition: all 0.3s ease; background: white; height: 100%;">
                                                               <div class="mb-2 d-flex justify-content-between align-items-start">
                                                                   <div class="record-weight">
                                                                       <strong style="font-size: 1.2rem; color: #45A9B6;">{{ $record->weight }} kg</strong>
                                                                   </div>
                                                                   <div class="record-change">
                                                                       <span class="badge {{ $record->weight_difference > 0 ? 'bg-danger' : 'bg-success' }}" style="font-size: 0.75rem;">
                                                                           {{ $record->weight_difference > 0 ? '+' : '' }}{{ $record->weight_difference }} kg
                                                                       </span>
                                                                   </div>
                                                               </div>
                                                               <div class="mb-2 record-date">
                                                                   <small class="text-muted">
                                                                       <i class="fas fa-calendar me-1"></i>{{ $record->recorded_date->format('M d, Y') }}
                                                                   </small>
                                                               </div>
                                                               @if($record->notes)
                                                                   <div class="record-notes">
                                                                       <small class="text-muted" style="font-style: italic;">
                                                                           <i class="fas fa-sticky-note me-1"></i>{{ Str::limit($record->notes, 40) }}
                                                                       </small>
                                                                   </div>
                                                               @endif
                                                           </div>
                                                       </div>
                                                   @endforeach
                                               </div>
                                           @else
                                               <div class="py-4 text-center text-muted">
                                                   <i class="fas fa-clock" style="font-size: 48px; color: #45A9B6;"></i>
                                                   <p class="mt-2">No weight records yet</p>
                                               </div>
                                           @endif
                                       </div>
                                   </div>
                               @else
                                   <div class="py-5 text-center text-muted">
                                       <i class="fas fa-chart-line" style="font-size: 48px; color: #45A9B6;"></i>
                                       <h5 class="mt-3" style="color: #45A9B6;">No Weight Data Available</h5>
                                       <p>No weight tracking data available for this patient.</p>
                                   </div>
                               @endif
                           </div>
                       </div>
                   </div>
               </div>
           </div>
       </div>
   </div>
</div>

<!-- Video Recording Modal -->
<div class="modal fade" id="videoRecordModal" tabindex="-1" aria-labelledby="videoRecordModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="videoRecordModalLabel">Record Video Message</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="video-recorder-container">
                    <!-- Camera Controls for Mobile -->
                    <div class="camera-controls mb-3" id="cameraControls" style="display: none;">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted small">
                                <i class="bi bi-camera me-1"></i>Camera: <span id="currentCameraLabel">Front</span>
                            </span>
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="switchCameraBtn">
                                <i class="bi bi-arrow-repeat me-1"></i>Switch Camera
                            </button>
                        </div>
                    </div>

                    <div class="video-preview-container position-relative">
                        <video id="videoPreview" autoplay muted playsinline style="width: 100%; max-width: 500px; max-height: 400px; background: #000; border-radius: 8px;"></video>
                        <div id="recordingStatus" class="recording-status" style="display: none;">
                            <div class="recording-indicator">
                                <div class="recording-dot"></div>
                                <span>Recording</span>
                            </div>
                            <span class="recording-timer">00:00</span>
                        </div>
                        <!-- Camera permission overlay -->
                        <div id="cameraPermissionOverlay" class="camera-permission-overlay" style="display: none;">
                            <div class="text-center text-white">
                                <i class="bi bi-camera-video" style="font-size: 48px; margin-bottom: 16px;"></i>
                                <h6>Camera Access Required</h6>
                                <p class="small">Please allow camera access to record video messages</p>
                                <button type="button" class="btn btn-primary btn-sm" id="requestCameraPermissionBtn">
                                    <i class="bi bi-camera me-1"></i>Allow Camera
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3 video-controls">
                        <div class="d-flex flex-wrap gap-2 justify-content-center">
                            <button type="button" class="btn btn-primary" id="startRecordingBtn">
                                <i class="bi bi-record-circle me-2"></i>Start Recording
                            </button>
                            <button type="button" class="btn btn-danger" id="stopRecordingBtn" style="display: none;">
                                <i class="bi bi-stop-circle me-2"></i>Stop
                            </button>
                            <button type="button" class="btn btn-warning" id="pauseRecordingBtn" style="display: none;">
                                <i class="bi bi-pause-circle me-2"></i>Pause
                            </button>
                            <button type="button" class="btn btn-success" id="resumeRecordingBtn" style="display: none;">
                                <i class="bi bi-play-circle me-2"></i>Resume
                            </button>
                        </div>
                    </div>

                    <div id="recordedVideoContainer" style="display: none;">
                        <h6>Recorded Video:</h6>
                        <video id="recordedVideo" controls style="width: 100%; max-width: 500px; border-radius: 8px;"></video>
                        <div class="mt-3">
                            <button type="button" class="btn btn-secondary" id="retakeVideoBtn">
                                <i class="bi bi-arrow-clockwise me-2"></i>Retake
                            </button>
                            <button type="button" class="btn btn-primary" id="sendVideoBtn">
                                <i class="bi bi-send me-2"></i>Send Video
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Voice Recording Modal -->
<div class="modal fade" id="voiceRecordModal" tabindex="-1" aria-labelledby="voiceRecordModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="voiceRecordModalLabel">Record Voice Message</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="voice-recorder-container">
                    <div class="voice-visualizer">
                        <div id="voiceWave" class="voice-wave">
                            <div class="wave-bar"></div>
                            <div class="wave-bar"></div>
                            <div class="wave-bar"></div>
                            <div class="wave-bar"></div>
                            <div class="wave-bar"></div>
                            <div class="wave-bar"></div>
                            <div class="wave-bar"></div>
                            <div class="wave-bar"></div>
                        </div>
                        <div id="recordingStatusVoice" class="recording-status-voice" style="display: none;">
                            <div class="recording-indicator">
                                <div class="recording-dot"></div>
                                <span>Recording</span>
                            </div>
                            <span class="recording-timer-voice">00:00</span>
                        </div>
                    </div>

                    <div class="mt-3 voice-controls">
                        <button type="button" class="btn btn-primary" id="startVoiceRecordingBtn">
                            <i class="bi bi-mic me-2"></i>Start Recording
                        </button>
                        <button type="button" class="btn btn-danger" id="stopVoiceRecordingBtn" style="display: none;">
                            <i class="bi bi-stop-circle me-2"></i>Stop
                        </button>
                        <button type="button" class="btn btn-warning" id="pauseVoiceRecordingBtn" style="display: none;">
                            <i class="bi bi-pause-circle me-2"></i>Pause
                        </button>
                        <button type="button" class="btn btn-success" id="resumeVoiceRecordingBtn" style="display: none;">
                            <i class="bi bi-play-circle me-2"></i>Resume
                        </button>
                    </div>

                    <div id="recordedAudioContainer" style="display: none;">
                        <h6>Recorded Audio:</h6>
                        <audio id="recordedAudio" controls style="width: 100%;"></audio>
                        <div class="mt-3">
                            <button type="button" class="btn btn-secondary" id="retakeAudioBtn">
                                <i class="bi bi-arrow-clockwise me-2"></i>Retake
                            </button>
                            <button type="button" class="btn btn-primary" id="sendAudioBtn">
                                <i class="bi bi-send me-2"></i>Send Audio
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
<script>
    // Pass weight data to JavaScript
    window.weightData = @json($weightData ?? []);
    
    // Pass user ID for consultation submission requests
    window.userId = {{ $userId }};
</script>
<script src="{{ asset('assets/js/doctor-chat.js') }}"></script>

<script>
// Consultation submission switching functionality
document.addEventListener('DOMContentLoaded', function() {
    const submissionSelect = document.getElementById('consultationSubmissionSelect');
    const consultationContent = document.getElementById('consultationContent');
    const questionsCount = document.getElementById('questionsCount');
    
    if (submissionSelect) {
        submissionSelect.addEventListener('change', function() {
            const timestamp = this.value;
            loadConsultationSubmission(timestamp);
        });
    }
    
    function loadConsultationSubmission(timestamp) {
        // Show loading state
        consultationContent.innerHTML = `
            <div class="text-center py-4">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2 text-muted">Loading consultation submission...</p>
            </div>
        `;
        
        // Fetch consultation data
        fetch(`/doctor/chats/${window.userId}/consultation-submission?timestamp=${timestamp}`, {
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                renderConsultationResponses(data.responses);
                updateQuestionsCount(data.responses.length);
            } else {
                showError('Failed to load consultation submission');
            }
        })
        .catch(error => {
            console.error('Error loading consultation submission:', error);
            showError('Error loading consultation submission');
        });
    }
    
    function renderConsultationResponses(responses) {
        if (responses.length === 0) {
            consultationContent.innerHTML = `
                <div class="py-5 text-center no-answers">
                    <div class="mb-3">
                        <i class="fas fa-clipboard-question" style="font-size: 48px; color: #45A9B6;"></i>
                    </div>
                    <h5 style="color: #45A9B6;">No Consultation Questions Answered</h5>
                    <p class="text-muted">No questions were answered in this submission.</p>
                </div>
            `;
            return;
        }
        
        let html = '<div class="consultation-answers" style="max-height: 400px; overflow-y: auto; padding-right: 10px;">';
        
        responses.forEach(response => {
            if (response.question_type === 'info') return; // Skip info questions
            
            const rejectionStatus = response.rejection_status;
            const rejectionReason = response.rejection_reason;
            
            // Determine styling based on rejection status
            let borderColor = '#45A9B6'; // Default green
            let backgroundColor = 'rgba(69, 169, 182, 0.02)';
            let answerBorderColor = '#45A9B6';
            let statusIcon = '';
            let statusText = '';
            let badgeClass = 'bg-success';
            
            if (rejectionStatus === 'auto_reject') {
                borderColor = '#dc3545'; // Red
                backgroundColor = 'rgba(220, 53, 69, 0.05)';
                answerBorderColor = '#dc3545';
                statusIcon = 'fas fa-times-circle text-danger';
                statusText = 'AUTO REJECT';
                badgeClass = 'bg-danger';
            } else if (rejectionStatus === 'proposed_reject') {
                borderColor = '#ffc107'; // Yellow
                backgroundColor = 'rgba(255, 193, 7, 0.05)';
                answerBorderColor = '#ffc107';
                statusIcon = 'fas fa-exclamation-triangle text-warning';
                statusText = 'REVIEW REQUIRED';
                badgeClass = 'bg-warning';
            } else {
                statusIcon = 'fas fa-check-circle text-success';
                statusText = 'APPROVED';
            }
            
            html += `
                <div class="p-3 mb-4 answer-item" style="border: 2px solid ${borderColor}; border-radius: 8px; background-color: ${backgroundColor}; position: relative;">
                    <!-- Status Badge -->
                    <div class="position-absolute top-0 end-0 p-1" style="transform: translate(25%, -25%); margin-right: 25px;">
                        <span class="badge ${badgeClass} text-white" style="font-size: 0.7rem; font-weight: bold;">
                            <i class="${statusIcon}" style="font-size: 0.6rem;"></i> ${statusText}
                        </span>
                    </div>
                    
                    <div class="mb-2 question-header">
                        <h6 style="color: ${borderColor}; font-weight: 600; margin-bottom: 5px;">
                            ${response.question_text}
                        </h6>
                    </div>
                    <div class="answer-content">
                        <div class="p-2 answer-text" style="background-color: white; border-radius: 4px; border-left: 3px solid ${answerBorderColor};">
                            <strong>Answer:</strong> ${response.formatted_answer}
                        </div>
                        
                        ${rejectionReason ? `
                            <div class="mt-2 p-2" style="background-color: ${rejectionStatus === 'auto_reject' ? 'rgba(220, 53, 69, 0.1)' : 'rgba(255, 193, 7, 0.1)'}; border-radius: 4px; border-left: 3px solid ${answerBorderColor};">
                                <small class="text-muted">
                                    <i class="${statusIcon}" style="font-size: 0.8rem;"></i>
                                    <strong>Reason:</strong> ${rejectionReason}
                                </small>
                            </div>
                        ` : ''}
                    </div>
                </div>
            `;
        });
        
        html += '</div>';
        consultationContent.innerHTML = html;
    }
    
    function updateQuestionsCount(count) {
        if (questionsCount) {
            questionsCount.textContent = count;
        }
    }
    
    function showError(message) {
        consultationContent.innerHTML = `
            <div class="py-5 text-center">
                <div class="mb-3">
                    <i class="fas fa-exclamation-triangle" style="font-size: 48px; color: #dc3545;"></i>
                </div>
                <h5 style="color: #dc3545;">Error Loading Consultation</h5>
                <p class="text-muted">${message}</p>
                <button class="btn btn-primary btn-sm" onclick="location.reload()">Retry</button>
            </div>
        `;
    }
});
</script>
