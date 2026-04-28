@extends('layouts.superadmin')
@section('content')
@include('loader.loader')
<div class="page-content">
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Question</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{ route('super-admin.consultations.index') }}"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Edit Question</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">
            <a href="{{ route('super-admin.consultations.index') }}" class="btn btn-primary px-4">
                <i class="bx bx-arrow-back"></i> Back to List
            </a>
        </div>
    </div>
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h5 class="card-title fw-bold">Edit Question</h5>
            <hr class="my-3"/>
            <div class="form-body mt-4">
                <div class="row">
                    <!-- Left Column -->
                    <div class="col-lg-12">
                        <div class="p-4">
                        <form action="{{ route('super-admin.consultations.update', $consultation->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                                <div class="row">
                                    <div class="col-md-8 mb-3">
                                        <label for="question" class="form-label">Question <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control rounded-3 shadow-sm @error('question') is-invalid @enderror" id="question" name="question" placeholder="Enter your question" value="{{ old('question', $consultation->question) }}">
                                        @error('question')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="status" class="form-label  ">Status <span class="text-danger">*</span></label>
                                        <select class="form-select rounded-3 shadow-sm @error('is_active') is-invalid @enderror" id="status" name="is_active">
                                            <option value="1" {{ (old('is_active', $consultation->is_active) == 1) ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ (old('is_active', $consultation->is_active) == 0) ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                        @error('is_active')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
        
                                <div class="mb-3">
                                    <label for="description" class="form-label">Short Description</label>
                                    <textarea class="form-control rounded-3 shadow-sm @error('description') is-invalid @enderror" id="description" name="description" rows="3" placeholder="Type...">{{ old('description', $consultation->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label ">Answer Type <span class="text-danger">*</span></label>
                                        <select class="form-select rounded-3 shadow-sm @error('type') is-invalid @enderror" name="type" id="answerType" onchange="toggleAnswerFields()">
                                            <option value="select" {{ (old('type', $consultation->type) == 'select') ? 'selected' : '' }}>Multiple Choice</option>
                                            <option value="radio" {{ (old('type', $consultation->type) == 'radio') ? 'selected' : '' }}>Single Choice</option>
                                            <option value="text" {{ (old('type', $consultation->type) == 'text') ? 'selected' : '' }}>Text Input</option>
                                            <option value="textarea" {{ (old('type', $consultation->type) == 'textarea') ? 'selected' : '' }}>Text Area</option>
                                            <option value="checkbox" {{ (old('type', $consultation->type) == 'checkbox') ? 'selected' : '' }}>Checkbox</option>
                                            <option value="number" {{ (old('type', $consultation->type) == 'number') ? 'selected' : '' }}>Number</option>
                                            <option value="date" {{ (old('type', $consultation->type) == 'date') ? 'selected' : '' }}>Date</option>
                                        </select>
                                        @error('type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <label for="step" class="form-label">Step <span class="text-danger">*</span></label>
                                        <input type="number"
                                            class="form-control rounded-3 shadow-sm @error('step') is-invalid @enderror"
                                            id="step" name="step" value="{{ old('step', $consultation->step) }}" min="1">
                                        @error('step')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>                                    
                                    
                                    <div class="col-md-4 mb-3 d-flex align-items-end">
                                        <div class="form-check">
                                            <input class="form-check-input @error('is_required') is-invalid @enderror" type="checkbox" id="is_required" name="is_required" value="1" {{ (old('is_required', $consultation->is_required) == 1) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="is_required">
                                                Required Field
                                            </label>
                                            @error('is_required')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div id="optionsField" class="answer-field mt-4 p-3 bg-light rounded-3 shadow-sm">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <label class="form-label mb-0">Options <span class="text-danger">*</span></label>
                                        <button type="button" class="btn btn-sm btn-primary rounded-3" onclick="addOption()">
                                            <i class="bx bx-plus me-1"></i> Add Option
                                        </button>
                                    </div>
                                    <div id="options-container" style="max-width: 600px;">
                                        @php
                                            $optionValues = old('options', $consultation->options->pluck('option_text')->toArray());
                                            if (count($optionValues) < 2) {
                                                $optionValues = array_pad($optionValues, 2, '');
                                            }
                                        @endphp
                                        
                                        @foreach($optionValues as $index => $option)
                                            <div class="input-group mb-2">
                                                <input type="text" name="options[]" class="form-control rounded-start shadow-sm @error('options.'.$index) is-invalid @enderror" placeholder="Type..." value="{{ $option }}">
                                                <span class="input-group-text text-white option-btn" style="background-color: #53C0CA;">Option {{ chr(65 + $index) }}</span>
                                                <button type="button" class="btn rounded-end" onclick="removeOption(this)">
                                                    <i class="bx bx-trash"></i>
                                                </button>
                                            </div>
                                            @error('options.'.$index)
                                                <div class="text-danger mb-2">{{ $message }}</div>
                                            @enderror
                                        @endforeach
                                    </div>
                                </div>
                                <div id="textInputField" class="answer-field mt-4 p-3 bg-light rounded-3 shadow-sm" style="display: none;">
                                    <div class="mb-0">
                                        <p class="text-muted mb-2 ">Preview: Text Input Field</p>
                                        <input type="text" class="form-control rounded-3 shadow-sm" placeholder="Text input will appear here..." >
                                    </div>
                                </div>
                                <div id="textareaField" class="answer-field mt-4 p-3 bg-light rounded-3 shadow-sm" style="display: none;">
                                    <div class="mb-0">
                                        <p class="text-muted mb-2 ">Preview: Textarea Field</p>
                                        <textarea class="form-control rounded-3 shadow-sm" rows="3" placeholder="Text area will appear here..." ></textarea>
                                    </div>
                                </div>
                                <div id="numberField" class="answer-field mt-4 p-3 bg-light rounded-3 shadow-sm" style="display: none;">
                                    <div class="mb-0">
                                        <p class="text-muted mb-2 ">Preview: Number Field</p>
                                        <input type="number" class="form-control rounded-3 shadow-sm" placeholder="0">
                                    </div>
                                </div>
                                <div id="dateField" class="answer-field mt-4 p-3 bg-light rounded-3 shadow-sm" style="display: none;">
                                    <div class="mb-0">
                                        <p class="text-muted mb-2 ">Preview: Date Field</p>
                                        <input type="date" class="form-control rounded-3 shadow-sm">
                                    </div>
                                </div>
                                
                                <div class="p-4 rounded mt-4">
                                    <div class="d-flex justify-content-end">
                                        <button type="submit" class="btn btn-primary me-2 rounded-3 px-4">
                                            <i class="bx bx-save me-1"></i> Update
                                        </button>
                                        <button type="button" class="btn btn-light rounded-3 px-4" onclick="window.history.back()">
                                            <i class="bx bx-x me-1"></i> Cancel
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div><!-- End row -->
            </div>
        </div>
    </div>
</div>        
<script>
    function toggleAnswerFields() {
        const answerType = document.getElementById('answerType').value;
        
        // Hide all fields first
        document.querySelectorAll('.answer-field').forEach(field => {
            field.style.display = 'none';
        });
        
        // Show the appropriate field based on the selected answer type
        if (['select', 'radio', 'checkbox'].includes(answerType)) {
            document.getElementById('optionsField').style.display = 'block';
        } else if (answerType === 'text') {
            document.getElementById('textInputField').style.display = 'block';
        } else if (answerType === 'textarea') {
            document.getElementById('textareaField').style.display = 'block';
        } else if (answerType === 'number') {
            document.getElementById('numberField').style.display = 'block';
        } else if (answerType === 'date') {
            document.getElementById('dateField').style.display = 'block';
        }
    }

    function addOption() {
        const container = document.getElementById('options-container');
        const optionCount = container.querySelectorAll('.input-group').length;
        const letterCode = 65 + optionCount; // ASCII code for A is 65
        const letter = String.fromCharCode(letterCode);
        
        const newOption = document.createElement('div');
        newOption.className = 'input-group mb-2';
        newOption.innerHTML = `
            <input type="text" name="options[]" class="form-control rounded-start shadow-sm" placeholder="Type...">
            <span class="input-group-text text-white option-btn fw-bold" style="background-color: #53C0CA;">Option ${letter}</span>
            <button type="button" class="btn rounded-end" onclick="removeOption(this)">
                <i class="bx bx-trash"></i>
            </button>
        `;
        container.appendChild(newOption);
    }

    function removeOption(button) {
        const container = document.getElementById('options-container');
        const optionDiv = button.closest('.input-group');
        
        // Don't allow removing if there are fewer than 2 options
        if (container.querySelectorAll('.input-group').length > 2) {
            container.removeChild(optionDiv);
            
            // Update the option letters after removing
            const options = container.querySelectorAll('.input-group');
            options.forEach((option, index) => {
                const letter = String.fromCharCode(65 + index);
                const optionBtn = option.querySelector('.option-btn');
                if (optionBtn) {
                    optionBtn.textContent = 'Option ' + letter;
                }
            });
        } else {
            alert('You need to keep at least 2 options');
        }
    }

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        toggleAnswerFields();
    });
</script>
@endsection