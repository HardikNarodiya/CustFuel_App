<?php

namespace App\Providers;

use App\ORM_Model\DispenserList\Methods\DispenserListInterface;
use App\ORM_Model\DispenserList\Methods\DispenserListRepo;
use App\ORM_Model\Fld_Product\ProductInterface;
use App\ORM_Model\Fld_Product\ProductRepository;
use App\ORM_Model\NozzleList\Methods\NozzleListInterface;
use App\ORM_Model\NozzleList\Methods\NozzleListRepo;
use App\ORM_Model\ProductDetail\Methods\ProductDetailInterface;
use App\ORM_Model\ProductDetail\Methods\ProductDetailRepo;
use App\ORM_Model\ProductList\Methods\ProductListInterface;
use App\ORM_Model\ProductList\Methods\ProductListRepo;
use App\ORM_Model\PumpList\Methods\PumpListInterface;
use App\ORM_Model\PumpList\Methods\PumpListRepo;
use App\ORM_Model\PumpType\Methods\PumpTypeInterface;
use App\ORM_Model\PumpType\Methods\PumpTypeRepository;
use App\ORM_Model\SiteList\Methods\SiteListInterface;
use App\ORM_Model\SiteList\Methods\SiteListRepo;
use App\ORM_Model\TankList\Methods\TankListInterface;
use App\ORM_Model\TankList\Methods\TankListRepo;
use App\ORM_Model\UserMaster\Methods\UserMasterInterface;
use App\ORM_Model\UserMaster\Methods\UserMasterRepo;
use App\ORM_Model\VehicleMaster\Methods\VehicleMasterInterface;
use App\ORM_Model\VehicleMaster\Methods\VehicleMasterRepo;
use App\ORM_Model\RouteMaster\Methods\RouteMasterInterface;
use App\ORM_Model\RouteMaster\Methods\RouteMasterRepo;
use App\ORM_Model\DriverMaster\Methods\DriverMasterInterface;
use App\ORM_Model\DriverMaster\Methods\DriverMasterRepo;
use App\ORM_Model\DepoMaster\Methods\DepoMasterInterface;
use App\ORM_Model\DepoMaster\Methods\DepoMasterRepo;
use App\ORM_Model\SyncRecord\Methods\SyncRecordInterface;
use App\ORM_Model\SyncRecord\Methods\SyncRecordRepo;
use App\ORM_Model\ItemList\Methods\ItemListInterface;
use App\ORM_Model\ItemList\Methods\ItemListRepo;
use App\ORM_Model\Inventory\Methods\InventoryInterface;
use App\ORM_Model\Inventory\Methods\InventoryRepo;
use App\ORM_Model\Transactions\Methods\TransactionsInterface;
use App\ORM_Model\Transactions\Methods\TransactionsRepo;
use App\ORM_Model\AlarmList\Methods\AlarmListInterface;
use App\ORM_Model\AlarmList\Methods\AlarmListRepo;
use App\ORM_Model\AuditTrails\Methods\AuditTrailsInterface;
use App\ORM_Model\AuditTrails\Methods\AuditTrailsRepo;
use App\ORM_Model\DeliveryData\Methods\DeliveryDataInterface;
use App\ORM_Model\DeliveryData\Methods\DeliveryDataRepo;
use App\ORM_Model\DayEnd\Methods\DayEndInterface;
use App\ORM_Model\DayEnd\Methods\DayEndRepo;
use App\ORM_Model\StockData\Methods\StockDataInterface;
use App\ORM_Model\StockData\Methods\StockDataRepo;
use App\ORM_Model\ShiftEnd\Methods\ShiftEndInterface;
use App\ORM_Model\ShiftEnd\Methods\ShiftEndRepo;
use App\ORM_Model\ShiftInventory\Methods\ShiftInventoryInterface;
use App\ORM_Model\ShiftInventory\Methods\ShiftInventoryRepo;
use App\ORM_Model\ShiftTotalizer\Methods\ShiftTotInterface;
use App\ORM_Model\ShiftTotalizer\Methods\ShiftTotRepo;
use App\ORM_Model\PriceChange\Methods\PriceChangeInterface;
use App\ORM_Model\PriceChange\Methods\PriceChangeRepo;
use App\ORM_Model\ConnectionStatus\Methods\ConnectionInterface;
use App\ORM_Model\ConnectionStatus\Methods\ConnectionRepo;
use App\ORM_Model\ZoneList\Methods\ZoneListInterface;
use App\ORM_Model\ZoneList\Methods\ZoneListRepo;
use App\ORM_Model\StateList\Methods\StateListInterface;
use App\ORM_Model\StateList\Methods\StateListRepo;
use App\ORM_Model\DivisionList\Methods\DivisionListInterface;
use App\ORM_Model\DivisionList\Methods\DivisionListRepo;
use App\ORM_Model\CountryList\Methods\CountryListInterface;
use App\ORM_Model\CountryList\Methods\CountryListRepo;
use App\ORM_Model\Currency\Methods\CurrencyInterface;
use App\ORM_Model\Currency\Methods\CurrencyRepo;
use App\ORM_Model\Customer_Ledger\Methods\CustomerLedgerInterface;
use App\ORM_Model\Customer_Ledger\Methods\CustomerLedgerRepo;
use App\ORM_Model\CustomerDetails\Methods\CustomerDetailsInterface;
use App\ORM_Model\CustomerDetails\Methods\CustomerDetailsRepo;
use App\ORM_Model\CustomerPayment\Methods\CustomerPaymentInterface;
use App\ORM_Model\CustomerPayment\Methods\CustomerPaymentRepo;
use App\ORM_Model\CustomerTemp\Customer_Temp;
use App\ORM_Model\CustomerTemp\Methods\CustomerTempInterface;
use App\ORM_Model\CustomerTemp\Methods\CustomerTempRepo;
use App\ORM_Model\DecanmasterData\Methods\DecanmasterDataInterface;
use App\ORM_Model\DecanmasterData\Methods\DecanmasterDataRepo;
use App\ORM_Model\Deliverydata_Manual\Methods\DeliveryDataManualInterface;
use App\ORM_Model\Deliverydata_Manual\Methods\DeliveryDataManualRepo;
use App\ORM_Model\DistrictList\Methods\DistrictListInterface;
use App\ORM_Model\DistrictList\Methods\DistrictListRepo;
use App\ORM_Model\DuType\Methods\DuTypeInterface;
use App\ORM_Model\DuType\Methods\DuTypeRepo;
use App\ORM_Model\EventList\Methods\EventListInterface;
use App\ORM_Model\EventList\Methods\EventListRepo;
use App\ORM_Model\FirmwareUpdate\FirmwareUpdateInterface;
use App\ORM_Model\FirmwareUpdate\FirmwareUpdateRepo;
use App\ORM_Model\InvoiceData\Methods\InvoiceDataInterface;
use App\ORM_Model\InvoiceData\Methods\InvoiceDataRepo;
use App\ORM_Model\MDUMaster\Methods\MduMasterInterface;
use App\ORM_Model\MDUMaster\Methods\MduMasterRepo;
use App\ORM_Model\MDUOrderMaster\Methods\MduOrdermasterInterface;
use App\ORM_Model\MDUOrderMaster\Methods\MduOrdermasterRepo;
use App\ORM_Model\MeterData\Methods\MeterDataInterface;
use App\ORM_Model\MeterData\Methods\MeterDataRepo;
use App\ORM_Model\MOPType\Methods\MOPTypeInterface;
use App\ORM_Model\MOPType\Methods\MOPTypeRepo;
use App\ORM_Model\OrderMaster\Methods\OrderMasterInterface;
use App\ORM_Model\OrderMaster\Methods\OrderMasterRepo;
use App\ORM_Model\Users\Methods\UsersInterface;
use App\ORM_Model\Users\Methods\UsersRepo;
use App\ORM_Model\UserRole\Methods\UserroleInterface;
use App\ORM_Model\UserRole\Methods\UserroleRepo;
use App\ORM_Model\PageList\Methods\PageListInterface;
use App\ORM_Model\PageList\Methods\PageListRepo;
use App\ORM_Model\ParaConfig\Methods\ParaConfigInterface;
use App\ORM_Model\ParaConfig\Methods\ParaConfigRepo;
use App\ORM_Model\Report\ReportInterface;
use App\ORM_Model\Report\ReportRepo;
use App\ORM_Model\ShiftDataList\Methods\ShiftDataListInterface;
use App\ORM_Model\ShiftDataList\Methods\ShiftDataListRepo;
use App\ORM_Model\ShiftEnd_Manual\Methods\ShiftEndManualInterface;
use App\ORM_Model\ShiftEnd_Manual\Methods\ShiftEndManualRepo;
use App\ORM_Model\SiteAccess\Methods\SiteAccessInterface;
use App\ORM_Model\SiteAccess\Methods\SiteAccesssRepo;
use App\ORM_Model\Smart_Invoice\Methods\SmartInvoiceInterface;
use App\ORM_Model\Smart_Invoice\Methods\SmartInvoiceRepo;
use App\ORM_Model\StampingEvent\StampingEventInterface;
use App\ORM_Model\StampingEvent\StampingEventRepo;
use App\ORM_Model\TallyData\Methods\TallyDataInterface;
use App\ORM_Model\TallyData\Methods\TallyDataRepo;
use App\ORM_Model\VehicleDetails\Methods\VehicleDetailsInterface;
use App\ORM_Model\VehicleDetails\Methods\VehicleDetailsRepo;
use App\ORM_Model\TankChart\Methods\TankChartRepo;
use App\ORM_Model\TankChart\Methods\TankChartInterface;
use Illuminate\Support\ServiceProvider;

class CommonRouteServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(
            SiteListInterface::class,
            SiteListRepo::class
        );

        // Test Product for base project (Not used in KSRTC Project)-
        $this->app->bind(
            ProductInterface::class,
            ProductRepository::class
        );
        //

        $this->app->bind(
            ProductListInterface::class,
            ProductListRepo::class
        );
        $this->app->bind(
            TankListInterface::class,
            TankListRepo::class
        );
        $this->app->bind(
            DispenserListInterface::class,
            DispenserListRepo::class
        );
        $this->app->bind(
            PumpListInterface::class,
            PumpListRepo::class
        );
        $this->app->bind(
            NozzleListInterface::class,
            NozzleListRepo::class
        );
        $this->app->bind(
            DuTypeInterface::class,
            DuTypeRepo::class
        );
        $this->app->bind(
            PumpTypeInterface::class,
            PumpTypeRepository::class
        );
        $this->app->bind(
            ProductDetailInterface::class,
            ProductDetailRepo::class
        );
        $this->app->bind(
            UserMasterInterface::class,
            UserMasterRepo::class
        );
        $this->app->bind(
            DepoMasterInterface::class,
            DepoMasterRepo::class
        );
        $this->app->bind(
            DriverMasterInterface::class,
            DriverMasterRepo::class
        );
        $this->app->bind(
            RouteMasterInterface::class,
            RouteMasterRepo::class
        );
        $this->app->bind(
            VehicleMasterInterface::class,
            VehicleMasterRepo::class
        );
        $this->app->bind(
            SyncRecordInterface::class,
            SyncRecordRepo::class
        );

        $this->app->bind(
            EventListInterface::class,
            EventListRepo::class
        );
        $this->app->bind(
            ItemListInterface::class,
            ItemListRepo::class
        );
        $this->app->bind(
            InventoryInterface::class,
            InventoryRepo::class
        );
        $this->app->bind(
            TransactionsInterface::class,
            TransactionsRepo::class
        );
        $this->app->bind(
            AlarmListInterface::class,
            AlarmListRepo::class
        );
        $this->app->bind(
            DeliveryDataInterface::class,
            DeliveryDataRepo::class
        );
        $this->app->bind(
            DayEndInterface::class,
            DayEndRepo::class
        );
        $this->app->bind(
            StockDataInterface::class,
            StockDataRepo::class
        );
        $this->app->bind(
            ShiftEndInterface::class,
            ShiftEndRepo::class
        );
        $this->app->bind(
            ShiftInventoryInterface::class,
            ShiftInventoryRepo::class
        );
        $this->app->bind(
            ShiftTotInterface::class,
            ShiftTotRepo::class
        );
        $this->app->bind(
            PriceChangeInterface::class,
            PriceChangeRepo::class
        );
        $this->app->bind(
            ConnectionInterface::class,
            ConnectionRepo::class
        );
        $this->app->bind(
            ZoneListInterface::class,
            ZoneListRepo::class
        );
        $this->app->bind(
            StateListInterface::class,
            StateListRepo::class
        );
        $this->app->bind(
            DivisionListInterface::class,
            DivisionListRepo::class
        );

        $this->app->bind(
            UserroleInterface::class,
            UserroleRepo::class
        );
        $this->app->bind(
            UsersInterface::class,
            UsersRepo::class
        );
        $this->app->bind(
            CountryListInterface::class,
            CountryListRepo::class
        );
        $this->app->bind(
            DistrictListInterface::class,
            DistrictListRepo::class
        );
        $this->app->bind(
            PageListInterface::class,
            PageListRepo::class
        );
        $this->app->bind(
            MOPTypeInterface::class,
            MOPTypeRepo::class
        );
        $this->app->bind(
            AuditTrailsInterface::class,
            AuditTrailsRepo::class
        );
        $this->app->bind(
            SiteAccessInterface::class,
            SiteAccesssRepo::class
        );
        $this->app->bind(
            MeterDataInterface::class,
            MeterDataRepo::class
        );
        $this->app->bind(
            ReportInterface::class,
            ReportRepo::class
        );
        $this->app->bind(
            FirmwareUpdateInterface::class,
            FirmwareUpdateRepo::class
        );
        $this->app->bind(
            StampingEventInterface::class,
            StampingEventRepo::class
        );
        $this->app->bind(
            InvoiceDataInterface::class,
            InvoiceDataRepo::class
        );
        $this->app->bind(
            ShiftDataListInterface::class,
            ShiftDataListRepo::class
        );
        $this->app->bind(
            TallyDataInterface::class,
            TallyDataRepo::class
        );
        $this->app->bind(
            ShiftEndManualInterface::class,
            ShiftEndManualRepo::class
        );
        $this->app->bind(
            DecanmasterDataInterface::class,
            DecanmasterDataRepo::class
        );
        $this->app->bind(
            DeliveryDataManualInterface::class,
            DeliveryDataManualRepo::class
        );
        $this->app->bind(
            CustomerDetailsInterface::class,
            CustomerDetailsRepo::class,
        );
        $this->app->bind(
            OrderMasterInterface::class,
            OrderMasterRepo::class,
        );
        $this->app->bind(
            VehicleDetailsInterface::class,
            VehicleDetailsRepo::class,
        );
        $this->app->bind(
            CustomerPaymentInterface::class,
            CustomerPaymentRepo::class
        );
        $this->app->bind(
            CustomerLedgerInterface::class,
            CustomerLedgerRepo::class
        );
        $this->app->bind(
            ParaConfigInterface::class,
            ParaConfigRepo::class
        );
        $this->app->bind(
            TankChartInterface::class,
            TankChartRepo::class
        );
        $this->app->bind(
            MduMasterInterface::class,
            MduMasterRepo::class
        );
        $this->app->bind(
            MduOrdermasterInterface::class,
            MduOrdermasterRepo::class
        );
        $this->app->bind(
            CustomerTempInterface::class,
            CustomerTempRepo::class
        );
        $this->app->bind(
            SmartInvoiceInterface::class,
            SmartInvoiceRepo::class
        );
        $this->app->bind(
            CurrencyInterface::class,
            CurrencyRepo::class
        );
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
