@component('mail::message')
# User Account Details

Dear {{ $user['Name'] ?? 'User' }},

We received a request to retrieve your account password. Below are your account details:

@component('mail::panel')
<table style="width: 100%; border-collapse: collapse; font-family: Arial, sans-serif; background-color: #f9f9f9;">
    <tr>
        <td style="padding: 10px; font-weight: bold; border-bottom: 1px solid #ddd;">Name</td>
        <td style="padding: 10px; border-bottom: 1px solid #ddd;">{{ $user['Name'] }}</td>
    </tr>
    <tr>
        <td style="padding: 10px; font-weight: bold; border-bottom: 1px solid #ddd;">Username</td>
        <td style="padding: 10px; border-bottom: 1px solid #ddd;">{{ $user['Login_Id'] }}</td>
    </tr>
    <tr>
        <td style="padding: 10px; font-weight: bold; border-bottom: 1px solid #ddd;">Password</td>
        <td style="padding: 10px; font-weight: bold; border-bottom: 1px solid #ddd;">{{ $user['Access'] }}</td>
    </tr>
    <tr>
        <td style="padding: 10px; font-weight: bold; border-bottom: 1px solid #ddd;">Email</td>
        <td style="padding: 10px; border-bottom: 1px solid #ddd;">{{ $user['Email'] }}</td>
    </tr>
    <tr>
        <td style="padding: 10px; font-weight: bold; border-bottom: 1px solid #ddd;">Website URL</td>
        <td style="padding: 10px; border-bottom: 1px solid #ddd;">
            <a href="{{ config('app.url') }}" style="text-decoration: none; color: #3490dc;">{{ config('app.url') }}</a>
        </td>
    </tr>
</table>
@endcomponent

If you did not request this, please ignore this email or contact our support team immediately.

Thanks,
**Karan Group**
@endcomponent