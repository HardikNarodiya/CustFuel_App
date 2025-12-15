@component('mail::message')
# **Important Update: Fuel Price Adjustment**

Dear Sir/Madam,

Greetings from **Karan Petroleum Z Limited**!

We hope this letter finds you well. This is to inform you about an important update regarding the fuel prices for our products and services. Due to the recent adjustment of the fuel pump price by ERB, it has become necessary for us to adjust our fuel prices.

**Effective: {{ $data[0]['CurrentDate'] ?? '' }}** , we will be implementing a change in the fuel prices for all our offerings.

The new prices will be as follows:

**Customer Name:** {{ $data[0]['Customer_Name'] ?? 'Customer' }}

@component('mail::panel')
<table style="width: 100%; border-collapse: collapse; font-family: Arial, sans-serif; background-color: #f9f9f9;">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th style="padding: 10px; font-weight: bold; border-bottom: 2px solid #ddd;">Plant Code</th>
            <th style="padding: 10px; font-weight: bold; border-bottom: 2px solid #ddd;">Product</th>
            <th style="padding: 10px; font-weight: bold; border-bottom: 2px solid #ddd;">Current Pump Price (ZMK)</th>
            <th style="padding: 10px; font-weight: bold; border-bottom: 2px solid #ddd;">Discount Offered (ZMK)</th>
            <th style="padding: 10px; font-weight: bold; border-bottom: 2px solid #ddd;">Offered Pump Price (ZMK)</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data as $item)
        <tr>
            <td style="padding: 10px; border-bottom: 1px solid #ddd;">{{ $item['Site_Id'] }}</td>
            <td style="padding: 10px; border-bottom: 1px solid #ddd;">{{ $item['Product'] }}</td>
            <td style="padding: 10px; border-bottom: 1px solid #ddd;">{{ number_format((float) $item['New_Discount'] + (float) $item['New_Cust_Price'], 2) }}</td>
            <td style="padding: 10px; border-bottom: 1px solid #ddd;">{{ number_format((float) $item['New_Discount'], 2) }}</td>
            <td style="padding: 10px; border-bottom: 1px solid #ddd;">{{ number_format((float) $item['New_Cust_Price'], 2) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endcomponent

We understand that any change in pricing may have an impact on your operations, and we apologize for any inconvenience this may cause. However, we have made every effort to keep the price adjustment as minimal as possible, considering the current market conditions.

We value your continued support and appreciate your understanding in this matter. We assure you that we remain committed to providing you with high-quality products and services despite the market challenges we face.

If you have any questions or concerns regarding the price change or if you require any further information, please do not hesitate to contact our customer service team:

**Mr. Dharmit Shah** :
+260 97 9853399 <br>
**Email** : [dharmit.shah@karan.ae](mailto:dharmit.shah@karan.ae)

Our team is available to assist you.

Thank you for your understanding and ongoing partnership. We genuinely appreciate your business and look forward to serving you with the same dedication and commitment that you have come to expect from us.

Yours sincerely, <br>
**KARAN PETROLEUM Z LIMITED**
@endcomponent