<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-dark sidebar sidebar-dark accordion" id="accordionSidebar">
    <!-- Sidebar - Brand -->
    <router-link class="bg-white " :to="{ name: 'authorised.detail' }">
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
        <router-link class="nav-link" :to="{ name: 'authorised.detail' }">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span v-text="$t('Dashboard')"></span>
        </router-link>
    </li>

    <!-- <hr class="sidebar-divider"> -->
    <!-- <li class="nav-item">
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
            <i class="fas fa-fw fa-table"></i>
            <!-- <i class="fas fa-gas-pump"></i> -->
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
    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">
    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
    <!-- Sidebar Message -->
    <div class="sidebar-card d-none d-lg-flex">
        <p class="text-center mb-2"><strong> <span v-text="$t('Powered_By')"></span> - </strong></p>
        <img class="sidebar-card-illustration mb-2" style="width: 100%;" src="{{ asset('images/relcon_logo.png') }}" alt="Relcon">
    </div>
</ul>
<!-- End of Sidebar -->