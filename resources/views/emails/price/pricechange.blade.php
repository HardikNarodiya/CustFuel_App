@component('mail::message')
# Price Change Notification

Dear {{ $data[0]['Customer_Name'] ?? 'Customer' }},

We would like to inform you about the updated pricing details applicable to your account. Kindly review the revised price details mentioned below:

## Price Change Details

@component('mail::panel')
<table style="width: 100%; border-collapse: collapse; font-family: Arial, sans-serif; background-color: #f9f9f9;">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th style="padding: 10px; font-weight: bold; border-bottom: 2px solid #ddd;">Product</th>
            <th style="padding: 10px; font-weight: bold; border-bottom: 2px solid #ddd;">Plant Code</th>
            <th style="padding: 10px; font-weight: bold; border-bottom: 2px solid #ddd;">Old Price</th>
            <th style="padding: 10px; font-weight: bold; border-bottom: 2px solid #ddd;">New Price</th>
            <th style="padding: 10px; font-weight: bold; border-bottom: 2px solid #ddd;">Discount</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data as $item)
        <tr>
            <td style="padding: 10px; border-bottom: 1px solid #ddd;">{{ $item['Product'] }}</td>
            <td style="padding: 10px; border-bottom: 1px solid #ddd;">{{ $item['Site_Id'] }}</td>
            <td style="padding: 10px; border-bottom: 1px solid #ddd;">{{ number_format($item['Old_Cust_Price'], 2) }}</td>
            <td style="padding: 10px; border-bottom: 1px solid #ddd;">{{ number_format($item['Cust_Price'], 2) }}</td>
            <td style="padding: 10px; border-bottom: 1px solid #ddd;">{{ $item['Discount'] }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endcomponent

If you have any queries regarding the updated pricing, feel free to reach out to our support team.

Thank you for your continued association.

Warm regards,
**Karan Group**
@endcomponent