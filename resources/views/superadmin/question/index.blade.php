@extends('layouts.superadmin')
<link rel="stylesheet" href="{{ asset('assets/css/backend/consultation.css') }}" />
@section('content')
@include('loader.loader')
<div class="page-content">
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Questions</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{ route('super-admin.consultations.index') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item active" aria-current="page">All Questions</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">
            <a href="{{ route('super-admin.consultations.create') }}"   class="btn submit-btn p-2">
                <i class="bx bx-plus"></i> Add New Question
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" id="success-alert">
        <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    <div id="successMessageContainer"></div>  
    <div class="card radius-10">
        <div class="card-body">
            <h5 class="card-title">Questions</h5>
            <hr>
            <div class="table-responsive">
                <table class="table align-middle mb-0" id="dataTable">
                    <thead class="table-light">
                        <tr>
                            <th>#  </th>
                            <th>Title </th>
                            <th>Type </th>
                            <th>Step</th>
                            <th>Options  </th>
                            <th>Status  </th>
                            <th>Action </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($questions as $key => $question)
                        <tr>
                            <td>#{{ $loop->iteration }}</td>
                            <td>
                                <span class="question-text">{{ $question->question }}</span>
                                <div class="question-tooltip d-none">
                                    <div class="card shadow-sm">
                                        <div class="card-body p-2">
                                            <p class="mb-1"><strong>Description:</strong> {{ $question->description ?: 'No description' }}</p>
                                            <p class="mb-0 d-none mt-1"><strong>Required:</strong> {{ $question->is_required ? 'Yes' : 'No' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($question->type == 'select')
                                    <span class="badge bg-info">Multiple Choice</span>
                                @elseif($question->type == 'radio')
                                    <span class="badge bg-primary">Single Choice</span>
                                @elseif($question->type == 'checkbox')
                                    <span class="badge bg-secondary">Checkbox</span>
                                @elseif($question->type == 'text')
                                    <span class="badge bg-success">Text</span>
                                @elseif($question->type == 'textarea')
                                    <span class="badge bg-warning">Text Area</span>
                                @elseif($question->type == 'number')
                                    <span class="badge bg-danger">Number</span>
                                @elseif($question->type == 'date')
                                    <span class="badge bg-dark">Date</span>
                                @endif
                            </td>
                            <td>{{ $question->step }}</td>
                            <td>
                                @if(in_array($question->type, ['select', 'radio', 'checkbox']) && $question->options->count() > 0)
                                    <div class="options-wrapper">
                                        <span class="options-trigger badge bg-light text-dark">
                                            <i class="bx bx-list-ul"></i> {{ $question->options->count() }} options
                                        </span>
                                        <div class="options-dropdown d-none">
                                            <div class="card shadow-sm">
                                                <div class="card-body p-2">
                                                    <h6 class="card-title mb-2 fw-bold">Options:</h6>
                                                    <ul class="list-group list-group-flush">
                                                        @foreach($question->options as $option)
                                                            <li class="list-group-item py-1 px-2">{{ $option->option_text }}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td>
                            <label class="switch">
    <input type="checkbox" class="status-switch" 
           {{ $question->is_active ? 'checked' : '' }}
           onchange="updateStatus({{ $question->id }}, this)">
    <span class="slider"></span>
</label>
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn dropdown-toggle custom-dropdown-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Actions
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-custom" aria-labelledby="dropdownMenuButton">
                                        <li><a class="dropdown-item" href="{{ route('super-admin.consultations.edit', $question->id) }}">Edit</a></li>
                                        <li>
                                            <form action="{{ route('super-admin.consultations.destroy', $question->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Are you sure you want to delete this question?')">Delete</button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @endforeach

                        @if(count($questions) == 0)
                        <tr>
                            <td colspan="6" class="text-center">No questions found</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const questionTexts = document.querySelectorAll('.question-text');
        
        questionTexts.forEach(text => {
            const tooltip = text.nextElementSibling;
            
            text.addEventListener('mouseenter', function() {
                tooltip.classList.remove('d-none');
                const rect = text.getBoundingClientRect();
                tooltip.style.top = `${rect.bottom + window.scrollY}px`;
                tooltip.style.left = `${rect.left + window.scrollX}px`;
            });
            
            text.addEventListener('mouseleave', function() {
                tooltip.classList.add('d-none');
            });
        });
        
        // Options dropdown functionality
        const optionsTriggers = document.querySelectorAll('.options-trigger');
        
        optionsTriggers.forEach(trigger => {
            const dropdown = trigger.nextElementSibling;
            
            trigger.addEventListener('mouseenter', function() {
                dropdown.classList.remove('d-none');
            });
            
            trigger.parentElement.addEventListener('mouseleave', function() {
                dropdown.classList.add('d-none');
            });
        });
    });
    
    function updateStatus(questionId, checkbox) {
    let isActive = checkbox.checked ? 1 : 0;

    $.ajax({
        url: "{{ route('super-admin.consultations.update-status', ':id') }}".replace(':id', questionId),
        type: "POST",
        data: {
            is_active: isActive,
            _token: "{{ csrf_token() }}"
        },
        success: function(response) {
            if (response.success) {
                // Display the success message dynamically
                let successAlert = `
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bx bx-check-circle me-1"></i> ${response.message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>`;
                
                $("#successMessageContainer").html(successAlert); // Add the success message to a container
            }
        },
        error: function(xhr) {
            Swal.fire({
                icon: "error",
                title: "Oops...",
                text: "Something went wrong! Please try again.",
            });
            // Revert the checkbox state in case of an error
            checkbox.checked = !checkbox.checked;
        }
    });
}
    
   
</script>
@endsection