<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<style>
    @media print {
        #printButton {
            display: none;
        }
    }
</style>

<body>
    {{-- <div style="margin-left: 36.1%;">
        <button id="printButton" onclick="window.print()">Print Invoice</button>
    </div> --}}
    <div class="container">

        <div id="div_receipt" align="center">
            <div>
                <button id="printButton" onclick="window.print()">Print Receipt</button>
            </div>
            <table id="table_headerpart"
                style="width: 350px; border: 1px solid grey; font-size: 10px; font-weight: bold;">
                <tr>
                    <td>
                        <table>
                            <tr>
                                <td width="30%"></td>
                                <td width="30%" align="center">
                                    <img src="{{ asset('/images/karan_logo.png') }}" alt="Project Logo"
                                        style="width: 150px;height: 50px;" />
                                </td>
                                <td width="30%"></td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>

            {{-- Middle Part --}}
            <table id="table_middlepart" cellpadding="0" cellspacing="0"
                style="width: 350px; border: 1px solid grey; font-size: 16px; font-weight: bold;">
                <tr>
                    <td>
                        <table width="100%">
                            <tr>
                                <td width="35%" align="left">Customer Name</td>
                                <td width="10%">:</td>
                                <td width="40%" align="left">{{ $json['Customer_Name'] }}</td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td>
                        <table width="100%">
                            <tr>
                                <td width="35%" align="left">Order Number</td>
                                <td width="10%">:</td>
                                <td width="40%" align="left">{{ $json['Order_No'] }}</td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td>
                        <table width="100%">
                            <tr>
                                <td width="35%" align="left">Generate Date</td>
                                <td width="10%">:</td>
                                <td width="40%" align="left">{{ $json['Create_Date'] }}</td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td>
                        <table width="100%">
                            <tr>
                                <td width="35%" align="left">Product</td>
                                <td width="10%">:</td>
                                <td width="40%" align="left">{{ $json['Product_Name'] }}</td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <tr>
                    <td>
                        <table width="100%">
                            <tr>
                                <td width="35%" align="left">Quantity</td>
                                <td width="10%">:</td>
                                <td width="40%" align="left">
                                    @if (!empty($json['FuelQty']) && is_numeric($json['FuelQty']))
                                    {{ number_format($json['FuelQty'], 2) }}
                                    @elseif (!empty($json['FuelAmount']) && !empty($json['Cust_Price']) && $json['Cust_Price'] != 0)
                                    {{ number_format($json['FuelAmount'] / $json['Cust_Price'], 2) }}
                                    @else
                                    0.00
                                    @endif
                                </td>

                                {{-- <!-- <td width="40%" align="left">{{ $json['FuelAmount'] / $json['Cust_Price'] }}
                    </td> --> --}}

                </tr>
            </table>
            </td>
            </tr>

            <tr>
                <td>
                    <table width="100%">
                        <tr>
                            <td width="35%" align="left">Vehicle No</td>
                            <td width="10%">:</td>
                            <td width="40%" align="left">{{ $json['Vehicle_No'] }}</td>
                        </tr>
                    </table>
                </td>
            </tr>

            <tr>
                <td>
                    <table width="100%">
                        <tr>
                            <td width="35%" align="left">Driver Name</td>
                            <td width="10%">:</td>
                            <td width="40%" align="left">{{ $json['Driver_Name'] }}</td>
                        </tr>
                    </table>
                </td>
            </tr>

            <tr>
                <td>
                    <table width="100%">
                        <tr>
                            <td width="35%" align="left">Driver No</td>
                            <td width="10%">:</td>
                            <td width="40%" align="left">{{ $json['Driver_No'] }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <td>
                    <table width="100%">
                        <tr>
                            <td width="35%" align="left">Completed Date</td>
                            <td width="10%">:</td>
                            <td width="40%" align="left">{{ $json['CompletedDate'] }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <td>
                    <table width="100%">
                        <tr>
                            <td width="35%" align="left">Attendant</td>
                            <td width="10%">:</td>
                            <td width="40%" align="left">{{ $json['DSM_Name'] }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
            </table>

            {{-- Footer --}}
            <table id="table_footerpart" class="footer"
                style="width: 350px; border: 1px solid grey; font-size: 19px; font-weight: bold;">
                <tr>
                    <td align="center" style="color:black;font-weight: 700;">
                        Thank You
                    </td>
                </tr>
            </table>

        </div>
    </div>

</body>

</html>