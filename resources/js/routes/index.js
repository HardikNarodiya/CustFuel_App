import Vue from "vue";
import VueRouter from "vue-router";
//import Dashboard from '../components/dashboard/DataAnalysis.vue';
import mainDashboardIndex from "../components/Dashboard/MainComponent.vue";
import CustomerDashboardIndex from "../components/Dashboard/CustomerComponent.vue";
import FormCustomerDashboardIndex from "../components/Dashboard/FormCustomerComponent.vue";
import AuthorisedDashboardIndex from "../components/Dashboard/AuthorisedComponent.vue";
import DashboardIndex from "../components/Dashboard/IndexComponent.vue";

import ProductIndex from "../components/Product/IndexComponent.vue";
import ProductCreate from "../components/Product/CreateComponent.vue";
import ProductEdit from "../components/Product/UpdateComponent.vue";
import ProductRestore from "../components/Product/RestoreComponent.vue";
// import UserIndex from "../components/User/IndexComponent.vue";
//Forbidden
import UnauthorizeAccess from "../components/Extra/UnauthorizeAccess.vue";
//Reports
import Transactions from "../components/Reports/TransactionReport.vue";
import InvetoryReport from "../components/Reports/InventoryReport.vue";
import HourlyInvetoryReport from "../components/Reports/HourlyInvetoryReport.vue";
import TTReceiptReport from "../components/Reports/TTReceiptReport.vue";
import AlarmReport from "../components/Reports/AlarmReport.vue";
import DailysalesReport from "../components/Reports/DailysalesReport.vue";
import DailyshiftReport from "../components/Reports/DailyshiftReport.vue";
import SalesSummaryReport from "../components/Reports/SalesSummaryReport";
import MasterReport from "../components/Reports/MasterReport";
import ReconciliationReport from "../components/Reports/ReconciliationReport.vue";
import MonthReconciliationReport from "../components/Reports/MonthReconciliationReport.vue";
import SiteStatusReport from "../components/Reports/SiteStatus.vue";
import SiteStatusIndex from "../components/Reports/IndexStatus.vue";
import StampingReport from "../components/Reports/StampingReport.vue";
import IssueReport from "../components/Reports/Divisionwise_Reports/IssueReport.vue";
import DivReceiptReport from "../components/Reports/Divisionwise_Reports/ReceiptReport.vue";
import KmplReport from "../components/Reports/KmplReport.vue";
import IrregularTrxReport from "../components/Reports/IrregularTrxReport.vue";
//Config
//site
import SiteIndex from "../components/Config/Site/IndexComponent.vue";
import SiteCreate from "../components/Config/Site/CreateComponent.vue";
import SiteEdit from "../components/Config/Site/UpdateComponent.vue";
import ConfigIndex from "../components/Config/IndexConfig.vue";
//tank
import TankIndex from "../components/Config/Tank/IndexTank.vue";
import TankCreate from "../components/Config/Tank/CreateTank.vue";
import TankEdit from "../components/Config/Tank/UpdateTank.vue";
//tank chart upload
import TankChartUpload from "../components/Config/Tank/UploadTankChart.vue";
//dispenser
import DispenserIndex from "../components/Config/Dispenser/IndexDispenser.vue";
import DispenserCreate from "../components/Config/Dispenser/CreateDispenser.vue";
import DispenserEdit from "../components/Config/Dispenser/UpdateDispenser.vue";
//user role-
import UserroleIndex from "../components/Config/Userrole/IndexRole.vue";
import UserroleEdit from "../components/Config/Userrole/UpdateRole.vue";
//page permission
import PagePermissionIndex from "../components/Config/Userrole/IndexPagePermission.vue";
//user -
import UserIndex from "../components/Config/User/IndexUser.vue";
import UserCreate from "../components/Config/User/CreateUser.vue";
import UserEdit from "../components/Config/User/UpdateUser.vue";
import SitePermissionIndex from "../components/Config/User/IndexSitePermission.vue";
//Attendant
import AttendantIndex from "../components/Config/User/AttendantIndex.vue";
import AttendantCreate from "../components/Config/User/CreateAttendant.vue";
import AttendantEdit from "../components/Config/User/UpdateAttendant.vue";

//page
import PageIndex from "../components/Config/Page/IndexPage.vue";
import PageCreate from "../components/Config/Page/CreatePage.vue";
import PageEdit from "../components/Config/Page/UpdatePage.vue";
//interlock
import InterlockIndex from "../components/Interlock/IndexInterlock.vue";
//upload firmware
import UploadFirmwareIndex from "../components/FirmwareUpload/IndexUpload";
//Stamping
import StampingCreate from "../components/Config/Stamping/CreateStamping.vue";

// Price Change
import PriceChange from "../components/PriceChange/PriceChange.vue";

//Operations
import GoodsReceipt from "../components/Operations/GoodsReceipt.vue";
//decantation
import Decantation from "../components/Operations/Decantation.vue";
// import { component } from "vue/types/umd";

//Price Approve
import PriceApprove from "../components/Approve/PriceApprove.vue";
//Tally sales Report (Old one fetch from Tallytable )
import TallySalesReport from "../components/Reports/TallyReport/TallySalesReport.vue";
//Tally sales Report (New one fetch from Calculation of trx )(03022025)
import TallySalesDataReport from "../components/Reports/TallyReport/TallyDataSalesReport.vue";
//Shift Data Report
import ShiftDataReport from "../components/Reports/ShiftDataReport.vue";
//Goods Receipt Report
import GoodsReceiptReport from "../components/Reports/GoodsReceiptReport.vue";

//Shift change
import ShiftChange from "../components/Operations/ShiftChange.vue";
import ShiftEndManual from "../components/Operations/ShiftEndManual.vue";
//Attendant Balancing
import AttendantBalancing from "../components/Operations/AttendantBalancing.vue";
//Offloading (Deccandation) report
import OffloadingReport from "../components/Reports/OffloadingReport.vue";
//Customer
import CustomerList from "../components/Config/Customer/IndexCustomer.vue";
import CustomerCreate from "../components/Config/Customer/CreateCustomer.vue";
import CustomerUpdate from "../components/Config/Customer/UpdateCustomer.vue";
//Customer
import AuthorisedList from "../components/Config/Authorised/IndexAuthorised.vue";
import AuthorisedCreate from "../components/Config/Authorised/CreateAuthorised.vue";
import AuthorisedUpdate from "../components/Config/Authorised/UpdateAuthorised.vue";
//Order
//new order
import OrderGenerate from "../components/Order/CreateOrder.vue";
//canceled order
import CanceledOrder from "../components/Order/CanceledOrder.vue";
//completed order
import CompletedOrder from "../components/Order/CompleteOrder.vue";
//processing order
import ProcessingOrder from "../components/Order/ProcessingOrder.vue";
//update order
import OrderEdit from "../components/Order/UpdateOrder.vue";
//generate invoice
import GenerateInvoicePage from "../components/Order/GenerateInvoice.vue";

//Mop Change
import MopChnage from "../components/Operations/MOPChange.vue";
// Ro Manual Sale
import RoManualSale from "../components/Operations/RoManualSale.vue";

//operation - vehicles
import Vehicles from "../components/Config/Vehicle/Vehicles.vue";
import VehicleCreate from "../components/Config/Vehicle/CreateVehicle.vue";
import VehicleUpdate from "../components/Config/Vehicle/UpdateVehicle.vue";

//Customer do Payment
import CustomerPayment from "../components/Config/Payment/CreatePayment.vue";
//Admin approve payment page
import PaymentApprove from "../components/Approve/PaymentApprove.vue";
//Customer Ledger Report
import CustomerLedgerReport from "../components/Reports/Customer/CustomerLedgerReport.vue";
//only allow supperuser/admin maintenance
import MaintenancePage from "../components/Config/MaintenancePage.vue";
//Audit Trails Report
import AuditTrailsReport from "../components/Reports/AuditTrailsReport.vue";
//discount sale
import RoDiscountSale from "../components/Operations/RoDiscountSale.vue";
import ProductSummaryReport from "../components/Reports/ProductSummaryReport.vue";
//Modification Page
import ModificationPage from "../components/Modification/ModificationPage.vue";
//Transaction Modification
import TransactionModification from "../components/Modification/TransactionModification.vue";

import CustomerUploadExcel from "../components/Operations/Customerexcel.vue";
//Shift End Report
//import ShiftEndReport from "../components/Reports/ShiftEndReport.vue";
//Final Shift End(Shiftend Points Validates)
import FinalShiftEndPage from "../components/Operations/FinalShiftClose.vue";
//Offloading Approve
import OffloadingApprove from "../components/Approve/OffloadingApprove.vue";

//Report -Customer Balance Report
import CustomerBalanceReport from "../components/Reports/Customer/CustomerBalanceReport.vue";
//shift Approve
import ShiftVerifyIndex from "../components/Approve/ShiftVerifyIndex.vue";
import ShiftDataApprove from "../components/Approve/ShiftDataApprove.vue";
//Shift Modification
import ShiftModification from "../components/Modification/ShiftModification.vue";
//Daily Sales Summary Report
import DailySalesSummaryReport from "../components/Reports/DailySalesSummaryReport.vue";
//Change Password (customer)
import ChangePassword from "../components/Config/ChangePassword.vue";
//Pump - Modification
import PumpModification from "../components/Modification/PumpModification.vue";

//Tank- Modification
import TankModification from "../components/Modification/TankModification.vue";

//Stock Transfer
import StockTransfer from "../components/Stock/StockTransfer.vue";
// Report - Attemdamt Wise Report
import AttendantWiseReport from "../components/Reports/AttendantWiseReport.vue";
//Report - Payment Status Report
import PaymentStatusReport from "../components/Reports/PaymentStatusReport.vue";
//Report - MTD Summary Report
import MTDSummaryReport from "../components/Reports/MTDSummaryReport.vue";

//Modification - Offloading Modification
import OffloadingModification from "../components/Modification/OffloadingModification.vue";

//Finance Approve
import FinanceApprove from "../components/Approve/FinanceApprove.vue";

//Registration Approve
import RegistrationApprove from "../components/Approve/RegistrationApprove.vue";
// MDU Special
// ******************************************************************************************************
// MDU
import MDUIndex from "../components/MDU_Special/Mdu/MDUIndex.vue";
import MDUCreate from "../components/MDU_Special/Mdu/MDUCreate.vue";
import MDUUpdate from "../components/MDU_Special/Mdu/MDUUpdate.vue";
// MDU Customer
import MDUCustomerIndex from "../components/MDU_Special/Mdu_Customer/MDUCustomerIndex.vue";
import MDUCustomerCreate from "../components/MDU_Special/Mdu_Customer/MDUCustomerCreate.vue";
import MDUCustomerUpdate from "../components/MDU_Special/Mdu_Customer/MDUCustomerUpdate.vue";
// MDU Cust. Vehicle
import MDUCustVehicleIndex from "../components/MDU_Special/Mdu_CustVehicle/MDUCustVehicleIndex.vue";
import MDUCustVehicleCreate from "../components/MDU_Special/Mdu_CustVehicle/MDUCustVehicleCreate.vue";
import MDUCustVehicleUpdate from "../components/MDU_Special/Mdu_CustVehicle/MDUCustVehicleUpdate.vue";
//MDU Order
import MDUOrderIndex from "../components/MDU_Special/Mdu_Order/MDU_OrderIndex.vue";

//automation - modification - tank
import AutoTankModification from "../components/Modification/AutoTankModification.vue";
//automation - modification - pump
import AutoPumpModification from "../components/Modification/AutoPumpModification.vue";

// ******************************************************************************************************

//ZRA Smart Invoice Generate
import SmartInvoiceGenerate from "../components/Operations/SmartInvoiceGenerate.vue";

Vue.use(VueRouter);
const routes = [
    //Paths Here
    // { path: '/dashboard', component: Dashboard, name: 'owner.dashboard' },
    //SuperUser
    {
        path: "/Maindasboard/detail",
        component: mainDashboardIndex,
        name: "maindashboard.detail",
    },
    //Customer
    {
        path: "/Customerdasboard/detail",
        component: CustomerDashboardIndex,
        name: "customer.detail",
    },
    //FormCustomer
    {
        path: "/formCustomerdasboard/detail",
        component: FormCustomerDashboardIndex,
        name: "formcustomer.detail",
    },
    //Authorised
    {
        path: "/Authoriseddasboard/detail",
        component: AuthorisedDashboardIndex,
        name: "authorised.detail",
    },
    //All other then above condition
    {
        path: "/dasboard/detail",
        component: DashboardIndex,
        name: "dashboard.detail",
    },
    // Not in use
    {
        path: "/product/summary",
        component: ProductIndex,
        name: "product.summary",
    },
    {
        path: "/product/create",
        component: ProductCreate,
        name: "product.create",
    },
    {
        path: "/product/edit/:id",
        component: ProductEdit,
        name: "product.edit",
    },
    {
        path: "/product/restore",
        component: ProductRestore,
        name: "product.restore",
    },
    {
        path: "/unauthorize",
        component: UnauthorizeAccess,
        name: "unauthorize",
    },
    {
        path: "/transactions",
        component: Transactions,
        name: "report.transactions",
    },
    {
        path: "/inventoryreport",
        component: InvetoryReport,
        name: "report.inventory",
    },
    {
        path: "/hourlyinventoryreport",
        component: HourlyInvetoryReport,
        name: "report.hourlyinventory",
    },
    {
        path: "/ttreceiptreport",
        component: TTReceiptReport,
        name: "report.ttreceipt",
    },
    {
        path: "/alarmreport",
        component: AlarmReport,
        name: "report.alarm",
    },
    {
        path: "/dailysales",
        component: DailysalesReport,
        name: "report.dailysales",
    },
    {
        path: "/dailyshift",
        component: DailyshiftReport,
        name: "report.dailyshift",
    },
    {
        path: "/salessummary",
        component: SalesSummaryReport,
        name: "report.salessummary",
    },
    {
        path: "/mastersummary",
        component: MasterReport,
        name: "report.mastersummary",
    },
    {
        path: "/reconciliationreport",
        component: ReconciliationReport,
        name: "report.reconciliation",
    },
    {
        path: "/monthreconciliationreport",
        component: MonthReconciliationReport,
        name: "report.monthreconciliation",
    },
    {
        path: "/stampingreport",
        component: StampingReport,
        name: "report.stamping",
    },
    {
        path: "/kmplreport",
        component: KmplReport,
        name: "report.kmpl",
    },
    {
        path: "/issuereport",
        component: IssueReport,
        name: "report.issue",
    },
    {
        path: "/divreceiptreport",
        component: DivReceiptReport,
        name: "report.divreceipt",
    },
    {
        path: "/irregulartrxreport",
        component: IrregularTrxReport,
        name: "report.irregulartrx",
    },
    {
        path: "/site/status",
        component: SiteStatusReport,
        name: "status.sitestatus",
    },
    {
        path: "/status/summary/:id",
        component: SiteStatusIndex,
        name: "status.summary",
    },
    {
        path: "/site/summary",
        component: SiteIndex,
        name: "site.summary",
    },
    {
        path: "/site/create",
        component: SiteCreate,
        name: "site.create",
    },
    {
        path: "/site/edit/:id",
        component: SiteEdit,
        name: "site.edit",
    },
    {
        path: "/tank/summary",
        component: TankIndex,
        name: "tank.summary",
    },
    {
        path: "/config/summary/:id",
        component: ConfigIndex,
        name: "config.summary",
    },
    {
        path: "/tank/create/:id",
        component: TankCreate,
        name: "tank.create",
    },
    {
        path: "/tankchart/upload/:id",
        component: TankChartUpload,
        name: "tankchart.upload",
    },
    {
        path: "/tank/edit/:id",
        component: TankEdit,
        name: "tank.edit",
    },
    {
        path: "/dispenser/summary",
        component: DispenserIndex,
        name: "dispenser.summary",
    },
    {
        path: "/dispenser/create/:id",
        component: DispenserCreate,
        name: "dispenser.create",
    },
    {
        path: "/dispenser/edit/:id",
        component: DispenserEdit,
        name: "dispenser.edit",
    },
    {
        path: "/userrole/summary",
        component: UserroleIndex,
        name: "userrole.summary",
    },
    {
        path: "/userrole/edit/:id",
        component: UserroleEdit,
        name: "userrole.edit",
    },
    {
        path: "/pagepermission/summary/:id",
        component: PagePermissionIndex,
        name: "pagepermission.summary",
    },
    {
        path: "/user/summary",
        component: UserIndex,
        name: "user.summary",
    },
    // Attendant
    {
        path: "/attendant/summary",
        component: AttendantIndex,
        name: "attendant.summary",
    },
    {
        path: "/user/create",
        component: UserCreate,
        name: "user.create",
    },
    {
        path: "/attendant/create",
        component: AttendantCreate,
        name: "attendant.create",
    },
    {
        path: "/sitepermission/summary/:id",
        component: SitePermissionIndex,
        name: "sitepermission.summary",
    },
    {
        path: "/user/edit/:id",
        component: UserEdit,
        name: "user.edit",
    },
    {
        path: "/attendant/edit/:id",
        component: AttendantEdit,
        name: "attendant.edit",
    },
    {
        path: "/page/summary",
        component: PageIndex,
        name: "page.summary",
    },
    {
        path: "/page/create",
        component: PageCreate,
        name: "page.create",
    },
    {
        path: "/page/edit/:id",
        component: PageEdit,
        name: "page.edit",
    },
    {
        path: "/interlock/summary",
        component: InterlockIndex,
        name: "interlock.summary",
    },
    {
        path: "/firmwareupload/summary",
        component: UploadFirmwareIndex,
        name: "firmwareupload.summary",
    },
    {
        path: "/stamping/create",
        component: StampingCreate,
        name: "stamping.create",
    },
    //Price change
    {
        path: "/pricechange",
        component: PriceChange,
        name: "pricechange",
    },
    //operations
    {
        path: "/operations/goodsreceipt",
        component: GoodsReceipt,
        name: "operations.goodsreceipt",
    },
    //Price Approve
    {
        path: "/approve/price",
        component: PriceApprove,
        name: "approve.price",
    },
    //Tally sales Report
    {
        path: "/tally/sales",
        component: TallySalesReport,
        name: "report.tallysales",
    },
    //Tally sales Data Report (03022025)
    {
        path: "/tally-data/sales",
        component: TallySalesDataReport,
        name: "report.tallysales.data",
    },
    //Shift Data Report
    {
        path: "/report/shiftdata",
        component: ShiftDataReport,
        name: "report.shiftdata",
    },
    //Goods Receipt Report
    {
        path: "/report/goods-receipt",
        component: GoodsReceiptReport,
        name: "report.goods.receipt",
    },
    //operations - decantation
    {
        path: "/operations/decantation",
        component: Decantation,
        name: "operations.decantation",
    },

    //Shift change
    {
        path: "/shift/change",
        component: ShiftChange,
        name: "shift.change",
    },
    {
        path: "/manual/shift/end/:id/:Site_Id",
        component: ShiftEndManual,
        name: "manual.shift.end",
    },
    //AttendantBalancing
    {
        path: "/attendant-balancing",
        component: AttendantBalancing,
        name: "attendant.balancing",
    },
    //offloading Report(Decandation)
    {
        path: "/report/offloading",
        component: OffloadingReport,
        name: "report.offloading",
    },
    // Customer
    {
        path: "/customer/summary",
        component: CustomerList,
        name: "customer.summary",
    },
    {
        path: "/customer/create",
        component: CustomerCreate,
        name: "customer.create",
    },
    {
        path: "/customer/edit/:id",
        component: CustomerUpdate,
        name: "customer.edit",
    },
    //Authorised
    {
        path: "/authorised/summary",
        component: AuthorisedList,
        name: "authorised.summary",
    },
    {
        path: "/authorised/create",
        component: AuthorisedCreate,
        name: "authorised.create",
    },
    {
        path: "/authorised/edit/:id",
        component: AuthorisedUpdate,
        name: "authorised.edit",
    },
    //Order
    {
        path: "/order/create",
        component: OrderGenerate,
        name: "order.create",
    },
    //MOP Change
    {
        path: "/mop-change",
        component: MopChnage,
        name: "mopchange",
    },
    //Ro Manual Sale
    {
        path: "/ro/manual-sale",
        component: RoManualSale,
        name: "ro.manual.sale",
    },
    //vehicles
    {
        path: "/vehicles/summary",
        component: Vehicles,
        name: "oparations.vehicles",
    },
    {
        path: "/vehicles/create",
        component: VehicleCreate,
        name: "vehicle.create",
    },
    {
        path: "/vehicles/update/:id",
        component: VehicleUpdate,
        name: "vehicle.edit",
    },
    //Stock Transfer
    {
        path: "/stock/transfer",
        component: StockTransfer,
        name: "oparations.stocktransfer",
    },
    //customer do Payment
    {
        path: "/payment/create",
        component: CustomerPayment,
        name: "payment.create",
    },
    //Admin Approve Payment
    {
        path: "/approve/payment",
        component: PaymentApprove,
        name: "approve.payment",
    },
    //customer ledger report
    {
        path: "/report/customer-ledger",
        component: CustomerLedgerReport,
        name: "report.customer.ledger",
    },
    //order - canceled order
    {
        path: "/order/cancel",
        component: CanceledOrder,
        name: "order.canceled",
    },
    //order - completed order
    {
        path: "/order/completed",
        component: CompletedOrder,
        name: "order.completed",
    },
    //order - processing order
    {
        path: "/order/processing",
        component: ProcessingOrder,
        name: "order.processing",
    },
    //order- edit order
    {
        path: "/order/edit/:id",
        component: OrderEdit,
        name: "order.edit",
    },
    //order - generate invoice
    {
        path: "/order/generate-invoice",
        component: GenerateInvoicePage,
        name: "generate.invoice",
    },
    //only allow supperuser/admin maintenance
    {
        path: "/page/maintenance",
        component: MaintenancePage,
        name: "page.maintenance",
    },
    //Report - Audit Trails Report
    {
        path: "/audittrails",
        component: AuditTrailsReport,
        name: "report.audittrails",
    },
    //Ro Discount Sale
    {
        path: "/ro-discountsale",
        component: RoDiscountSale,
        name: "ro.discount.sale",
    },
    //Report - Product Summary Report
    {
        path: "/productsummary",
        component: ProductSummaryReport,
        name: "report.productsummary",
    },
    //Modification Page
    {
        path: "/modification-page",
        component: ModificationPage,
        name: "modification.page",
    },
    //Transaction Modification
    {
        path: "/transaction-modification",
        component: TransactionModification,
        name: "transaction.modification",
    },
    //Customer Upload
    {
        path: "/excel/upload",
        component: CustomerUploadExcel,
        name: "customer.upload",
    },
   // Report - Shift End Report
    // {
    //     path: "/shiftend",
    //     component: ShiftEndReport,
    //     name: "report.shiftend",
    // },
   // ShiftEnd - Final Where ValidatesPoints
    {
        path: "/final-shiftend/checkpoint",
        component: FinalShiftEndPage,
        name: "final.shiftend.checkpoint",
    },
    //Offloading Approve
    {
        path: "/approve/offloading",
        component: OffloadingApprove,
        name: "approve.offloading",
    },
    //Report - Customer Balance
    {
        path: "/report/customer-balance",
        component: CustomerBalanceReport,
        name: "report.customer.balance",
    },
    //Approve - ShiftData
    {
        path: "/approve/shift-data/index",
        component: ShiftVerifyIndex,
        name: "approve.shiftdata.index",
    },
    {
        path: "/approve/shift-data",
        component: ShiftDataApprove,
        name: "approve.shiftdata",
    },
    //Shift Modification
    {
        path: "/shift-modification",
        component: ShiftModification,
        name: "shift.modification",
    },
    //Daily Sales Summary Report
    {
        path: "/report/summary/dailysales",
        component: DailySalesSummaryReport,
        name: "report.dailysalessummary",
    },
    //Password change (customer)
    {
        path: "/password/change",
        component: ChangePassword,
        name: "password.change",
    },
    //Pump - Modification
    {
        path: "/pump-modification",
        component: PumpModification,
        name: "pump.modification",
    },
    //Tank - Modification
    {
        path: "/tank-modificaton",
        component: TankModification,
        name: "tank.modification",
    },
    //Report - Attendant Wise Report
    {
        path: "/attendant-wise-report",
        component: AttendantWiseReport,
        name: "report.attendantwisereport",
    },
    //Report - Payment Status Report
    {
        path: "/payment-status-report",
        component: PaymentStatusReport,
        name: "report.paymentstatusreport",
    },
    //Report - MTD Summary Report
    {
        path: "/mtd/summary/report",
        component: MTDSummaryReport,
        name: "report.mtdsummaryreport",
    },
    //Modification - Offloading Modification
    {
        path: "/offloading-modification",
        component: OffloadingModification,
        name: "offloading.modification",
    },
    //Approve - Finance
    {
        path: "/approve/finance",
        component: FinanceApprove,
        name: "approve.finance",
    },
    // Registation Approve
    {
        path: "/registration/approve",
        component: RegistrationApprove,
        name: "registration.approve",
    },
    // MDU(Bowser) Special
    // ******************************************************************************************************
    // MDU(Bowser)
    {
        path: "/Bowser/mdu-index",
        component: MDUIndex,
        name: "mdu.mduindex",
    },
    {
        path: "/Bowser/mdu-create",
        component: MDUCreate,
        name: "mdu.mducreate",
    },
    {
        path: "/Bowser/mdu-update",
        component: MDUUpdate,
        name: "mdu.mduupdate",
    },
    // MDU(Bowser) Customer
    {
        path: "/Bowser/mdu-customer-index",
        component: MDUCustomerIndex,
        name: "mdu.mducustomer.index",
    },
    {
        path: "/Bowser/mdu-customer-create",
        component: MDUCustomerCreate,
        name: "mdu.mducustomer.create",
    },
    {
        path: "/Bowser/mdu-customer-update",
        component: MDUCustomerUpdate,
        name: "mdu.mducustomer.update",
    },
    // MDU(Bowser) Cust.Vehicle
    {
        path: "/Bowser/mdu-custvehicle-index",
        component: MDUCustVehicleIndex,
        name: "mdu.mducustvehicle.index",
    },
    {
        path: "/Bowser/mdu-custvehicle-create",
        component: MDUCustVehicleCreate,
        name: "mdu.mducustvehicle.create",
    },
    {
        path: "/Bowser/mdu-custvehicle-update",
        component: MDUCustVehicleUpdate,
        name: "mdu.mducustvehicle.update",
    },
    // MDU(Bowser) Order
    {
        path: "/Bowser/mdu-order",
        component: MDUOrderIndex,
        name: "mdu.mduorder",
    },
    // ==========================================================================
    //ZRA Smart Invoice Generate
    {
        path: "/ZRA/smart-invoice",
        component: SmartInvoiceGenerate,
        name: "zra.smart.invoice",
    },
    //Modification - Automation - Tank Modification
    {
        path: "/auto/tankmodification",
        component: AutoTankModification,
        name: "autotank.modification",
    },
    //Modification - Automation - Pump Modification
    {
        path: "/auto/pumpmodification",
        component: AutoPumpModification,
        name: "autopump.modification",
    },
];

// export default new VueRouter({
//     mode: "history",
//     base: "relcon",
//     routes,
// });

const router = new VueRouter({
    mode: "history",
    base: "relcon", // Base URL of your app
    routes,
    scrollBehavior(to, from, savedPosition) {
        if (savedPosition) {
            return savedPosition;
        } else {
            return { x: 0, y: 0 };
        }
    },
});

router.beforeEach((to, from, next) => {
    // Check if the target route exists
    const hasRoute = router.getRoutes().some((route) => route.name === to.name);

    if (hasRoute) {
        if (to.name !== null) {
            // Store the last visited route before navigation
            localStorage.setItem("lastRoute", to.fullPath);
            // console.log("Route match.");
            next(); // Proceed to the route
        } else {
            console.log("Route name is null.");
            next(false); // Stop navigation if route name is null
        }
    } else {
        console.log("Route does not exist.");
        // Stop navigation if the route doesn't exist
        next();
        // next('/return');
    }
});
export default router;
