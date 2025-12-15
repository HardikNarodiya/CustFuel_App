@extends('layouts.main')
@section('content')
@if(Auth::guard('admin')->check())

<example-component :app_name="{{json_encode(config('app.name'))}}"></example-component>
@endif
@endsection