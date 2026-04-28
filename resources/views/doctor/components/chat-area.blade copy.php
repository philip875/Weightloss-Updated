@vite(['resources/js/app.js'])
<div class="col-lg-6 col-md-8 col-12" id="chat">
   <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
       <div class="d-flex align-items-center">
           <button class="btn d-md-none me-2" type="button" data-bs-toggle="offcanvas"
               data-bs-target="#patientInfoOffcanvas">
               <i class="bi bi-list"></i>
           </button>
           <div class="d-md-none d-flex align-items-center">
               <div class="rounded-circle overflow-hidden me-2" style="width: 40px; height: 40px;">
                   <img src="{{ asset('assets/images/avatars/sara.png') }}" alt="Patient" class="img-fluid">
               </div>
               <div>
                   <h5 class="info-label fw-bold">{{ $chat->user->name }}</h5>
                </div>
           </div>
           <div class="d-flex align-items-center ">
               <a href="{{ route('doctor.orders.show', $userId) }}" class="d-none d-md-block"><img src="{{ asset('assets/images/icons/arrowleft.png') }}"></a>
               <h5 class="mb-0 ps-2 d-none d-md-block">Consultation</h5>
           </div>
       </div>
       <div class="d-md-none">
           <button class="btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#actionsOffcanvas">
           <a href="{{ route('doctor.orders.show', $userId) }}"><img src="{{ asset('assets/images/icons/arrowleft.png') }}"></a>
           </button>
       </div>
   </div>

   <!-- Tabs -->
   <div class="chat-tabs">
       <div class="header-tab active" data-tab="chat">Chat</div>
       <div class="header-tab" data-tab="questionnaire">Questionnaire</div>
       <div class="header-tab" data-tab="tracking">Tracking</div>
   </div>
   <hr>
   <div class="tab-content">
       <!-- Chat Tab Content -->
       <div class="chat-container" id="chatTab">
          <div class="chat-history">
              @if($messages->isEmpty())
                  <!-- Empty chat state -->
                  <div class="empty-chat">
                      <p style="font-family: Poppins; font-weight: 500; font-size: 32px; line-height: 100%; color: hsla(0, 0%, 31%, 1);">
                          No previous Conversation
                      </p>
                      <div class="empty-chat-icon">
                          <img src="{{ asset('assets/images/icons/nochat.png') }}">
                      </div>
                  </div>
              @else
                  <!-- Message Divider -->
                  <div class="message-divider">
                      Today, {{ now()->format('F d Y') }}, at {{ now()->format('h:iA') }}
                  </div>

                  @foreach($messages as $message)
                      @php
                          $senderName = $message->sender->name ?? 'Unknown';
                          $formattedTime = $message->created_at->format('M d h:iA');
                          $isDoctor = $message->sender_type === 'doctor';
                          $isUser = $message->sender_type === 'user';
                      @endphp

                      @if($isDoctor || $isUser)
                          <div class="message {{ $isDoctor ? 'sent' : 'received' }}">
                              <div class="message-header">
                                  <span>{{ $senderName }}</span>
                                  <span class="message-time">{{ $formattedTime }}</span>
                              </div>

                              <div>
                                  @if($message->type === 'text')
                                      {!! $message->message !!}
                                  @elseif($message->attachment)
                                      @php $ext = pathinfo($message->attachment, PATHINFO_EXTENSION); @endphp

                                      @if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif']))
                                          <img src="{{ asset('storage/' . $message->attachment) }}" alt="Image" style="max-width: 200px; border-radius: 8px;">
                                      @elseif(in_array($ext, ['mp3', 'wav']))
                                          <audio controls>
                                              <source src="{{ asset('storage/' . $message->attachment) }}" type="audio/{{ $ext }}">
                                              Your browser does not support the audio element.
                                          </audio>
                                      @else
                                          <a href="{{ asset('storage/' . $message->attachment) }}" download>Download Attachment</a>
                                      @endif
                                  @endif
                              </div>
                          </div>
                      @else
                          <div style="color: red;">Unknown sender type: {{ $message->sender_type }}</div>
                      @endif
                  @endforeach
              @endif
          </div>

           <!-- Hidden fields for JS -->
           <input type="hidden" id="doctor-id" value="{{ auth()->guard('doctor')->id() }}">
           <input type="hidden" id="chat-id" value="{{ $chat->id }}">
           <audio id="notification-sound" style="display: none;">
              <source src="{{ asset('assets/sounds/notification.mp3') }}" type="audio/mpeg">
           </audio>

           <!-- Rich Text Editor -->
           <div class="chat-input">
               <div class="rich-editor">
                   <div class="editor-toolbar">
                       <select class="tool-dropdown me-2">
                           <option value="normal">Normal text</option>
                           <option value="h1">Heading 1</option>
                           <option value="h2">Heading 2</option>
                       </select>

                       <div class="editor-divider"></div>

                       <button class="tool-button" data-command="bold" type="button">
                           <i class="bi bi-type-bold"></i>
                       </button>
                       <button class="tool-button" data-command="italic" type="button">
                           <i class="bi bi-type-italic"></i>
                       </button>
                       <button class="tool-button" data-command="underline" type="button">
                           <i class="bi bi-type-underline"></i>
                       </button>
                       <button class="tool-button" data-command="strikeThrough" type="button">
                           <i class="bi bi-type-strikethrough"></i>
                       </button>

                       <div class="editor-divider"></div>

                       <button class="tool-button" data-command="insertOrderedList" type="button">
                           <i class="bi bi-list-ol"></i>
                       </button>
                       <button class="tool-button" data-command="insertUnorderedList" type="button">
                           <i class="bi bi-list-ul"></i>
                       </button>

                       <div class="editor-divider"></div>

                       <button class="tool-button" data-command="createLink" data-value="https://" type="button">
                           <i class="bi bi-link-45deg"></i>
                       </button>
                       <button class="tool-button" data-command="insertHTML" data-value="<code></code>" type="button">
                           <i class="bi bi-code"></i>
                       </button>
                   </div>
                   <form action="{{ route('doctor.chats.send') }}" method="POST" enctype="multipart/form-data" id="messageForm">
                      @csrf

                      <input type="hidden" name="chat_id" value="{{ $chat->id }}">
                      <input type="hidden" name="user_id" value="{{ $chat->user_id }}">

                      <!-- Rich text editor container -->
                      <div class="message-input-area">
                          <div id="richMessageInput" class="rich-editor-content" contenteditable="true" placeholder="Enter a message..."></div>
                          <input type="hidden" id="hiddenMessageInput" name="message">
                      </div>

                      <div class="input-actions">
                          <div class="attachment-actions">
                              <button type="button" class="attachment-btn" id="fileUploadBtn">
                                  <i class="bi bi-plus"></i>
                              </button>
                              <input type="file" name="attachment" id="fileInput" style="display: none;">

                              <button type="button" class="attachment-btn" id="emojiBtn">
                                  <i class="bi bi-emoji-smile"></i>
                              </button>
                              <button type="button" class="attachment-btn" id="mentionBtn">
                                  <i class="bi bi-at"></i>
                              </button>
                          </div>

                          <button type="submit" class="send-btn">
                              <img src="{{ asset('assets/images/icons/send.png') }}">
                          </button>
                      </div>
                   </form>

                   <!-- File preview area -->
                   <div id="filePreview" style="display: none;"></div>

                   <!-- Voice recording UI -->
                   <div class="voice-recording" id="voiceRecording" style="display:none">
                       <div class="recording-indicator">
                           <span></span> Recording...
                       </div>
                       <div class="recording-timer" id="recordingTimer">0:00</div>
                       <div class="recording-controls">
                           <button class="recording-btn cancel" id="cancelRecordingBtn">
                               <i class="bi bi-x-circle"></i>
                           </button>
                           <button class="recording-btn stop" id="stopRecordingBtn">
                               <i class="bi bi-stop-circle"></i>
                           </button>
                           <button class="recording-btn send" id="sendRecordingBtn">
                               <i class="bi bi-send"></i>
                           </button>
                       </div>
                   </div>

                   <!-- User mentions dropdown -->
                   <div class="mention-list" id="mentionList"></div>
               </div>
           </div>
       </div>

       <!-- Questionnaire Tab Content -->
       <div class="questionnaire-container" id="questionnaireTab" style="display: none;">
           <div class="accordion" id="questionnaireAccordion">
               <!-- Gender -->
               <div class="accordion-item">
                   <h2 class="accordion-header">
                       <button class="accordion-button" type="button" data-bs-toggle="collapse"
                           data-bs-target="#collapseGender">
                           Gender
                       </button>
                   </h2>
                   <div id="collapseGender" class="accordion-collapse collapse">
                       <div class="accordion-body">
                           Select gender options here.
                       </div>
                   </div>
               </div>

               <!-- Diagnosis Question -->
               <div class="accordion-item">
                   <h2 class="accordion-header">
                       <button class="accordion-button" type="button" data-bs-toggle="collapse"
                           data-bs-target="#collapseDiagnosis">
                           Have you ever been diagnosed with any of the following conditions
                       </button>
                   </h2>
                   <div id="collapseDiagnosis" class="accordion-collapse collapse show">
                       <div class="accordion-body">
                           <div class="condition">Severe liver disease (cirrhosis)</div>
                           <div class="condition">Diabetes Type 1</div>
                           <div class="condition">Chronic kidney disease</div>
                           <div class="condition">Hypertension (High Blood Pressure)</div>
                           <div class="condition">Heart Disease</div>
                       </div>
                   </div>
               </div>
           </div>
       </div>

       <!-- Tracking Tab Content -->
       <div class="tracking-container" id="trackingTab" style="display: none;">
           <div class="tracking-content p-3">
               <div class="tracking-header mb-3">
                   <h6 class="mb-3">Your Weight</h6>
               </div>
               <div class="weight-chart-container">
                   <canvas id="weightChart"></canvas>
               </div>
           </div>
       </div>
   </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
