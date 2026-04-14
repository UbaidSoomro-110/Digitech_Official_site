<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 20px auto; border: 1px solid #eee; border-radius: 10px; overflow: hidden; }
        .header { background: #181F44; color: #ffffff; padding: 30px; text-align: center; }
        .content { padding: 30px; background: #ffffff; }
        .footer { background: #f8f9fa; color: #777; padding: 20px; text-align: center; font-size: 12px; }
        .table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .table td { padding: 12px; border-bottom: 1px solid #eee; }
        .label { font-weight: bold; color: #181F44; width: 30%; }
        .badge { background: #66CCFF; color: #181F44; padding: 5px 12px; border-radius: 50px; font-size: 12px; font-weight: bold; text-transform: uppercase; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 style="margin:0; font-size: 24px;">New Job Application</h1>
            <p style="margin:5px 0 0; opacity: 0.8;">DigiTech Infrastructure Portal</p>
        </div>
        <div class="content">
            <p>Hello HR Team,</p>
            <p>A new candidate has submitted an application through the careers portal. Here are the details:</p>

            <table class="table">
                <tr>
                    <td class="label">Position</td>
                    <td><span class="badge">{{ $subject }}</span></td>
                </tr>
                <tr>
                    <td class="label">Full Name</td>
                    <td>{{ $name }}</td>
                </tr>
                <tr>
                    <td class="label">Email</td>
                    <td><a href="mailto:{{ $email }}">{{ $email }}</a></td>
                </tr>
                <tr>
                    <td class="label">Phone</td>
                    <td>{{ $phone }}</td>
                </tr>
            </table>

            <p style="margin-top: 30px;">The candidate's resume has been attached to this email.</p>
        </div>
        <div class="footer">
            <p>This is an automated notification from DigiTech Infra Careers Page.</p>
            <p>&copy; {{ date('Y') }} DigiTech Infrastructure. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
