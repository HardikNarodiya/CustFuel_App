@component('mail::message')
<p style="font-family: 'Arial', sans-serif; font-size: 14px; color: #333; line-height: 1.5;">
    Dear {{ $data['Customer_Name']}},<br>
    Welcome to Karan Group! Your account has been successfully created.
</p>

<br>

<div style="overflow-x: auto; display: block; -webkit-overflow-scrolling: touch; width: 100%; border: 1px solid #ddd; border-radius: 5px; background-color: #f9f9f9; padding: 10px;">

</div>
<br>
<p style="font-family: 'Arial', sans-serif; font-size: 14px; color: #333; line-height: 1.5;">
    Warm regards,<br>
    <span style="font-weight: bold; color: #007BFF;">Karan Group Team</span>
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