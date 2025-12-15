<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <div class="card-body">
                <!-- Full screen loader -->
                <!-- <loadingoverlay-component v-if="loading"></loadingoverlay-component> -->
                <!-- Simple loader -->
                <!-- <loadingtable-component v-if="loading"></loadingtable-component> -->
                <form @submit.prevent="submitForm" class="form-horizontal">
                    <div class="card-body">
                        <div class="form-group row position-relative">
                            <!-- 🔄 Spinner Overlay -->
                            <div v-if="formLoading"
                                class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                                style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                                <i class="fa fa-refresh mr-3" :class="{ 'fa-spin': formLoading }"></i>
                                <strong> {{ $t("Please_Wait...") }}</strong>
                            </div>
                            <div class="form-group row w-100">
                                <!-- RoCode -->
                                <label class="col-sm-2 col-form-label">{{ $t("Plant_Code") }}</label>
                                <div class="col-md-3">
                                    <v-select name="Site_Id" label="Site_Name" @input="updateSite" :value="para.Site_Id"
                                        :reduce="Site_Id => Site_Id.Site_Id" :options="site">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!para.Site_Id" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                                <!-- Date -->
                                <label class="offset-md-1 col-sm-1 col-form-label">{{ $t("Date") }}</label>
                                <div class="col-md-3">
                                    <date-picker id="Start_Date" :value="para.Start_Date" @input="updateSdate"
                                        :config="options" required autocomplete="off"></date-picker>
                                </div>
                            </div>

                            <div class="form-group row w-100">
                                <!-- Shift -->
                                <label class="col-sm-2 col-form-label">{{ $t("Shift") }}</label>
                                <div class="col-md-3">
                                    <v-select name="Shift_Id" label="mod_shift_id" :value="para.Shift_Id"
                                        @input="updateshift" :reduce="Shift_Id => Shift_Id" :options="shiftlist">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!para.Shift_Id" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                                <!-- Go -->
                                <div class="offset-md-2 col-md-1">
                                    <vue-button-spinner class="btn btn-primary btn-block btn-sm"
                                        :isLoading="tableLoading" :disabled="tableLoading">
                                        <template v-if="!tableLoading">{{ $t("Go") }}</template>
                                        <template v-if="tableLoading">{{ $t("Wait...") }}</template>
                                    </vue-button-spinner>
                                </div>
                                <!-- EXCEL(XLS) -->
                                <div class="col-md-1">
                                    <input type="button" class="btn btn-block btn-sm btn-success" value="XLS"
                                        @click="downloadExcel" :disabled="pumpdetails.length === 0" />
                                </div>

                            </div>
                        </div>
                    </div>
                </form>

                <!-- <div v-if="showTables">  TEMP STOP-->
                <!-- Pump Reading -->
                <div class="pump-reading-section">
                    <h5 style="color: #0000FF;">{{ $t("Pump_Reading") }}</h5>
                    <div class="table-responsive">
                        <table id="table1"
                            class="table table-bordered datatable_fake_class table-striped table-hover table-sm text-center"
                            style="color: #194894">
                            <thead>
                                <tr>
                                    <th>{{ $t("DU_No") }}</th>
                                    <th>{{ $t("Pump_No") }}</th>
                                    <th>{{ $t("Nozzle_No") }}</th>
                                    <th>{{ $t("Product") }}</th>
                                    <th>{{ $t("Attendant") }}</th>
                                    <th>{{ $t("Start_Totalizer") }}</th>
                                    <th>{{ $t("End_Totalizer") }}</th>
                                    <th>{{ $t("Tot._Sales") }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="tableLoading">
                                    <td colspan="10"><strong>{{ $t("Loading_data...") }} </strong></td>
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
                                    <!-- <td> {{ data.Difference }}</td> -->
                                    <td>{{ isNaN(parseFloat(data.Difference)) ? '' :
                                        parseFloat(data.Difference).toLocaleString('en-US', {
                                            minimumFractionDigits: 2, maximumFractionDigits: 2
                                        }) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- Tank Reading -->
                <div class=" tank-reading-section">
                    <h5 style="color: #0000FF;">{{ $t("Tank_Reading") }}</h5>
                    <div class="table-responsive">
                        <table id="table2"
                            class="table table-bordered datatable_fake_class table-striped table-hover table-sm text-center"
                            style="color: #194894">
                            <thead>
                                <tr>
                                    <th>{{ $t("Tank_No") }}</th>
                                    <th>{{ $t("Product") }}</th>
                                    <th>{{ $t("Open_Dip") }}</th>
                                    <th>{{ $t("Start_Volume") }}</th>
                                    <th>{{ $t("Close_Dip") }}</th>
                                    <th>{{ $t("End_Volume") }}</th>
                                    <th>{{ $t("Tank_Sale") }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="tableLoading">
                                    <td colspan="10"><strong>{{ $t("Loading_data...") }} </strong></td>
                                </tr>
                                <tr v-else-if="tankdetails.length == 0">
                                    <td colspan="10" align="center" style="background-color: #efefef;">
                                        ({{ $t("No_Data") }})</td>
                                </tr>
                                <tr v-else v-for="(data, index) in tankdetails" :key="data.id">
                                    <td>{{ data.Tank_No }}</td>
                                    <td>{{ data.Product_Name }}</td>
                                    <td>{{ data.Open_Dip }}</td>
                                    <!-- <td>{{ data.Ini_Volume }}</td> -->
                                    <td>{{ isNaN(parseFloat(data.Ini_Volume)) ? '' :
                                        parseFloat(data.Ini_Volume).toLocaleString('en-US', {
                                            minimumFractionDigits: 2, maximumFractionDigits: 2
                                        }) }}</td>
                                    <td>{{ data.Close_Dip }}</td>
                                    <!--<td>{{ data.Final_Volume }}</td>-->
                                    <td>{{ isNaN(parseFloat(data.Final_Volume)) ? '' :
                                        parseFloat(data.Final_Volume).toLocaleString('en-US', {
                                            minimumFractionDigits: 2, maximumFractionDigits: 2
                                        }) }}</td>
                                    <!-- <td>{{ data.Tank_Sale }}</td> -->
                                    <td>{{ isNaN(parseFloat(data.Tank_Sale)) ? '' :
                                        parseFloat(data.Tank_Sale).toLocaleString('en-US', {
                                            minimumFractionDigits: 2, maximumFractionDigits: 2
                                        }) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- Stock Summary -->
                <div class="pump-reading-section">
                    <h5 style="color: #0000FF;">{{ $t("Stock_Summary") }}</h5>
                    <div class="table-responsive">
                        <table id="table1"
                            class="table table-bordered datatable_fake_class table-striped table-hover table-sm text-center"
                            style="color: #194894">
                            <thead>
                                <tr>
                                    <th>{{ $t("Product") }}</th>
                                    <th>{{ $t("Opening_Dip_Stock") }}</th>
                                    <th>{{ $t("Opening_Book_Stock") }}</th>
                                    <th>{{ $t("Closing_Dip_Stock") }}</th>
                                    <th>{{ $t("Closing_Book_Stock") }}</th>
                                    <th>{{ $t("Received_Qty") }}</th><!-- Fuel Delivery -->
                                    <th>{{ $t("Offloading_Qty") }}</th>
                                    <th>{{ $t("Day_Sale") }}</th><!-- transaction sale data -->
                                    <!-- <th>Trx Sales</th> -->

                                    <!-- <th>Closing Book Stock</th> -->
                                    <th>{{ $t("Day_Short") }}</th>
                                    <th>{{ $t("Offloading_Short") }}</th>
                                    <th>{{ $t("Accum._Short") }}</th>
                                    <!-- <th>Truck No</th>
                                        <th>DN No/Inv No</th>
                                        <th>Driver's Name</th>
                                        <th>Transporter Name</th> -->
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="tableLoading">
                                    <td colspan="15"><strong>{{ $t("Loading_data...") }} </strong></td>
                                </tr>
                                <tr v-else-if="stocksummary.length == 0">
                                    <td colspan="15" align="center" style="background-color: #efefef;">
                                        ({{ $t("No_Data") }})
                                    </td>
                                </tr>
                                <tr v-else v-for="(data, index) in stocksummary" :key="data.id">
                                    <td>{{ data.Product_Name }}</td>
                                    <!-- <td>{{ data.Ini_Volume }}</td> -->
                                    <td>{{ isNaN(parseFloat(data.Ini_Volume)) ? '' :
                                        parseFloat(data.Ini_Volume).toLocaleString('en-US', {
                                            minimumFractionDigits: 2, maximumFractionDigits: 2
                                        }) }}</td>
                                    <!-- <td>{{ data.Open_Book_Stock }}</td> -->
                                    <td>{{ isNaN(parseFloat(data.Open_Book_Stock)) ? '' :
                                        parseFloat(data.Open_Book_Stock).toLocaleString('en-US', {
                                            minimumFractionDigits: 2, maximumFractionDigits: 2
                                        }) }}</td>
                                    <!-- <td>{{ isNaN(parseFloat(data.Ini_Volume) - parseFloat(data.Total_Sales) +
                                        parseFloat(data.FinalInvoice_Qty || 0))
                                        ? 0
                                        : (parseFloat(data.Ini_Volume) - parseFloat(data.Total_Sales) +
                                            parseFloat(data.FinalInvoice_Qty || 0)).toFixed(2) }}
                                    </td>  -->
                                    <!-- Book Stock-->
                                    <!-- <td>{{ data.Final_Volume }}</td> -->
                                    <td>{{ isNaN(parseFloat(data.Final_Volume)) ? '' :
                                        parseFloat(data.Final_Volume).toLocaleString('en-US', {
                                            minimumFractionDigits: 2, maximumFractionDigits: 2
                                        }) }}</td>
                                    <!-- <td>{{ data.Book_Stock }}</td> -->
                                    <td>{{ isNaN(parseFloat(data.Book_Stock)) ? '' :
                                        parseFloat(data.Book_Stock).toLocaleString('en-US', {
                                            minimumFractionDigits: 2, maximumFractionDigits: 2
                                        }) }}</td>
                                    <!-- <td>
                                        {{
                                            (
                                                parseFloat(data.Final_Volume || 0) -
                                                parseFloat(data.Total_Sales || 0)
                                            ).toFixed(2)
                                        }}
                                    </td>  -->
                                    <!-- <td>{{ data.FinalNet_Volume }}</td> -->
                                    <td>{{ isNaN(parseFloat(data.FinalNet_Volume)) ? '' :
                                        parseFloat(data.FinalNet_Volume).toLocaleString('en-US', {
                                            minimumFractionDigits: 2, maximumFractionDigits: 2
                                        }) }}</td>
                                    <!-- <td>{{ data.FinalInvoice_Qty }}</td> -->
                                    <td>{{ isNaN(parseFloat(data.FinalInvoice_Qty)) ? '' :
                                        parseFloat(data.FinalInvoice_Qty).toLocaleString('en-US', {
                                            minimumFractionDigits: 2, maximumFractionDigits: 2
                                        }) }}</td>
                                    <!-- <td>{{ data.Sales }}</td> -->
                                    <!-- <td>{{ (parseFloat(data.Sales) + parseFloat(data.FinalNet_Volume ||
                                            0)).toFixed(2) }}
                                        </td> -->
                                    <!-- <td>{{ data.Total_Sales }}</td> -->
                                    <td>{{ isNaN(parseFloat(data.Total_Sales)) ? '' :
                                        parseFloat(data.Total_Sales).toLocaleString('en-US', {
                                            minimumFractionDigits: 2, maximumFractionDigits: 2
                                        }) }}</td>
                                    <!--<td>{{ data.Final_Volume }}</td> --><!--Dip Stock-->

                                    <td>{{
                                        CalDayShort(data.Final_Volume, data.Ini_Volume,
                                            data.Total_Sales, data.FinalInvoice_Qty) }}
                                    </td> <!-- Day Short--> <!--Calculate DayShort with function-->

                                    <td>{{ isNaN(parseFloat(data.Shortage).toFixed(2)) ?
                                        0 : parseFloat(data.Shortage).toFixed(2) }}
                                    </td>
                                    <!-- <td>
                                        {{
                                            (
                                                parseFloat(data.Ini_Volume || 0) -
                                                parseFloat(data.Total_Sales || 0) +
                                                parseFloat(data.FinalInvoice_Qty || 0) -
                                                parseFloat(data.Final_Volume || 0)
                                            ).toFixed(2)
                                        }}
                                    </td> -->
                                    <td>
                                        {{
                                            (
                                                parseFloat(data.Book_Stock || 0) -
                                                parseFloat(data.Final_Volume || 0)
                                            ).toFixed(2)
                                        }}
                                    </td>
                                    <!-- Accumulated Short -->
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
                    <h5 style="color: #0000FF;">{{ $t("Sales_Summary") }}</h5>
                    <div class="table-responsive">
                        <table id="table2"
                            class="table table-bordered datatable_fake_class table-striped table-hover table-sm text-center"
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
                                    <th v-if="hasKazangSales">{{ $t("Kazang(Ltrs)") }}</th>
                                    <th>{{ $t("Total_Sales_(Ltrs)") }}</th>
                                    <th>{{ $t("Cash_Sales_Amount") }}</th>
                                    <th>{{ $t("Card_Sales_Amount") }}</th>
                                    <th>{{ $t("Credit_Sales_Amount") }}</th>
                                    <th v-if="hasOnlineSales">{{ $t("Online_Sales_Amount") }}</th>
                                    <th v-if="hasMobilePaySales">{{ $t("Mobile_Pay_Sales_Amount") }}</th>
                                    <th v-if="hasPumptestSales">{{ $t("Pump_Test_Amount") }}</th>
                                    <th v-if="hasKazangSales">{{ $t("Kazang_Sales_Amount") }}</th>
                                    <th>{{ $t("Total_Sales_Amount") }}</th>
                                    <!-- <th>Test = 0</th> -->
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="tableLoading">
                                    <td colspan="12"><strong>{{ $t("Loading_data...") }} </strong></td>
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
                                    <!-- <td>{{ data.cash_sales_volume }}</td> -->
                                    <td>{{ isNaN(parseFloat(data.cash_sales_volume)) ? '' :
                                        parseFloat(data.cash_sales_volume).toLocaleString('en-US', {
                                            minimumFractionDigits: 2, maximumFractionDigits: 2
                                        }) }}</td>
                                    <!-- <td>{{ data.credit_sales_volume }}</td> -->
                                    <td>{{ isNaN(parseFloat(data.credit_sales_volume)) ? '' :
                                        parseFloat(data.credit_sales_volume).toLocaleString('en-US', {
                                            minimumFractionDigits: 2, maximumFractionDigits: 2
                                        }) }}</td>
                                    <!-- <td>{{ data.card_volume }}</td> -->
                                    <td>{{ isNaN(parseFloat(data.card_volume)) ? '' :
                                        parseFloat(data.card_volume).toLocaleString('en-US', {
                                            minimumFractionDigits: 2, maximumFractionDigits: 2
                                        }) }}</td>
                                    <td v-if="hasOnlineSales">{{ data.online_volume }}</td>
                                    <td v-if="hasMobilePaySales">{{ data.mobilepay_volume }}</td>
                                    <td v-if="hasPumptestSales">{{ data.pumptest_volume }}</td>
                                    <td v-if="hasKazangSales">{{ data.kazang_volume }}</td>
                                    <!-- <td>{{ data.total_sales }}</td> -->
                                    <td>{{ isNaN(parseFloat(data.total_sales)) ? '' :
                                        parseFloat(data.total_sales).toLocaleString('en-US', {
                                            minimumFractionDigits: 2, maximumFractionDigits: 2
                                        }) }}</td>
                                    <!-- <td>{{ data.cash_sales_amount }}</td> -->
                                    <td>{{ Number(data.cash_sales_amount).toLocaleString() }}</td>
                                    <!-- <td>{{ data.card_sales_amount }}</td> -->
                                    <td>{{ Number(data.card_sales_amount).toLocaleString() }}</td>
                                    <!-- <td>{{ data.credit_sales_amount }}</td> -->
                                    <td>{{ Number(data.credit_sales_amount).toLocaleString() }}</td>
                                    <!-- <td v-if="hasOnlineSales">{{ data.online_sales_amount }}</td> -->
                                    <td v-if="hasOnlineSales">
                                        {{ Number(data.online_sales_amount).toLocaleString() }}
                                    </td>
                                    <td v-if="hasMobilePaySales">
                                        {{ Number(data.mobilepay_sales_amount).toLocaleString() }}
                                    </td>
                                    <td v-if="hasPumptestSales">{{ Number(data.pumptest_amount).toLocaleString() }}</td>
                                    <td v-if="hasKazangSales">{{ Number(data.kazang_sales_amount).toLocaleString() }}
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
                    <h5 style="color: #0000FF;">{{ $t("Attendant_Summary") }}</h5>
                    <div class="table-responsive">
                        <table id="table3"
                            class="table table-bordered datatable_fake_class table-striped table-hover table-sm text-center"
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
                                    <th v-if="hasKazangSales">{{ $t("Kazang(Ltrs)") }}</th>
                                    <th>{{ $t("Total_Sales(Ltrs)") }}</th>
                                    <th>{{ $t("Cash_Sales_Amount") }}</th>
                                    <th>{{ $t("Credit_Sales_Amount") }}</th>
                                    <th>{{ $t("Card_Sales_Amount") }}</th>
                                    <th v-if="hasOnlineSalesAtten">{{ $t("Online_Sales_Amount") }}</th>
                                    <th v-if="hasMobilePaySalesAtten">{{ $t("Mobile_Pay_Amount") }}</th>
                                    <th v-if="hasPumptestSalesAtten">{{ $t("Pump_Test_Amount") }}</th>
                                    <th v-if="hasKazangSales">{{ $t("Kazang_Sales_Amount") }}</th>
                                    <th>{{ $t("Total_Sales_Amount") }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="tableLoading">
                                    <td colspan="15"><strong>{{ $t("Loading_data...") }} </strong></td>
                                </tr>
                                <tr v-else-if="attendantsummary.length == 0">
                                    <td colspan="15" align="center" style="background-color: #efefef;">
                                        ({{ $t("No_Data") }})</td>
                                </tr>
                                <tr v-else v-for="(data, index) in attendantsummary" :key="data.id"
                                    :style="{ fontWeight: index === attendantsummary.length - 1 ? 'bold' : 'normal' }">
                                    <td>{{ data.attendant }}</td>
                                    <!-- <td>{{ data.cash_sale }}</td> -->
                                    <td>{{ isNaN(parseFloat(data.cash_sale)) ? '' :
                                        parseFloat(data.cash_sale).toLocaleString('en-US', {
                                            minimumFractionDigits: 2, maximumFractionDigits: 2
                                        }) }}</td>
                                    <!-- <td>{{ data.credit_sale }}</td> -->
                                    <td>{{ isNaN(parseFloat(data.credit_sale)) ? '' :
                                        parseFloat(data.credit_sale).toLocaleString('en-US', {
                                            minimumFractionDigits: 2, maximumFractionDigits: 2
                                        }) }}</td>
                                    <!-- <td>{{ data.card_sale }}</td> -->
                                    <td>{{ isNaN(parseFloat(data.card_sale)) ? '' :
                                        parseFloat(data.card_sale).toLocaleString('en-US', {
                                            minimumFractionDigits: 2, maximumFractionDigits: 2
                                        }) }}</td>
                                    <td v-if="hasOnlineSalesAtten">{{ data.online_sale }}</td>
                                    <td v-if="hasMobilePaySalesAtten">{{ data.mobilepay_sale }}</td>
                                    <td v-if="hasPumptestSalesAtten">{{ data.pumptest_sale }}</td>
                                    <td v-if="hasKazangSales">{{ data.kazang_volume }}</td>
                                    <!-- <td>{{ data.total_sale }}</td> -->
                                    <td>{{ isNaN(parseFloat(data.total_sale)) ? '' :
                                        parseFloat(data.total_sale).toLocaleString('en-US', {
                                            minimumFractionDigits: 2, maximumFractionDigits: 2
                                        }) }}</td>
                                    <td>{{ Number(data.cash_sale_amt).toLocaleString() }}</td>
                                    <td>{{ Number(data.credit_sale_amt).toLocaleString() }}</td>
                                    <td>{{ Number(data.card_sale_amt).toLocaleString() }}</td>
                                    <td v-if="hasOnlineSalesAtten">{{ Number(data.online_sale_amt).toLocaleString() }}
                                    </td>
                                    <td v-if="hasMobilePaySalesAtten">{{
                                        Number(data.mobilepay_sale_amt).toLocaleString() }}
                                    </td>
                                    <td v-if="hasPumptestSalesAtten">
                                        {{ Number(data.pumptest_sale_amt).toLocaleString() }}
                                    </td>
                                    <td v-if="hasKazangSales">
                                        {{ Number(data.kazang_sales_amount).toLocaleString() }}
                                    </td>
                                    <td>{{ Number(data.total_sale_amt).toLocaleString() }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Offloading Summary -->
                <div class="offloading-summary-section">
                    <h5 style="color: #0000FF;">{{ $t("Offloading_Summary") }}</h5>
                    <div class="table-responsive">
                        <table id="table3"
                            class="table table-bordered datatable_fake_class table-striped table-hover table-sm text-center"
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
                                    <td colspan="9"><strong>{{ $t("Loading_data...") }} </strong></td>
                                </tr>
                                <tr v-else-if="offloadingsummary.length == 0">
                                    <td colspan="9" align="center" style="background-color: #efefef;">
                                        ({{ $t("No_Data") }})</td>
                                </tr>
                                <tr v-else v-for="(data, index) in offloadingsummary" :key="data.id">
                                    <td>{{ data.Dnote_No }}</td>
                                    <td>{{ data.Product_Name }}</td>
                                    <!-- <td>{{ data.Product_Quantity }}</td> -->
                                    <td>{{ isNaN(parseFloat(data.Product_Quantity)) ? '' :
                                        parseFloat(data.Product_Quantity).toLocaleString('en-US', {
                                            minimumFractionDigits: 2, maximumFractionDigits: 2
                                        }) }}</td>
                                    <td>{{ data.Transporter }}</td>
                                    <td>{{ data.Driver_Name }}</td>
                                    <td>{{ data.Truck_Number }}</td>
                                    <!-- <td>{{ data.net_qty }}</td> -->
                                    <td>{{ isNaN(parseFloat(data.net_qty)) ? '' :
                                        parseFloat(data.net_qty).toLocaleString('en-US', {
                                            minimumFractionDigits: 2, maximumFractionDigits: 2
                                        }) }}</td>
                                    <!-- <td>{{ data.dip_qty }}</td> -->
                                    <td>{{ isNaN(parseFloat(data.dip_qty)) ? '' :
                                        parseFloat(data.dip_qty).toLocaleString('en-US', {
                                            minimumFractionDigits: 2, maximumFractionDigits: 2
                                        }) }}</td>
                                    <td>{{ isNaN(data.net_qty - data.dip_qty) ? 0 : (data.net_qty
                                        - data.dip_qty).toFixed(2) }} <!-- Net Vol - Dip Qty -->
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Attendant Sales -->
                <div class="attendant-reading-section">
                    <h5 style="color: #0000FF;">{{ $t("Attendant_Balancing") }}</h5>
                    <div class="table-responsive">
                        <table id="table3"
                            class="table table-bordered datatable_fake_class table-striped table-hover table-sm text-center"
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
                                    <td colspan="7"><strong>{{ $t("Loading_data...") }} </strong></td>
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
                    <h5 style="color: #0000FF;">{{ $t("Credit_Sales_Details") }}</h5>
                    <div class="table-responsive">
                        <table id="table3"
                            class="table table-bordered datatable_fake_class table-striped table-hover table-sm text-center"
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
                                    <td colspan="6"><strong>{{ $t("Loading_data...") }} </strong></td>
                                </tr>
                                <tr v-else-if="creditsales.length == 0">
                                    <td colspan="6" align="center" style="background-color: #efefef;">({{ $t("No_Data")
                                    }})</td>
                                </tr>
                                <tr v-else v-for="(data, index) in creditsales" :key="data.id"
                                    :style="{ fontWeight: index === creditsales.length - 1 ? 'bold' : 'normal' }">
                                    <td>{{ data.Route_Id3 }}</td>
                                    <td>{{ data.Vehicle_No }}</td>
                                    <td>{{ data.Depo_No }}</td>
                                    <!-- <td>{{ data.Volume }}</td> -->
                                    <td>{{ isNaN(parseFloat(data.Volume)) ? '' :
                                        parseFloat(data.Volume).toLocaleString('en-US', {
                                            minimumFractionDigits: 2, maximumFractionDigits: 2
                                        }) }}</td>
                                    <td>{{ Number(data.Amount).toLocaleString() }}</td>
                                    <td>{{ data.Product_Name }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- Card Sales Details -->
                <div class="attendant-reading-section">
                    <h5 style="color: #0000FF;">{{ $t("Card_Sales_Details") }}</h5>
                    <div class="table-responsive">
                        <table id="table3"
                            class="table table-bordered datatable_fake_class table-striped table-hover table-sm text-center"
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
                                    <td colspan="6"><strong>{{ $t("Loading_data...") }} </strong></td>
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
                                    <td style="font-weight :bold">{{ Number(data.total_amount).toLocaleString() }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- </div> -->
            </div>
        </div>
    </div>
</template>
<script>
import * as XLSX from "xlsx";
// import XLSX from "xlsx"; // Import the XLSX library
import { mapGetters, mapActions } from "vuex";

export default {
    data() {
        return {
            User: User, //this user details get from main blade page
            options: {
                format: "YYYY-MM-DD", // 24hours
                useCurrent: true
                // format: "YYYY-MM-DD hh:mm", // 12hours
            },

            page_head: {
                name: "Daily Sales Report"
            },
            headerprops: {
                headername: "Daily Sales Report",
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
    watch: {
        'para.Start_Date'(newDate) {
            this.updateShiftOptions();
        },
    },
    created() {
        // this.fetchdevisiondata()
        this.fetchsitedata().then(() => {
            if (this.User.Role_Id == 4 && this.User.User_Type == 4) {
                this.fetchsiteOnUser();
            }
        })
            .catch(error => {
                this.$awn.warning(error);
                this.$router.push({ name: "unauthorize" });
            });
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("DailyShiftIndex", [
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
            "excel"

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
        //Check if KAZANG mop has value then it will show in table other wise hide
        hasKazangSales() {
            return this.salessummary.some(data => data.kazang_volume > 0 || data.kazang_sales_amount > 0);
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
        ...mapActions("DailyShiftIndex", [
            "resetstate",
            "fetchsitedata",
            "updateShiftOptions",
            "FetchShiftData",
            "setSiteId",
            "setSdate",
            "setShiftId",
            "fetchsiteOnUser"
        ]),
        downloadExcel() {
            // Create a new workbook
            const wb = XLSX.utils.book_new();

            // Initialize a combined data array
            const combinedData = [];

            // Function to add a table with a title
            const addTable = (title, data) => {
                // Add title
                combinedData.push([title]);
                // Add table headers
                combinedData.push(...data);
                // Add an empty row for spacing
                combinedData.push([]);
            };
            // Prepare Pump Reading data
            const pumpHeaders = ["DU No", "Pump No", "Nozzle No", "Product", "Attendant", "Start Totalizer", "End Totalizer", "Tot. Sales"];
            const pumpData = this.pumpdetails.map(data => [data.DU_No, data.Pump_No, data.Nozzle_No, data.Product_Name, data.Attendant_Name, data.Start_Totalizer, data.End_Totalizer, data.Difference]);
            addTable("Pump Reading", [pumpHeaders, ...pumpData]);

            // Prepare Tank Reading data
            const tankHeaders = ["Tank No", "Product", "Open Dip", "Start Volume", "Close Dip", "End Volume", "Tank Sale"];
            const tankData = this.tankdetails.map(data => [data.Tank_No, data.Product_Name, data.Open_Dip, data.Ini_Volume, data.Close_Dip, data.Final_Volume, data.Tank_Sale]);
            addTable("Tank Reading", [tankHeaders, ...tankData]);

            // Prepare Stock Summary data
            const stockHeaders = [
                "Product", "Opening Dip Stock", "Opening Book Stock", "Closing Book Stock", "Recieved Qty", "Offloading Qty", "Day Sale",
                "Closing Dip Stock", "Closing Book Stock", "Day Short", "Offloading Short", "Accum. Short", "Truck No",
                "DN No/Inv No", "Driver's Name", "Transporter Name"
            ];


            const stockData = this.stocksummary.map(data => [
                data.Product_Name,
                data.Ini_Volume, // Opening Dip Stock
                data.Open_Book_Stock, // Open Book Stock
                // (
                //     parseFloat(data.Final_Volume || 0) -
                //     parseFloat(data.Total_Sales || 0)).toFixed(2), // Closing Book Stock
                data.Final_Volume,
                data.FinalNet_Volume, // Received Qty
                data.FinalInvoice_Qty, // Offloading Qty
                data.Total_Sales, // Day Sale
                data.Final_Volume, // Closing Dip Stock
                (
                    parseFloat(data.Ini_Volume || 0) -
                    parseFloat(data.Total_Sales || 0) +
                    parseFloat(data.FinalInvoice_Qty || 0)
                ).toFixed(2), // Closing Book Stock
                this.CalDayShort(data.Final_Volume, data.Ini_Volume, data.Total_Sales, data.FinalInvoice_Qty), // Day Short
                isNaN(parseFloat(data.Shortage)) ? 0 : parseFloat(data.Shortage).toFixed(2), // Offloading Short
                (
                    parseFloat(data.Ini_Volume || 0) -
                    parseFloat(data.Total_Sales || 0) +
                    parseFloat(data.FinalInvoice_Qty || 0) -
                    parseFloat(data.Final_Volume || 0)
                ).toFixed(2), // Accumulated Short
                data.Truck_No,
                data.Invoice_No,
                data.Driver_Name,
                data.Transaporter_Name
            ]);

            addTable("Stock Summary", [stockHeaders, ...stockData]);

            // Prepare Sales Summary data
            // const salesHeaders = ["Product", "Cash Sales (Ltrs)", "Credit Sales (Ltrs)", "Card (Ltrs)", "Total Sales (Ltrs)", "Cash Sales Amount", "Card Sales Amount", "Credit Sales Amount", "Total Sales Amount"];
            const salesHeaders = [
                "Product", "Cash Sales (Ltrs)", "Credit Sales (Ltrs)", "Card (Ltrs)", "Total Sales (Ltrs)",
                "Cash Sales Amount", "Card Sales Amount", "Credit Sales Amount", "Total Sales Amount"
            ];
            if (this.hasOnlineSales) {
                salesHeaders.splice(4, 0, "Online (Ltrs)");
                salesHeaders.splice(10, 0, "Online Sales Amount");
            }
            if (this.hasMobilePaySales) {
                salesHeaders.splice(5, 0, "Mobile Pay (Ltrs)");
                salesHeaders.splice(11, 0, "Mobile Pay Sales Amount");
            }
            if (this.hasPumptestSales) {
                salesHeaders.splice(6, 0, "Pump Test (Ltrs)");
                salesHeaders.splice(12, 0, "Pump Test Amount");
            }
            if (this.hasPumptestSales) {
                salesHeaders.splice(7, 0, "Kazang(Ltrs)");
                salesHeaders.splice(13, 0, "Kazang Sales Amount");
            }
            // const salesData = this.salessummary.map(data => [data.Product, data.cash_sales_volume, data.credit_sales_volume, data.card_volume, data.total_sales, data.cash_sales_amount, data.card_sales_amount, data.credit_sales_amount, data.total_sales_amount]);
            const salesData = this.salessummary.map(data => {
                let row = [
                    data.product, data.cash_sales_volume, data.credit_sales_volume, data.card_volume,
                    data.total_sales, data.cash_sales_amount, data.card_sales_amount, data.credit_sales_amount,
                    data.total_sales_amount
                ];
                if (this.hasOnlineSales) {
                    row.splice(4, 0, data.online_volume);
                    row.splice(10, 0, data.online_sales_amount);
                }
                if (this.hasMobilePaySales) {
                    row.splice(5, 0, data.mobilepay_volume);
                    row.splice(11, 0, data.mobilepay_sales_amount);
                }
                if (this.hasPumptestSales) {
                    row.splice(6, 0, data.pumptest_volume);
                    row.splice(12, 0, data.pumptest_amount);
                }
                if (this.hasPumptestSales) {
                    row.splice(7, 0, data.kazang_volume);
                    row.splice(13, 0, data.kazang_sales_amount);
                }
                return row;
            });
            addTable("Sales Summary", [salesHeaders, ...salesData]);


            //Attendant Summary
            const attendantHeaders = ["Attendant", "Cash Sales (Ltrs)", "Credit Sales (Ltrs)", "Card (Ltrs)", "Total Sales (Ltrs)", "Cash Sales Amount", "Credit Sales Amount", "Card Sales Amount", "Total Sales Amount"];
            if (this.hasOnlineSalesAtten) {
                attendantHeaders.splice(4, 0, "Online (Ltrs)");
                attendantHeaders.splice(10, 0, "Online Sales Amount");
            }
            if (this.hasMobilePaySalesAtten) {
                attendantHeaders.splice(5, 0, "Mobile Pay (Ltrs)");
                attendantHeaders.splice(11, 0, "Mobile Pay Sales Amount");
            }
            if (this.hasPumptestSalesAtten) {
                attendantHeaders.splice(6, 0, "Pump Test (Ltrs)");
                attendantHeaders.splice(12, 0, "Pump Test Amount");
            }
            // const attendantData = this.attendantsummary.map(data => [data.attendant, data.cash_sale, data.credit_sale, data.card_sale, data.total_sale, data.cash_sale_amt, data.credit_sale_amt, data.card_sale_amt, data.total_sale_amt]);
            const attendantData = this.attendantsummary.map(data => {
                let row = [data.attendant, data.cash_sale, data.credit_sale, data.card_sale,
                data.total_sale, data.cash_sale_amt, data.credit_sale_amt, data.card_sale_amt,
                data.total_sale_amt];
                if (this.hasOnlineSalesAtten) {
                    row.splice(4, 0, data.online_sale);
                    row.splice(10, 0, data.online_sale_amt);
                }
                if (this.hasMobilePaySalesAtten) {
                    row.splice(5, 0, data.mobilepay_sale);
                    row.splice(11, 0, data.mobilepay_sale_amt);
                }
                if (this.hasPumptestSalesAtten) {
                    row.splice(6, 0, data.pumptest_sale);
                    row.splice(12, 0, data.pumptest_sale_amt);
                }
                return row;
            });
            addTable("Attendant Summary", [attendantHeaders, ...attendantData]);

            //Offloading summary
            const offloadingheaders = ["Dnote No", "Product", "Dnote Qty", "Transporter", "Driver", "Truck No", "Received Qty", "Offloading Qty", "Shortage"];
            const offloadingdata = this.offloadingsummary.map(data => [data.Dnote_No, data.Product_Name, data.Product_Quantity, data.Transporter, data.Driver_Name, data.Truck_Number,
            data.net_qty, data.dip_qty, isNaN(data.net_qty - data.dip_qty) ? 0 : (data.net_qty - data.dip_qty).toFixed(2)]);
            addTable("Offloading Summary", [offloadingheaders, ...offloadingdata]);

            // Prepare DSM Details data
            const dsmHeaders = ["DSM Name", "Shift No", "Cash Deposit", "Cash", "Credit", "Online", "Card"];
            const dsmData = this.dsmdetails.map(data => [data.User_Name, data.Shift_No, data.Deposit_Amount, data.Cash_Amount, data.Credit_Amount, data.Online_Amount, data.Card_Amount]);
            addTable("Attendant Balancing", [dsmHeaders, ...dsmData]);

            // Prepare Credit Sales Details data
            const creditHeaders = ["Party Name", "Truck No", "Order No", "Quantity", "Amount", "Fuel Name"];
            const creditData = this.creditsales.map(data => [data.Route_Id3, data.Vehicle_No, data.Depo_No, data.Volume, data.Amount, data.Product_Name]);
            addTable("Credit Sales Details", [creditHeaders, ...creditData]);

            //Prepare Card Sales Details data  cardsales
            const cardHeaders = ["Machine Type", "Diesel Volume", "Diesel Amount", "Petrol Volume", "Petrol Amount", "Total Amount"];
            const cardData = this.cardsales.map(data => [data.card_name, data.diesel_vol, data.diesel_amt, data.petrol_vol, data.petrol_amt, data.total_amount]);
            addTable("Card Sales Details", [cardHeaders, ...cardData]);


            // Convert combined data array to a sheet
            const ws = XLSX.utils.aoa_to_sheet(combinedData);

            // Append the sheet to the workbook
            XLSX.utils.book_append_sheet(wb, ws, "Daily Sales Report");

            // Export the workbook to file
            XLSX.writeFile(wb, "DailySalesReport.xlsx");
        },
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
        }
    }
};
</script>
<style>
.imagesize {
    margin: 0 12px 12px 0;
    float: left;
    height: 150px;
    width: 200px;
}
</style>