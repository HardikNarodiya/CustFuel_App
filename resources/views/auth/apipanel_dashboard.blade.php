<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>API Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f6f8fa;
            margin: 0;
            padding: 0;
            color: #273043;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            background: #fff;
            padding: 36px 28px;
            border-radius: 14px;
            box-shadow: 0 6px 32px rgba(44, 62, 80, 0.10), 0 1.5px 4px rgba(44, 62, 80, 0.06);
        }

        .logout {
            text-align: right;
        }

        .logout a {
            padding: 8px 20px;
            background: linear-gradient(90deg, #e74c3c 70%, #c0392b 100%);
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            transition: background 0.2s;
            box-shadow: 0 1px 3px rgba(231, 76, 60, 0.10);
        }

        .logout a:hover {
            background: linear-gradient(90deg, #c0392b 70%, #e74c3c 100%);
        }

        h1 {
            text-align: center;
            color: #2c3e50;
            font-size: 2.4rem;
            margin-bottom: 30px;
            letter-spacing: 1px;
        }

        .section {
            margin-top: 32px;
            padding-top: 18px;
            border-top: 1px solid #e6e6e6;
        }

        .section:first-child {
            border-top: none;
            padding-top: 0;
        }

        .section h3 {
            color: #34495e;
            margin-bottom: 12px;
            font-size: 1.15rem;
            letter-spacing: 0.5px;
        }

        .section strong {
            color: #2d8cf0;
        }

        .code {
            background: #f4f7fa;
            padding: 15px 18px;
            border-radius: 8px;
            font-family: 'Fira Mono', 'Consolas', monospace;
            font-size: 0.98rem;
            white-space: pre-wrap;
            word-break: break-word;
            margin-top: 8px;
            border: 1px solid #e3e8ee;
            color: #374151;
        }

        .response-list ul {
            list-style: decimal inside;
            padding-left: 0;
            margin: 0;
        }

        .response-list li {
            margin-bottom: 18px;
            padding-bottom: 8px;
        }

        .response-list .code {
            margin-top: 7px;
        }

        @media (max-width: 600px) {
            .container {
                padding: 12px 5vw;
            }

            h1 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="logout">
            <a href="{{ route('logoutapidata') }}">Logout</a>
        </div>
        <h1>API Dashboard</h1>

        <div class="section">
            <h3>Authorization</h3>
            <div class="code">
                Key: Authorization<br>
                Value: ******************************************

                {{-- $2y$10$nHWPYQdDZ22MVVkMGKtZme78Sd0KeeapZom3JW2WlFVxVNHK5dm3e -- original key --}}
            </div>
        </div>

        <div class="section">
            <h3>1] API: Create Order</h3>
            <strong>POST:</strong> https://karanhos.relconsystems.com/relcon-tech/karan-order/create-order<br><br>
            <strong>Payload:</strong>
            <div class="code">
                {
                "customerno": "*******",
                "password": "******",
                "order_details": [
                {
                "Plant_Code": "KP01",
                "Product": "Petrol",
                "Quantity": "5",
                "Reference_No": "123456",
                "Vehicle": "AIC 7460 ZM",
                "Driver_Name": "JOHN CHIBWE",
                "Driver_No": "260972043629"
                },
                {
                "Plant_Code": "KP01",
                "Product": "Petrol",
                "Quantity": "15",
                "Reference_No": "123456",
                "Vehicle": "AIC 7460 ZM",
                "Driver_Name": "JOHN CHIBWE",
                "Driver_No": "260972043629"
                }
                ]
                }
            </div>
        </div>

        <div class="section response-list">
            <h3>Response List</h3>
            <ul>
                <li>Successful Order Created
                    <div class="code">
                        {
                        "Status": 200,
                        "Message": "Order Created Successfully.",
                        "Order_Details": [
                        {
                        "Order_No": "*******",
                        "OTP": ******
                        },
                        {
                        "Order_No": "*******",
                        "OTP": ******
                        }
                        ]
                        }
                    </div>
                </li>
                <li>Empty Payload
                    <div class="code">
                        {
                        "status": 442,
                        "message": "Invalid data : Payload Is Empty"
                        }</div>
                </li>
                <li>Invalid Customer Number
                    <div class="code">
                        {
                        "status": 442,
                        "message": "Invalid data : Invalid Customer Number or Customer Number Not Found"
                        }</div>
                </li>
                <li>Authentication Failed
                    <div class="code">
                        {
                        "status": 442,
                        "message": "Invalid data : Invalid Credentials User Name And Password Does Not Match !"
                        }</div>
                </li>
                <li>Empty Required Fields
                    <div class="code">
                        {
                        "status": 400,
                        "message": "Invalid payload: Fields [Plant_Code, Product, Quantity, Vehicle] must not be null or
                        empty."
                        }</div>
                </li>
                <li>Customer Not Having Access Of Plant Code
                    <div class="code">
                        {
                        "status": 400,
                        "message": "Invalid Plant Code KP011111"
                        }</div>
                </li>
                <li>Invalid Product For Plant Code
                    <div class="code">
                        {
                        "status": 400,
                        "message": "Invalid Product For Given Plant Code -Uria"
                        }</div>
                </li>
                <li>Vehicle Does Not Belong To Customer
                    <div class="code">
                        {
                        "status": 400,
                        "message": "Invalid Vehicle For Customer -AIC 7460 ZM22"
                        }</div>
                </li>
                <li>Driver Does Not Belong To Customer
                    <div class="code">
                        {
                        "status": 400,
                        "message": "Invalid Driver For Customer JOHN CHIBWE232"
                        }</div>
                </li>
                <li>Zero Customer Price
                    <div class="code">
                        {
                        "status": 400,
                        "message": "Cannot Create An Order For A Customer With A Price Of Zero!"
                        }</div>
                </li>
                <li>Order Amount Greater Than Available Balance
                    <div class="code">
                        {
                        "status": 400,
                        "message": "You cannot create an order as the amount is greater than the limit."
                        }</div>
                </li>
            </ul>
        </div>

        <div class="section">
            <h3>2] API: Cancel Order</h3>
            <strong>POST:</strong> https://karanhos.relconsystems.com/relcon-tech/karan-order/cancel-order<br><br>
            <strong>Payload:</strong>
            <div class="code">
                {
                "customerno": "*******",
                "password": "******",
                "order_details": [
                { "orderno": "666667-0010" },
                { "orderno": "666667-0009" }
                ]
                }
            </div>
        </div>

        <div class="section response-list">
            <h3>Response List</h3>
            <ul>
                <li>Successful Order Canceled
                    <div class="code">
                        {
                        "status": 200,
                        "message": "Order Canceled Successfully."
                        }</div>
                </li>
                <li>Empty Payload
                    <div class="code">
                        {
                        "status": 442,
                        "message": "Invalid data : Payload Is Empty"
                        }</div>
                </li>
                <li>Invalid Customer Number
                    <div class="code">
                        {
                        "status": 442,
                        "message": "Invalid data : Invalid Customer Number or Customer Number Not Found"
                        }</div>
                </li>
                <li>Authentication Failed
                    <div class="code">
                        {
                        "status": 442,
                        "message": "Invalid data : Invalid Credentials User Name And Password Does Not Match !"
                        }</div>
                </li>
                <li>Invalid Order No
                    <div class="code">
                        {
                        "status": 400,
                        "message": "No Such Order Is Found !"
                        }</div>
                </li>
                <li>Error While Updating Order
                    <div class="code">
                        {
                        "status": 400,
                        "message": "Error While Updating Order !"
                        }</div>
                </li>
            </ul>
        </div>

        <div class="section">
            <h3>3] API: Get Order Status</h3>
            <strong>GET:</strong>
            https://karanhos.relconsystems.com/relcon-tech/karan-order/get-order-status?customerno=*******&password=******&orderno=**********<br><br>
        </div>
        <div class="section response-list">
            <h3>Response List</h3>
            <ul>
                <li>Successful Order Status
                    <div class="code">
                        {
                        "Order_No": "*******",
                        "Status": "Canceled"
                        }</div>
                </li>
                <li>Invalid Customer Number
                    <div class="code">
                        {
                        "status": 442,
                        "message": "Invalid data : Invalid Customer Number or Customer Number Not Found"
                        }</div>
                </li>
                <li>Authentication Failed
                    <div class="code">
                        {
                        "status": 442,
                        "message": "Invalid data : Invalid Credentials User Name And Password Does Not Match !"
                        }</div>
                </li>
                <li>Invalid Order No
                    <div class="code">{
                        "status": 400,
                        "message": "No Such Order Is Found !"
                        }</div>
                </li>
            </ul>
        </div>

        <div class="section">
            <h3>4] API: Get Credit Limit</h3>
            <strong>GET:</strong>https://karanhos.relconsystems.com/relcon-tech/karan-order/get-credit-limit?customerno=********&password=******<br><br>
        </div>
        <div class="section response-list">
            <h3>Response List</h3>
            <ul>
                <li>Successful Credit Limit Data
                    <div class="code">{
                        "Customer No": "***********",
                        "Customer Name": "ABC",
                        "Customer Type": "Credit",
                        "Country Name": "XYZ",
                        "Credit Limit": "1111111111",
                        "Opening Balance": "1111111",
                        "Pending Order": "1111111",
                        "Available Balance": "111111111"
                        }</div>
                </li>
                <li>Invalid Customer Number
                    <div class="code">
                        {
                        "status": 442,
                        "message": "Invalid data : Invalid Customer Number or Customer Number Not Found"
                        }</div>
                </li>
                <li>Authentication Failed
                    <div class="code">
                        {
                        "status": 442,
                        "message": "Invalid data : Invalid Credentials User Name And Password Does Not Match !"
                        }</div>
                </li>
                <li>Invalid Order No
                    <div class="code">
                        {
                        "status": 400,
                        "message": "No Such Order Is Found !"
                        }</div>
                </li>
            </ul>
        </div>
    </div>
</body>

</html>
