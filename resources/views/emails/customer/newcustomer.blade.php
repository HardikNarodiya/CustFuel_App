@component('mail::message')
<p style="font-family: 'Arial', sans-serif; font-size: 14px; color: #333; line-height: 1.5;">
    Dear {{  $data['Customer_Name']}},<br>
    Welcome to Karan Group! Your account has been successfully created. Please find your login credentials below:

</p>

<br>

<div style="overflow-x: auto; display: block; -webkit-overflow-scrolling: touch; width: 100%; border: 1px solid #ddd; border-radius: 5px; background-color: #f9f9f9; padding: 10px;"> 
    Login Id:-  {{  $data['Login_Id'] }} <br>
    Password:-  {{ $data['Login_Id'] }} <br>
    You can log in using this link  <a href="https://karanhos.relconsystems.com/login" style="color: #007BFF;"> https://karanhos.relconsystems.com/login. </a>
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
        th, td {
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
