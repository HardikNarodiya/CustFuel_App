<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-dark sidebar sidebar-dark accordion" id="accordionSidebar">
    <!-- Sidebar - Brand -->
    <router-link class="bg-white " :to="{ name: 'dashboard.detail' }">
        <div class="sidebar-brand-icon bg-white rounded">
            <!--  rotate-n-15 -->
            <!-- <i class="fas fa-laugh-wink"></i> -->
            <img src="{{ asset('images/relcon_logo.png') }}" alt="Relcon" style="width: 100%; background-color:white;">
            {{-- <img src="{{ asset('images/logo.gif') }}" alt="Relcon" style="width: 100%;"> --}}
        </div>
        <!-- <div class="sidebar-brand-text mx-3"><span style="color:#03174f">IOCL</span> <span style="color:white">HOS</span></div> -->
        <!-- <div class="sidebar-brand-text mx-3"><img src="{{ asset('images/relcon_logo.png') }}" alt="Relcon" style="width: 125px; height: 65px;"></div> -->
    </router-link>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item active">
        <router-link class="nav-link" :to="{ name: 'dashboard.detail' }">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </router-link>
    </li>

    <hr class="sidebar-divider">
    <li class="nav-item">
        <router-link class="nav-link" :to="{ name: 'status.sitestatus' }">
            <i class="fas fa-fw fa-hourglass-end"></i>
            <span>Status</span>
        </router-link>
    </li>


    @if (Auth::guard('admin')->user()->Role_Id == 1 || Auth::guard('admin')->user()->Role_Id == 2)
    <!-- Divider -->
    <hr class="sidebar-divider">
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseThree" aria-expanded="true"
            aria-controls="collapseThree">
            <!-- <i class="fas fa-fw fa-table"></i> -->
            <i class="fas fa-tools"></i>
            <span>Operation</span>
        </a>
        <div id="collapseThree" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <!-- <h6 class="collapse-header">Ro Wise Reports:</h6>  -->
                @if (Auth::guard('admin')->user()->Role_Id == 1 || Auth::guard('admin')->user()->Role_Id == 2)
                <!-- Not allow For  Dealer User -->
                <router-link class="collapse-item" :to="{ name: 'operations.goodsreceipt' }">
                    Goods Receipt
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'pricechange' }">
                    Price Change
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'mopchange' }">
                    MOP Change
                </router-link>
                @endif
                <router-link class="collapse-item" :to="{ name: 'operations.decantation' }">
                    Offloading
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'shift.change' }">
                    Shift Change
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'attendant.balancing' }">
                    Attendant Balancing
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'ro.manual.sale' }">
                    Manual Sale
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'oparations.vehicles' }">
                    Vehicles
                </router-link>

            </div>
        </div>
    </li>
    @endif
    <!-- Only temp for manual sites ---------------------------------------------------------------------------------------->
    @if (Auth::guard('admin')->user()->Role_Id == 4)
    <hr class="sidebar-divider">
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseThree" aria-expanded="true"
            aria-controls="collapseThree">
            <!-- <i class="fas fa-fw fa-table"></i> -->
            <i class="fas fa-tools"></i>
            <span>Operation</span>
        </a>
        <div id="collapseThree" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <router-link class="collapse-item" :to="{ name: 'operations.decantation' }">
                    Offloading
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'shift.change' }">
                    Shift Change
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'attendant.balancing' }">
                    Attendant Balancing
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'ro.manual.sale' }">
                    Manual Sale
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'oparations.vehicles' }">
                    Vehicles
                </router-link>

            </div>
        </div>
    </li>
    @endif
    <!-- ---------------------------------------------------------------------------------------------------------------- -->
    @if (Auth::guard('admin')->user()->Role_Id == 5 )
    <!-- Divider -->
    <hr class="sidebar-divider">
    <li class="nav-item">
        <router-link class="nav-link" :to="{ name: 'order.create' }">
            <i class="fas fa-gas-pump"></i>
            <span>New Order</span>
        </router-link>
    </li>
    @endif

    <hr class="sidebar-divider">
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseorder" aria-expanded="true"
            aria-controls="collapseorder">
            <!-- <i class="fas fa-fw fa-table"></i> -->
            <i class="fas fa-gas-pump"></i>
            <span>Orders</span>
        </a>
        <div id="collapseorder" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                @if (Auth::guard('admin')->user()->Role_Id == 1 || Auth::guard('admin')->user()->Role_Id == 2 || Auth::guard('admin')->user()->Role_Id == 7)
                <router-link class="collapse-item" :to="{ name: 'order.create' }">
                    New Order
                </router-link>
                @endif
                <router-link class="collapse-item" :to="{ name: 'order.processing' }">
                    Processing Order
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'order.completed' }">
                    Completed Order
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'order.canceled' }">
                    Canceled Order
                </router-link>
            </div>
        </div>
    </li>
    @if(Auth::guard('admin')->user()->Role_Id == 1 ||Auth::guard('admin')->user()->Role_Id == 2)
    <hr class="sidebar-divider">
    @endif

    <!-- Customer Payment Part -->

    @if (Auth::guard('admin')->user()->Role_Id == 5)
    <hr class="sidebar-divider">
    <li class="nav-item">
        <router-link class="nav-link" :to="{ name: 'payment.create' }">
            <i class="fas fa-money-bill-wave"></i> <span>Payment</span>
        </router-link>
    </li>
    @endif
    @if (Auth::guard('admin')->user()->Role_Id == 1 ||Auth::guard('admin')->user()->Role_Id == 2)
    <li class="nav-item">
        <router-link class="nav-link" :to="{ name: 'payment.approve' }">
            <i class="fas fa-money-bill-wave"></i> <span>Payment Aprrove</span>
        </router-link>
    </li>
    @endif
    <hr class="sidebar-divider">
    <!-- Nav Item - Reports -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true"
            aria-controls="collapseTwo">
            <i class="fas fa-fw fa-table"></i>
            <span>Reports</span>
        </a>
        <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                @if (Auth::guard('admin')->user()->Role_Id == 5 )
                <router-link class="collapse-item" :to="{ name: 'report.customer.ledger' }">
                    Customer Ledger
                </router-link>
                @else

                <!-- <h6 class="collapse-header">Ro Wise Reports:</h6> -->
                <router-link class="collapse-item" :to="{ name: 'report.transactions' }">
                    Transaction Report
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'report.dailyshift' }">
                    Daily Sales Report
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'report.reconciliation' }">
                    Reconciliation Report
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'report.customer.ledger' }">
                    Customer Ledger
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'report.inventory' }">
                    Inventory Report
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'report.ttreceipt' }">
                    TT Receipt Report
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'report.alarm' }">
                    Alarm Report
                </router-link>
                <!-- <router-link class="collapse-item" :to="{ name: 'report.dailysales' }">
                    Daily Sales Report
                </router-link> -->
                <router-link class="collapse-item" :to="{ name: 'report.salessummary' }">
                    Sales Summary Report
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'report.mastersummary' }">
                    Master Data Report
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'report.tallysales' }">
                    Tally Sales Report
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'report.shiftdata' }">
                    Shift Data Report
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'report.goods.receipt' }">
                    Goods Receipt Report
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'report.offloading' }">
                    Offloading Report
                </router-link>
                <!-- <router-link class="collapse-item" :to="{ name: 'report.stamping' }">
                    Stamping Report
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'report.kmpl' }">
                    KMPL Report
                </router-link> -->
                <!-- <h6 class="collapse-header">Division Wise Reports:</h6> -->
                <!-- <router-link class="collapse-item" :to="{ name: 'report.issue' }">
                    Issue Report
                </router-link> -->
                <!-- <router-link class="collapse-item" :to="{ name: 'report.divreceipt' }">
                    Receipt Report
                </router-link>  -->
                @endif
            </div>
        </div>
    </li>

    <li class="nav-item">
        <!-- Price Approve only for admin user or Relcon -->
        @if (Auth::guard('admin')->user()->Role_Id == 1 || Auth::guard('admin')->user()->Role_Id == 2)
        <hr class="sidebar-divider">
        <router-link class="nav-link" :to="{ name: 'price.approve' }">
            <i class="fas fa-fw fa-tags"></i>
            <span>Price Approve</span>
        </router-link>
        <hr class="sidebar-divider">
        @endif
    </li>

    <!-- Heading -->
    <!-- <div class="sidebar-heading">
        Manage RO
    </div> -->

    @if (Auth::guard('admin')->user()->Role_Id == 5)
    <hr class="sidebar-divider">
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages" aria-expanded="true"
            aria-controls="collapsePages">
            <i class="fas fa-fw fa-cog"></i>
            <span>Configuration</span>
        </a>
        <div id="collapsePages" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <!-- <h6 class="collapse-header">Manage RO Details:</h6> -->
                <router-link class="collapse-item" :to="{ name: 'authorised.summary' }">
                    Authorised
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'oparations.vehicles' }">
                    Add Vehicles
                </router-link>
            </div>
        </div>
    </li>
    @endif

    @if (Auth::guard('admin')->user()->Role_Id == 1 || Auth::guard('admin')->user()->Role_Id == 2)

    <!-- Nav Item - Pages Collapse Menu -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages" aria-expanded="true"
            aria-controls="collapsePages">
            <i class="fas fa-fw fa-cog"></i>
            <span>Configuration</span>
        </a>
        <div id="collapsePages" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Manage RO Details:</h6>
                <router-link class="collapse-item" :to="{ name: 'site.summary' }">
                    Site
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'user.summary' }">
                    User
                </router-link>
                @if (Auth::guard('admin')->user()->Role_Id == 1 ||Auth::guard('admin')->user()->Role_Id == 2)
                <router-link class="collapse-item" :to="{ name: 'attendant.summary' }">
                    Attendant
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'customer.summary' }">
                    Customer
                </router-link>
                @endif
                <router-link class="collapse-item" :to="{ name: 'authorised.summary' }">
                    Authorised
                </router-link>
                <!-- <router-link class="collapse-item" :to="{ name: 'stamping.create' }">
                    Stamping
                </router-link> -->
                <!-- Page list and Role master is accessible to Relcon(SuperUser) Only -->
                @if (Auth::guard('admin')->user()->Role_Id == 1)
                <router-link class="collapse-item" :to="{ name: 'userrole.summary' }">
                    User Role
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'page.summary' }">
                    Page
                </router-link>
                @endif
            </div>
        </div>
    </li>
    @endif
    @if (Auth::guard('admin')->user()->Role_Id == 1)
    <hr class="sidebar-divider">
    <!-- Nav Item - Firmware Upload Menu -->
    <li class="nav-item">
        <router-link class="nav-link" :to="{ name: 'firmwareupload.summary' }">
            <i class="fas fa-fw fa-folder"></i>
            <span>Firmware Update</span>
        </router-link>
    </li>
    @endif
    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">
    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
    <!-- Sidebar Message -->
    <div class="sidebar-card d-none d-lg-flex">
        <p class="text-center mb-2"><strong>Powered By - </strong></p>
        <img class="sidebar-card-illustration mb-2" src="{{ asset('images/relcon_logo.png') }}" alt="Relcon">
    </div>
</ul>
<!-- End of Sidebar -->