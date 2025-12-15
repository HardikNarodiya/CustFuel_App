<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="dp-date" content="{{ config('app.date_format_moment') }}">
  <meta name="dp-time" content="{{ config('app.time_format_moment') }}">
  <meta name="dp-datetime" content="{{ config('app.datetime_format_moment') }}">
  <meta name="app-locale" content="{{ App::getLocale() }}">
  <meta name="csrf-token" content="{{ csrf_token() }}"><!-- CSRF Token -->
  <title>{{ config('app.name', 'Laravel') }}</title>
  <link href="{{ asset('css/app.css') }}" rel="stylesheet">
  <link href="{{ asset('css/sb-admin.min.css') }}" rel="stylesheet">

  <!-- <link href="{{ asset('js/jquery.slim.min.js') }}" rel="stylesheet">   // line no 20's (jquery.slim.min.js) live url data donwnloaded in file path
  <link href="{{ asset('js/popper.min.js') }}" rel="stylesheet"> --> <!-- // line no 22's (popper.min.js) live url data donwnloaded in file path -->

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"> <!-- add this cdn on (23052025) -->


  <!--  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"> -->
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
  <!-- use in local only -->
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>

  <!-- use in live only -->
  <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script> -->


  <!-- Scripts -->
  <!-- <script src="{{ asset('js/app.js') }}" defer></script> -->

  <!-- Fonts -->
  <!-- <link rel="dns-prefetch" href="//fonts.gstatic.com"> -->
  <!-- <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet"> -->
  <!-- Styles -->


  <!-- <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"> --> <!-- For testing purpose -->

</head>