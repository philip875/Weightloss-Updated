@php $isEdit = isset($staff) && $staff; @endphp

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label class="form-label">Name <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $staff->name ?? '') }}" required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Email <span class="text-danger">*</span></label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email', $staff->email ?? '') }}" required>
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Phone</label>
        <input type="tel" name="phone_number" class="form-control"
               value="{{ old('phone_number', $staff->phone_number ?? '') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Role <span class="text-danger">*</span></label>
        <select name="role" class="form-select @error('role') is-invalid @enderror" required>
            <option value="">— choose —</option>
            @foreach($roles as $r)
                @php
                    $selected = old('role',
                        $isEdit ? optional($staff->roles->first())->name : null);
                @endphp
                <option value="{{ $r->name }}" @selected($selected === $r->name)>{{ $r->name }}</option>
            @endforeach
        </select>
        <small class="text-muted">Permissions are configured per role.</small>
        @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">
            Password {!! $isEdit ? '<small class="text-muted">(leave blank to keep)</small>' : '<span class="text-danger">*</span>' !!}
        </label>
        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
               autocomplete="new-password" {!! $isEdit ? '' : 'required' !!} minlength="12">
        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Confirm password</label>
        <input type="password" name="password_confirmation" class="form-control"
               autocomplete="new-password" {!! $isEdit ? '' : 'required' !!} minlength="12">
    </div>
    <div class="col-12">
        <div class="form-check form-switch">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
                @checked(old('is_active', $isEdit ? $staff->is_active : true))>
            <label class="form-check-label" for="is_active">Active (can log in)</label>
        </div>
    </div>
</div>
