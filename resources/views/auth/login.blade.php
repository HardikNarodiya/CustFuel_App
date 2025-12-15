@extends('layouts.app')

@section('content')

<body>
    <!-- <div class="container" style="background-color: white;
        box-shadow: 0 0 10px rgba(125, 125, 123, 0.2), /* Gray */
                    0 0 15px rgba(241, 191, 6, 0.3),   /* Yellow */
                    0 0 20px rgba(42, 131, 135, 0.4),  /* Teal */
                    0 0 25px rgba(42, 131, 135, 0.6);  /* Darker Teal for depth */
        border-radius: 8px;"> -->
    <div class="container" style="background-color: white;
     
        border-radius: 8px;">
        <!-- Outer Row -->
        <div class="card o-hidden border-0 shadow-lg my-5"
            style="border: 2px solid #023f88; box-shadow: 0 4px 8px rgba(0, 0, 0, 0);">
            <div class="card-body p-0">
                <!-- Nested Row within Card Body -->
                <div class="row">
                    <!-- Left Side Image -->
                    <div class="col-lg-7 d-flex align-items-center justify-content-center p-0">
                        <img src="{{ asset('images/login_image.jpg') }}" class="img-fluid" alt="Login Image"
                            style="object-fit: cover; height: 100%; width: 100%; margin-left: 20px;">
                    </div>
                    <!-- Right Side Login Form -->
                    <div class="col-lg-5">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-4 font-weight-bold">
                                    <span style="color:#ff2830">HOS</span>
                                </h1>
                            </div>
                         
                            <div class="text-center">
                                <h1 class="h4 mb-4 mt-4"
                                    style="color: #023f88; font-weight: bold; letter-spacing: 1px; text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.5);">
                                    {{ __('Please login to your account') }}
                                </h1>
                            </div>

                            <form class="user" method="POST" action="{{ route('login') }}">
                                @csrf
                                <div class="form-group">
                                    <input type="text"
                                        class="form-control form-control-user @error('Login_Id') is-invalid @enderror"
                                        name="Login_Id" id="Login_Id" aria-describedby="emailHelp"
                                        value="{{ old('Login_Id') }}" placeholder="Enter Username..." required
                                        autofocus>
                                    @error('Login_Id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <input id="password" type="password"
                                        class="form-control form-control-user @error('password') is-invalid @enderror"
                                        name="password" required autocomplete="current-password" placeholder="Password">
                                    @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                                <div class="form-group d-flex justify-content-between align-items-center">
                                    <div class="custom-control custom-checkbox small">
                                        <input type="checkbox" class="custom-control-input" name="remember"
                                            id="remember" {{ old('remember') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="remember">
                                            {{ __('Remember Me') }}</label>
                                    </div>
                                    <a class="small" href="#" id="forgot-password-link">
                                        {{ __('Forgot Your Password?') }}
                                    </a>
                                </div>
                                <hr>
                                <button type="submit" class="btn btn-primary btn-user btn-block mt-4"
                                    style=" font-size: 20px; padding: 0; border-radius: 52px;">
                                    {{ __('Login') }}
                                </button>
                                <div class="text-center mt-3">
                                    <a class="small font-weight-bold" href="{{ route('register') }}" style="color: #21888B;">
                                        {{ __('New here? Register') }}
                                    </a>
                                </div>
                                <footer class="sticky-footer">
                                    <div class="container my-auto">
                                        <div class="copyright text-center my-auto">
                                            <span>Copyright &copy; Relcon Systems </span>{{ date('Y') }}
                                        </div>
                                    </div>
                                </footer>
                            </form>

                            <!-- Hidden form for Forgot Password -->
                            <form id="forgot-password-form" method="POST" action="{{ url('password/requestmail') }}">
                                @csrf
                                <input type="hidden" name="Login_Id" id="hiddenLoginId">
                            </form>

                            <!-- <div class="text-center">
                                <label id="Label_Error">
                                    @if($errors->has('Login_Id'))
                                    {{$errors->first('Login_Id')}}
                                    @else(Session::has('error'))
                                    {{Session::get('error')}}
                                    @endif
                                </label>
                            </div> -->

                            <div class="text-center">
                                @if(Session::has('success'))
                                <label id="Label_Success" class="text-success">{{ Session::get('success') }}</label>
                                @elseif($errors->has('Login_Id'))
                                <label id="Label_Error" class="text-danger">{{ $errors->first('Login_Id') }}</label>
                                @elseif(Session::has('error'))
                                <label id="Label_Error" class="text-danger">{{ Session::get('error') }}</label>
                                @endif
                                <label id="js-error" class="text-danger d-block mt-1" style="display:none;"></label>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
<!-- this is for User variable is undfind while on login page  so we declare as null -->
<?php

use Illuminate\Support\Facades\Session;

$User = [];
if (Session::has('User')) {
    $User = Session::get('User');
}
?>

@endsection

<style scoped>
    .btn-primary {
        color: #fff !important;
        background-color: #FBBA18 !important;
        border-color: #FBBA18 !important;
    }

    .btn-primary:hover {
        color: #fff !important;
        background-color: #21888B !important;
        border-color: #21888B !important;
    }
</style>

<!-- <script>
    const User = <?php echo json_encode($User) ?>; // this is for User variable is undfind while on login page  so we declare as null 

    document.addEventListener('DOMContentLoaded', function() {
        localStorage.removeItem('lastRoute');
    });
    var token = '';
</script> -->

<script>
    const User = <?php echo json_encode($User) ?>;

    document.addEventListener('DOMContentLoaded', function() {
        localStorage.removeItem('lastRoute');

        const forgotLink = document.getElementById('forgot-password-link');
        const loginIdInput = document.getElementById('Login_Id');
        const hiddenLoginId = document.getElementById('hiddenLoginId');
        const forgotForm = document.getElementById('forgot-password-form');
        const jsErrorLabel = document.getElementById('js-error');

        forgotLink.addEventListener('click', function(e) {
            e.preventDefault();

            const loginId = loginIdInput.value.trim();
            if (!loginId) {
                // alert('Please enter your username before clicking "Forgot Your Password?"');
                jsErrorLabel.innerText = 'Please enter your username';
                jsErrorLabel.style.display = 'block';
                loginIdInput.focus();
                return;
            }
            // Clear previous JS error if any
            jsErrorLabel.style.display = 'none';
            jsErrorLabel.innerText = '';

            hiddenLoginId.value = loginId;
            forgotForm.submit();
        });
        loginIdInput.addEventListener('input', function() {
            jsErrorLabel.style.display = 'none';
            jsErrorLabel.innerText = '';
        });
    });
</script>