@props(['value' => null, 'required' => true, 'name' => 'gp_location_id'])

<div class="gp-selection-component">
    <div class="mb-3">
        <label for="{{ $name }}" class="form-label">
            Select Your GP Practice 
            @if($required)
                <span class="text-danger">*</span>
            @endif
        </label>
        <select id="{{ $name }}" 
                name="{{ $name }}" 
                class="form-select gp-select2" 
                {{ $required ? 'required' : '' }}
                style="width: 100%;">
            <option value="">Search by practice name, postcode, or city...</option>
            @if($value)
                <option value="{{ $value }}" selected>Loading...</option>
            @endif
        </select>
        <small class="form-text text-muted">
            <i class="bx bx-info-circle"></i> 
            Start typing to search for your GP practice by name, postcode, or location
        </small>
    </div>

    <!-- Selected GP Details Display -->
    <div id="selected-gp-details" class="d-none">
        <div class="alert alert-info border-start border-4 border-info">
            <h6 class="alert-heading mb-2">
                <i class="bx bx-buildings"></i> Selected GP Practice
            </h6>
            <div id="gp-details-content"></div>
        </div>
    </div>
</div>

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<style>
    .select2-container--bootstrap-5 .select2-selection {
        min-height: 45px;
        padding: 8px 12px;
        font-size: 1rem;
    }
    
    .select2-container--bootstrap-5 .select2-results__option {
        padding: 12px;
    }
    
    .gp-result-item {
        border-bottom: 1px solid #eee;
    }
    
    .gp-result-item:last-child {
        border-bottom: none;
    }
    
    .gp-practice-name {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 4px;
    }
    
    .gp-address {
        font-size: 0.875rem;
        color: #6c757d;
    }
    
    .gp-postcode {
        font-size: 0.875rem;
        color: #53C0CA;
        font-weight: 500;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    const gpSelect = $('.gp-select2');
    
    // Initialize Select2 with AJAX
    gpSelect.select2({
        theme: 'bootstrap-5',
        placeholder: 'Search by practice name, postcode, or city...',
        allowClear: true,
        minimumInputLength: 2,
        ajax: {
            url: '/api/gp-locations/search',
            dataType: 'json',
            delay: 250,
            data: function(params) {
                return {
                    q: params.term,
                    limit: 20
                };
            },
            processResults: function(data) {
                return {
                    results: data.results.map(function(gp) {
                        return {
                            id: gp.id,
                            text: gp.practice_name + ' - ' + gp.postcode,
                            practice_name: gp.practice_name,
                            practice_code: gp.practice_code,
                            full_address: gp.full_address,
                            postcode: gp.postcode,
                            city: gp.city,
                            phone: gp.phone,
                            has_email: gp.has_email
                        };
                    })
                };
            },
            cache: true
        },
        templateResult: formatGpResult,
        templateSelection: formatGpSelection,
        escapeMarkup: function(markup) {
            return markup;
        }
    });

    // Format the GP result dropdown
    function formatGpResult(gp) {
        if (gp.loading) {
            return gp.text;
        }

        var $container = $(
            '<div class="gp-result-item">' +
                '<div class="gp-practice-name">' + gp.practice_name + '</div>' +
                '<div class="gp-address">' + gp.full_address + '</div>' +
                '<div class="gp-postcode">Postcode: ' + gp.postcode + '</div>' +
            '</div>'
        );

        return $container;
    }

    // Format the GP selection display
    function formatGpSelection(gp) {
        if (!gp.id) {
            return gp.text;
        }
        return gp.practice_name + ' - ' + gp.postcode;
    }

    // Show selected GP details
    gpSelect.on('select2:select', function(e) {
        var data = e.params.data;
        
        var detailsHtml = `
            <div class="row g-2">
                <div class="col-md-12">
                    <strong class="d-block">Practice Name:</strong>
                    <span>${data.practice_name}</span>
                </div>
                <div class="col-md-6">
                    <strong class="d-block">Practice Code:</strong>
                    <code>${data.practice_code}</code>
                </div>
                <div class="col-md-6">
                    <strong class="d-block">Postcode:</strong>
                    <span>${data.postcode}</span>
                </div>
                <div class="col-md-12">
                    <strong class="d-block">Address:</strong>
                    <span>${data.full_address}</span>
                </div>
                ${data.phone ? `
                <div class="col-md-6">
                    <strong class="d-block">Phone:</strong>
                    <span>${data.phone}</span>
                </div>
                ` : ''}
            </div>
        `;
        
        $('#gp-details-content').html(detailsHtml);
        $('#selected-gp-details').removeClass('d-none');
    });

    // Hide details when cleared
    gpSelect.on('select2:clear', function() {
        $('#selected-gp-details').addClass('d-none');
    });

    // Load initial value if provided
    @if($value)
        $.ajax({
            url: '/api/gp-locations/' + {{ $value }},
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    var gp = response.data;
                    var newOption = new Option(
                        gp.practice_name + ' - ' + gp.postcode,
                        gp.id,
                        true,
                        true
                    );
                    gpSelect.append(newOption).trigger('change');
                    
                    // Show details
                    gpSelect.trigger({
                        type: 'select2:select',
                        params: {
                            data: gp
                        }
                    });
                }
            }
        });
    @endif
});
</script>
@endpush

