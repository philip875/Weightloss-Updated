@extends('layouts.superadmin')
<link rel="stylesheet" href="{{ asset('assets/css/backend/consultation.css') }}" />
@section('content')
@include('loader.loader')
<style>
    .custom-status-style,.form-control {
    border-radius: 10px;
    border: 1px solid #D9D9D9;
    background-color: #FFFFFF;
}

</style>
<div class="page-content">
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Question</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{ route('super-admin.consultations.index') }}"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Question</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">
            <a href="{{ route('super-admin.consultations.index') }}" class="btn submit-btn p-2">
                <i class="bx bx-arrow-back"></i> Back to List
            </a>
        </div>
    </div>
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h5 class="card-title ">Add New Question</h5>
            <hr class="my-3" />
            <div class="form-body mt-4">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="p-4">
                            <form action="{{ route('super-admin.consultations.store') }}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-md-8 mb-3">
                                        <label for="question" class="form-label ">Question <span class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control custom-status-style w-50 @error('question') is-invalid @enderror"
                                            id="question" name="question" placeholder="Enter your question"
                                            value="{{ old('question') }}">
                                        @error('question')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-8 mb-3">
                                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                        <select
                                            class="form-select w-50 custom-status-style @error('is_active') is-invalid @enderror"
                                            id="status" name="is_active">
                                            <option value="1" {{ old('is_active') == '1' ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                        @error('is_active')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 mb-3" >
                                        <label for="description" class="form-label" >Short Description</label>
                                        <textarea 
                                            class=" w-100 h-75 form-control  @error('description') is-invalid @enderror"
                                            id="description" name="description" rows="3"
                                            placeholder="Type...">{{ old('description') }}</textarea>
                                        @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="row ">
                                <div class="col-md-4 me-5">
                                        <label class="form-label ">Answer Type <span
                                                class="text-danger">*</span></label>
                                        <select
                                            class=" w-100 form-select custom-status-style @error('type') is-invalid @enderror"
                                            name="type" id="answerType" onchange="toggleAnswerFields()">
                                            <option value="select" {{ old('type') == 'select' ? 'selected' : '' }}>
                                                Multiple Choice</option>
                                            <option value="radio" {{ old('type') == 'radio' ? 'selected' : '' }}>Single
                                                Choice</option>
                                            <option value="text" {{ old('type') == 'text' ? 'selected' : '' }}>Text
                                                Input</option>
                                            <option value="textarea" {{ old('type') == 'textarea' ? 'selected' : '' }}>
                                                Text Area</option>
                                            <option value="checkbox" {{ old('type') == 'checkbox' ? 'selected' : '' }}>
                                                Checkbox</option>
                                            <option value="number" {{ old('type') == 'number' ? 'selected' : '' }}>
                                                Number</option>
                                            <option value="date" {{ old('type') == 'date' ? 'selected' : '' }}>Date
                                            </option>
                                        </select>
                                        @error('type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="step" class="form-label">Step <span class="text-danger">*</span></label>
                                        <input type="number"
                                            class=" w-100 form-control @error('step') is-invalid @enderror"
                                            id="step" name="step" value="{{ old('step', 1) }}" min="1">
                                        @error('step')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>                                    

                                    <div class="col-md-4 mb-3 d-none d-flex align-items-end">
                                        <div class="form-check">
                                            <input class=" w-50 form-check-input @error('is_required') is-invalid @enderror"
                                                type="checkbox" id="is_required" name="is_required" value="1"
                                                {{ old('is_required') ? 'checked' : '' }}>
                                            <label class="form-check-label " for="is_required">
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
                                        <label class="form-label  mb-0">Options <span
                                                class="text-danger">*</span></label>
                                        <button type="button" class="btn btn-sm submit-btn  rounded-3"
                                            onclick="addOption()">
                                            <i class="bx bx-plus me-1"></i> Add Option
                                        </button>
                                    </div>
                                    <div id="options-container" style="width: 50%;">
                                        @php
                                        $oldOptions = old('options', ['', '']);
                                        // Ensure we have at least 2 options for the initial state
                                        if (count($oldOptions) < 2) { $oldOptions=array_pad($oldOptions, 2, '' ); }
                                            @endphp @foreach($oldOptions as $index=> $option)
                                            <div class="input-group mb-2">
                                                <input type="text" name="options[]"
                                                    class="w-50 form-control rounded-start shadow-sm @error('options.'.$index) is-invalid @enderror"
                                                    placeholder="Type..." value="{{ $option }}">
                                                <span class="input-group-texttext-white option-btn " style="background-color: #53C0CA;">Option {{ chr(65 + $index) }}</span>
                                                <button type="button" class="btn  rounded-end"
                                                    onclick="removeOption(this)">
                                                    <i class="bx bx-trash"></i>
                                                </button>
                                            </div>
                                            @error('options.'.$index)
                                            <div class="text-danger mb-2">{{ $message }}</div>
                                            @enderror
                                            @endforeach
                                    </div>
                                </div>

                                <!-- Text Input Field -->
                                <div id="textInputField" class="answer-field mt-4 p-3 bg-light rounded-3 shadow-sm"
                                    style="display: none;">
                                    <div class="mb-0">
                                        <p class="text-muted mb-2 ">Preview: Text Input Field</p>
                                        <input type="text" class=" w-50 form-control rounded-3 shadow-sm"
                                            placeholder="Text input will appear here...">
                                    </div>
                                </div>

                                <!-- Textarea Field -->
                                <div id="textareaField" class="answer-field mt-4 p-3 bg-light rounded-3 shadow-sm"
                                    style="display: none;">
                                    <div class="mb-0">
                                        <p class="text-muted mb-2 ">Preview: Textarea Field</p>
                                        <textarea class=" w-50 custom-status-style form-control rounded-3 shadow-sm" rows="3"
                                            placeholder="Text area will appear here..."></textarea>
                                    </div>
                                </div>

                                <!-- Number Field -->
                                <div id="numberField" class="answer-field mt-4 p-3 bg-light rounded-3 shadow-sm"
                                    style="display: none;">
                                    <div class="mb-0">
                                        <p class="text-muted mb-2 ">Preview: Number Field</p>
                                        <input type="number" class="form-control rounded-3 shadow-sm" placeholder="0">
                                    </div>
                                </div>

                                <!-- Date Field -->
                                <div id="dateField" class="answer-field mt-4 p-3 bg-light rounded-3 shadow-sm"
                                    style="display: none;">
                                    <div class="mb-0">
                                        <p class="text-muted mb-2 ">Preview: Date Field</p>
                                        <input type="date" class="form-control rounded-3 shadow-sm">
                                    </div>
                                </div>

                                <div class="p-4 rounded mt-4">
                                    <div class="d-flex justify-content-end">
                                        <button type="submit" class=" me-2 btns   submit-btn px-4">
                                            Submit
                                        </button>
                                        <button type="button" class="btns cancle-btn rounded-3 px-4"
                                            onclick="window.history.back()">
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
@endsection
@push('scripts')
<script src="{{ asset('assets/js/superadmin/consultation.js') }}"></script>