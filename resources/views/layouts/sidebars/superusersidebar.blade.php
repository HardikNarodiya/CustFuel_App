<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-dark sidebar sidebar-dark accordion" id="accordionSidebar">
    <!-- Sidebar - Brand -->
    <router-link class="bg-white " :to="{ name: 'maindashboard.detail' }">
       
        <div class="sidebar-brand-text mx-3"><span style="color:#03174f">REFUELZ</span> <span style="color:white">HOS</span></div>
        <!-- <div class="sidebar-brand-text mx-3"><img src="{{ asset('images/relcon_logo.png') }}" alt="Relcon" style="width: 125px; height: 65px;"></div> -->
    </router-link>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item active">
        <router-link class="nav-link" :to="{ name: 'maindashboard.detail' }">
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

    <!-- Divider -->
    <hr class="sidebar-divider">
    <!-- Shift Change -->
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

    <!-- Divider -->
    <hr class="sidebar-divider">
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
                <!-- Not allow For  Dealer User -->
                <router-link class="collapse-item" :to="{ name: 'operations.goodsreceipt' }">
                    <span v-text="$t('Goods_Receipt')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'pricechange' }">
                    <span v-text="$t('Price_Change')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'mopchange' }">
                    <span v-text="$t('MOP_Change')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'ro.discount.sale' }">
                    <span v-text="$t('Discount_Sale')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'oparations.vehicles' }">
                    <span v-text="$t('Vehicles_Details')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'oparations.stocktransfer' }">
                    <span v-text="$t('Stock_Transfer')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'customer.upload' }">
                    <span v-text="$t('Customer_Upload')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'zra.smart.invoice' }">
                    <span v-text="$t('Smart_Invoice')"></span>
                </router-link>
            </div>
        </div>
    </li>

    <!-- Orders -->
    <hr class="sidebar-divider">
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseorder"
            aria-expanded="true" aria-controls="collapseorder">
            <!-- <i class="fas fa-fw fa-table"></i> -->
            <i class="fas fa-gas-pump"></i>
            <span v-text="$t('Orders')"></span>
        </a>
        <div id="collapseorder" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <router-link class="collapse-item" :to="{ name: 'order.create' }">
                    <span v-text="$t('New_Order')"></span>
                </router-link>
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
        <hr class="sidebar-divider">
    <!-- MDU Details Part -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseMDU"
            aria-expanded="true" aria-controls="collapseMDU">
            <i class="fas fa-fw fa-cog"></i>
            <span>MDU Details</span>
        </a>
        <div id="collapseMDU" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Manage MDU Details:</h6>
                <router-link class="collapse-item" :to="{ name: 'mducustomer.create' }">
                    MDU Customer
                </router-link>
            </div>
        </div>
    </li>
    <!-- MDU Details Part -->

    <!-- Customer Payment Part -->
    <hr class="sidebar-divider">
    <!-- <li class="nav-item">
        <router-link class="nav-link" :to="{ name: 'payment.create' }">
            <i class="fas fa-money-bill-wave"></i> <span v-text="$t('Payment')"></span>
        </router-link>
    </li> -->
    <li class="nav-item">
        <router-link class="nav-link" :to="{ name: 'payment.create' }">
            <i class="fas fa-money-bill-wave"></i>
            <span v-text="$t('Payments')"></span>
        </router-link>
    </li>
    <hr class="sidebar-divider">

    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsemdu"
            aria-expanded="true" aria-controls="collapsemdu">
            <i class="nav-icon fas fa-truck"></i>
            <!-- <span v-text="$t('MDU')"></span> -->
            <span v-text="$t('Fuel_on_wheels')"></span>

        </a>
        <div id="collapsemdu" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <router-link class="collapse-item" :to="{ name: 'mdu.mduindex' }">
                    <span v-text="$t('Bowser')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'mdu.mducustomer.index' }">
                    <span v-text="$t('Bowser_Customer')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'mdu.mducustvehicle.index' }">
                    <span v-text="$t('Bowser_Vehicle')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'mdu.mduorder' }">
                    <span v-text="$t('Bowser_Orders')"></span>
                </router-link>
            </div>
        </div>
    </li>

    <hr class="sidebar-divider">
    <!-- Nav Item - Reports -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo"
            aria-expanded="true" aria-controls="collapseTwo">
            <i class="fas fa-fw fa-table"></i>
            <!-- <span>{{ __('Reports') }}</span> -->
            <span v-text="$t('Reports')"></span>
        </a>
        <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <router-link class="collapse-item" :to="{ name: 'report.customer.ledger' }">
                    <span v-text="$t('Customer_Ledger')"></span>
                </router-link>
                <!-- <h6 class="collapse-header">Ro Wise Reports:</h6> -->
                <router-link class="collapse-item" :to="{ name: 'report.transactions' }">
                    <span v-text="$t('Transaction_Report')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'report.dailyshift' }">
                    <span v-text="$t('Daily_Sales_Report')"></span>
                </router-link>
                <!-- recon. report is woeking but the don't wat it now -->
                <router-link class="collapse-item" :to="{ name: 'report.reconciliation' }">
                    <span v-text="$t('Reconciliation_Report')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'report.monthreconciliation' }">
                    <span v-text="$t('Month_Recon._Report')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'report.inventory' }">
                    <span v-text="$t('Inventory_Report')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'report.hourlyinventory' }">
                    <span v-text="$t('Hourly_Inventory_Report')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'report.ttreceipt' }">
                    <span v-text="$t('TT_Receipt_Report')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'report.alarm' }">
                    <span v-text="$t('Alarm_Report')"></span>
                </router-link>
                <!-- <router-link class="collapse-item" :to="{ name: 'report.dailysales' }">
                    Daily Sales Report
                </router-link> -->
                <router-link class="collapse-item" :to="{ name: 'report.salessummary' }">
                    <span v-text="$t('Sales_Summary_Report')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'report.mastersummary' }">
                    <span v-text="$t('Master_Data_Report')"></span>
                </router-link>
                <!-- Old Tally Sales Data Report (Data fetch from DB) -->
                <router-link class="collapse-item" :to="{ name: 'report.tallysales' }">
                    <span v-text="$t('Tally_Sales_Report_DB')"></span>
                </router-link>
                <!-- New Tally Sales Data Report (Data Fetch From Trx table) -->
                <router-link class="collapse-item" :to="{ name: 'report.tallysales.data' }">
                    <span v-text="$t('Tally_Sales_Report_TRX')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'report.shiftdata' }">
                    <span v-text="$t('Shift_Data_Report')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'report.goods.receipt' }">
                    <span v-text="$t('Goods_Receipt_Report')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'report.offloading' }">
                    <span v-text="$t('Offloading_Report')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'report.productsummary' }">
                    <span v-text="$t('Product_Summary_Report')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'report.shiftend' }">
                    <span v-text="$t('Shift_End_Report')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'report.customer.balance' }">
                    <span v-text="$t('Customer_Balance_Report')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'report.dailysalessummary' }">
                    <span v-text="$t('Daily_Sales_Summary')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'report.attendantwisereport' }">
                    <span v-text="$t('Attendant_Wise_Report')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'report.paymentstatusreport' }">
                    <span v-text="$t('Payment_Status_Report')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'report.mtdsummaryreport' }">
                    <span v-text="$t('MTD_Summary_Report')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'report.irregulartrx' }">
                    IrregularTrxReport
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'report.audittrails' }">
                    <span v-text="$t('Audit_Trails_Report')"></span>
                </router-link>

            </div>
        </div>
    </li>

    <!-- Divider -->
                <hr class="sidebar-divider">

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
                <!-- <h6 class="collapse-header">Ro Wise Reports:</h6>  -->
                <!-- Not allow For  Dealer User -->
                <router-link class="collapse-item" :to="{ name: 'approve.payment' }">
                    <span v-text="$t('Payment_Aprrove')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'approve.price' }">
                    <span v-text="$t('Price_Approve')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'approve.offloading' }">
                    <span v-text="$t('Offloading_Approve')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'approve.shiftdata.index' }">
                    <span v-text="$t('Shift_Data_Approve')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'approve.finance' }">
                    <span v-text="$t('Finance_Approve')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'registration.approve' }">
                    <span v-text="$t('Registration_Approve')"></span>
                </router-link>
            </div>
        </div>
    </li>

    <hr class="sidebar-divider">
    <!-- Heading -->
    <!-- <div class="sidebar-heading">
        Manage RO
    </div> -->


    <!-- Nav Item - Pages Collapse Menu -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages"
            aria-expanded="true" aria-controls="collapsePages">
            <i class="fas fa-fw fa-cog"></i>
            <span v-text="$t('Configuration')"></span>
        </a>
        <div id="collapsePages" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header"><span v-text="$t('Manage_RO_Details')"></span>:</h6>
                <router-link class="collapse-item" :to="{ name: 'site.summary' }">
                    <span v-text="$t('Site')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'user.summary' }">
                    <span v-text="$t('User')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'attendant.summary' }">
                    <span v-text="$t('Attendant')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'customer.summary' }">
                    <span v-text="$t('Customer')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'authorised.summary' }">
                    <span v-text="$t('Authorised')"></span>
                </router-link>
                <!-- <router-link class="collapse-item" :to="{ name: 'oparations.vehicles' }">
                    Add Vehicles
                </router-link> -->
                <!-- Page list and Role master is accessible to Relcon(SuperUser) Only -->
                <router-link class="collapse-item" :to="{ name: 'userrole.summary' }">
                    <span v-text="$t('User_Role')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'page.summary' }">
                    <span v-text="$t('Page')"></span>
                </router-link>
                <router-link class="collapse-item" :to="{ name: 'page.maintenance' }">
                    <span v-text="$t('Maintenance')"></span>
                </router-link>

            </div>
        </div>
    </li>
    <hr class="sidebar-divider">

    <!-- Modification Page -->
    <li class="nav-item">
        <!-- <hr class="sidebar-divider"> -->
        <router-link class="nav-link" :to="{ name: 'modification.page' }">
            <i class="fas fa-tools"></i>
            <span v-text="$t('Modification')"></span>
        </router-link>
    </li>
    <hr class="sidebar-divider">
    <!-- Nav Item - Firmware Upload Menu -->
    <li class="nav-item">
        <router-link class="nav-link" :to="{ name: 'firmwareupload.summary' }">
            <i class="fas fa-fw fa-folder"></i>
            <span v-text="$t('Firmware_Update')"></span>
        </router-link>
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
