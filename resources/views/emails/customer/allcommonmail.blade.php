@component('mail::message')
<table width="100%" cellpadding="0" cellspacing="0" style="font-family: 'Arial', sans-serif; color: #333;">
    <tr>
        <td style="font-size: 16px; font-weight: bold; padding-bottom: 10px;">
            <p>Dear All Customers,</p>
            <!-- Dear {{ $data['Customer_Name'] }}, -->
        </td>
    </tr>
    <tr>
        <td style="font-size: 14px; line-height: 1.6; padding-bottom: 10px;">
            Don't deposit any money to filling station. Kindly do bank transfer only.
        </td>
    </tr>
    <tr>
        <td style="font-size: 14px; padding-top: 20px; line-height: 1.6;">
            Regards,<br>
            <strong style="color: #007BFF;">Dharmit Shah</strong>
            <br>
            <span style="font-weight: bold; color: #007BFF;">Karan Group</span>
        </td>
    </tr>
</table>

<style>
    @media only screen and (max-width: 600px) {
        table {
            width: 100% !important;
        }

        td {
            display: block !important;
            width: 100% !important;
            box-sizing: border-box;
        }
    }
</style>
@endcomponent