<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Thank You — DnrCodex</title>
</head>
<body style="margin:0;padding:0;background-color:#040914;font-family:Arial,Helvetica,sans-serif;color:#ffffff;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#040914;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="max-width:600px;width:100%;background-color:#0A162C;border:1px solid #152847;border-radius:14px;overflow:hidden;">
                    <tr>
                        <td style="padding:24px 28px;background:linear-gradient(135deg,#009CFC 0%,#0060D8 100%);">
                            <p style="margin:0;font-size:12px;letter-spacing:1.5px;text-transform:uppercase;color:#E0F2FE;font-weight:bold;">DNRCODEX</p>
                            <h1 style="margin:6px 0 0;font-size:22px;color:#ffffff;">We Received Your Message!</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px;">
                            <p style="margin:0 0 14px;font-size:15px;color:#FFFFFF;">Hi {{ $data['name'] ?? 'there' }},</p>
                            <p style="margin:0 0 16px;font-size:14px;line-height:1.7;color:#CBD5E1;">
                                Thank you for reaching out to <strong>DnrCodex</strong>. Our team has received your submission regarding
                                <strong style="color:#38C6FF;">{{ $data['service_needed'] ?? ($data['subject'] ?? 'your request') }}</strong>
                                and will get back to you within 24 business hours.
                            </p>
                            <p style="margin:0 0 20px;font-size:14px;line-height:1.7;color:#CBD5E1;">
                                Need an urgent reply? You can reach us directly on WhatsApp or call us at <strong>+91 97370 80195</strong>.
                            </p>
                            <a href="https://wa.me/919737080195" style="display:inline-block;padding:12px 24px;background:linear-gradient(135deg,#009CFC 0%,#0060D8 100%);color:#FFFFFF;text-decoration:none;border-radius:999px;font-size:14px;font-weight:bold;">
                                Chat on WhatsApp
                            </a>
                            <p style="margin:26px 0 0;font-size:12px;color:#64748B;">
                                DnrCodex — Nikol Naroda Road, Ahmedabad, Gujarat, India | info@dnrcodex.in
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
