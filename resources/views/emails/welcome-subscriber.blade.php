<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Welcome to our updates</title>
</head>
<body style="margin:0;padding:0;background:#f1f5f9;font-family:Arial,Helvetica,sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background:#f1f5f9;padding:30px 10px;">
        <tr>
            <td align="center">
                <table width="640" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:12px;overflow:hidden;">
                    <tr>
                        <td style="background:#062A3A;padding:30px 32px;text-align:center;">
                            <h2 style="margin:0;color:#ffffff;font-size:21px;">Welcome to {{ config('company.name') }}</h2>
                            <p style="margin:8px 0 0;color:#5EEAD4;font-size:13px;">You have subscribed to our updates</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:30px 32px;">
                            <p style="font-size:15px;color:#334155;line-height:1.7;">
                                Hello{{ $subscriber->name ? ' '.$subscriber->name : '' }},
                            </p>
                            <p style="font-size:15px;color:#334155;line-height:1.7;">
                                Thank you for subscribing. You will now receive clinical technology
                                updates, deployment notes and company news from
                                {{ config('company.name') }} by email.
                            </p>
                            <p style="font-size:15px;color:#334155;line-height:1.7;">
                                We write about medical devices, digital health and health systems
                                strengthening across Nigeria and Africa, and we will never share
                                your details with third parties.
                            </p>
                            <p style="font-size:15px;color:#334155;line-height:1.7;">
                                You can withdraw your consent at any time by clicking the
                                unsubscribe link below.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:0 32px 30px;text-align:center;">
                            <a href="{{ $subscriber->unsubscribeUrl() }}"
                               style="display:inline-block;background:#14B8A6;color:#ffffff;text-decoration:none;padding:13px 30px;border-radius:50px;font-size:14px;font-weight:bold;">
                                Unsubscribe
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:20px 32px;background:#f8fafc;border-top:1px solid #e2e8f0;font-size:12px;color:#64748b;text-align:center;">
                            {{ config('company.legal_name') }}<br>
                            {{ config('company.address.full') }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
