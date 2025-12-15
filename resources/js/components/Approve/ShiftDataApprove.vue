<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <div class="card-body">
                <form @submit.prevent="submitForm" class="form-horizontal">
                    <div class="card-body">
                        <div class="form-group row">
                            <!-- RoCode -->
                            <label class="col-sm-1 col-form-label">{{ $t("Plant_Code") }}</label>
                            <div class="col-md-3">
                                <input type="text" class="form-control" :value="this.PlantData.Site_Id" disabled />
                            </div>
                            <!-- Date -->
                            <label class="col-sm-1 col-form-label">{{ $t("Date") }}</label>
                            <div class="col-md-2">
                                <input type="text" class="form-control"
                                    :value="this.PlantData?.Open_Time?.split(' ')[0]" disabled />
                            </div>
                            <!-- Shift -->
                            <label class="col-sm-1 col-form-label">{{ $t("Shift") }}</label>
                            <div class="col-md-3">
                                <input type="text" class="form-control" :value="this.PlantData.mod_shift_id" disabled />
                            </div>
                        </div>
                    </div>
                </form>

                <!-- <div v-if="showTables">  TEMP STOP-->
                <!-- Start Form -->
                <form @submit.prevent="Savebtnverify">
                    <!-- Pump Reading -->
                    <div class="pump-reading-section">
                        <div class="d-flex justify-content-between align-items-center" style="margin-bottom: 10px;">
                            <h5 style="color: #0000FF; margin: 0;">{{ $t("Pump_Reading") }}</h5>

                            <div class="d-flex align-items-center">
                                <input type="checkbox" name="pumpreading" title="Check If Shift PumpReading is Verified"
                                    @input="updatepumpreadingcheck" :value="approvelist.pumpreadingcheck"
                                    :checked="approvelist.pumpreadingcheck == 1" style="margin-right: 7px;" required />
                                <h6 style="color: #FF0000; margin: 0;"><strong>
                                        {{ $t("Pump_Reading_Verified") }}</strong></h6>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table id="table1"
                                class="table table-bordered datatable_fake_class table-striped table-hover table-sm"
                                style="color: #194894">
                                <thead>
                                    <tr>
                                        <th>{{ $t("DU_No") }}</th>
                                        <th>{{ $t("Pump_No") }}</th>
                                        <th>{{ $t("Nozzel_No") }}</th>
                                        <th>{{ $t("Product") }}</th>
                                        <th>{{ $t("Attendant") }}</th>
                                        <th>{{ $t("Start_Totalizer") }}</th>
                                        <th>{{ $t("End_Totalizer") }}</th>
                                        <th>{{ $t("Tot._Sales") }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-if="tableLoading">
                                        <td colspan="10" align="center"><strong>{{ $t("Loading_data...") }} </strong>
                                        </td>
                                    </tr>
                                    <tr v-else-if="pumpdetails.length == 0">
                                        <td colspan="10" align="center" style="background-color: #efefef;">
                                            ({{ $t("No_Data") }})
                                        </td>
                                    </tr>
                                    <tr v-else v-for="(data, index) in pumpdetails" :key="data.id"
                                        :style="{ fontWeight: index === pumpdetails.length - 1 ? 'bold' : 'normal' }">
                                        <td>{{ data.DU_No }}</td>
                                        <td> {{ data.Pump_No }}</td>
                                        <td> {{ data.Nozzle_No }}</td>
                                        <td> {{ data.Product_Name }}</td>
                                        <td> {{ data.Attendant_Name }}</td>
                                        <td> {{ data.Start_Totalizer }}</td>
                                        <td> {{ data.End_Totalizer }}</td>
                                        <td> {{ data.Difference }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- Tank Reading -->
                    <div class=" tank-reading-section">
                        <div class="d-flex justify-content-between align-items-center" style="margin-bottom: 10px;">
                            <h5 style="color: #0000FF; margin: 0;">{{ $t("Tank_Reading") }}</h5>

                            <div class="d-flex align-items-center">
                                <input type="checkbox" name="tankreading" title="Check If Shift TankReading is Verified"
                                    :value="approvelist.tankreadingcheck" :checked="approvelist.tankreadingcheck == 1"
                                    @input="updatetankreadingcheck" style="margin-right: 7px;" required />
                                <h6 style="color: #FF0000; margin: 0;"><strong>{{ $t("Tank_Reading_Verified")
                                        }}</strong></h6>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table id="table2"
                                class="table table-bordered datatable_fake_class table-striped table-hover table-sm"
                                style="color: #194894">
                                <thead>
                                    <tr>
                                        <th>{{ $t("Tank_No") }}</th>
                                        <th>{{ $t("Product") }}</th>
                                        <th>{{ $t("Start_Volume") }}</th>
                                        <th>{{ $t("End_Volume") }}</th>
                                        <th>{{ $t("Tank_Sale") }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-if="tableLoading">
                                        <td colspan="10" align="center"><strong>{{ $t("Loading_data...") }} </strong>
                                        </td>
                                    </tr>
                                    <tr v-else-if="tankdetails.length == 0">
                                        <td colspan="10" align="center" style="background-color: #efefef;">
                                            ({{ $t("No_Data") }})</td>
                                    </tr>
                                    <tr v-else v-for="(data, index) in tankdetails" :key="data.id">
                                        <td>{{ data.Tank_No }}</td>
                                        <td>{{ data.Product_Name }}</td>
                                        <td>{{ data.Ini_Volume }}</td>
                                        <td>{{ data.Final_Volume }}</td>
                                        <td>{{ data.Tank_Sale }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- Stock Summary -->
                    <div class="pump-reading-section">
                        <div class="d-flex justify-content-between align-items-center" style="margin-bottom: 10px;">
                            <h5 style="color: #0000FF; margin: 0;">{{ $t("Stock_Summary") }}</h5>

                            <div class="d-flex align-items-center">
                                <input type="checkbox" name="stocksummary"
                                    title="Check If Shift Stock Summary is Verified" @input="updatestocksummarycheck"
                                    :value="approvelist.stocksummarycheck" :checked="approvelist.stocksummarycheck == 1"
                                    style="margin-right: 7px;" required />
                                <h6 style="color: #FF0000; margin: 0;"><strong>{{ $t("Stock_Summary_Verified")
                                }}</strong></h6>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table id="table1"
                                class="table table-bordered datatable_fake_class table-striped table-hover table-sm"
                                style="color: #194894">
                                <thead>
                                    <tr>
                                        <th>{{ $t("Product") }}</th>
                                        <th>{{ $t("Opening_Stock") }}</th>
                                        <th>{{ $t("Received_Qty") }}</th><!-- Fuel Delivery -->
                                        <th>{{ $t("Offloading_Qty") }}</th>
                                        <th>{{ $t("Daily_Sales") }}</th><!-- transaction sale data -->
                                        <!-- <th>Trx Sales</th> -->
                                        <th>{{ $t("Dip_Stock") }}</th>
                                        <th>{{ $t("Book_Stock") }}</th>
                                        <th>{{ $t("Day_Short") }}</th>
                                        <th>{{ $t("Shortage") }}</th>
                                        <!-- <th>Truck No</th>
                                        <th>DN No/Inv No</th>
                                        <th>Driver's Name</th>
                                        <th>Transporter Name</th> -->
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-if="tableLoading">
                                        <td colspan="15" align="center"><strong>{{ $t("Loading_data...") }} </strong>
                                        </td>
                                    </tr>
                                    <tr v-else-if="stocksummary.length == 0">
                                        <td colspan="15" align="center" style="background-color: #efefef;">
                                            ({{ $t("No_Data") }})
                                        </td>
                                    </tr>
                                    <tr v-else v-for="(data, index) in stocksummary" :key="data.id">
                                        <td>{{ data.Product_Name }}</td>
                                        <td>{{ data.Ini_Volume }}</td>
                                        <td>{{ data.FinalNet_Volume }}</td>
                                        <td>{{ data.FinalInvoice_Qty }}</td>
                                        <!-- <td>{{ data.Sales }}</td> -->
                                        <!-- <td>{{ (parseFloat(data.Sales) + parseFloat(data.FinalNet_Volume ||
                                            0)).toFixed(2) }}
                                        </td> -->
                                        <td>{{ data.Total_Sales }}</td>
                                        <td>{{ data.Final_Volume }}</td> <!--Dip Stock-->
                                        <td>{{ isNaN(parseFloat(data.Ini_Volume) - parseFloat(data.Total_Sales) +
                                            parseFloat(data.FinalInvoice_Qty || 0))
                                            ? 0
                                            : (parseFloat(data.Ini_Volume) - parseFloat(data.Total_Sales) +
                                                parseFloat(data.FinalInvoice_Qty || 0)).toFixed(2) }}
                                        </td> <!-- Book Stock-->
                                        <td>{{
                                            CalDayShort(data.Final_Volume, data.Ini_Volume,
                                                data.Total_Sales, data.FinalInvoice_Qty) }}
                                        </td> <!-- Day Short--> <!--Calculate DayShort with function-->

                                        <td>{{ isNaN(parseFloat(data.Shortage).toFixed(2)) ?
                                            0 : parseFloat(data.Shortage).toFixed(2) }}
                                        </td>
                                        <!-- <td>{{ data.Truck_No }}</td>
                                        <td>{{ data.Invoice_No }}</td>
                                        <td>{{ data.Driver_Name }}</td>
                                        <td>{{ data.Transaporter_Name }}</td> -->
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- Sales Summary -->
                    <div class="tank-reading-section">
                        <div class="d-flex justify-content-between align-items-center" style="margin-bottom: 10px;">
                            <h5 style="color: #0000FF; margin: 0;">{{ $t("Sales_Summary") }}</h5>

                            <div class="d-flex align-items-center">
                                <input type="checkbox" name="salessummary"
                                    title="Check If Shift Sales Summary is Verified"
                                    :value="approvelist.salessummarycheck" :checked="approvelist.salessummarycheck == 1"
                                    @input="updatesalessummarycheck" style="margin-right: 7px;" required />
                                <h6 style="color: #FF0000; margin: 0;"><strong>{{ $t("Sales_Summary_Verified")
                                        }}</strong></h6>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table id="table2"
                                class="table table-bordered datatable_fake_class table-striped table-hover table-sm"
                                style="color: #194894">
                                <thead>
                                    <tr>
                                        <th>{{ $t("Product") }}</th>
                                        <th>{{ $t("Cash_Sales_(Ltrs)") }}</th>
                                        <th>{{ $t("Credit_Sales_(Ltrs)") }}</th>
                                        <th>{{ $t("Card_(Ltrs)") }}</th>
                                        <th v-if="hasOnlineSales">{{ $t("Online_(Ltrs)") }}</th>
                                        <th v-if="hasMobilePaySales">{{ $t("Mobile_Pay_(Ltrs)") }}</th>
                                        <th v-if="hasPumptestSales">{{ $t("Pump_Test_(Ltrs)") }}</th>
                                        <th>{{ $t("Total_Sales_(Ltrs)") }}</th>
                                        <th>{{ $t("Cash_Sales_Amount") }}</th>
                                        <th>{{ $t("Card_Sales_Amount") }}</th>
                                        <th>{{ $t("Credit_Sales_Amount") }}</th>
                                        <th v-if="hasOnlineSales">{{ $t("Online_Sales_Amount") }}</th>
                                        <th v-if="hasMobilePaySales">{{ $t("Mobile_Pay_Sales_Amount") }}</th>
                                        <th v-if="hasPumptestSales">{{ $t("Pump_Test_Amount") }}</th>
                                        <th>{{ $t("Total_Sales_Amount") }}</th>
                                        <!-- <th>Test = 0</th> -->
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-if="tableLoading">
                                        <td colspan="12" align="center"><strong>{{ $t("Loading_data...") }} </strong>
                                        </td>
                                    </tr>
                                    <tr v-else-if="salessummary.length == 0">
                                        <td colspan="12" align="center" style="background-color: #efefef;">
                                            ({{ $t("No_Data") }})
                                        </td>
                                    </tr>
                                    <tr v-else v-for="(data, index) in salessummary" :key="data.id"
                                        :style="{ fontWeight: index === salessummary.length - 1 ? 'bold' : 'normal' }">
                                        <!-- :class="{ 'table-danger': index === salessummary.length - 1 }"> -->
                                        <td>{{ data.product }}</td>
                                        <td>{{ data.cash_sales_volume }}</td>
                                        <td>{{ data.credit_sales_volume }}</td>
                                        <td>{{ data.card_volume }}</td>
                                        <td v-if="hasOnlineSales">{{ data.online_volume }}</td>
                                        <td v-if="hasMobilePaySales">{{ data.mobilepay_volume }}</td>
                                        <td v-if="hasPumptestSales">{{ data.pumptest_volume }}</td>
                                        <td>{{ data.total_sales }}</td>
                                        <td>{{ Number(data.cash_sales_amount).toLocaleString() }}</td>
                                        <td>{{ Number(data.card_sales_amount).toLocaleString() }}</td>
                                        <td>{{ Number(data.credit_sales_amount).toLocaleString() }}</td>
                                        <td v-if="hasOnlineSales">{{ Number(data.online_sales_amount).toLocaleString()
                                        }}
                                        </td>
                                        <td v-if="hasMobilePaySales">{{
                                            Number(data.mobilepay_sales_amount).toLocaleString() }}</td>
                                        <td v-if="hasPumptestSales">{{ Number(data.pumptest_amount).toLocaleString() }}
                                        </td>
                                        <td>{{ Number(data.total_sales_amount).toLocaleString() }}</td>
                                        <!-- <td>{{ data }}</td> -->
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- Atendant Summary -->
                    <div class="attendant-summary-section">
                        <div class="d-flex justify-content-between align-items-center" style="margin-bottom: 10px;">
                            <h5 style="color: #0000FF; margin: 0;">{{ $t("Attendant_Summary") }}</h5>

                            <div class="d-flex align-items-center">
                                <input type="checkbox" name="attendantsummary" @input="updateattendantsummarycheck"
                                    :value="approvelist.attendantsummarycheck"
                                    :checked="approvelist.attendantsummarycheck == 1"
                                    title="Check If Shift Attendant Summary is Verified" style="margin-right: 7px;"
                                    required />
                                <h6 style="color: #FF0000; margin: 0;"><strong>{{ $t("Attendant_Summary_Verified")
                                        }}</strong></h6>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table id="table3"
                                class="table table-bordered datatable_fake_class table-striped table-hover table-sm"
                                style="color: #194894">
                                <thead>
                                    <tr>
                                        <th>{{ $t("Attendant") }}</th>
                                        <th>{{ $t("Cash_Sale(Ltrs)") }}</th>
                                        <th>{{ $t("Credit_Sale(Ltrs)") }}</th>
                                        <th>{{ $t("Card_Sale(Ltrs)") }}</th>
                                        <th v-if="hasOnlineSalesAtten">{{ $t("Online(Ltrs)") }}</th>
                                        <th v-if="hasMobilePaySalesAtten">{{ $t("Mobile_Pay_(Ltrs)") }}</th>
                                        <th v-if="hasPumptestSalesAtten">{{ $t("Pump_Test_(Ltrs)") }}</th>
                                        <th>{{ $t("Total_Sales(Ltrs)") }}</th>
                                        <th>{{ $t("Cash_Sales_Amount") }}</th>
                                        <th>{{ $t("Credit_Sales_Amount") }}</th>
                                        <th>{{ $t("Card_Sales_Amount") }}</th>
                                        <th v-if="hasOnlineSalesAtten">{{ $t("Online_Sales_Amount") }}</th>
                                        <th v-if="hasMobilePaySalesAtten">{{ $t("Mobile_Pay_Amount") }}</th>
                                        <th v-if="hasPumptestSalesAtten">{{ $t("Pump_Test_Amount") }}</th>
                                        <th>{{ $t("Total_Sales_Amount") }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-if="tableLoading">
                                        <td colspan="15" align="center"><strong>{{ $t("Loading_data...") }} </strong>
                                        </td>
                                    </tr>
                                    <tr v-else-if="attendantsummary.length == 0">
                                        <td colspan="15" align="center" style="background-color: #efefef;">({{
                                            $t("No_Data")
                                            }})</td>
                                    </tr>
                                    <tr v-else v-for="(data, index) in attendantsummary" :key="data.id"
                                        :style="{ fontWeight: index === attendantsummary.length - 1 ? 'bold' : 'normal' }">
                                        <td>{{ data.attendant }}</td>
                                        <td>{{ data.cash_sale }}</td>
                                        <td>{{ data.credit_sale }}</td>
                                        <td>{{ data.card_sale }}</td>
                                        <td v-if="hasOnlineSalesAtten">{{ data.online_sale }}</td>
                                        <td v-if="hasMobilePaySalesAtten">{{ data.mobilepay_sale }}</td>
                                        <td v-if="hasPumptestSalesAtten">{{ data.pumptest_sale }}</td>
                                        <td>{{ data.total_sale }}</td>
                                        <td>{{ Number(data.cash_sale_amt).toLocaleString() }}</td>
                                        <td>{{ Number(data.credit_sale_amt).toLocaleString() }}</td>
                                        <td>{{ Number(data.card_sale_amt).toLocaleString() }}</td>
                                        <td v-if="hasOnlineSalesAtten">{{ Number(data.online_sale_amt).toLocaleString()
                                        }}
                                        </td>
                                        <td v-if="hasMobilePaySalesAtten">{{
                                            Number(data.mobilepay_sale_amt).toLocaleString() }}</td>
                                        <td v-if="hasPumptestSalesAtten">{{
                                            Number(data.pumptest_sale_amt).toLocaleString()
                                        }}</td>
                                        <td>{{ Number(data.total_sale_amt).toLocaleString() }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- Offloading Summary -->
                    <div class="offloading-summary-section">
                        <div class="d-flex justify-content-between align-items-center" style="margin-bottom: 10px;">
                            <h5 style="color: #0000FF; margin: 0;">{{ $t("Offloading_Summary") }}</h5>

                            <div class="d-flex align-items-center">
                                <input type="checkbox" name="offloadingsummary" @input="updateoffloadingsummarycheck"
                                    :value="approvelist.offloadingsummarycheck"
                                    :checked="approvelist.offloadingsummarycheck == 1"
                                    title="Check If Shift Offloading Summary is Verified" style="margin-right: 7px;"
                                    required />
                                <h6 style="color: #FF0000; margin: 0;"><strong>
                                        {{ $t("Offloading_Summary_is_Verified") }}</strong>
                                </h6>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table id="table3"
                                class="table table-bordered datatable_fake_class table-striped table-hover table-sm"
                                style="color: #194894">
                                <thead>
                                    <tr>
                                        <th>{{ $t("Dnote_No") }}</th>
                                        <th>{{ $t("Product") }}</th>
                                        <th>{{ $t("Dnote_Qty") }}</th>
                                        <th>{{ $t("Transporter") }}</th>
                                        <th>{{ $t("Driver") }}</th>
                                        <th>{{ $t("Truck_No") }}</th>
                                        <th>{{ $t("Received_Qty") }}</th>
                                        <th>{{ $t("Offloading_Qty") }}</th>
                                        <th>{{ $t("Shortage") }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-if="tableLoading">
                                        <td colspan="9" align="center"><strong>{{ $t("Loading_data...") }} </strong>
                                        </td>
                                    </tr>
                                    <tr v-else-if="offloadingsummary.length == 0">
                                        <td colspan="9" align="center" style="background-color: #efefef;">
                                            ({{ $t("No_Data") }})</td>
                                    </tr>
                                    <tr v-else v-for="(data, index) in offloadingsummary" :key="data.id">
                                        <td>{{ data.Dnote_No }}</td>
                                        <td>{{ data.Product_Name }}</td>
                                        <td>{{ data.Product_Quantity }}</td>
                                        <td>{{ data.Transporter }}</td>
                                        <td>{{ data.Driver_Name }}</td>
                                        <td>{{ data.Truck_Number }}</td>
                                        <td>{{ data.net_qty }}</td>
                                        <td>{{ data.dip_qty }}</td>
                                        <td>{{ isNaN(data.net_qty - data.dip_qty) ? 0 : (data.net_qty
                                            - data.dip_qty).toFixed(2) }} <!-- Net Vol - Dip Qty -->
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- Attendant Sales -->
                    <div class="offloading-summary-section">
                        <div class="d-flex justify-content-between align-items-center" style="margin-bottom: 10px;">
                            <h5 style="color: #0000FF; margin: 0;">{{ $t("Attendant_Balancing") }}</h5>

                            <div class="d-flex align-items-center">
                                <input type="checkbox" name="attendantsummary" @input="updateattendantsalescheck"
                                    :value="approvelist.attendantsalescheck"
                                    :checked="approvelist.attendantsalescheck == 1"
                                    title="Check If Shift Attendant Balancing is Verified" style="margin-right: 7px;"
                                    required />
                                <h6 style="color: #FF0000; margin: 0;"><strong>
                                        {{ $t("Attendant_Balancing_is_Verified") }}</strong>
                                </h6>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table id="table3"
                                class="table table-bordered datatable_fake_class table-striped table-hover table-sm"
                                style="color: #194894">
                                <thead>
                                    <tr>
                                        <th>{{ $t("DSM_Name") }}</th>
                                        <th>{{ $t("Cash_Deposit") }}</th>
                                        <th>{{ $t("Cash") }}</th>
                                        <th>{{ $t("Card") }}</th>
                                        <th>{{ $t("Credit") }}</th>
                                        <th>{{ $t("Online") }}</th>
                                        <th>{{ $t("MobilePay") }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-if="tableLoading">
                                        <td colspan="7" align="center"><strong>{{ $t("Loading_data...") }} </strong>
                                        </td>
                                    </tr>
                                    <tr v-else-if="dsmdetails.length == 0">
                                        <td colspan="7" align="center" style="background-color: #efefef;">
                                            ({{ $t("No_Data") }})</td>
                                    </tr>
                                    <tr v-else v-for="(data, index) in dsmdetails" :key="data.id"
                                        :style="{ fontWeight: index === dsmdetails.length - 1 ? 'bold' : 'normal' }">
                                        <td>{{ data.DSM_Name }}</td>
                                        <td>{{ Number(data.Cash_Deposit).toLocaleString() }}</td>
                                        <td>{{ Number(data.Cash).toLocaleString() }}</td>
                                        <td>{{ Number(data.Card).toLocaleString() }}</td>
                                        <td>{{ Number(data.Credit).toLocaleString() }}</td>
                                        <td>{{ Number(data.Online).toLocaleString() }}</td>
                                        <td>{{ Number(data.MobilePay).toLocaleString() }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- Credit Sales Details -->
                    <div class="attendant-reading-section">
                        <div class="d-flex justify-content-between align-items-center" style="margin-bottom: 10px;">
                            <h5 style="color: #0000FF; margin: 0;">{{ $t("Credit_Sales_Details") }}</h5>

                            <div class="d-flex align-items-center">
                                <input type="checkbox" name="creditsales" @input="updatecreditsalescheck"
                                    :value="approvelist.creditsalescheck" :checked="approvelist.creditsalescheck == 1"
                                    title="Check If Shift Credit Sales Detail is Verified" style="margin-right: 7px;"
                                    required />
                                <h6 style="color: #FF0000; margin: 0;"><strong>
                                        {{ $t("Credit_Sales_Detail_is_Verified") }}</strong>
                                </h6>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table id="table3"
                                class="table table-bordered datatable_fake_class table-striped table-hover table-sm"
                                style="color: #194894">
                                <thead>
                                    <tr>
                                        <th>{{ $t("Party_Name") }}</th>
                                        <th>{{ $t("Truck_No") }}</th>
                                        <th>{{ $t("Order_No") }}</th>
                                        <th>{{ $t("Quantity") }}</th>
                                        <th>{{ $t("Amount") }}</th>
                                        <th>{{ $t("Fuel_Name") }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-if="tableLoading">
                                        <td colspan="6" align="center"><strong>{{ $t("Loading_data...") }} </strong>
                                        </td>
                                    </tr>
                                    <tr v-else-if="creditsales.length == 0">
                                        <td colspan="6" align="center" style="background-color: #efefef;">
                                            ({{ $t("No_Data") }})</td>
                                    </tr>
                                    <tr v-else v-for="(data, index) in creditsales" :key="data.id"
                                        :style="{ fontWeight: index === creditsales.length - 1 ? 'bold' : 'normal' }">
                                        <td>{{ data.Route_Id3 }}</td>
                                        <td>{{ data.Vehicle_No }}</td>
                                        <td>{{ data.Depo_No }}</td>
                                        <td>{{ data.Volume }}</td>
                                        <td>{{ Number(data.Amount).toLocaleString() }}</td>
                                        <td>{{ data.Product_Name }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- Card Sales Details -->
                    <div class="attendant-reading-section">
                        <div class="d-flex justify-content-between align-items-center" style="margin-bottom: 10px;">
                            <h5 style="color: #0000FF; margin: 0;">{{ $t("Card_Sales_Details") }}</h5>

                            <div class="d-flex align-items-center">
                                <input type="checkbox" name="cardsales" @input="updatecardsalescheck"
                                    :value="approvelist.cardsalescheck" :checked="approvelist.cardsalescheck == 1"
                                    title="Check If Shift Card Sales Detail is Verified" style="margin-right: 7px;"
                                    required />
                                <h6 style="color: #FF0000; margin: 0;"><strong>
                                        {{ $t("Card_Sales_Details_is_Verified") }}</strong>
                                </h6>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table id="table3"
                                class="table table-bordered datatable_fake_class table-striped table-hover table-sm"
                                style="color: #194894">
                                <thead>
                                    <tr>
                                        <th>{{ $t("Machine_Type") }}</th>
                                        <th>{{ $t("Diesel_Volume") }}</th>
                                        <th>{{ $t("Diesel_Amount") }}</th>
                                        <th>{{ $t("Petrol_Volume") }}</th>
                                        <th>{{ $t("Petrol_Amount") }}</th>
                                        <th>{{ $t("Total_Amount") }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-if="tableLoading">
                                        <td colspan="6" align="center"><strong>{{ $t("Loading_data...") }} </strong>
                                        </td>
                                    </tr>
                                    <tr v-else-if="cardsales.length == 0">
                                        <td colspan="6" align="center" style="background-color: #efefef;">
                                            ({{ $t("No_Data") }})
                                        </td>
                                    </tr>
                                    <tr v-else v-for="(data, index) in cardsales" :key="data.id">
                                        <!-- :style="{ fontWeight: index === cardsales.length - 1 ? 'bold' : 'normal' }" -->
                                        <td>{{ data.card_name }}</td>
                                        <td>{{ data.diesel_vol }}</td>
                                        <td>{{ Number(data.diesel_amt).toLocaleString() }}</td>
                                        <td>{{ data.petrol_vol }}</td>
                                        <td>{{ Number(data.petrol_amt).toLocaleString() }}</td>
                                        <td style="font-weight :bold">{{ Number(data.total_amount).toLocaleString() }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- </div> -->
                    <div class="form-group row align-items-start">
                        <!-- Deposit Slip -->
                        <div class="col-12 col-md-2 mb-2">
                            <label class="col-form-label">{{ $t("Deposit_Slip") }}</label>
                        </div>
                        <div class="col-11 col-md-2 mb-2">
                            <input name="viewimage" type="button" class="btn btn-primary w-80" value="View Image"
                                :disabled="tableLoading" @click="viewimage()" />
                        </div>

                        <!-- Spacer (only visible on md and up) -->
                        <div class="d-none d-md-block col-md-2"></div>

                        <!-- Remark and Submit -->
                        <div class="col-12 col-md-6">
                            <div class="form-group row">
                                <!-- Remark Label -->
                                <div class="col-12 col-sm-4 text-sm-right mb-2">
                                    <label class="col-form-label">
                                        <span class="text-danger">*</span>{{ $t("Remark") }}
                                    </label>
                                </div>
                                <div class="col-12 col-sm-5 mb-2">
                                    <input name="shiftverifyremark" type="text" class="form-control"
                                        @input="updateshiftverfiyremark" :value="para.shiftverifyremark" maxlength="100"
                                        placeholder="Enter Shift Verification Remark" required />
                                </div>

                                <!-- Submit Button -->
                                <div class="col-12 col-sm-3 text-sm-center">
                                    <input name="Save_trx" type="submit" class="btn btn-primary w-100" value="Submit"
                                        :disabled="pumpdetails.length == 0 || para.isShiftVerified == 1 || tableLoading" />
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

                <!-- Image Modal -->
                <div class="modal fade" id="imageModal" tabindex="-1" role="dialog" aria-labelledby="imageModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-xl" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">{{ $t("View_Images") }}</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                                    @click="HideImagePopup()">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div v-if="allImages.length" class="d-flex flex-wrap">
                                    <div v-for="(img, index) in allImages" :key="index" class="image-thumbnail">
                                        <h6>{{ img.label }}</h6>
                                        <a :href="img.url" target="_blank">
                                            <img :src="isPdf(img.url) ? '/public/images/pdf.svg' : img.url"
                                                class="img-thumbnail" style="width: 100px; height: auto;"
                                                alt="Preview" />
                                        </a>
                                    </div>
                                </div>
                                <div v-else>
                                    <p>{{ $t("No_images_found.") }}</p>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>
</template>
<script>
// import * as XLSX from "xlsx";
// import XLSX from "xlsx"; // Import the XLSX library
import { mapGetters, mapActions } from "vuex";

export default {
    data() {
        return {
            User: User, //this user details get from main blade page
            PlantData: [],
            DSMdata: null,
            allImages: [],
            options: {
                format: "YYYY-MM-DD", // 24hours
                useCurrent: true
                // format: "YYYY-MM-DD hh:mm", // 12hours
            },

            page_head: {
                name: this.$t("Shift_Data_Approve")
            },
            headerprops: {
                headername: this.$t("Shift_Data_Verify"),
                issummary: false
            },
            showTables: false,

            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: "Set"
            }
        };
    },
    created() {
        if (this.$route.params.row == undefined) {
            this.$router.go(-1);
        } else {
            this.PlantData = this.$route.params.row;
            this.OldPara = this.$route.params.para;
            this.DSMdata = JSON.parse(this.$route.params.row.DSM_Deposit_Json);
            let Shift_Id = {
                Sid: this.PlantData.Sid,
                Site_Id: this.PlantData.Site_Id,
                Open_Time: this.PlantData.Open_Time,
                Close_Time: this.PlantData.Close_Time,
                Shift_Id: this.PlantData.Shift_Id,
                Shift_No: this.PlantData.Shift_No,
                mod_shift_id: this.PlantData.mod_shift_id,
                isShiftVerified: this.PlantData.isShiftVerified,
            };
            this.setSiteId(this.PlantData.Site_Id);
            if (this.PlantData.Open_Time != undefined) {
                this.setSdate(this.PlantData.Open_Time?.split(" ")[0]);
            }
            this.setShiftId(Shift_Id);
            // this.fetchdevisiondata()
            this.FetchShiftData().then(() => {
            }).catch(error => {
                this.$awn.warning(error);
                this.$router.push({ name: "unauthorize" });
            });
        }
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("ShiftDataApproveIndex", [
            "loading",
            "formLoading",
            "tableLoading",
            "para",
            "site",
            "excel",
            "shiftlist",
            "pumpdetails",
            "tankdetails",
            "dsmdetails",
            "stocksummary",
            "salessummary",
            "creditsales",
            "cardsales",
            "offloadingsummary",
            "attendantsummary",
            "excel",
            "approvelist"

        ]),
        //Check if online mop has value then it will show in table other wise hide
        hasOnlineSales() {
            return this.salessummary.some(data => data.online_volume > 0 || data.online_sales_amount > 0);
        },
        //Check if mobilepay mop has value then it will show in table other wise hide
        hasMobilePaySales() {
            return this.salessummary.some(data => data.mobilepay_volume > 0 || data.mobilepay_sales_amount > 0);
        },
        //Check if Pumptest mop has value then it will show in table other wise hide
        hasPumptestSales() {
            return this.salessummary.some(data => data.pumptest_volume > 0 || data.pumptest_amount > 0);
        },
        //Check if online mop has value then it will show in table other wise hide -> Attendant Summary Table
        hasOnlineSalesAtten() {
            return this.attendantsummary.some(data => data.online_sale > 0 || data.online_sale_amt > 0);
        },
        //Check if mobilepay mop has value then it will show in table other wise hide -> Attendant Summary Table
        hasMobilePaySalesAtten() {
            return this.attendantsummary.some(data => data.mobilepay_sale > 0 || data.mobilepay_sale_amt > 0);
        },
        //Check if Pumptest mop has value then it will show in table other wise hide -> Attendant Summary Table
        hasPumptestSalesAtten() {
            return this.attendantsummary.some(data => data.pumptest_sale > 0 || data.pumptest_sale_amt > 0);
        },
    },
    methods: {
        ...mapActions("ShiftDataApproveIndex", [
            "resetstate",
            "fetchsitedata",
            "updateShiftOptions",
            "FetchShiftData",
            "setSiteId",
            "setSdate",
            "setShiftId",
            "fetchsiteOnUser",
            "setshiftpumpreadingcheck",
            "setshifttankreadingcheck",
            "setshiftstocksummarycheck",
            "setshiftsalessummarycheck",
            "setshiftattendantsummarycheck",
            "setshiftoffloadingsummarycheck",
            "setshiftattendantsalescheck",
            "setshiftcreditsalescheck",
            "setshiftcardsalescheck",
            "SaveVerifyRecord",
            "setshiftverfiyremark"
        ]),
        updateSite(value) {
            this.setSiteId(value);
        },
        updateshift(value) {
            this.setShiftId(value);
        },
        updateSdate(value) {
            this.setSdate(value);
        },
        fetchsiteOnUser() {
            if (this.User.Role_Id == 4) {
                let site = this.site[0]['Site_Id'];
                this.setSiteId(site);
            }
        },
        submitForm() {
            this.FetchShiftData().then(() => {
                this.showTables = true;
            }).catch(error => {
                this.$awn.warning(error);
            });
        },
        //calculate DayShort (DipStock  - BookStock)
        CalDayShort(Final_Volume, Ini_Volume, Total_Sales, FinalInvoice_Qty) {
            let DayShort = 0;
            let BookStock = isNaN(parseFloat(Ini_Volume) - parseFloat(Total_Sales) +
                parseFloat(FinalInvoice_Qty || 0))
                ? 0
                : (parseFloat(Ini_Volume) - parseFloat(Total_Sales) +
                    parseFloat(FinalInvoice_Qty || 0)).toFixed(2)

            DayShort = parseFloat(Final_Volume - BookStock).toFixed(2);
            return DayShort;
        },
        //Pump Reading Check
        updatepumpreadingcheck(e) {
            let value = 1;
            if (!e.target.checked) value = 0;
            this.setshiftpumpreadingcheck(value);
        },
        //Tank Reading Check
        updatetankreadingcheck(e) {
            let value = 1;
            if (!e.target.checked) value = 0;
            this.setshifttankreadingcheck(value);
        },
        //Stock Summary Check
        updatestocksummarycheck(e) {
            let value = 1;
            if (!e.target.checked) value = 0;
            this.setshiftstocksummarycheck(value);
        },
        //Sales Summary Check
        updatesalessummarycheck(e) {
            let value = 1;
            if (!e.target.checked) value = 0;
            this.setshiftsalessummarycheck(value);
        },
        //Attendant Summary Check
        updateattendantsummarycheck(e) {
            let value = 1;
            if (!e.target.checked) value = 0;
            this.setshiftattendantsummarycheck(value);
        },
        // Offloading Summary
        updateoffloadingsummarycheck(e) {
            let value = 1;
            if (!e.target.checked) value = 0;
            this.setshiftoffloadingsummarycheck(value);
        },
        // Attendant Sales
        updateattendantsalescheck(e) {
            let value = 1;
            if (!e.target.checked) value = 0;
            this.setshiftattendantsalescheck(value);
        },
        // Credit Sales Details
        updatecreditsalescheck(e) {
            let value = 1;
            if (!e.target.checked) value = 0;
            this.setshiftcreditsalescheck(value);
        },
        // Card Sales Details
        updatecardsalescheck(e) {
            let value = 1;
            if (!e.target.checked) value = 0;
            this.setshiftcardsalescheck(value);
        },
        updateshiftverfiyremark(e) {
            this.setshiftverfiyremark(e.target.value);
        },
        viewimage() {
            this.allImages = [];

            // Handle multiple card slips
            const cardImages = this.DSMdata?.Card?.image?.card || [];
            if (Array.isArray(cardImages) && cardImages.length > 0) {
                cardImages.forEach((img, index) => {
                    this.allImages.push({
                        label: `Card Slip ${index + 1}`,
                        url: `/relcon-tech/${img}`
                    });
                });
            }

            // Handle multiple deposit slips
            const depositImages = this.DSMdata?.Deposit?.Deposit_Slip?.Deposit || [];
            if (Array.isArray(depositImages) && depositImages.length > 0) {
                depositImages.forEach((img, index) => {
                    this.allImages.push({
                        label: `Deposit Slip ${index + 1}`,
                        url: `/relcon-tech/${img}`
                    });
                });
            }

            $('#imageModal').modal('show'); // Show modal
        },
        HideImagePopup() {
            // Hide the modal
            $('#imageModal').modal('hide');
        },
        isPdf(url) {
            return url.toLowerCase().endsWith('.pdf');
        },

        Savebtnverify() {
            //Ask Prompt before Save Readings ask user
            this.$swal({
                title: 'Are you sure Shift Data Verified ?',
                text: 'Plant Code ' + this.para.Site_Id + ' &  Shift No ' + this.para.Shift_Id.Shift_No,
                showCancelButton: true,
                confirmButtonText: 'Yes',
                confirmButtonColor: '#24a0ed',
                focusCancel: true,
                reverseButtons: true,
            }).then((result) => {
                if (result.value) {
                    //Accepting the condition by client                           
                    this.SaveVerifyRecord().then(response => {
                        this.$awn.success(response.data.message);
                        this.$router.push({ name: "approve.shiftdata.index", params: { Site_Id: this.OldPara.Site_Id, Start_Date: this.OldPara.Start_Date, End_Date: this.OldPara.End_Date } });
                    }).catch(error => {
                        this.$awn.warning(error);
                    });
                }
            });

        },
    }
};
</script>
<style scoped>
.image-thumbnail {
    margin: 10px;
    width: 200px;
}

.image-thumbnail img {
    width: 100%;
    height: 120px;
    object-fit: cover;
    border: 1px solid #ccc;
    border-radius: 4px;
    cursor: pointer;
    transition: transform 0.2s;
}

.image-thumbnail img:hover {
    transform: scale(1.05);
}
</style>