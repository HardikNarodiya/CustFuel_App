@include('layouts.head')
@component('mail::message')
<h4>Your Fuel Order Confirmation - Karan Group</h4>
<p style="font-family: 'Arial', sans-serif; font-size: 14px; color: #333; line-height: 1.5;">
    Dear Mr./Ms. {{ $data[0]['Cust_Name']}},<br>
    Thank you for choosing <strong>Karan Group</strong> to fulfill your fuel requirements. Below are the details
    of your recent order placed through our portal:</p>

<!-- Outer table wrapper -->
<div style="overflow-x: auto; display: block; -webkit-overflow-scrolling: touch; width: 100%; border: 1px solid #ddd; border-radius: 5px; background-color: #f9f9f9; padding: 10px;">
    <table class="table table-bordered  table-striped table-sm"
        style="border-collapse: collapse; width: 100%; font-family: 'Arial', sans-serif; font-size: 14px; color: #333; background-color: #fff; " cellspacing="0" cellpadding="0">
        <thead>
            <tr style="background-color: #007BFF; color: white; font-weight: bold;">
                <th class="text-nowrap" style="border: 1px solid #ddd; padding: 12px; text-align: center;">Order No</th>
                <th class="text-nowrap" style="border: 1px solid #ddd; padding: 12px; text-align: center;">Vehicle No</th>
                <th class="text-nowrap" style="border: 1px solid #ddd; padding: 12px; text-align: center;">Product</th>
                <th class="text-nowrap" style="border: 1px solid #ddd; padding: 12px; text-align: center;">Quantity (Ltrs.)</th>
                <th class="text-nowrap" style="border: 1px solid #ddd; padding: 12px; text-align: center;">Order Date</th>
                <th class="text-nowrap" style="border: 1px solid #ddd; padding: 12px; text-align: center;">Status</th>
                <th class="text-nowrap" style="border: 1px solid #ddd; padding: 12px; text-align: center;">Driver Name</th>
                <th class="text-nowrap" style="border: 1px solid #ddd; padding: 12px; text-align: center;">OTP</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $item)
            <tr style="background-color: #ffffff; border-bottom: 1px solid #ddd;">
                <td class="text-nowrap" style="padding: 10px; text-align: center; border: 1px solid #ddd;">{{ $item['Order_No'] }}</td>
                <td class="text-nowrap" style="padding: 10px; text-align: center; border: 1px solid #ddd;">{{ $item['Vehicle_No'] }}</td>
                <td class="text-nowrap" style="padding: 10px; text-align: center; border: 1px solid #ddd;">{{ $item['Product'] }}</td>
                <td class="text-nowrap" style="padding: 10px; text-align: center; border: 1px solid #ddd;">{{ $item['Qty'] }}</td>
                <td class="text-nowrap" style="padding: 10px; text-align: center; border: 1px solid #ddd;">{{ $item['Create_Date'] }}</td>
                <td class="text-nowrap" style="padding: 10px; text-align: center; border: 1px solid #ddd;">Under Processing</td>
                <td class="text-nowrap" style="padding: 10px; text-align: center; border: 1px solid #ddd;">{{ $item['Driver_Name'] }}</td>
                <td class="text-nowrap" style="padding: 10px; text-align: center; border: 1px solid #ddd;">{{ $item['OTP'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<br>

<p style="font-family: 'Arial', sans-serif; font-size: 14px; color: #333; line-height: 1.5;">
    Please present the above OTP at the mentioned fuel station to collect your fuel.<br><br>
    If you have any questions or need assistance, feel free to contact us at:<br>
    Email: <a href="mailto:relcon.support@karan.ae" style="color: #007BFF;">relcon.support@karan.ae</a><br><br>
    Phone: +260.97 5986584<br><br>
    Thank you & Best Regards,<br>
    <span style="font-weight: bold; color: #007BFF;">Karan Group</span>
</p>

<style>
    @media only screen and (max-width: 600px) {
        table {
            width: 100% !important;
            table-layout: fixed;
        }

        th,
        td {
            display: block;
            width: 100% !important;
            text-align: left !important;
            box-sizing: border-box;
        }

        th {
            background-color: #007BFF;
            color: white;
            text-align: center;
        }

        tr {
            margin-bottom: 15px;
            display: block;
        }
    }
</style>
@endcomponent