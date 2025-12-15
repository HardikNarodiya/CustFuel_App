@extends('layouts.app')
@section('content')

<div class="container form-container">
    <div class="glass-form">
        <h3>Join Karan Group - Customer Register</h3>

        {{-- Show Validation Errors --}}
        @if ($errors->any())
        <div class="alert alert-danger">
            <strong>There were some problems with your input:</strong>
            <ul class="mt-2 mb-0">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">

            @csrf

            <div class="row">
                {{-- Name --}}
                <div class="col-md-6 form-group">
                    <label> <span style="color:red">*</span> Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <!-- {{-- Phone --}}
                <div class="col-md-6 form-group">
                    <label>Phone No</label>
                    <input type="text" name="phone" class="form-control" minlength="10" maxlength="13" required>
                </div> -->

                {{-- Country Code --}}
                <div class="col-md-6 form-group">
                    <label for="country"> <span style="color:red">*</span> Country Code</label>
                    <select name="country_code" id="country_code" class="form-control select2" required>
                        <option value="">-- Select Country --</option>
                        @foreach($countries as $country)
                        <option value="{{ $country['code'] }}">
                            {{ $country['name'] }} ({{ $country['code'] }})
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- Phone --}}
                <div class="col-md-6 form-group">
                    <label> <span style="color:red">*</span> Phone No</label>
                    <input type="text" name="phone" class="form-control" minlength="7" maxlength="13" required>
                </div>


                {{-- Email --}}
                <div class="col-md-6 form-group">
                    <label> <span style="color:red">*</span> Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                {{-- Address --}}
                <div class="col-md-6 form-group">
                    <label> <span style="color:red">*</span> Address</label>
                    <input type="text" name="address" class="form-control" required>
                </div>

                {{-- Company Reg No --}}
                <div class="col-md-6 form-group">
                    <label> <span style="color:red">*</span> Company Registration No</label>
                    <input type="text" name="company_registration_no" class="form-control" required>
                </div>

                {{-- Currency --}}
                <div class="col-md-6 form-group">
                    <label> <span style="color:red">*</span> Payment Currency</label>
                    <select name="currency_type" class="form-select" required>
                        <option value="">-- Select Currency --</option>
                        @foreach($currencies as $currency)
                        <option value="{{ $currency['id'] }}|{{ $currency['Currencytype'] }}">{{ $currency['Currencytype'] }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Country --}}
                <div class="col-md-6 form-group">
                    <label> <span style="color:red">*</span> Country&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                    <select name="division_code" class="form-select" required>
                        <option value="">-- Select Country --</option>
                        @foreach($divisions as $division)
                        <option value="{{ $division['id']}}|{{$division['Division_Code'] }}">{{ $division['Division_Code'] }}</option>
                        @endforeach
                    </select>
                </div>

            </div>

            <div class="text-center mt-4">
                <button type="submit" class="btn btn-submit">Register</button>
            </div>
            <div class="text-center mt-3">
                <a class="small font-weight-bold" href="{{ route('login') }}" style="color: #fbd518ba;">
                    {{ __('Existing User? Log in') }}
                </a>
            </div>
        </form>
    </div>
</div>
<script>
    document.querySelector('input[name="phone"]').addEventListener('input', function(e) {
        this.value = this.value.replace(/\D/g, ''); // Remove non-digits
    });
</script>


<style>
    body {
        margin: 0;
        padding: 0;
        background: url("{{ asset('images/karanpump.jpg') }}") no-repeat center center fixed;
        background-size: cover;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        /* min-height: 50vh; */
        height: 50%;
        width: 50%;
    }

    .form-container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
    }

    .glass-form {
        background-color: rgba(0, 0, 0, 0.6);
        border-radius: 16px;
        padding: 40px;
        width: 100%;
        max-width: 850px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        color: #fff;
    }

    .glass-form h3 {
        text-align: center;
        font-weight: bold;
        margin-bottom: 10px;
        color: #ffffff;
    }

    label {
        font-weight: 600;
        margin-bottom: 5px;
    }

    .form-control,
    .form-select {
        background-color: rgba(255, 255, 255, 0.95);
        border: none;
        border-radius: 8px;
        padding: 12px;
        height: 45px;
    }

    .form-group {
        margin-bottom: 5px;
    }

    .btn-submit {
        background-color: #21888B;
        color: #fff;
        font-weight: bold;
        width: 100%;
        padding: 12px;
        border: none;
        border-radius: 8px;
        transition: background-color 0.3s;
    }

    .btn-submit:hover {
        background-color: #FBBA18;
    }

    @media (max-width: 767px) {
        .row .col-md-6 {
            margin-bottom: 15px;
        }
    }

    .alert-danger {
        background-color: #ffdddd;
        border-left: 6px solid #f44336;
        color: #a94442;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
    }
</style>

@endsection