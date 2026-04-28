@extends('layouts.seo')
@section('seo-content')
<div class="page-content">
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">SEO</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{ route('seo.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('seo.404.index') }}">404 Logs</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card radius-10">
        <div class="card-body">
            <h5 class="card-title">Edit 404 Log Entry</h5>
            <hr>
            <form action="{{ route('seo.404.update', $suggestion->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="url" class="form-label">Broken URL</label>
                    <input type="text" class="form-control" id="url" name="url" value="{{ old('url', $suggestion->url) }}">
                </div>

                <div class="mb-3">
                    <label for="referer" class="form-label">Referer</label>
                    <input type="text" class="form-control" id="referer" name="referer" value="{{ old('referer', $suggestion->referer) }}">
                </div>

                <div class="mb-3">
                    <label for="ip_address" class="form-label">IP Address</label>
                    <input type="text" class="form-control" id="ip_address" name="ip_address" value="{{ old('ip_address', $suggestion->ip_address) }}">
                </div>

                <div class="mb-3">
                    <label for="user_agent" class="form-label">User Agent</label>
                    <textarea class="form-control" id="user_agent" name="user_agent" rows="2">{{ old('user_agent', $suggestion->user_agent) }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="pending" {{ $suggestion->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="resolved" {{ $suggestion->status == 'resolved' ? 'selected' : '' }}>Resolved</option>
                        <option value="ignored" {{ $suggestion->status == 'ignored' ? 'selected' : '' }}>Ignored</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary"><i class="bx bx-save me-1"></i> Update</button>
                <a href="{{ route('seo.404.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
