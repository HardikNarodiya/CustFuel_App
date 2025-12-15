<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-light sidebar sidebar-dark accordion" id="accordionSidebar">
    <!-- Sidebar - Brand -->
    <router-link class="bg-white " :to="{ name: 'customer.detail' }">
   
        <div class="sidebar-brand-text mx-3"><span style="color:#03174f">CUSTOMER</span> <span style="color:grey">APPLICATION</span></div>
    </router-link>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item active">
        <!-- <h5>{{(Auth::guard('admin')->user())}}</h5> -->
        @if (Auth::guard('admin')->user()->Role_Id == 5 )
        <router-link class="nav-link" :to="{ name: 'customer.detail' }">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span v-text="$t('Dashboard')"></span>
        </router-link>
        @endif

        @if (Auth::guard('admin')->user()->Role_Id == 9 )
        <router-link class="nav-link" :to="{ name: 'formcustomer.detail' }">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span v-text="$t('Dashboard')"></span>
        </router-link>
        @endif

    </li>

    <!-- <hr class="sidebar-divider">
    <li class="nav-item">
        <router-link class="nav-link" :to="{ name: 'status.sitestatus' }">
            <i class="fas fa-fw fa-hourglass-end"></i>
            <span>Status</span>
        </router-link>
    </li> -->
    <!-- Divider -->
    <hr class="sidebar-divider">
    <li class="nav-item">
        <router-link class="nav-link" :to="{ name: 'order.create' }">
            <i class="fas fa-gas-pump"></i>
            <span v-text="$t('New_Order')"></span>
        </router-link>
    </li>

    <hr class="sidebar-divider">
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseorder" aria-expanded="true"
            aria-controls="collapseorder">
            <!-- <i class="fas fa-fw fa-table"></i> -->
            <i class="fas fa-gas-pump"></i>
            <span v-text="$t('Orders')"></span>
        </a>
        <div id="collapseorder" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <router-link class="collapse-item" :to="{ name: 'order.processing' }">
                    <span v-text="$t('Processing_Order')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'order.completed' }">
                    <span v-text="$t('Completed_Order')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'order.canceled' }">
                    <span v-text="$t('Canceled_Order')"></span>
                </router-link>
            </div>
        </div>
    </li>

    <!-- Customer Payment Part -->

    <hr class="sidebar-divider">
    <li class="nav-item">
        <router-link class="nav-link" :to="{ name: 'payment.create' }">
            <i class="fas fa-money-bill-wave"></i>
            <span v-text="$t('Payments')"></span>
        </router-link>
    </li>

    <hr class="sidebar-divider">
    <!-- Nav Item - Reports -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true"
            aria-controls="collapseTwo">
            <i class="fas fa-fw fa-table"></i>
            <span v-text="$t('Reports')"></span>
        </a>
        <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <router-link class="collapse-item" :to="{ name: 'report.customer.ledger' }">
                    <span v-text="$t('Customer_Ledger')"></span>
                </router-link>
            </div>
        </div>
    </li>
    <!-- <hr class="sidebar-divider">
    <li class="nav-item">
        <router-link class="nav-link" :to="{ name: 'password.change' }">
            <i class="fas fa-key"></i><span> Change Password</span>
        </router-link>
    </li> -->

    <hr class="sidebar-divider">
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages" aria-expanded="true"
            aria-controls="collapsePages">
            <i class="fas fa-fw fa-cog"></i>
            <span v-text="$t('Configuration')"></span>
        </a>
        <div id="collapsePages" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <!-- <h6 class="collapse-header">Manage RO Details:</h6> -->
                <router-link class="collapse-item" :to="{ name: 'authorised.summary' }">
                    <span v-text="$t('Authorised')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'oparations.vehicles' }">
                    <span v-text="$t('Vehicles_Details')"></span>
                </router-link>

            </div>
        </div>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">
    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
    <!-- Sidebar Message -->
   
</ul>
<!-- End of Sidebar -->