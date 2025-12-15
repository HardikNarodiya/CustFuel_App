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
            <span v-text="$t('Dashboard')"></span>
        </router-link>
    </li>

    <hr class="sidebar-divider">
    <li class="nav-item">
        <router-link class="nav-link" :to="{ name: 'status.sitestatus' }">
            <i class="fas fa-fw fa-hourglass-end"></i>
            <span v-text="$t('Status')"></span>
        </router-link>
    </li>
    <!-- Site user Means User role 4 -->


    <!-- Shift Change -->
    <!-- it is only allow to SiteUser(14052025) -->

    @if (Auth::guard('admin')->user()->User_Type == 4 ) <!-- SiteUser (usertye = 4 & UserRole = 4) -->
    <!-- Divider -->
    <hr class="sidebar-divider">
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseFour"
            aria-expanded="true" aria-controls="collapseFour">
            <!-- <i class="fas fa-fw fa-table"></i> -->
            <i class="fas fa-plus"></i>
            <span v-text="$t('Shift_Change')"></span>
        </a>
        <div id="collapseFour" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <router-link class="collapse-item" :to="{ name: 'shift.change' }">
                    <span v-text="$t('Pump_&_Tank_Readings')"> </span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'ro.manual.sale' }">
                    <span v-text="$t('Manual_Sale')"> </span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'operations.decantation' }">
                    <span v-text="$t('Offloading')"> </span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'attendant.balancing' }">
                    <span v-text="$t('Attendant_Balancing')"> </span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'final.shiftend.checkpoint' }">
                    <span v-text="$t('Shift_End')"> </span>
                </router-link>
            </div>
        </div>
    </li>
    @endif
    <hr class="sidebar-divider">
    @if (Auth::guard('admin')->user()->User_Type == 3 ) <!-- Operations Data Coordinator (usertye = 3 & UserRole = 4) -->
    <!-- Operation -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseThree"
            aria-expanded="true" aria-controls="collapseThree">
            <!-- <i class="fas fa-fw fa-table"></i> -->
            <i class="fas fa-tools"></i>
            <span v-text="$t('Operation')"></span>
        </a>
        <div id="collapseThree" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <!-- <h6 class="collapse-header">Ro Wise Reports:</h6>  -->

                <!-- Not allow For  Dealer User (But allow for (Operations Data Coordinator) User Type ) -->
                <router-link class="collapse-item" :to="{ name: 'operations.goodsreceipt' }">
                    <span v-text="$t('Goods_Receipt')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'zra.smart.invoice' }">
                    <span v-text="$t('Smart_Invoice')"></span>
                </router-link>
            </div>
        </div>
    </li>
    <hr class="sidebar-divider">
    @endif

    <!-- Operation --> <!-- Site User (UserRole = 4) -->
    <!-- @if (Auth::guard('admin')->user()->User_Type == 4 )
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseThree"
            aria-expanded="true" aria-controls="collapseThree">
            <i class="fas fa-tools"></i>
            <span v-text="$t('Operation')"></span>
        </a>
        <div id="collapseThree" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <router-link class="collapse-item" :to="{ name: 'zra.smart.invoice' }">
                    <span v-text="$t('Smart_Invoice')"></span>
                </router-link>
            </div>
        </div>
    </li>
    <hr class="sidebar-divider">
    @endif -->

    @if (Auth::guard('admin')->user()->User_Type == 3 ) <!-- Operations Data Coordinator (usertye = 3 & UserRole = 4) -->
    <!-- Approve All Pages -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseApprove"
            aria-expanded="true" aria-controls="collapseApprove">
            <!-- <i class="fas fa-fw fa-table"></i> -->
            <i class="fas fa-check-circle"></i>
            <span v-text="$t('Approve')"></span>
        </a>
        <div id="collapseApprove" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">

                <router-link class="collapse-item" :to="{ name: 'approve.offloading' }">
                    <span v-text="$t('Offloading_Approve')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'approve.shiftdata.index' }">
                    <span v-text="$t('Shift_Data_Approve')"></span>
                </router-link>
            </div>
        </div>
    </li>
    <!-- Divider -->
    <hr class="sidebar-divider">
    @endif

    <!-- Nav Item - Reports -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo"
            aria-expanded="true" aria-controls="collapseTwo">
            <i class="fas fa-fw fa-table"></i>
            <span v-text="$t('Reports')"></span>
        </a>
        <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">

                <!-- <h6 class="collapse-header">Ro Wise Reports:</h6> -->
                <router-link class="collapse-item" :to="{ name: 'report.transactions' }">
                    <span v-text="$t('Transaction_Report')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'report.dailyshift' }">
                    <span v-text="$t('Daily_Sales_Report')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'report.offloading' }">
                    <span v-text="$t('Offloading_Report')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'report.attendantwisereport' }">
                    <span v-text="$t('Attendant_Wise_Report')"></span>
                </router-link>

                <!-- this reports only show for only UserType 3 -->
                @if (Auth::guard('admin')->user()->User_Type == 3 ) <!-- Operations Data Coordinator (usertye = 3 & UserRole = 4) -->
                <router-link class="collapse-item" :to="{ name: 'report.monthreconciliation' }">
                    <span v-text="$t('Month_Recon._Report')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'report.tallysales.data' }">
                    <span v-text="$t('Tally_Sales_Report')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'report.shiftend' }">
                    <span v-text="$t('Shift_End_Report')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'report.customer.ledger' }">
                    <span v-text="$t('Customer_Ledger')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'report.goods.receipt' }">
                    <span v-text="$t('Goods_Receipt_Report')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'report.productsummary' }">
                    <span v-text="$t('Product_Summary_Report')"></span>
                </router-link>
                <!-- set user condition and modified it as required -->
                <router-link class="collapse-item" :to="{ name: 'mopchange' }">
                    <span v-text="$t('MOP_Report')"></span>
                </router-link>
                <!-- <router-link class="collapse-item" :to="{ name: 'report.customer.balance' }">
                    Customer Balance Report
                </router-link> -->
                @endif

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
        <img class="sidebar-card-illustration mb-2" style="width: 100%;" src="{{ asset('images/relcon_logo.png') }}"
            alt="Relcon">
    </div>
</ul>
<!-- End of Sidebar -->