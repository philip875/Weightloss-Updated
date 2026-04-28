<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>New prescription issued</title></head>
<body style="font-family: Arial, sans-serif; color: #1f2937; max-width: 640px; margin: 0 auto; padding: 24px; line-height: 1.5;">

    <h2 style="margin-top: 0; color: #0f172a;">New prescription issued</h2>

    <p>
        A new prescription has been signed off by the prescriber.
        The signed PDF is attached to this email.
    </p>

    <table style="border-collapse: collapse; width: 100%; margin: 16px 0;">
        <tr>
            <td style="padding: 6px 10px; background: #f8fafc; width: 40%;"><strong>Prescription</strong></td>
            <td style="padding: 6px 10px;">{{ $prescription->prescription_number }}</td>
        </tr>
        <tr>
            <td style="padding: 6px 10px; background: #f8fafc;"><strong>Patient</strong></td>
            <td style="padding: 6px 10px;">{{ $prescription->patient_name_snapshot }}</td>
        </tr>
        <tr>
            <td style="padding: 6px 10px; background: #f8fafc;"><strong>Order number</strong></td>
            <td style="padding: 6px 10px;">{{ optional($prescription->order)->order_number ?: '—' }}</td>
        </tr>
        <tr>
            <td style="padding: 6px 10px; background: #f8fafc;"><strong>Prescriber</strong></td>
            <td style="padding: 6px 10px;">
                {{ $prescription->doctor_title_snapshot ?: 'Dr' }} {{ $prescription->doctor_name_snapshot }}
                @if($prescription->doctor_license_snapshot)
                    <br><small style="color: #64748b;">Licence: {{ $prescription->doctor_license_snapshot }}</small>
                @endif
            </td>
        </tr>
        <tr>
            <td style="padding: 6px 10px; background: #f8fafc;"><strong>Issued</strong></td>
            <td style="padding: 6px 10px;">{{ $prescription->issued_at->format('d M Y H:i') }}</td>
        </tr>
        <tr>
            <td style="padding: 6px 10px; background: #f8fafc;"><strong>Valid until</strong></td>
            <td style="padding: 6px 10px;">{{ \Illuminate\Support\Carbon::parse($prescription->valid_until)->format('d M Y') }}</td>
        </tr>
    </table>

    <h3 style="color: #0f172a;">Medication</h3>
    <table style="border-collapse: collapse; width: 100%; border: 1px solid #cbd5e1; font-size: 14px;">
        <thead>
            <tr style="background: #f1f5f9;">
                <th style="text-align: left; padding: 6px 8px; border: 1px solid #cbd5e1;">Medication</th>
                <th style="text-align: left; padding: 6px 8px; border: 1px solid #cbd5e1;">Qty</th>
                <th style="text-align: left; padding: 6px 8px; border: 1px solid #cbd5e1;">Dose</th>
                <th style="text-align: left; padding: 6px 8px; border: 1px solid #cbd5e1;">Frequency</th>
            </tr>
        </thead>
        <tbody>
            @foreach($prescription->items as $i)
                <tr>
                    <td style="padding: 6px 8px; border: 1px solid #cbd5e1;">
                        <strong>{{ $i->medication_name }}</strong>
                        @if($i->strength)<br><small style="color: #475569;">{{ $i->strength }}</small>@endif
                    </td>
                    <td style="padding: 6px 8px; border: 1px solid #cbd5e1;">{{ $i->quantity }}</td>
                    <td style="padding: 6px 8px; border: 1px solid #cbd5e1;">{{ $i->dose ?: '—' }}</td>
                    <td style="padding: 6px 8px; border: 1px solid #cbd5e1;">{{ $i->frequency ?: '—' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h3 style="color: #0f172a;">Directions to patient</h3>
    <div style="background: #f8fafc; border-left: 3px solid #2563eb; padding: 10px 12px; white-space: pre-wrap;">{{ $prescription->directions }}</div>

    <p style="color: #64748b; font-size: 12px; margin-top: 24px; border-top: 1px dashed #cbd5e1; padding-top: 8px;">
        This email was sent automatically to all configured prescription recipients.
        To stop or change where new prescriptions are sent, log in as super-admin
        and open <em>Prescription email recipients</em>.
    </p>

</body>
</html>
