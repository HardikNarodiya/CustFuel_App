<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
@include('layouts.head')
<?php

use Illuminate\Support\Facades\Session;

$User = '';
if (Session::has('User')) {
    $User = Session::get('User');
}
$access_token = '';
if (Session::has('access_token')) {
    $access_token = Session::get('access_token');
}
$payment = [];
if (Session::has('payment')) {
    $payment = Session::get('payment');
}
?>
<script>
    const User = <?php echo json_encode($User); ?>;
    const token = <?php echo json_encode($access_token); ?>;
    const payment = <?php echo json_encode($payment); ?>;
</script>

<body id="page-top">
    <!-- Page Wrapper -->
    <div id="app">
        <div id="wrapper">
            @if(Auth::guard('admin')->check())
            @include('layouts.side')
            @endif
            <!-- Content Wrapper -->
            <div id="content-wrapper" class="d-flex flex-column">

                <!-- Main Content -->
                <div id="content">

                    <!-- Topbar -->
                    <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                        <!-- Sidebar Toggle (Topbar) -->
                        <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                            <i class="fa fa-bars"></i>
                        </button>
                        <div class="row datetime" style=" margin-left: 10px;
                                    font-weight: 800;
                                    font-size: 1.40rem;">
                            <!-- Show Date-Time -->
                            <div id="time"></div>
                        </div>

                        <!-- Topbar Search -->
                        <!-- <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                        <div class="input-group">
                            <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..." aria-label="Search" aria-describedby="basic-addon2">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="button">
                                    <i class="fas fa-search fa-sm"></i>
                                </button>
                            </div>
                        </div>
                    </form> -->

                        <!-- Topbar Navbar -->
                        <ul class="navbar-nav ml-auto">
                            <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                            <li class="nav-item dropdown no-arrow d-sm-none">
                                <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fas fa-search fa-fw"></i>
                                </a>
                                <!-- Dropdown - Messages -->
                                <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                                    aria-labelledby="searchDropdown">
                                    <form class="form-inline mr-auto w-100 navbar-search">
                                        <div class="input-group">
                                            <input type="text" class="form-control bg-light border-0 small"
                                                placeholder="Search for..." aria-label="Search"
                                                aria-describedby="basic-addon2">
                                            <div class="input-group-append">
                                                <button class="btn btn-primary" type="button">
                                                    <i class="fas fa-search fa-sm"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </li>

                            <!-- <strong>
                                <div id="session-timer" class="text-danger">
                                    <div id="time"></div>
                                    <div id="session-timer"></div>
                                </div>
                            </strong> -->

                            <!-- Centered Timer -->
                            <li class="nav-item d-flex justify-content-center align-items-center mx-auto">
                                <strong>
                                    <div id="session-timer" class="text-danger text-center">
                                        <div id="time"></div>
                                        <div id="session-timer"></div>
                                    </div>
                                </strong>
                            </li>

                            <!-- <div class="topbar-divider d-none d-sm-block"></div> -->

                            <!-- Nav Item - User Information -->
                            <li class="nav-item dropdown no-arrow">
                                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                    title=" @if(Auth::guard('admin')->check() && Auth::guard('admin')->user()->Role_Id === 5 )
                                        {{ session('Customer_Name') == null ?'Guest':session('Customer_Name') }}
                                        @endif"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    @if(Auth::guard('admin')->check())
                                    <span
                                        class="mr-2 d-none d-lg-inline text-gray-600 small">{{ Auth::guard('admin')->user()->Login_Id }}
                                        @if(Auth::guard('admin')->check() && Auth::guard('admin')->user()->Role_Id === 5)
                                        ({{ session('Customer_Name') == null ?'Guest':session('Customer_Name') }})
                                        @endif
                                    </span>
                                    <img class="img-profile rounded-circle"
                                        src="{{asset('images/undraw_profile.svg')}}">
                                    @endif
                                </a>
                                <!-- Dropdown - User Information -->
                                <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                    aria-labelledby="userDropdown">
                                    <!-- <button onclick="changeLanguage('pt')">Change to Portuguese</button>
                                    <button onclick="changeLanguage('en')">Change to English</button> -->
                                    @if(Auth::guard('admin')->check() && Auth::guard('admin')->user()->Role_Id !== 1)
                                    <router-link class="dropdown-item" :to="{ name: 'password.change' }">
                                        <i class="fas fa-key text-gray-400"></i>&nbsp;Change Password
                                    </router-link>
                                    @endif
                                    <!-- Language Dropdown (Hoverable) -->
                                    <div class="dropdown-submenu">
                                        <a class="dropdown-item submenu-toggle" href="#">
                                            <i class="fas fa-language fa-sm fa-fw mr-2 text-gray-400"></i> Language
                                        </a>
                                        <div class="dropdown-menu submenu-left">
                                            <a class="dropdown-item" href="#" onclick="changeLanguage('en')">English</a>
                                            <a class="dropdown-item" href="#" onclick="changeLanguage('pt')">Portuguese</a>
                                        </div>
                                    </div>

                                    <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                        <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                        Logout
                                    </a>
                                </div>

                            </li>
                        </ul>
                    </nav>
                    <!-- End of Topbar -->

                    <!-- Begin Page Content -->

                    @yield('content')
                    <router-view></router-view>
                    <eventhub-component></eventhub-component>
                    <!-- End of Page Content -->
                </div>
                <!-- End of Main Content -->

                <!-- Footer -->
                <footer class="sticky-footer bg-white">
                    <div class="container my-auto">
                        <div class="copyright text-center my-auto">
                            <span>Copyright &copy; Relcon Systems </span> {{ date('Y') }}
                        </div>
                    </div>
                </footer>
                <!-- End of Footer -->

            </div>
            <!-- End of Content Wrapper -->

        </div>
    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <!-- <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div> -->
                <div class="modal-body">Are you sure you want to log out?</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="{{ route('logout') }}" onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>{{ __('Logout') }}
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </div>
            </div>
        </div>
    </div>

    @include('layouts.script')
</body>
<script type="text/javascript">
    //Change Language
    function changeLanguage(lang) {
        localStorage.setItem('app_locale', lang);
        if (window.i18n) {
            window.i18n.locale = lang;
            window.location.reload();
        }
    }
    //Change Language

    function showTime() {
        var date = new Date()
        //  var date = new Date();
        // date.setHours(date.getHours() - 3);
        // date.setMinutes(date.getMinutes() - 30);
        // document.getElementById('time').innerHTML = date.toLocaleString("en-US", {
        //     timeZone: "Africa/Lusaka"
        // });

        var options = {
            weekday: 'long', // Day name (e.g., "Thursday")
            day: '2-digit', // Day (e.g., "24")
            month: '2-digit', // Month (e.g., "10")
            year: 'numeric', // Year (e.g., "2024")
            hour: '2-digit', // Hour (e.g., "14")
            minute: '2-digit', // Minute (e.g., "30")
            second: '2-digit', // Second (e.g., "45")
            hour12: true, // Use 24-hour format,
            timeZone: "Africa/Lusaka"
        };

        var formattedDate = date.toLocaleDateString("en-GB", options).replace(/ /g, ' ');
        document.getElementById('time').innerHTML = formattedDate;
    }
    setInterval(showTime, 1000);
    //For auto  logout 
    window.onload = function() {
        inactivityTime();
    }
    var inactivityTime = function() {
        var time;
        window.onload = resetTimer;
        // DOM Events
        document.onmousemove = resetTimer;
        document.onkeydown = resetTimer;

        function logout() {
            // location.reload();
            window.location.href = "{{ route('logout') }}"; // redirect to login page
            var date = new Date();
            console.log(date + 'You are now logged out.')
        }

        function resetTimer() {
            clearTimeout(time);
            time = setTimeout(logout, 120 * 60 * 1000) // minutes
            // 1 second = 1000 milliseconds
        }
    };

    const sessionTimeout = 120 * 60 * 1000; // 1 minute in milliseconds
    let countdownInterval;

    function startTimer() {
        const sessionEndTime = Date.now() + sessionTimeout; // Calculate the end time
        updateCountdown(sessionEndTime);

        // Set interval to update the countdown every second
        countdownInterval = setInterval(() => {
            updateCountdown(sessionEndTime);
        }, 1000);

        // Redirect to logout after the session timeout
        setTimeout(() => {
            clearInterval(countdownInterval); // Stop the countdown interval
            window.location.href = '/logout'; // Redirect to logout
        }, sessionTimeout);
    }

    function updateCountdown(sessionEndTime) {
        const now = Date.now();
        const timeLeft = sessionEndTime - now;

        if (timeLeft <= 0) {
            clearInterval(countdownInterval);
            document.getElementById('session-timer').innerText = "Session expired!";
            return;
        }

        // Convert timeLeft to minutes and seconds
        const minutes = Math.floor(timeLeft / 60000);
        const seconds = Math.floor((timeLeft % 60000) / 1000);

        // // Update the countdown display
        // if (User !== '' && User?.Role_Id == 1) {
        //     document.getElementById('session-timer').innerText =
        //         `Time Before logout: ${minutes}:${seconds < 10 ? '0' : ''}${seconds}`;
        // }
    }

    // Start the timer on page load
    window.onload = function() {
        startTimer();
    };
</script>

</html>


<style scoped>
    .navbar-nav {
        position: relative;
        /* Required to use centering properly */
    }

    #session-timer {
        text-align: center;
        /* Center the content within the div */
    }

    .nav-item.mx-auto {
        flex-grow: 1;
        /* Allow the timer to take up the center space */
        text-align: center;
        /* Center content inside this nav-item */
    }


    /* Parent wrapper */
    .dropdown-submenu {
        position: relative;
    }

    /* Submenu aligned to the left */
    .dropdown-submenu .submenu-left {
        top: 0;
        right: 100%;
        /* Open to the left */
        position: absolute;
        display: none;
        margin-top: -1px;
        z-index: 1000;
        min-width: 160px;
        background-color: #fff;
        border: 1px solid rgba(0, 0, 0, 0.15);
        border-radius: 0.25rem;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, .15);
    }

    /* Show on hover */
    .dropdown-submenu:hover .submenu-left {
        display: block;
    }

    /* Font Awesome right-arrow icon (visually points right even though it opens left) */
    .submenu-toggle::after {
        content: " \f0d9";
        /* FontAwesome left arrow */
        font-family: 'Font Awesome 5 Free';
        font-weight: 900;
        float: right;
    }
</style>