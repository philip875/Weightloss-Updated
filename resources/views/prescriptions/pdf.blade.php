<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Prescription {{ $prescription->prescription_number }}</title>
    <style>
        @page { margin: 18mm 16mm; }
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 11pt;
            color: #1f2937;
            line-height: 1.45;
        }
        h1, h2, h3 { margin: 0 0 6px 0; color: #0f172a; }
        h1 { font-size: 18pt; letter-spacing: 1px; }
        h2 { font-size: 13pt; border-bottom: 1px solid #cbd5e1; padding-bottom: 3px; margin-top: 14px; }
        .rx-header {
            border-bottom: 2px solid #0f172a;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }
        .rx-number {
            font-size: 11pt;
            color: #475569;
            letter-spacing: 1px;
        }
        .two-col {
            width: 100%;
        }
        .two-col .col {
            display: inline-block;
            width: 48%;
            vertical-align: top;
        }
        .label { color: #64748b; font-size: 9pt; text-transform: uppercase; letter-spacing: 0.5px; }
        .value { font-size: 11pt; margin-bottom: 6px; }
        .directions {
            background: #f8fafc;
            border-left: 3px solid #2563eb;
            padding: 10px 12px;
            white-space: pre-wrap;
            margin: 6px 0 12px 0;
        }
        table.items {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }
        table.items th, table.items td {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            text-align: left;
            vertical-align: top;
            font-size: 10pt;
        }
        table.items th {
            background: #f1f5f9;
            font-weight: 600;
        }
        .signature {
            margin-top: 28px;
            padding-top: 10px;
            border-top: 1px solid #cbd5e1;
        }
        .sig-line {
            border-bottom: 1px solid #334155;
            width: 260px;
            height: 24px;
            display: inline-block;
        }
        .footer-note {
            margin-top: 20px;
            padding-top: 6px;
            border-top: 1px dashed #cbd5e1;
            font-size: 8.5pt;
            color: #64748b;
        }
        .symbol-rx {
            font-size: 26pt;
            color: #2563eb;
            font-weight: bold;
            font-style: italic;
            margin-right: 6px;
            vertical-align: middle;
        }
    </style>
</head>
<body>

<div class="rx-header">
    <table style="width:100%; border: none;">
        <tr>
            <td style="border: none; padding: 0;">
                <span class="symbol-rx">℞</span>
                <span style="font-size: 16pt; font-weight: bold;">My Weightloss Centre</span><br>
                <span style="font-size: 9pt; color: #64748b;">Private prescription — for single use at the named dispensary</span>
            </td>
            <td style="border: none; padding: 0; text-align: right; vertical-align: top;">
                <div class="rx-number"><strong>{{ $prescription->prescription_number }}</strong></div>
                <div style="font-size: 9pt; color: #64748b;">
                    Issued {{ $prescription->issued_at->format('d M Y H:i') }}<br>
                    Valid until {{ \Illuminate\Support\Carbon::parse($prescription->valid_until)->format('d M Y') }}
                </div>
            </td>
        </tr>
    </table>
</div>

<h2>Patient</h2>
<div class="two-col">
    <div class="col">
        <div class="label">Name</div>
        <div class="value">{{ $prescription->patient_name_snapshot }}</div>

        <div class="label">Date of birth</div>
        <div class="value">
            {{ $prescription->patient_dob_snapshot
                ? $prescription->patient_dob_snapshot->format('d M Y')
                : 'Not recorded' }}
        </div>
    </div>
    <div class="col">
        <div class="label">Address</div>
        <div class="value">{{ $prescription->patient_address_snapshot ?: 'Not recorded' }}</div>
    </div>
</div>

<h2>Medication</h2>
<table class="items">
    <thead>
        <tr>
            <th>Medication</th>
            <th>Strength</th>
            <th>Qty</th>
            <th>Dose</th>
            <th>Frequency</th>
            <th>Route</th>
            <th>Duration</th>
        </tr>
    </thead>
    <tbody>
        @foreach($items as $item)
            <tr>
                <td>
                    <strong>{{ $item->medication_name }}</strong>
                    @if($item->notes)
                        <div style="font-size: 9pt; color: #475569; margin-top: 3px;">{{ $item->notes }}</div>
                    @endif
                </td>
                <td>{{ $item->strength ?: '—' }}</td>
                <td>{{ $item->quantity }}</td>
                <td>{{ $item->dose ?: '—' }}</td>
                <td>{{ $item->frequency ?: '—' }}</td>
                <td>{{ $item->route ?: '—' }}</td>
                <td>{{ $item->duration ?: '—' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<h2>Directions to patient</h2>
<div class="directions">{{ $prescription->directions }}</div>

@php
    // Resolve the snapshotted signature image. dompdf can't fetch http(s)
    // URLs by default, so feed it an absolute path on disk.
    $sigPath = $prescription->doctor_signature_path_snapshot;
    $sigAbsolute = null;
    if ($sigPath) {
        $candidate = storage_path('app/public/' . ltrim($sigPath, '/'));
        if (is_file($candidate)) {
            $sigAbsolute = $candidate;
        } else {
            $candidate = public_path(ltrim($sigPath, '/'));
            if (is_file($candidate)) {
                $sigAbsolute = $candidate;
            }
        }
    }
    $titlePrefix = $prescription->doctor_title_snapshot ?: 'Dr';
@endphp

<div class="signature">
    <table style="width:100%; border: none;">
        <tr>
            <td style="border: none; padding: 0; width: 60%;">
                <div class="label">Prescriber</div>
                <div class="value">
                    <strong>{{ $titlePrefix }} {{ $prescription->doctor_name_snapshot }}</strong>
                    @if($prescription->doctor_license_snapshot)
                        <br>
                        <span style="font-size: 9pt; color: #475569;">
                            Registration / licence no. {{ $prescription->doctor_license_snapshot }}
                        </span>
                    @endif
                </div>
            </td>
            <td style="border: none; padding: 0; text-align: right;">
                <div class="label">Signature</div>
                @if($sigAbsolute)
                    <img src="{{ $sigAbsolute }}" alt="Signature"
                         style="max-height: 60px; max-width: 240px; object-fit: contain;">
                @else
                    <div class="sig-line"></div>
                @endif
                <div style="font-size: 9pt; color: #64748b; margin-top: 3px;">
                    Digitally issued {{ $prescription->issued_at->format('d M Y H:i T') }}
                </div>
            </td>
        </tr>
    </table>
</div>

<div class="footer-note">
    Prescription {{ $prescription->prescription_number }} is issued electronically by My Weightloss Centre.
    Dispense only the quantities listed above. Do not alter any field. If the patient's condition changes
    materially, the prescriber must issue a new prescription rather than amend this one.
</div>

</body>
</html>
