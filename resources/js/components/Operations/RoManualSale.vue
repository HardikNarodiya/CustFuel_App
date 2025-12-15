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
                            <div v-if="formLoading"
                                class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                                style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                                <i class="fa fa-refresh mr-3" :class="{ 'fa-spin': formLoading }"></i>
                                <strong>{{ $t("Please_Wait...") }}</strong>
                            </div>
                            <label class="col-sm-2 col-form-label">{{ $t("Plant_Code") }}</label> <!-- As Ro Code-->
                            <div class="col-md-3">
                                <v-select name="Site_Id" label="Site_Name" @input="updateSite" :value="para.Site_Id"
                                    :reduce="Site_Id => Site_Id.Site_Id" :options="site" :disabled="IsShiftFlow === 1">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!para.Site_Id" v-bind="attributes"
                                            v-on="events" />
                                    </template>
                                </v-select>
                            </div>
                            <label class="col-sm-1 col-form-label">{{ $t("Date") }}</label>
                            <div class="col-md-2">
                                <date-picker id="Start_Date" :value="para.Start_Date" @input="updateSdate"
                                    :config="options" required autocomplete="off"
                                    :disabled="IsShiftFlow === 1"></date-picker>
                            </div>
                            <label class="col-sm-1 col-form-label">{{ $t("Shift") }}</label>
                            <div class="col-md-3">
                                <v-select name="Shift_Id" label="mod_shift_id" :value="para.Shift_Id"
                                    @input="updateshift" :reduce="Shift_Id => Shift_Id" :options="shiftlist"
                                    :disabled="IsShiftFlow === 1">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!para.Shift_Id" v-bind="attributes"
                                            v-on="events" />
                                    </template>
                                </v-select>
                            </div>
                        </div>
                        <!-- <div class="form-group row">
                            <div class="offset-md-11 col-md-1">
                                <vue-button-spinner class="btn btn-primary btn-block btn-sm" :isLoading="loading"
                                    :disabled="loading">
                                    <template v-if="!loading">Go</template>
                                    <template v-if="loading">Wait...</template>
                                </vue-button-spinner>
                            </div>
                        </div> -->
                    </div>
                </form>

                <!-- ------------------------------------------------------------------------------------------------------------------------------------------ -->
                <!-- Fetch Order Details After Verify Order and show in table -->
                <!-- <div class="card-body" v-if="TrxData.IsOrderVerify == 1">
                    <label for="Order_details">Order Details</label>
                    <div class="table-responsive">
                        <table class="table table-bordered datatable_fake_class table-striped table-hover table-sm"
                            style="color: #194894">
                            <thead>
                                <tr>
                                    <th>Order No</th>
                                    <th>Product</th>
                                    <th>Vehicle No</th>
                                    <th>Qty.</th>
                                    <th>Driver Name</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="OrderDetails.length == 0">
                                    <td colspan="12" align="center" style="background-color: #efefef;"> ({{ $t("No_Data") }}) </td>
                                </tr>
                                <tr v-for="(row, index) in OrderDetails" :key="index">
                                    <td>{{ row.order_no }}</td>
                                    <td>{{ row.product }}</td>
                                    <td>{{ row.vehicle_no }}</td>
                                    <td>{{ row.qty }}</td>
                                    <td>{{ row.driver_name }}</td>

                                </tr>

                            </tbody>
                        </table>
                    </div>
                </div> -->

                <!-- CASH Part is not working From (22102024) -->
                <!-- Fetch TRX Details After Closed Shift Difference show in table -->
                <div class="card-body" v-if="TrxData.MOP === 'CASH123'">
                    <label for=" Transactions_details">Transactions Details</label>
                    <div class="table-responsive">
                        <table class="table table-bordered datatable_fake_class table-striped table-hover table-sm"
                            style="color: #194894">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Credit</th>
                                    <th>Card</th>
                                    <th>Cash</th>
                                    <th>Trx Difference</th>
                                    <th>Shift Difference</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="TrxDifflist.length == 0">
                                    <td colspan="12" align="center" style="background-color: #efefef;"> ({{
                                        $t("No_Data") }}) </td>
                                </tr>
                                <tr v-for="(row, index) in TrxDifflist" :key="index">
                                    <td>{{ row.Product_Name }}</td>
                                    <td>{{ row.credit_volume }}</td>
                                    <td>{{ row.card_volume }}</td>
                                    <td>{{ row.cash_volume }}</td>
                                    <td>{{ row.trx_diffvolume }}</td>
                                    <td>{{ row.shift_diff_tot }}</td>

                                </tr>

                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- ------------------------------------------------------------------------------------------------------------------------------------------ -->
                <!-- Form Of Transaction Data add  -->

                <label for="shift_status" :class="para.Shift_Id.ShiftStatus == 1 ? 'text-danger' : 'text-success'"
                    v-if="para.Shift_Id != null">Selected Shift is
                    {{ para.Shift_Id.ShiftStatus == 1 ? 'Closed' : 'Open' }} Now </label>
                <fieldset class="box border p-4" style="border: 2px solid #0000FF; padding: 10px; position: relative;">
                    <legend style="color: #0000FF; font-weight: bold; padding: 10px 10px;">
                        {{ $t("Transaction_Details") }}
                    </legend>
                    <!-- ******************************************************************************************* -->
                    <!-- this is just identify that order is genrated by Relcon or Karan Middleware -->
                    <div v-if="TrxData.MOP == 'CREDIT'" class=" col-sm-4 ml-auto text-right"
                        v-show="TrxData.IsOrderVerify == 1">
                        <span v-if="TrxData.OrderDetails?.isorderlocal != undefined" class="text-danger">
                            <strong>{{ $t("This_Order_is_Generated_In_Relcon_Hos") }}</strong></span>
                        <span
                            v-else-if="TrxData.OrderDetails.length > 0 || TrxData.OrderDetails.isorderlocal == undefined"
                            class="text-danger">
                            <strong>{{ $t("This_Order_is_Generated_In_Karan_Middleware") }}</strong></span>
                    </div>
                    <!-- ******************************************************************************************* -->
                    <br>

                    <!-- Start Form -->
                    <form @submit.prevent="SavebtnTrx">

                        <!-- First MOP -->
                        <div v-if="TrxData.MOP == 'CREDIT'">
                            <!-- CREDIT -->
                            <!-- First row  (Before Verified Order)-->
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                    {{ $t("MOP") }}</label>
                                <div class="col-sm-4">
                                    <v-select name="MOP" label="Mop_Type" :value="TrxData.MOP"
                                        :reduce="MOP => MOP.Mop_Type" placeholder="Select MOP" :options="MOPlist"
                                        @input="updatemop">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!TrxData.MOP" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                                <!-- <div v-if="TrxData.MOP == 'CREDIT'">  (Before Verified Order)-->
                                <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                    {{ $t("Order_No") }}</label>
                                <div class="col-sm-4">
                                    <input name="Order_No" type="text" class="form-control" minlength="6" maxlength="12"
                                        placeholder="Enter Order No.." :disabled="TrxData.IsOrderVerify == 1"
                                        :value="TrxData.Order_No" @input="updateorderno" required />
                                </div>
                                <!-- </div> -->
                            </div>
                            <!-- second row -->
                            <div class="form-group row">
                                <!-- this is for only CREDIT MOP  (Before Verified Order)-->
                                <label class="col-sm-2 col-form-label" v-if="TrxData.MOP == 'CREDIT'"><span
                                        class="text-danger">*</span>{{ $t("OTP") }}</label>
                                <div class="col-sm-4" v-if="TrxData.MOP == 'CREDIT'">
                                    <input name="OTP" type="text" class="form-control" maxlength="7"
                                        placeholder="Enter OTP.." @keypress="isNumber($event)" :value="TrxData.OTP"
                                        :disabled="TrxData.IsOrderVerify == 1" @input="updateotp" required />
                                </div>
                                <!-- If MOP is CREDIT (Before Verified Order) -->
                                <div class="col-sm-2 ml-auto text-right" v-if="TrxData.IsOrderVerify == 0">
                                    <input name=" verify_ord" type="button" class="btn"
                                        :class="(TrxData.IsOrderVerify == 1) ? 'btn-danger' : 'btn-success'"
                                        :value="(TrxData.IsOrderVerify == 1) ? 'Verified' : 'Verify'"
                                        :disabled="tableLoading" @click="ManualVerifyOrderNo()" />
                                </div>
                                <!-- If MOP is CREDIT (After Verified Order)-->
                                <label class="col-sm-2 col-form-label" v-if="TrxData.IsOrderVerify == 1">
                                    <span class="text-danger">*</span>{{ $t("Product") }}</label>
                                <div class="col-sm-4" v-if="TrxData.IsOrderVerify == 1">
                                    <v-select name="Product" label="Product_Name" :value="TrxData.Product"
                                        :reduce="Product => Product" placeholder="Select Product" :options="productlist"
                                        @input="updateproduct" disabled>
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!TrxData.Product" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>

                            </div>
                            <!-- third row Details will be enable when Order No Verified  -->
                            <!-- (After Verified Order) -->
                            <!-- Third row -->
                            <div v-if="TrxData.IsOrderVerify == 1">
                                <div class="form-group row">
                                    <label class="col-sm-2 col-form-label">{{ $t("Order_Qty") }}</label>
                                    <div class="col-sm-4">
                                        <input name="Order_Qty" type="text" class="form-control"
                                            @keypress="isNumber($event)" :value="TrxData.Order_Qty" readonly>
                                    </div>
                                    <label class="col-sm-2 col-form-label" v-if="TrxData.IsOrderVerify == 1">
                                        <span class="text-danger">*</span>{{ $t("Actual_Qty") }}</label>
                                    <div class="col-sm-4" v-if="TrxData.IsOrderVerify == 1">
                                        <input name="Volume" type="text" class="form-control" maxlength="10"
                                            @keypress="isNumber($event)" :value="TrxData.Volume" @input="updatevolume"
                                            placeholder="Enter Actual Qty" required
                                            :disabled="para.Isorderbyapi != 'Order By API'" />
                                    </div>
                                </div>
                                <!-- Forth row -->
                                <div class="form-group row">
                                    <!-- If MOP is CREDIT (From Order Details) -->
                                    <label class="col-sm-2 col-form-label">{{ $t("Vehicle_No") }}</label>
                                    <div class="col-sm-4">
                                        <input name="Vehicle_No" type="text" class="form-control"
                                            @keypress="isNumber($event)" :value="TrxData.Vehicle_No" readonly>
                                    </div>

                                    <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                        {{ $t("Attendant") }}</label>
                                    <div class="col-sm-4">
                                        <v-select name="Attendant" label="First_Name" :value="TrxData.Attendant_Name"
                                            :reduce="attendant => attendant" placeholder="Select Attendant"
                                            :options="attendantlist" @input="updateattendant">
                                            <template #search="{ attributes, events }">
                                                <input class="vs__search" :required="!TrxData.Attendant_Name"
                                                    v-bind="attributes" v-on="events" />
                                            </template>
                                        </v-select>
                                    </div>
                                </div>
                                <!-- Fifth row -->
                                <div class="form-group row">
                                    <!-- If MOP is CREDIT (From Order Details) -->
                                    <label class="col-sm-2 col-form-label">{{ $t("Driver_Name") }}</label>
                                    <div class="col-sm-4">
                                        <input name="Driver_Name" type="text" class="form-control"
                                            @keypress="isNumber($event)" :value="TrxData.Driver_Name" readonly>
                                    </div>
                                    <!-- If MOP is CREDIT -->
                                    <label class="col-sm-2 col-form-label">
                                        <span class="text-danger">*</span>{{ $t("Receipt") }}</label>
                                    <div class="col-sm-4">
                                        <input name="Receipt" type="text" class="form-control" maxlength="10"
                                            :value="TrxData.Receipt" @input="updatereceipt" placeholder="Enter Receipt"
                                            required />
                                    </div>

                                </div>
                                <!-- Sixth row -->
                                <div class="form-group row">
                                    <label class="col-sm-2 col-form-label">{{ $t("Customer_Name") }}</label>
                                    <div class="col-sm-4">
                                        <input name="Customer_Name" type="text" class="form-control"
                                            :value="TrxData.Cust_Name" readonly>
                                    </div>
                                    <!-- If MOP is CREDIT -->
                                    <label class="col-sm-2 col-form-label">
                                        <span class="text-danger">*</span>{{ $t("Odometer") }}</label>
                                    <div class="col-sm-4">
                                        <input name="Odometer" type="text" class="form-control" maxlength="10"
                                            @keypress="isNumber($event)" :value="TrxData.Odometer"
                                            @input="updateodometer" placeholder="Enter Odometer" required />
                                    </div>
                                </div>


                            </div>

                            <div v-if="tableLoading" class="form-group row">
                                <div class="col-md-10 text-center">
                                    <strong>
                                        Loading data...
                                    </strong>
                                </div>
                            </div>
                        </div>
                        <!-- Second MOP -->
                        <div v-else-if="TrxData.MOP == 'CARD'">
                            <!-- CARD -->
                            <!-- First row -->
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>{{ $t("MOP")
                                }}</label>
                                <div class="col-sm-4">
                                    <v-select name="MOP" label="Mop_Type" :value="TrxData.MOP"
                                        :reduce="MOP => MOP.Mop_Type" placeholder="Select MOP" :options="MOPlist"
                                        @input="updatemop">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!TrxData.MOP" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                                <!-- enable and show only when MOP is CARD -->
                                <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>{{ $t("Amount")
                                }}</label>
                                <div class="col-sm-4">
                                    <input name="Amount" type="text" class="form-control" maxlength="12"
                                        @keypress="isNumber($event)" placeholder="Enter Amount" :value="TrxData.Amount"
                                        @input="updateamount" required />
                                </div>
                            </div>
                            <!-- second row -->
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>{{
                                    $t("Product") }}</label>
                                <div class="col-sm-4">
                                    <v-select name="Product" label="Product_Name" :value="TrxData.Product"
                                        :reduce="Product => Product" placeholder="Select Product" :options="productlist"
                                        @input="updateproduct">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!TrxData.Product" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                                <!-- Price Should Be Always Disabled -->
                                <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                    {{ $t("Price") }}</label>
                                <div class="col-sm-4">
                                    <input name="Price" type="text" class="form-control" @keypress="isNumber($event)"
                                        :value="TrxData.Price" @input="updateprice" :disabled="TrxData.MOP == 'CARD'" />
                                </div>
                            </div>
                            <!-- Third row -->
                            <div class="form-group row">
                                <!-- this is for only CARD MOP -->
                                <label class="col-sm-2 col-form-label" v-if="TrxData.MOP == 'CARD'">
                                    <span class="text-danger">*</span>{{ $t("Machine_Type") }}</label>
                                <div class="col-sm-4" v-if="TrxData.MOP == 'CARD'">
                                    <v-select name="Machine_Type" label="Machine_Type" :value="TrxData.Machine_Type"
                                        :reduce="Machine => Machine.Machine_Type" placeholder="Select Machine Type"
                                        :options="Machinelist" @input="updatemachinetype">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!TrxData.Machine_Type"
                                                v-bind="attributes" v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                                <!-- If MOP is CARD -->
                                <label class="col-sm-2 col-form-label" v-if="TrxData.MOP == 'CARD'"><span
                                        class="text-danger">*</span>
                                    {{ $t("Volume") }}
                                </label>
                                <div class="col-sm-4">
                                    <!-- Volume Should Be Disabled  When Card MOP-->
                                    <input name="Volume" type="text" class="form-control" @keypress="isNumber($event)"
                                        :value="TrxData.Volume" @input="updatevolume" required
                                        :disabled="TrxData.MOP == 'CARD'" />
                                </div>

                            </div>
                            <!-- Forth row -->
                            <!-- Attendant is common in all MOP -->
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                    {{ $t("Attendant") }}
                                </label>
                                <div class="col-sm-4">
                                    <v-select name="Attendant" label="First_Name" :value="TrxData.Attendant_Name"
                                        :reduce="attendant => attendant" placeholder="Select Attendant"
                                        :options="attendantlist" @input="updateattendant">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!TrxData.Attendant_Name"
                                                v-bind="attributes" v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                            </div>

                            <div v-if="tableLoading" class="form-group row">
                                <div class="col-md-10 text-center">
                                    <strong>
                                        Loading data...
                                    </strong>
                                </div>
                            </div>

                        </div>
                        <!-- Third MOP -->
                        <div v-else-if="TrxData.MOP == 'MOBILEPAY'">
                            <!-- MOBILEPAY -->
                            <!-- First row -->
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>{{ $t("MOP")
                                    }}</label>
                                <div class="col-sm-4">
                                    <v-select name="MOP" label="Mop_Type" :value="TrxData.MOP"
                                        :reduce="MOP => MOP.Mop_Type" placeholder="Select MOP" :options="MOPlist"
                                        @input="updatemop">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!TrxData.MOP" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                                <!-- enable and show only when MOP is CARD -->
                                <label class="col-sm-2 col-form-label">{{ $t("Amount") }}</label>
                                <div class="col-sm-4">
                                    <input name="Amount" type="text" class="form-control" maxlength="12"
                                        @keypress="isNumber($event)" placeholder="Enter Amount" :value="TrxData.Amount"
                                        @input="updateamount" />
                                </div>
                            </div>
                            <!-- second row -->
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>{{
                                    $t("Product") }}</label>
                                <div class="col-sm-4">
                                    <v-select name="Product" label="Product_Name" :value="TrxData.Product"
                                        :reduce="Product => Product" placeholder="Select Product" :options="productlist"
                                        @input="updateproduct">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!TrxData.Product" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                                <!-- Price Should Be Always Disabled -->
                                <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>{{ $t("Price")
                                    }}</label>
                                <div class="col-sm-4">
                                    <input name="Price" type="text" class="form-control" @keypress="isNumber($event)"
                                        :value="TrxData.Price" @input="updateprice"
                                        :disabled="TrxData.MOP == 'MOBILEPAY'" />
                                </div>
                            </div>
                            <!-- Third row -->
                            <div class="form-group row">
                                <!--  MOBILEPAY  MOP -->
                                <label class="col-sm-2 col-form-label" v-if="TrxData.MOP == 'MOBILEPAY'">
                                    <span class="text-danger">*</span>{{ $t("Machine_Type") }}</label>
                                <div class="col-sm-4" v-if="TrxData.MOP == 'MOBILEPAY'">
                                    <v-select name="Mobilepay_Machine_Type" label="MobilePayMachine_Type"
                                        :value="TrxData.MobilePay_Machine_Type"
                                        :reduce="Machine => Machine.MobilePayMachine_Type"
                                        placeholder="Select Machine Type" :options="MobilepayMachinelist"
                                        @input="updatemobilepaymachinetype">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!TrxData.MobilePay_Machine_Type"
                                                v-bind="attributes" v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                                <!-- If MOP is MOBILEPAY -->
                                <label class="col-sm-2 col-form-label" v-if="TrxData.MOP == 'MOBILEPAY'"><span
                                        class="text-danger">*</span>{{ $t("Volume") }}</label>
                                <div class="col-sm-4">
                                    <!-- Volume Should Be Disabled  When MOBILEPAY MOP-->
                                    <input name="Volume" type="text" class="form-control" @keypress="isNumber($event)"
                                        :value="TrxData.Volume" @input="updatevolume" required
                                        :disabled="TrxData.MOP == 'MOBILEPAY'" />
                                </div>

                            </div>
                            <!-- Forth row -->
                            <!-- Attendant is common in all MOP -->
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                    {{ $t("Attendant") }}
                                </label>
                                <div class="col-sm-4">
                                    <v-select name="Attendant" label="First_Name" :value="TrxData.Attendant_Name"
                                        :reduce="attendant => attendant" placeholder="Select Attendant"
                                        :options="attendantlist" @input="updateattendant">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!TrxData.Attendant_Name"
                                                v-bind="attributes" v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                            </div>

                            <div v-if="tableLoading" class="form-group row">
                                <div class="col-md-10 text-center">
                                    <strong>
                                        Loading data...
                                    </strong>
                                </div>
                            </div>

                        </div>
                        <!-- Forth MOP -->
                        <div v-else-if="TrxData.MOP == 'KAZANG'">
                            <!-- KAZANG -->
                            <!-- First row -->
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                    {{ $t("MOP") }}</label>
                                <div class="col-sm-4">
                                    <v-select name="MOP" label="Mop_Type" :value="TrxData.MOP"
                                        :reduce="MOP => MOP.Mop_Type" placeholder="Select MOP" :options="MOPlist"
                                        @input="updatemop">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!TrxData.MOP" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                                <!-- enable and show only when MOP is KAZANG -->
                                <label class="col-sm-2 col-form-label">{{ $t("Amount") }}</label>
                                <div class="col-sm-4">
                                    <input name="Amount" type="text" class="form-control" maxlength="12"
                                        @keypress="isNumber($event)" placeholder="Enter Amount" :value="TrxData.Amount"
                                        @input="updateamount" />
                                </div>
                            </div>
                            <!-- second row -->
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                    {{ $t("Product") }}</label>
                                <div class="col-sm-4">
                                    <v-select name="Product" label="Product_Name" :value="TrxData.Product"
                                        :reduce="Product => Product" placeholder="Select Product" :options="productlist"
                                        @input="updateproduct">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!TrxData.Product" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                                <!-- Price Should Be Always Disabled -->
                                <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                    {{ $t("Price") }}</label>
                                <div class="col-sm-4">
                                    <input name="Price" type="text" class="form-control" @keypress="isNumber($event)"
                                        :value="TrxData.Price" @input="updateprice"
                                        :disabled="TrxData.MOP == 'KAZANG'" />
                                </div>
                            </div>
                            <!-- Third row -->
                            <div class="form-group row">
                                <!--  KAZANG  MOP -->
                                <label class="col-sm-2 col-form-label" v-if="TrxData.MOP == 'KAZANG'">
                                    <span class="text-danger">*</span>{{ $t("Machine_Type") }}</label>
                                <div class="col-sm-4" v-if="TrxData.MOP == 'KAZANG'">
                                    <v-select name="Kazan_Machine_Type" label="KazanMachine_Type"
                                        :value="TrxData.Kazan_Machine_Type"
                                        :reduce="Machine => Machine.KazanMachine_Type" placeholder="Select Machine Type"
                                        :options="KazanMachinelist" @input="updatekazanmachinetype">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!TrxData.Kazan_Machine_Type"
                                                v-bind="attributes" v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                                <!-- If MOP is KAZANG -->
                                <label class="col-sm-2 col-form-label" v-if="TrxData.MOP == 'KAZANG'"><span
                                        class="text-danger">*</span>{{ $t("Volume") }}</label>
                                <div class="col-sm-4">
                                    <!-- Volume Should Be Disabled  When KAZANG MOP-->
                                    <input name="Volume" type="text" class="form-control" @keypress="isNumber($event)"
                                        :value="TrxData.Volume" @input="updatevolume" required
                                        :disabled="TrxData.MOP == 'KAZANG'" />
                                </div>

                            </div>
                            <!-- Forth row -->
                            <!-- Attendant is common in all MOP -->
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                    {{ $t("Attendant") }}
                                </label>
                                <div class="col-sm-4">
                                    <v-select name="Attendant" label="First_Name" :value="TrxData.Attendant_Name"
                                        :reduce="attendant => attendant" placeholder="Select Attendant"
                                        :options="attendantlist" @input="updateattendant">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!TrxData.Attendant_Name"
                                                v-bind="attributes" v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                            </div>

                            <div v-if="tableLoading" class="form-group row">
                                <div class="col-md-10 text-center">
                                    <strong>
                                        {{ $t("Loading_data...") }}
                                    </strong>
                                </div>
                            </div>

                        </div>

                        <!-- CASH Part is not working From (22102024) -->
                        <!-- Forth MOP -->
                        <div v-else-if="TrxData.MOP == 'CASH123'">
                            <!-- CASH -->
                            <!-- First row -->
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>MOP</label>
                                <div class="col-sm-4">
                                    <v-select name="MOP" label="Mop_Type" :value="TrxData.MOP"
                                        :reduce="MOP => MOP.Mop_Type" placeholder="Select MOP" :options="MOPlist"
                                        @input="updatemop">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!TrxData.MOP" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>

                                <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>Product</label>
                                <div class="col-sm-4">
                                    <v-select name="Product" label="Product_Name" :value="TrxData.Product"
                                        :reduce="Product => Product" placeholder="Select Product" :options="productlist"
                                        @input="updateproduct">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!TrxData.Product" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                            </div>
                            <!-- second row -->
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label"><span
                                        class="text-danger">*</span>Attendant</label>
                                <div class="col-sm-4">
                                    <v-select name="Attendant" label="First_Name" :value="TrxData.Attendant"
                                        :reduce="attendant => attendant.id" placeholder="Select Attendant"
                                        :options="attendantlist" @input="updateattendant">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!TrxData.Attendant" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                                <!-- If MOP is CASH-->
                                <label class="col-sm-2 col-form-label">
                                    <span class="text-danger">*</span>Volume</label>
                                <div class="col-sm-4">
                                    <input name="Volume" type="text" class="form-control" maxlength="10"
                                        placeholder="Enter Volume" @keypress="isNumber($event)" :value="TrxData.Volume"
                                        @input="updatevolume" required />
                                </div>
                            </div>

                            <div v-if="tableLoading" class="form-group row">
                                <div class="col-md-10 text-center">
                                    <strong>
                                        Loading data...
                                    </strong>
                                </div>
                            </div>

                        </div>
                        <!-- ================================================================================================================================= -->
                        <!-- Save Button Credit -->
                        <div v-if="TrxData.IsOrderVerify != 0 && TrxData.MOP == 'CREDIT'">
                            <div class=" form-group row" v-if="para.Shift_Id != null">
                                <div class=" col-sm-4 ml-auto text-right">
                                    <input name="Save_trx" type="submit" class="btn btn-primary" value="Save"
                                        :disabled="tableLoading" />
                                </div>
                            </div>
                        </div>
                        <!-- Save Button Card And Cash -->
                        <div
                            v-if="TrxData.MOP == 'CARD' || TrxData.MOP == 'CASH' || TrxData.MOP == 'MOBILEPAY' || TrxData.MOP == 'KAZANG'">
                            <div class=" form-group row" v-if="para.Shift_Id != null">
                                <div class=" col-sm-4 ml-auto text-right">
                                    <input name="Save_trx" type="submit" class="btn btn-primary" value="Save"
                                        :disabled="tableLoading" />
                                </div>
                            </div>
                        </div>
                    </form>
                    <!-- End Form -->
                </fieldset>



            </div>
        </div>
        <div class="col-md-2" style="margin-top: 25px"></div>

        <!-- Latest Transactions Detials -->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-gradient-navy border-0">
                        <h4 class="card-title">
                            <!-- Transactions -->
                            <!-- refresh icon -->
                            <!-- <img v-if="pumplist.length > 0" src="/images/refresh-icon.jpg" class="pointer"
                                        alt="Relcon" style="width: 2%; float: right" @click="ResetState" /> -->
                        </h4>
                    </div>
                    <div class="card-body ">

                        <div class="form-group row" v-if="IsShiftFlow === 1">
                            <div class="col-sm-4 ml-auto text-right">
                                <button name="MoveToOffloading" type="button" class="btn btn-info"
                                    value="MoveToNextPage" @click="movetonextpage()">
                                    {{ $t("MoveToOffloading") }}
                                </button>
                            </div>
                        </div>
                        <br>

                        <div class="row" v-if="loading">
                            <!-- <loadingtable-component v-if="loadingtbl"></loadingtable-component> -->
                        </div>
                        <div class="table-responsive " style="max-height: 400px; overflow-y: auto; border: 1px;">
                            <table class="table table-striped table-hover table-bordered table-sm text-center"
                                style="color: #194894">
                                <thead>
                                    <th>{{ $t("Trx_Id") }}</th>
                                    <th>{{ $t("Trx_Date") }}</th>
                                    <th>{{ $t("Product_Name") }}</th>
                                    <th>{{ $t("Volume") }}</th>
                                    <th>{{ $t("Amount") }}</th>
                                    <th>{{ $t("Price") }}</th>
                                    <th>{{ $t("MOP") }}</th>
                                    <th>{{ $t("Vehicle_No") }}</th>
                                    <th>{{ $t("Order_No") }}</th>
                                    <th>{{ $t("Order_Qty") }}</th>
                                    <th>{{ $t("Driver_Name") }}</th>
                                    <th>{{ $t("Cust._No") }}</th>
                                    <th>{{ $t("Cust._Name") }}</th>
                                    <th>{{ $t("DSM_Name") }}</th>
                                </thead>
                                <tbody>
                                    <!-- <tr v-if="trxlist.length == 0">
                                        <td colspan="20" align="center" style="background-color: #efefef;">
                                            ({{ $t("No_Data") }})
                                        </td>
                                    </tr> -->
                                    <!-- <tr v-for="(row, index) in trxlist" :key="index"> -->
                                    <tr v-if="tableLoading">
                                        <td colspan="25"> <strong>
                                                Loading data...
                                            </strong></td>
                                    </tr>
                                    <tr v-else-if="trxlist.length == 0">
                                        <td colspan="25" align="center" style="background-color: #efefef;">(No Data)
                                        </td>
                                    </tr>
                                    <tr v-else v-for="(row, index) in trxlist" :key="index">

                                        <!-- <td>{{ row.Site_Id }}</td> -->
                                        <td> {{ row.Transaction_Id }}</td>
                                        <td> {{ row.Transaction_Date }}</td>
                                        <td> {{ row.Product_Name }}</td>
                                        <td> {{ row.Volume }}</td>
                                        <td> {{ Number(row.Amount).toLocaleString() }}</td>
                                        <td> {{ row.Unit_Price }}</td>
                                        <td> {{ row.MOP }}</td>
                                        <td> {{ row.Vehicle_No }}</td>
                                        <td> {{ row.Depo_No }}</td> <!-- Order No-->
                                        <td> {{ row.Odometer }}</td> <!-- Order Qty-->
                                        <td> {{ row.Driver_Id }}</td> <!-- Driver Name-->
                                        <td> {{ row.Route_Id }}</td> <!-- Cust. No-->
                                        <td> {{ row.Route_Id3 }}</td> <!-- Cust. Name-->
                                        <td> {{ row.Route_Id2 }}</td> <!-- DSM Name-->

                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
// import { options } from "laravel-mix";
import { mapGetters, mapActions } from "vuex";
import "pc-bootstrap4-datetimepicker/build/css/bootstrap-datetimepicker.css";
export default {
    data() {
        return {
            User: User,
            IsShiftFlow: 0, //it will be 1 when ShiftFLow start
            options: {
                format: "YYYY-MM-DD", // 24hours
                useCurrent: true,
                disabledDates: [
                    // Dates must be in `Date` object format
                    // new Date("2024-12-15"),
                    // new Date("2024-12-25"),
                ],
                // format: "YYYY-MM-DD hh:mm", // 12hours
            },
            page_head: {
                name: this.$t("Manual_Sale_Data")
            },
            headerprops: {
                headername: this.$t("Manual_Sale_Data"),
                issummary: false
            },

            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: "Set"
            },
            EnableData: []
        };
    },
    watch: {
        'para.Start_Date'(newDate) {
            this.updateShiftOptions();
        },
    },
    created() {
        this.fetchsite();
        // .then(() => {
        // })
        // .catch(error => {
        //     this.$awn.warning(error);
        //     this.$router.push({ name: "unauthorize" });
        // });
        //this is for ShfitEnd Flow
        if (this.$route.params.IsShiftFlow != undefined) {
            this.fetchdatabyShift();
        }
        // this.fetchdevisiondata()
        // if (this.$route.params.para != undefined) {
        //     this.fetchdatabyShift();
        // } else {
        //     this.fetchsitedata()
        //         .then(() => {

        //         })
        //         .catch(error => {
        //             this.$awn.warning(error);
        //             this.$router.push({ name: "unauthorize" });
        //         });
        // }

    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("ROManualSaleIndex", [
            "loading",
            "formLoading",
            "tableLoading",
            "para",
            "site",
            "shiftlist",
            "recordlist",
            "trxlist",
            "productlist",
            "attendantlist",
            "shiftdatelist",
            "MOPlist",
            "Machinelist",
            "MobilepayMachinelist",
            "TrxData",
            // "OrderDetails",
            "TrxDifflist",
            "KazanMachinelist"
        ])
    },
    methods: {
        ...mapActions("ROManualSaleIndex", [
            "resetstate",
            "resetTrxData",
            "fetchsitedata",
            "FetchManualShiftData",
            "updateShiftOptions",
            "setSiteId",
            "setSdate",
            "setShiftId",
            //Transaction data
            "setproduct",
            "setvolume",
            "setprice",
            "setamount",
            "setmop",
            "setattendant",
            "setorderno",
            "setmachinetype",
            "setmobliepaymachinetype",
            "setkazanmachinetype",
            "setotp",
            "setodometer",
            "setreceipt",
            "SaveTrxRecord",
            "VerifyOrderNo",
            //For update table data after save cash trx
            "FetchTrxDifferenceForCash",
            "ddlfetchtrnsactionlist",
            "FindShiftDates",
            "SetSid"
        ]),

        //On page load fetch sites
        async fetchsite() {
            const getsitedata = await this.fetchsitedata();
            //this is only for SiteUser
            if (this.User.Role_Id === 4) {
                await this.FindShiftDates(getsitedata[0].Site_Id).then(response => {
                    // this.EnableData = response;
                    this.configureDisabledDates();
                }).catch(error => {
                    this.$awn.warning(error);
                });
            }
        },

        //If User here by Shift End Flow Then show data of Perticular Shift and Disable all other options
        async fetchdatabyShift() {
            var params = {
                IsShiftFlow: this.$route.params.IsShiftFlow,
                Site_Id: this.$route.params.para.Site_Id,
                Shift_Date: this.$route.params.para.Start_Date,
                Shift_Id: this.$route.params.para.Shift_Id,
                Sid: this.$route.params.para.Sid
                // IsShiftFlow: 1,
                // Site_Id: 'KZ01',
                // Shift_Date: '2025-02-06',
                // Shift_Id: { "Sid": 46, "Site_Id": "KZ01", "Open_Time": "2025-02-06 18:21:27", "Close_Time": "2025-02-07 07:42:55", "Shift_Id": 157, "Shift_No": 2, "Status": 1, "mod_shift_id": "Shift 2 - 18:21:27" }
            }
            console.log(params);
            await this.fetchsitedata()
                .then(() => {
                    this.IsShiftFlow = params.IsShiftFlow;
                    this.updateSdate(params.Shift_Date);
                    this.updateSite(params.Site_Id);
                    this.SetSid(params.Sid);

                })
                .catch(error => {
                    this.$awn.warning(error);
                    this.$router.push({ name: "unauthorize" });
                });
            await this.updateshift(params.Shift_Id)
            // await this.fetchShiftDataBySite(params);
        },

        //This is to redirect Offloading Page
        movetonextpage() {
            //Ask Prompt before Move To Other Page
            this.$swal({
                title: this.$t("Are_you_sure_you_want_to_move_offloading_page..?"),
                text: this.para.Site_Id,
                showCancelButton: true,
                confirmButtonText: 'Yes',
                confirmButtonColor: '#24a0ed',
                focusCancel: true,
                reverseButtons: true,
            }).then((result) => {
                if (result.value) {
                    //Accepting the condition by client                           
                    console.log('Move to Offloading Page With Data');
                    //Redirect to Shift readings => Manual Sale => Offfloading => Attendant Balancing => shiftend report(with report end shift)(07022025)
                    // IsShiftFlow  will be 1 when ShiftFLow start (08022025)
                    var paramsData = {
                        para: {
                            Sid: this.para.Sid, //it will be use in Decandation page when Shift flow goes
                            // Site_Id: { 'Site_Id': this.para.Site_Id, 'Sid': this.para.Sid },
                            Site_Id: this.para.Site_Id,
                            Shift_Id: this.para.Shift_Id,
                            Start_Date: this.para.Start_Date,
                        },
                        IsShiftFlow: 1
                    }
                    this.$router.push({ name: "operations.decantation", params: paramsData }); //Redirect to manual sale page with Site and ShiftDetails(07022025) (New Logic Developed)
                }
            });

        },
        updateSite(value) {
            this.options.disabledDates = [];
            this.setSiteId(value);
            if (value != null) {
                this.FindShiftDates(value).then(response => {
                    this.configureDisabledDates();
                }).catch(error => {
                    this.$awn.warning(error);
                });
            }
        },
        configureDisabledDates() {
            const startDate = "2024-08-01";
            const end = this.getOneMonthAheadDate();
            // Generate all dates between startDate and end
            const allDates = this.generateAllDates(startDate, end);
            const disabledDates = allDates.filter(
                (date) => !this.shiftdatelist.includes(date)
            );
            // Disable all dates before `startDate`
            // const pastDates = this.generateAllDates("2024-01-01", startDate).map(
            //     (date) => new Date(date)
            // );
            // for (let i = 0; i <= 365; i++) {
            //     const date = new Date(startDate)
            //     date.setDate(date.getDate() + i)
            //     const formatted = date.toISOString().split('T')[0]
            //     disabledDates.push(formatted)
            // }
            // Combine pastDates with disabledDates
            this.options.disabledDates = [
                // ...pastDates,
                ...disabledDates.map((d) => new Date(d))
            ];
        },
        getOneMonthAheadDate() {
            const today = new Date();
            today.setMonth(today.getMonth() + 1);
            return today.toISOString().split("T")[0]; // Format as 'YYYY-MM-DD'
        },
        generateAllDates(start, end) {
            const startDate = new Date(start);
            const endDate = new Date(end);
            const dateArray = [];
            let currentDate = startDate;

            while (currentDate <= endDate) {
                dateArray.push(
                    currentDate.toISOString().split("T")[0] // Format as "YYYY-MM-DD"
                );
                currentDate.setDate(currentDate.getDate() + 1);
            }
            return dateArray;
        },
        updateSdate(value) {
            this.setSdate(value);
        },
        updateshift(value) {
            this.setShiftId(value);
        },
        //Transaction data update
        updateproduct(value) {
            this.setproduct(value);
        },
        updatevolume(e) {
            const enteredVolume = parseFloat(e.target.value);
            const orderQty = parseFloat(this.TrxData.Order_Qty);

            if (!isNaN(enteredVolume)) {
                if (this.TrxData.MOP === 'CREDIT' && enteredVolume > orderQty) {
                    this.$awn.warning('Actual qty must be equal to or less than Order qty');
                    // e.target.value = orderQty; // Reset the input to Order_Qty
                    this.setvolume(orderQty);
                    return;
                }
                this.setvolume(enteredVolume);
            }
            // this.setvolume(e.target.value);
        },
        updateprice(e) {
            this.setprice(e.target.value);
        },
        updateamount(e) {
            this.setamount(e.target.value);
        },
        updatemop(value) {
            this.setmop(value);
        },
        updateorderno(e) {
            this.setorderno(e.target.value);
        },
        updatemachinetype(value) {
            this.setmachinetype(value);
        },
        updatemobilepaymachinetype(value) {
            this.setmobliepaymachinetype(value);
        },
        updatekazanmachinetype(value) {
            this.setkazanmachinetype(value);
        },
        updateotp(e) {
            this.setotp(e.target.value);
        },
        updateattendant(value) {
            this.setattendant(value);
        },
        updateodometer(e) {
            const value = e.target.value;

            // Allow only numeric input (integer or decimal)
            const isNumeric = /^(\d+\.?\d*|\.\d+)?$/.test(value);

            if (isNumeric) {
                this.setodometer(value);
            }
            else {
                this.$eventHub.$awn.warning("Only numeric value allow in Odometer"); // error
            }
        },
        updatereceipt(e) {
            this.setreceipt(e.target.value);
        },
        isNumber: function (evt) {
            evt = evt ? evt : window.event;
            var charCode = evt.which ? evt.which : evt.keyCode;
            if (
                charCode > 31 &&
                (charCode < 48 || charCode > 57) &&
                charCode !== 46
            ) {
                evt.preventDefault();
            } else {
                return true;
            }
        },
        submitForm() {
            // (Not in use)from(22102024)
            // this.FetchManualShiftData();
        },
        //verify orderno
        ManualVerifyOrderNo() {
            if (this.TrxData.Order_No != null && this.TrxData.OTP != null) {
                this.VerifyOrderNo().then(response => {
                    this.$awn.success(response.data.message);

                    var mop = this.TrxData.MOP;
                    var product = this.TrxData.Product;
                    var productlist = this.productlist;
                    var matchingProducts = productlist.filter(item => item.Product_Name === product);
                    var productObject = matchingProducts[0];

                    if (mop == 'CREDIT') {  // for amount 
                        this.setproduct(productObject);
                    }
                })
                    .catch(error => {
                        this.$awn.warning(error);
                    });
            } else {
                this.$eventHub.$awn.warning("Order No And OTP is required"); // error
            }
        },
        //save transaction
        SavebtnTrx() {
            this.SaveTrxRecord().then(response => {
                //set reset trx data after save
                this.$awn.success(response.data.message);
                this.resetTrxData();
                // if (this.para.Shift_Id.Status == 1) {
                //     //For update table data after save cash trx
                //     this.FetchTrxDifferenceForCash();
                // }
                this.FetchManualShiftData();
                this.ddlfetchtrnsactionlist(); //For Fetch Trx list aftersave trx
                // this.$router.push({ name: "shift.change" });
            })
                .catch(error => {
                    this.$awn.warning(error);
                });
        },
    }
};
</script>
<style scoped></style>