@component('mail::message')
# Discount Price Verification Notification

We would like to inform you about the updated pricing details applicable, If there is issue Please Verify it. Kindly review the revised price details mentioned below:

## Discount Price Details(Customers)

@component('mail::panel')
<div style="width: 100%; overflow-x: auto; background: #fff; padding: 10px; border: 1px solid #ddd;">
    <table style="min-width: 1200px; width: 100%; border-collapse: collapse; font-family: Arial, sans-serif; background-color: #f9f9f9; table-layout: fixed;">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <th style="padding: 10px; font-weight: bold; border-bottom: 2px solid #ddd;">Plant Code</th>
                <th style="padding: 10px; font-weight: bold; border-bottom: 2px solid #ddd;">Plant Name</th>
                <th style="padding: 10px; font-weight: bold; border-bottom: 2px solid #ddd;">Customer No</th>
                <th style="padding: 10px; font-weight: bold; border-bottom: 2px solid #ddd;">Customer Name</th>
                <th style="padding: 10px; font-weight: bold; border-bottom: 2px solid #ddd;">Product</th>
                <th style="padding: 10px; font-weight: bold; border-bottom: 2px solid #ddd;">Plant Price</th>
                <th style="padding: 10px; font-weight: bold; border-bottom: 2px solid #ddd;">Cal_Discount</th>
                <th style="padding: 10px; font-weight: bold; border-bottom: 2px solid #ddd;">Discount</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $item)
            <tr>
                <td style="padding: 10px; border-bottom: 1px solid #ddd;">{{ $item['Site_Id'] }}</td>
                <td style="padding: 10px; border-bottom: 1px solid #ddd;">{{ $item['Site_Name'] }}</td>
                <td style="padding: 10px; border-bottom: 1px solid #ddd;">{{ $item['Customer_No'] }}</td>
                <td style="padding: 10px; border-bottom: 1px solid #ddd;">{{ $item['Customer_Name'] }}</td>
                <td style="padding: 10px; border-bottom: 1px solid #ddd;">{{ $item['Product_Name'] }}</td>
                <td style="padding: 10px; border-bottom: 1px solid #ddd;">{{ $item['actual_price'] }}</td>
                <td style="padding: 10px; border-bottom: 1px solid #ddd;">{{ $item['calculated_discount'] }}</td>
                <td style="padding: 10px; border-bottom: 1px solid #ddd; white-space: normal; word-wrap: break-word;">
                    {{ $item['discount_entry'] }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endcomponent

Thank you for your Attention.

Warm regards, <br>
**Relcon Group**
@endcomponent