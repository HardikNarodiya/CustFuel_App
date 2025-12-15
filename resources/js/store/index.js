import Vue from "vue";
import Vuex from "vuex";
// import LandingSingle from './modules/landing/single';
import ProductIndex from "./modules/fld_product/index";
import TransactionsIndex from "./modules/Reports/transactions";
import InventoryIndex from "./modules/Reports/inventory";
import HourlyInventoryIndex from "./modules/Reports/hourlyinventory";
import TTReceiptIndex from "./modules/Reports/ttreceipt";
import AlarmIndex from "./modules/Reports/alarm";
import DailySalesIndex from "./modules/Reports/dailysales";
import DailyShiftIndex from "./modules/Reports/dailyshift";
import SaleSummaryIndex from "./modules/Reports/salessummary";
import MasterReportIndex from "./modules/Reports/masterreport";
import ReconciliationIndex from "./modules/Reports/reconciliation";
import MonthReconciliationIndex from "./modules/Reports/monthreconciliation";
import StampingReportIndex from "./modules/Reports/stampingreport";
import KMPLIndex from "./modules/Reports/kmplreport";
import IssueReportIndex from "./modules/Reports/Divisionwise_Reports/issuereport";
import DivReceiptReportIndex from "./modules/Reports/Divisionwise_Reports/receiptreport";
import IrregularTrxReportIndex from "./modules/Reports/irregulartrxreport";
import SiteStatusIndex from "./modules/Reports/sitestatus";
import SiteIndex from "./modules/Config/siteindex";
import TankIndex from "./modules/Config/tankindex";
import DUIndex from "./modules/Config/dispenserindex";
import UserroleIndex from "./modules/Config/userroleindex";
import PagePermissionIndex from "./modules/Config/pagepermission";
import DashboardIndex from "./modules/Dashboard/dashboardindex";
import UserIndex from "./modules/Config/userindex";
import AttendantIndex from "./modules/Config/AttendantIndex";
import PageIndex from "./modules/Config/pageindex";
import SitePermissionIndex from "./modules/Config/sitepermission";
import InterlockIndex from "./modules/Interlock/interlockindex";
import UploadFirmwareIndex from "./modules/FirmwareUpload/uploadindex";
import StampingIndex from "./modules/Config/stampingindex";
import PriceChange from "./modules/PriceChange/PricechangeIndex";
import GoodsReceiptIndex from "./modules/Operations/goodsreceipt";
import PriceApproveIndex from "./modules/Approve/priceapproveindex.js";
import TallySalesIndex from "./modules/Reports/TallyReport/tallysales.js"; //Tally sales Report (Old one fetch from Tallytable )
import TallySalesReportIndex from "./modules/Reports/TallyReport/tallysalesreportindex.js"; //Tally sales Report (New one fetch from Calculation of trx )(03022025)
import ShiftDataIndex from "./modules/Reports/shiftdata";
// import GoodsReceiptReportIndex from "./modules/Reports/goodsreceiptreport.js";
import DecantationIndex from "./modules/Operations/decantation.js";
import GoodsReceiptReportIndex from "./modules/Reports/goodsreceiptreport";
import ShiftchangeIndex from "./modules/Operations/shiftchange";
import ShiftEndIndex from "./modules/Operations/shiftendmanual";
import AttendantBalancingIndex from "./modules/Operations/attendantbalancingindex";
import OffloadingReportIndex from "./modules/Reports/offloadingreport";
// Customer
import CustomerIndex from "./modules/Config/customerindex";
// Authorised
import AuthorisedIndex from "./modules/Config/authorisedindex.js";
//Order
//new order
import OrderIndex from "./modules/Order/orderindex";
//canceled order
import CanceledOrderIndex from "./modules/Order/canceledorder.js";
//completed order
import CompleteOrderIndex from "./modules/Order/completeorder.js";
//processing order
import ProcessingOrderIndex from "./modules/Order/processingorder.js";
//Mop change
import MOPChangeIndex from "./modules/Operations/mopchangeindex";
//Ro manual sale
import ROManualSaleIndex from "./modules/Operations/romanualsale";
//operation-vehicle
import VehicleIndex from "./modules/Config/vehicles.js";
//Payment by Customer
import PaymentIndex from "./modules/Payment/customerpaymentindex";
//Payment Approve by Admin
import PaymentApproveIndex from "./modules/Approve/paymentapproveindex.js";
//Customer Ledger Report
import CustomerLedgerIndex from "./modules/Reports/Customer/customerledgerreport.js";
//only allow supperuser/admin maintenance
import MaintenancePageIndex from "./modules/Config/maintenancepageindex.js";
//Audit Trails Report
import AuditTrailsIndex from "./modules/Reports/audittrails.js";
//DiscountSale
import RoDiscountSaleIndex from "./modules/Operations/rodiscountsale.js";
//Product Summary Report
import ProductSummaryIndex from "./modules/Reports/productsummary.js";
//Modification page
import ModificationPageIndex from "./modules/Modification/modificationpageindex.js";
//Transaction Modification
import TransactionModification from "./modules/Modification/transactionmodification.js";
//Shift End Report
// import ShiftEndReport from "./modules/Reports/shiftend.js";
//Final Shift End CheckPoint
import FinalShiftEndIndex from "./modules/Operations/finalshiftendcheckpoint.js";
//Offloading Approve
import OffloadingApprove from "./modules/Approve/offloadingapprove.js";
//Customer Balance Report
import CustomerBalanceIndex from "./modules/Reports/Customer/customerbalancereport.js";
//Approve shift data
import ShiftverifyIndex from "./modules/Approve/shiftverifyindex.js";
import ShiftDataApproveIndex from "./modules/Approve/shiftdataapprove.js";
//Shift Modification
import ShiftModification from "./modules/Modification/shiftmodification";
//Daily Sales Summary Reprot
import DailySalesSummary from "./modules/Reports/dailysalessummaryreport";
//Change password (customer)
import ChangePasswordIndex from "./modules/Config/changepassword.js";
//Pump Modification
import PumpModificationIndex from "./modules/Modification/pumpmodification.js";
//Tank Modification
import TankModificationIndex from "./modules/Modification/tankmodification.js";
//Stock Transfer
import StockTransfer from "./modules/Stock/stocktransfer.js";
//Report - Attendant Wise Report
import AttendantWiseReport from "./modules/Reports/attendantwisereport.js";
//Report - Payment Status Report
import PaymentStatusReport from "./modules/Reports/paymentstatusreport.js";
//Report - MTD Summary Report
import MTDSummaryReport from "./modules/Reports/MTDSummaryReport.js";
//Modification - Offloading Modification
import OffloadingModification from "./modules/Modification/offloadingmodification.js";
//Approve Finannce
import FinanceApproveIndex from "./modules/Approve/financeapprove.js";

//Registration Approve
import RegistrationApprove from "./modules/Approve/RegistrationApprove.js";
// MDU Special
// **************************************************************************************************
// MDU
import MDUDataIndex from "./modules/Mdu_special/mdu/mduindex.js";
//Mdu_Customer
import MDUCustomerDataIndex from "./modules/Mdu_special/mdu_customer/mdu_customerindex.js";
//Mdu_custvehicle
import MduCustVehicleDataIndex from "./modules/Mdu_special/mdu_custvehicle/mdu_custvehicleidex.js";
//Mdu_Order
import MduOrderDataIndex from "./modules/Mdu_special/mdu_order/mduorderindex.js";
// **************************************************************************************************

//ZRA Smart Invoice Generate
import SmartInvoiceGenerateIndex from "./modules/Operations/smartinvoice.js";

//auto site modification
import AutoSiteModification from "./modules/Modification/modifyautosites.js";

//auto site - tank modification
import AutoTankModificationIndex from "./modules/Modification/autotankmodification.js";
//auto site - pump modification
import AutoPumpModificationIndex from "./modules/Modification/autopumpmodification.js";
Vue.use(Vuex);
export default new Vuex.Store({
    modules: {
        //LandingSingle
        ProductIndex,
        TransactionsIndex,
        InventoryIndex,
        HourlyInventoryIndex,
        TTReceiptIndex,
        AlarmIndex,
        DailySalesIndex,
        DailyShiftIndex,
        SaleSummaryIndex,
        MasterReportIndex,
        ReconciliationIndex,
        MonthReconciliationIndex,
        StampingReportIndex,
        KMPLIndex,
        IssueReportIndex,
        DivReceiptReportIndex,
        IrregularTrxReportIndex,
        SiteStatusIndex,
        SiteIndex,
        TankIndex,
        DUIndex,
        UserroleIndex,
        PagePermissionIndex,
        DashboardIndex,
        UserIndex,
        AttendantIndex,
        PageIndex,
        SitePermissionIndex,
        InterlockIndex,
        UploadFirmwareIndex,
        StampingIndex,
        PriceChange,
        GoodsReceiptIndex,
        PriceApproveIndex,
        DecantationIndex,
        TallySalesIndex,
        TallySalesReportIndex,
        ShiftDataIndex,
        GoodsReceiptReportIndex,
        ShiftchangeIndex,
        ShiftEndIndex,
        AttendantBalancingIndex,
        OffloadingReportIndex,
        CustomerIndex,
        AuthorisedIndex,
        OrderIndex,
        CanceledOrderIndex,
        CompleteOrderIndex,
        ProcessingOrderIndex,
        MOPChangeIndex,
        ROManualSaleIndex,
        VehicleIndex,
        PaymentIndex,
        PaymentApproveIndex,
        CustomerLedgerIndex,
        MaintenancePageIndex,
        AuditTrailsIndex,
        RoDiscountSaleIndex,
        ProductSummaryIndex,
        ModificationPageIndex,
        TransactionModification,
        // ShiftEndReport,
        FinalShiftEndIndex,
        OffloadingApprove,
        CustomerBalanceIndex,
        ShiftverifyIndex,
        ShiftDataApproveIndex,
        ShiftModification,
        DailySalesSummary,
        ChangePasswordIndex,
        PumpModificationIndex,
        TankModificationIndex,
        StockTransfer,
        AttendantWiseReport,
        PaymentStatusReport,
        MTDSummaryReport,
        OffloadingModification,
        FinanceApproveIndex,
        RegistrationApprove,
        // MDU Special
        MDUDataIndex,
        MDUCustomerDataIndex,
        MduCustVehicleDataIndex,
        MduOrderDataIndex,
        // ZRA Smart Invoice Generate
        SmartInvoiceGenerateIndex,
        AutoSiteModification,
        AutoTankModificationIndex,
        AutoPumpModificationIndex,
    },
    strict: true,
});
