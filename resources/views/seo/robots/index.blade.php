@extends('layouts.seo')

@section('seo-content')
<link rel="stylesheet" href="{{ asset('assets/css/backend/category.css') }}" />

<div class="page-content">
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">SEO</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{ route('seo.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item active" aria-current="page">Robots.txt</li>
                </ol>
            </nav>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bx bx-error-circle me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card radius-10">
        <div class="card-body">
            <form method="POST" action="{{ route('seo.robots.update') }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="content" class="form-label">robots.txt Content</label>
                    <textarea name="content" rows="15" class="form-control" required>{{ old('content', $robot->content) }}</textarea>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <button type="submit" class="btn btn-primary">Update robots.txt</button>


                </div>
            </form>

            <hr>

            <div>


                @if($robot->validation_errors)
                    <ul class="mt-2 text-danger">
                        @foreach(json_decode($robot->validation_errors) as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
