<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: #21888B;
            background-image: linear-gradient(180deg, #21888B 10%, #FBBA18 100%);
            background-size: cover;
            display: flex;
            min-height: 100vh;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            /* Add this line */
        }

        .main-content {
            flex: 1;
            /* Add this line */
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-box {
            /* Glassmorphism effect */
            background: rgba(255, 255, 255, 0.20);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.17);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-radius: 20px;
            border: 1.5px solid rgba(255, 255, 255, 0.25);
            width: 370px;
            padding: 38px 32px 28px 32px;
            display: flex;
            flex-direction: column;
            align-items: center;
            animation: popIn 0.7s cubic-bezier(.39, .575, .565, 1) both;
        }

        @keyframes popIn {
            from {
                opacity: 0;
                transform: scale(0.95) translateY(40px);
            }

            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .login-logo {
            width: 60px;
            height: 60px;
            margin-bottom: 18px;
            border-radius: 50%;
            /* background: linear-gradient(135deg, #e96443 0%, #904e95 100%); */
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.3rem;
            color: #fff;
            box-shadow: 0 2px 8px rgba(233, 100, 67, 0.13);
        }

        h2 {
            text-align: center;
            margin-bottom: 24px;
            color: #FBBA18;
            font-size: 2.1rem;
            letter-spacing: 1px;
            font-weight: 700;
            text-shadow: 0 2px 8px rgba(255, 255, 255, 0.08);
        }

        form {
            width: 100%;
            display: flex;
            flex-direction: column;
        }

        input[type="text"],
        input[type="password"] {
            /* width: 100%; */
            padding: 13px 16px;
            margin-bottom: 18px;
            border: none;
            border-radius: 7px;
            font-size: 15px;
            background: rgba(255, 255, 255, 0.85);
            transition: box-shadow 0.2s, background 0.2s;
            box-shadow: 0 1px 4px rgba(44, 82, 152, 0.05);
        }

        input[type="email"]:focus,
        input[type="password"]:focus {
            outline: none;
            background: #fff;
            box-shadow: 0 2px 8px #e96443a0;
        }

        button {
            width: 160px;
            /* Set desired width */
            display: block;
            margin: 16px auto 0 auto;
            /* Center horizontally and add top margin */
            /* background: linear-gradient(90deg, #e96443 60%, #904e95 100%); */
            background: linear-gradient(90deg, #21888B   60%, #e3a50afa  100%);
            color: #fff;
            padding: 13px;
            border: none;
            border-radius: 7px;
            font-size: 1.08rem;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(233, 100, 67, 0.13);
            transition: background 0.17s, transform 0.12s;
        }

        button:hover {
            background: linear-gradient(90deg, #e3a50afa   60%, #21888B  100%);
            transform: translateY(-2px) scale(1.03);
        }

        .error {
            color: #b70d0d;
            margin-bottom: 16px;
            text-align: center;
            font-size: 1rem;
            border-radius: 5px;
            padding: 10px 0;
            width: 100%;
            box-shadow: 0 1px 4px rgba(233, 100, 67, 0.13);
        }

        .form-footer {
            margin-top: 14px;
            text-align: center;
            font-size: 15px;
        }

        .form-footer a {
            color: #2a5298;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }

        .form-footer a:hover {
            color: #e96443;
            text-decoration: underline;
        }

        .sticky-footer {
            background: transparent;
            text-align: center;
            color: #fff;
            padding: 20px 0;
            font-size: 15px;
        }

        @media (max-width: 500px) {
            .login-box {
                width: 96vw;
                padding: 10vw 4vw;
            }

            h2 {
                font-size: 1.3rem;
            }
        }
    </style>
</head>

<body>
    <div class="main-content">
        <div class="login-box">
            {{-- <div class="login-logo">
                <img src="http://karan_hos.localhost/images/karan_logo.png" alt="">
            </div> --}}
            <h2>API Login</h2>
            @if (session('error'))
                <div class="error">{{ session('error') }}</div>
            @endif
            <form method="POST" action="{{ route('login_submit') }}">
                @csrf
                <input type="text" name="email" placeholder="User Name" required autocomplete="username">
                <input type="password" name="password" placeholder="Password" required autocomplete="current-password">
                <button type="submit">Sign In</button>

            </form>

        </div>
    </div>
    <footer class="sticky-footer">
        <div class="container my-auto">
            <div class="copyright text-center my-auto">
                <span>Copyright &copy; Relcon Systems </span>{{ date('Y') }}
            </div>
        </div>
    </footer>
</body>

</html>
