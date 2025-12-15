<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
@include('layouts.head')

<body>
    @include('layouts.nav')
    <div id="app" class="row pt-2" style="margin: auto;">

        @yield('content')
        <!-- <router-view></router-view>
        <eventhub-component></eventhub-component> -->
    </div>
    </div>
    @include('layouts.script')
    <!-- @if(Session::has('page-access-error'))
    <script>
        toastr.error('Contact Administrator : Access to page not granted yet')
    </script>
    @endif -->
</body>

</html>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        localStorage.removeItem('lastRoute');
    });
    var token = '';
</script>