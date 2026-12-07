<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>New Enquiry</title>
</head>
<body style="margin:0;padding:0;background:#f1f5f9;font-family:Arial,Helvetica,sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background:#f1f5f9;padding:30px 10px;">
        <tr>
            <td align="center">
                <table width="640" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:12px;overflow:hidden;">
                    <tr>
                        <td style="background:#062A3A;padding:26px 32px;">
                            <h2 style="margin:0;color:#ffffff;font-size:20px;">New Website Enquiry</h2>
                            <p style="margin:6px 0 0;color:#5EEAD4;font-size:13px;">{{ config('company.name') }} &middot; {{ config('company.tagline') }}</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px 32px;">
                            <table width="100%" cellpadding="0" cellspacing="0" style="font-size:14px;color:#334155;">
                                @foreach ([
                                    'Full Name' => $submission->full_name,
                                    'Organisation' => $submission->organisation,
                                    'Job Title' => $submission->job_title,
                                    'Email Address' => $submission->email,
                                    'Phone Number' => $submission->phone_number,
                                    'Country' => $submission->country,
                                    'Organisation Type' => $submission->organisation_type,
                                    'Enquiry Topic' => $submission->enquiry_topic,
                                    'Facility Size / Capacity' => $submission->facility_size,
                                    'Estimated Units' => $submission->estimated_units,
                                    'Procurement Timeline' => $submission->procurement_timeline,
                                    'Estimated Budget' => $submission->estimated_budget,
                                    'Preferred Contact Method' => $submission->preferred_contact,
                                ] as $label => $value)
                                    @if($value)
                                        <tr>
                                            <td style="padding:8px 0;width:190px;font-weight:bold;color:#062A3A;vertical-align:top;">{{ $label }}</td>
                                            <td style="padding:8px 0;">{{ $value }}</td>
                                        </tr>
                                    @endif
                                @endforeach
                                <tr>
                                    <td style="padding:8px 0;width:190px;font-weight:bold;color:#062A3A;vertical-align:top;">Enquiry Details</td>
                                    <td style="padding:8px 0;">{{ $submission->project_details }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 0;font-weight:bold;color:#062A3A;vertical-align:top;">Marketing Subscription</td>
                                    <td style="padding:8px 0;">{{ $submission->marketing_consent ? 'Yes - opted in to marketing communications' : 'No' }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:20px 32px;background:#f8fafc;border-top:1px solid #e2e8f0;font-size:12px;color:#64748b;">
                            Sent {{ now()->format('F j, Y g:i A') }} from the website enquiry form.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
