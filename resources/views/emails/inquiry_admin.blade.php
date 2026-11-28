<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Submission — DnrCodex</title>
</head>
<body style="margin:0;padding:0;background-color:#040914;font-family:Arial,Helvetica,sans-serif;color:#ffffff;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#040914;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="max-width:600px;width:100%;background-color:#0A162C;border:1px solid #152847;border-radius:14px;overflow:hidden;">
                    <tr>
                        <td style="padding:24px 28px;background:linear-gradient(135deg,#009CFC 0%,#0060D8 100%);">
                            <p style="margin:0;font-size:12px;letter-spacing:1.5px;text-transform:uppercase;color:#E0F2FE;font-weight:bold;">
                                DNRCODEX WEBSITE NOTIFICATION
                            </p>
                            <h1 style="margin:6px 0 0;font-size:22px;color:#ffffff;">
                                {{ $data['subject'] ?? 'New Website Inquiry' }}
                            </h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse;">
                                <tr>
                                    <td style="padding:10px 0;border-bottom:1px solid #152847;color:#94A3B8;font-size:13px;width:140px;">Full Name</td>
                                    <td style="padding:10px 0;border-bottom:1px solid #152847;color:#FFFFFF;font-size:14px;font-weight:bold;">{{ $data['name'] ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 0;border-bottom:1px solid #152847;color:#94A3B8;font-size:13px;">Email Address</td>
                                    <td style="padding:10px 0;border-bottom:1px solid #152847;color:#00A8FF;font-size:14px;">
                                        <a href="mailto:{{ $data['email'] ?? '' }}" style="color:#00A8FF;text-decoration:none;">{{ $data['email'] ?? '-' }}</a>
                                    </td>
                                </tr>
                                @if(!empty($data['phone']))
                                <tr>
                                    <td style="padding:10px 0;border-bottom:1px solid #152847;color:#94A3B8;font-size:13px;">Phone / Profile</td>
                                    <td style="padding:10px 0;border-bottom:1px solid #152847;color:#FFFFFF;font-size:14px;">{{ $data['phone'] }}</td>
                                </tr>
                                @endif
                                @if(!empty($data['company']))
                                <tr>
                                    <td style="padding:10px 0;border-bottom:1px solid #152847;color:#94A3B8;font-size:13px;">Company</td>
                                    <td style="padding:10px 0;border-bottom:1px solid #152847;color:#FFFFFF;font-size:14px;">{{ $data['company'] }}</td>
                                </tr>
                                @endif
                                @if(!empty($data['service_needed']))
                                <tr>
                                    <td style="padding:10px 0;border-bottom:1px solid #152847;color:#94A3B8;font-size:13px;">Service / Role</td>
                                    <td style="padding:10px 0;border-bottom:1px solid #152847;color:#38C6FF;font-size:14px;font-weight:bold;">{{ $data['service_needed'] }}</td>
                                </tr>
                                @endif
                                @if(!empty($data['resume_url']))
                                <tr>
                                    <td style="padding:10px 0;border-bottom:1px solid #152847;color:#94A3B8;font-size:13px;">Resume</td>
                                    <td style="padding:10px 0;border-bottom:1px solid #152847;font-size:14px;">
                                        <a href="{{ $data['resume_url'] }}" style="color:#00A8FF;text-decoration:underline;">Download Uploaded Resume (also attached)</a>
                                    </td>
                                </tr>
                                @endif
                            </table>

                            <div style="margin-top:22px;padding:16px;background-color:#040914;border:1px solid #152847;border-radius:10px;">
                                <p style="margin:0 0 8px;font-size:12px;text-transform:uppercase;letter-spacing:1px;color:#00A8FF;font-weight:bold;">Message / Cover Note</p>
                                <p style="margin:0;font-size:14px;line-height:1.65;color:#E2E8F0;white-space:pre-line;">{{ $data['raw_message'] ?? '' }}</p>
                            </div>

                            <p style="margin:24px 0 0;font-size:12px;color:#64748B;">
                                Sent automatically from DnrCodex Website ({{ $data['submitted_at'] ?? now()->format('d M Y, h:i A') }} IST). Hit Reply to respond directly to {{ $data['name'] ?? 'the sender' }}.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
