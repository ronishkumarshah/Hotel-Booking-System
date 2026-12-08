<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Contact Form Submission</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: 20px auto; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .header { background: linear-gradient(135deg, #333333, #c39c78); color: white; padding: 30px 20px; text-align: center; }
        .header h1 { margin: 0; font-size: 24px; font-weight: 600; }
        .header p { margin: 5px 0 0 0; opacity: 0.9; font-size: 14px; }
        .content { padding: 30px; }
        .field { margin-bottom: 20px; padding: 15px; background: #f8f9fa; border-left: 4px solid #c39c78; border-radius: 5px; }
        .label { font-weight: 600; color: #333; font-size: 14px; margin-bottom: 5px; text-transform: uppercase; letter-spacing: 0.5px; }
        .value { color: #555; font-size: 16px; line-height: 1.5; }
        .message-field { background: #fff; border: 1px solid #e9ecef; padding: 20px; border-radius: 8px; }
        .footer { background: #f8f9fa; padding: 20px; text-align: center; border-top: 1px solid #e9ecef; }
        .footer p { margin: 0; color: #666; font-size: 12px; }
        .website-info { background: #333; color: white; padding: 15px; text-align: center; }
        .website-info h3 { margin: 0 0 10px 0; font-size: 18px; }
        .website-info p { margin: 2px 0; font-size: 12px; opacity: 0.9; }
        .icon { display: inline-block; width: 20px; height: 20px; margin-right: 8px; vertical-align: middle; }
    </style>
</head>
<body>
    <div class="container">
        <div class="website-info">
            <h3>{{ \App\Models\Setting::get('site_name', "Sahi Land Hotel Pvt. Ltd.") }}</h3>
            <p>📍 {{ \App\Models\Setting::get('site_address', 'Nagarjun municipality, Kathmandu, Nepal') }}</p>
            <p>📞 {{ \App\Models\Setting::get('site_phone', '+977 984-0266633') }}</p>
        </div>
        <div class="header">
            <h1>📧 New Contact Inquiry</h1>
            <p>Someone has reached out through your website</p>
        </div>
        <div class="content">
            <div class="field">
                <div class="label">👤 Full Name</div>
                <div class="value">{{ $contact_name }}</div>
            </div>
            <div class="field">
                <div class="label">✉️ Email Address</div>
                <div class="value">{{ $contact_email }}</div>
            </div>
            <div class="field">
                <div class="label">🌍 Nationality</div>
                <div class="value">{{ $contact_nationality }}</div>
            </div>
            <div class="field">
                <div class="label">📋 Subject</div>
                <div class="value">{{ $contact_subject }}</div>
            </div>
            <div class="field message-field">
                <div class="label">💬 Message</div>
                <div class="value">{!! nl2br(e($contact_message)) !!}</div>
            </div>
        </div>
        <div class="footer">
            <p>This message was sent from your website contact form</p>
            <p>{{ now()->format('F j, Y \a\t g:i A') }}</p>
        </div>
    </div>
</body>
</html>