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
                    <li class="breadcrumb-item active" aria-current="page">.htaccess</li>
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

    @if(session('warning'))
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <i class="bx bx-error-circle me-1"></i> {{ session('warning') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card radius-10">
        <div class="card-header">
            <div class="d-flex align-items-center">
                <div>
                    <h6 class="mb-0">.htaccess File Management</h6>
                </div>
                <div class="ms-auto">
                    <div class="btn-group" role="group">
                        @can('Edit Htaccess', auth('seo')->user())
                            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="validateHtaccess()">
                                <i class="bx bx-check-circle"></i> Validate
                            </button>
                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="createBackup()">
                                <i class="bx bx-download"></i> Backup
                            </button>

                        @endcan
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="alert alert-info">
                <i class="bx bx-info-circle me-1"></i>
                <strong>Important:</strong> The .htaccess file controls server behavior. Be careful when editing as incorrect syntax can break your website.
            </div>

            <form method="POST" action="{{ route('seo.htaccess.update') }}" id="htaccessForm">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="content" class="form-label">.htaccess Content</label>
                    <textarea name="content" id="htaccessContent" rows="20" class="form-control font-monospace" required>{{ old('content', $content) }}</textarea>
                    <div class="form-text">
                        Common directives: RewriteEngine, RewriteRule, RewriteCond, Redirect, ErrorDocument, etc.
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    @can('Edit Htaccess', auth('seo')->user())
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save"></i> Update .htaccess
                        </button>
                    @endcan
                </div>
            </form>

            <hr>

            <div class="mt-3">
                <h6>Validation Results:</h6>
                <div id="validationResults" class="mt-2">
                    <span class="text-muted">Click "Validate" to check your .htaccess syntax</span>
                </div>
            </div>

            <!-- Common .htaccess Examples -->
            <div class="mt-4">
                <h6>Common .htaccess Examples:</h6>
                <div class="accordion" id="htaccessExamples">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="redirectsExample">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseRedirects">
                                301 Redirects
                            </button>
                        </h2>
                        <div id="collapseRedirects" class="accordion-collapse collapse" data-bs-parent="#htaccessExamples">
                            <div class="accordion-body">
                                <pre class="bg-light p-3 rounded"><code># Redirect single page
Redirect 301 /old-page.html /new-page.html

# Redirect entire domain
RewriteEngine On
RewriteCond %{HTTP_HOST} ^olddomain\.com$ [OR]
RewriteCond %{HTTP_HOST} ^www\.olddomain\.com$
RewriteRule ^(.*)$ https://newdomain.com/$1 [R=301,L]</code></pre>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="sslExample">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSSL">
                                Force HTTPS
                            </button>
                        </h2>
                        <div id="collapseSSL" class="accordion-collapse collapse" data-bs-parent="#htaccessExamples">
                            <div class="accordion-body">
                                <pre class="bg-light p-3 rounded"><code># Force HTTPS
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]</code></pre>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="cacheExample">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCache">
                                Browser Caching
                            </button>
                        </h2>
                        <div id="collapseCache" class="accordion-collapse collapse" data-bs-parent="#htaccessExamples">
                            <div class="accordion-body">
                                <pre class="bg-light p-3 rounded"><code># Enable browser caching
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType image/jpg "access plus 1 month"
    ExpiresByType image/jpeg "access plus 1 month"
    ExpiresByType image/gif "access plus 1 month"
    ExpiresByType image/png "access plus 1 month"
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType application/pdf "access plus 1 month"
    ExpiresByType text/javascript "access plus 1 month"
    ExpiresByType application/javascript "access plus 1 month"
</IfModule></code></pre>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function validateHtaccess() {
    const content = document.getElementById('htaccessContent').value;
    const resultsDiv = document.getElementById('validationResults');

    fetch('{{ route("seo.htaccess.validate") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ content: content })
    })
    .then(response => response.json())
    .then(data => {
        if (data.valid) {
            resultsDiv.innerHTML = '<div class="alert alert-success"><i class="bx bx-check-circle me-1"></i> .htaccess syntax is valid!</div>';
        } else {
            let errorHtml = '<div class="alert alert-danger"><i class="bx bx-error-circle me-1"></i> Validation errors found:<ul class="mt-2 mb-0">';
            data.errors.forEach(error => {
                errorHtml += `<li>${error}</li>`;
            });
            errorHtml += '</ul></div>';
            resultsDiv.innerHTML = errorHtml;
        }
    })
    .catch(error => {
        resultsDiv.innerHTML = '<div class="alert alert-danger"><i class="bx bx-error-circle me-1"></i> Error validating .htaccess file.</div>';
    });
}

function createBackup() {
    if (confirm('Create a backup of the current .htaccess file?')) {
        fetch('{{ route("seo.htaccess.backup") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Backup created successfully!');
            } else {
                alert('Error creating backup: ' + data.message);
            }
        })
        .catch(error => {
            alert('Error creating backup.');
        });
    }
}


</script>
@endsection
