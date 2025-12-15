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
                <!-- TAB1 -> Automation  TAB2 -> Manual -->
                <div class="nav nav-tabs" id="nav-tab" role="tablist">
                    <!-- there is two conditions are working in tab 1 and 2 where is ShiftFlow and If Site user login and direct land on this page according to access only his site tab active other should be disable-->
                    <!-- is manual = 1 (it means site is in manual mode )-->
                    <a class="nav-item nav-link"
                        :class="{ active: activeTab === 'Tab1', disabled: IsShiftFlow === 1 || isManual == 1 }"
                        id="nav-tab1-tab" data-toggle="tab" href="#nav-tab1" role="tab" aria-controls="nav-tab1"
                        aria-selected="true" @click="changeTab('Tab1')"
                        :aria-disabled="IsShiftFlow === 1 || isManual == 1"><strong>{{ $t("Automation") }}</strong></a>
                    <a class="nav-item nav-link" :class="{ active: activeTab === 'Tab2', disabled: isManual == 0 }"
                        id="nav-tab2-tab" data-toggle="tab" href="#nav-tab2" role="tab" aria-controls="nav-tab2"
                        aria-selected="false" :aria-disabled="isManual == 0" @click="changeTab('Tab2')"><strong>{{
                            $t("Manual") }}</strong></a>
                    <a class="nav-item nav-link" :class="{ active: activeTab === 'Tab3', disabled: isManual == 0 }"
                        id="nav-tab3-tab" data-toggle="tab" href="#nav-tab3" role="tab" aria-controls="nav-tab3"
                        aria-selected="false" :aria-disabled="isManual == 0" @click="changeTab('Tab3')"><strong>
                            {{ $t("Stock_In") }}
                        </strong></a>
                </div>

                <div class="tab-content" id="nav-tabContent">
                    <!-- Tab 1 (Automation)  -->
                    <div class="tab-pane fade" :class="{ show: activeTab === 'Tab1', active: activeTab === 'Tab1' }"
                        id="nav-tab1" role="tabpanel" aria-labelledby="nav-tab1-tab">

                        <div class="card-body">
                            <div class="form-group row position-relative">
                                <div v-if="formLoading"
                                    class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                                    style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                                    <i class="fa fa-refresh mr-3 mr-3" :class="{ 'fa-spin': formLoading }"></i>
                                    <strong>{{ $t("Please_Wait...") }}</strong>
                                </div>
                                <label class="col-sm-1 col-form-label">{{ $t("Plant_Code") }}</label> <!--Rocode-->
                                <div class="col-md-3">
                                    <v-select name="Site_Id" id="rocodes" label="Site_Name" @input="updateSite"
                                        :value="para.Site_Id" :reduce="Site_Id => Site_Id.Site_Id" :options="site"
                                        v-model="rocode">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!para.Site_Id" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                                <div>&nbsp; &nbsp;</div>
                                <div class="col-md-1">
                                    <button class="btn btn-sm bg-success col" style="color: white;"
                                        @click="redisdatalive()" :disabled="tableLoading">
                                        {{ $t("Go") }}
                                    </button>
                                </div>

                                <div class="col-md-1"></div>
                                <!-- not in use (working) (16042025)(Gaurav)-->
                                <!-- <div v-if="lastStatus != null">
                                    <button class="btn btn-sm bg-info" v-if="lastStatus != 0" style="color: white;"
                                        @click="startdecantation()">
                                        Start Decantation</button>
                                    <button class="btn btn-sm bg-info" v-else style="color: white;"
                                        @click="enddecantation()">
                                        End Decantation</button>
                                </div> -->
                            </div>
                        </div>

                        <div>
                            <!-- v-if="redisData != null && redisData.length != 0" -->
                            <h5>{{ $t("Current_Tank_Data") }}</h5>
                            <div class="table-responsive ">
                                <table id="table1"
                                    class="table table-bordered datatable_fake_class table-striped table-hover table-sm"
                                    style="color: #194894">
                                    <thead>
                                        <tr>
                                            <!-- <th>Site Id</th> -->
                                            <!-- <th>Product No</th> -->
                                            <th>{{ $t("Product_Name") }}</th>
                                            <th>{{ $t("Current_Time") }}</th>
                                            <th>{{ $t("Current_Volume") }}</th>
                                            <th>{{ $t("Current_Height") }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- <tr v-if="redisData.length == 0">
                                            <td colspan="26" align="center" style="background-color: #efefef;">
                                                ({{ $t("No_Data") }}) </td>
                                        </tr>
                                        <tr v-for="(data, index) in redisData" :key="data.id"> -->

                                        <tr v-if="tableLoading">
                                            <td colspan="26" align="center"><strong> Loading data...</strong> </td>
                                        </tr>
                                        <!-- No Data State -->
                                        <tr v-else-if="redisData.length == 0">
                                            <td colspan="25" style="background-color: #efefef;" class="text-center">
                                                (No Data)
                                            </td>
                                        </tr>
                                        <!-- Data Rows -->
                                        <tr v-else v-for="(data, index) in redisData" :key="index">
                                            <!-- <td>{{ data.Site_Id }}</td> -->
                                            <!-- <td>{{ data.Product_No }}</td> -->
                                            <td>{{ data.Product_Name }}</td>
                                            <td>{{ data.Current_Time }}</td>
                                            <td>{{ data.Current_Volume }}</td>
                                            <td>{{ data.Current_Height }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div>
                            <!-- v-if="startdecantationdata && startdecantationdata.length > 0" -->
                            <h5>{{ $t("Delivery_Data") }}</h5>
                            <div class="table-responsive ">
                                <table id="table1"
                                    class="table table-bordered datatable_fake_class table-striped table-hover table-sm"
                                    style="color: #194894;">
                                    <thead>
                                        <tr>

                                            <th>{{ $t("Action") }}</th>
                                            <th>{{ $t("Id") }}</th>
                                            <!-- <th>Site Id</th> -->
                                            <!-- <th>Product No</th> -->
                                            <th>{{ $t("Tank_No") }}</th>
                                            <th>{{ $t("Product_Name") }}</th>
                                            <th>{{ $t("Dnote_No") }}</th>
                                            <!-- <th>Start Time</th> -->
                                            <th>{{ $t("Open_Dip") }}</th><!-- <th>Start Height</th> -->
                                            <th>{{ $t("Close_Dip") }}</th><!-- <th>End Height</th> -->
                                            <th>{{ $t("Open_Stock") }}</th> <!-- Start Volume -->
                                            <!-- <th>End Time</th> -->
                                            <th>{{ $t("Close_Stock") }}</th> <!-- End Volume -->
                                            <th>{{ $t("Generate_Time") }}</th>
                                            <th>{{ $t("Received_Qty") }}</th><!-- Net Volume -->
                                            <th>{{ $t("Offloading_Qty") }}</th> <!-- Invoice qty (in delivery)-->
                                            <th>{{ $t("Shortage") }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- <tr v-if="redisData.length == 0">
                                            <td colspan="26" align="center" style="background-color: #efefef;"> ({{ $t("No_Data") }}) </td>
                                        </tr>
                                        <tr v-for="(data, index) in startdecantationdata" :key="data.id"> -->

                                        <tr v-if="tableLoading">
                                            <td colspan="26" align="center">
                                                <strong>
                                                    {{ $t('Loading_data...') }}
                                                </strong>
                                            </td>
                                        </tr>
                                        <!-- No Data State -->
                                        <tr v-else-if="startdecantationdata.length == 0">
                                            <td colspan="25" style="background-color: #efefef;" class="text-center">
                                                (No Data)
                                            </td>
                                        </tr>
                                        <!-- Data Rows -->
                                        <tr v-else v-for="(data, index) in startdecantationdata" :key="index">

                                            <td v-if="data.Status == 0"><input type="button"
                                                    class="btn btn-sm btn-success " v-if="data.Go_Status == 1"
                                                    value="Add" @click="AddInvoice(data)"></td>
                                            <td v-else-if="data.Status == 2"><input type="button"
                                                    class="btn btn-sm btn-danger" value="Pending" disabled></td>
                                            <td v-else><input type="button" class="btn btn-sm btn-success"
                                                    value="Completed" disabled></td>
                                            <td>{{ data.id }}</td>
                                            <td>{{ data.Tank_No }}</td>
                                            <!-- <td>{{ data.Site_Id }}</td> -->
                                            <!-- <td>{{ data.Product_No }}</td> -->
                                            <td>{{ data.Product_Name }}</td>
                                            <td>{{ data.Invoice_No }}</td>
                                            <!-- <td>{{ data.Start_Time }}</td> -->
                                            <td>{{ data.Start_Height }}</td>
                                            <td>{{ data.End_Height }}</td>
                                            <td>{{ data.Start_Volume }}</td>
                                            <!-- <td>{{ data.End_Time }}</td> -->
                                            <td>{{ data.End_Volume }}</td>
                                            <td>{{ data.Sys_Gen_Time }}</td>
                                            <td>{{ data.Net_Volume }}</td>
                                            <td>{{ data.Invoice_Qty }}</td>
                                            <td>{{ (data.Net_Volume - data.Invoice_Qty).toFixed(2) }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Tab 1 (Automation) Modal -->
                        <div class="modal" tabindex="-1" role="dialog" id="AddInvoice" data-keyboard="false"
                            data-backdrop="static">

                            <!-- <div class="modal fade" data-backdrop="static" data-keyboard="false" id="AddInvoice" tabindex="-1"
                                role="dialog" aria-labelledby="viewimageLabel" aria-hidden="true"> -->
                            <div class="modal-dialog  modal-lg" role="document">
                                <div class="modal-content">

                                    <div v-if="formLoading"
                                        class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                                        style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                                        <i class="fa fa-refresh mr-3 mr-3" :class="{ 'fa-spin': formLoading }"></i>
                                        {{ $t('Please_Wait...') }}
                                    </div>

                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">{{ $t("Add_Denote_Details") }}
                                        </h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                                            @click="CloseEvent()">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group row">
                                            <label class="col-sm-3 col-form-label">{{ $t("Select_Dnote_No:") }}</label>
                                            <div>&nbsp;</div>

                                            <div class="col-md-6">
                                                <v-select name="InvoiceNo" id="InvoiceNo" label="invoicenoqty"
                                                    @input="updateInvoice" :value="invoiceId" v-model="invoiceId"
                                                    :reduce="Invoice => Invoice.id" :options="invoiceList">
                                                    <template #search="{ attributes, events }">
                                                        <input class="vs__search" :required="!invoiceId"
                                                            v-bind="attributes" v-on="events" />
                                                    </template>
                                                </v-select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-sm-3 col-form-label">{{ $t("Received_Qty") }}:</label>
                                            <div v-if="User.Role_Id == 1 || User.Role_Id == 2" class="col-md-6">
                                                <input name="Net_Vol" v-model="Net_Vol" type="text" class="form-control"
                                                    maxlength="30" @keyup="calculateAllowedQtytab1" />
                                            </div>
                                            <div v-else class="col-md-6">
                                                <input name="Net_Vol" v-model="Net_Vol" type="text" class="form-control"
                                                    maxlength="30" disabled />
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-sm-3 col-form-label"> <span class="text-danger">*</span>
                                                {{ $t("Offloading_Qty") }}:</label>
                                            <div class="col-md-6">
                                                <input name="tab1_dipqty" v-model="tab1_dipqty" type="text"
                                                    class="form-control" maxlength="30" @keypress="isNumber($event)"
                                                    @keyup="calculateAllowedQtytab1" />
                                            </div>
                                        </div>
                                        <!-- 'Meter_No',
                                'Meter_Start',
                                'Meter_End',
                                'Meter_Offloaded_Qty',
                                'image', -->
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-group">
                                                    <label>{{ $t("Meter_No") }}
                                                    </label>
                                                    <input name="Meter_No" v-model="Meter_No" type="text"
                                                        class="form-control" placeholder="Enter Meter No" required
                                                        maxlength="30" @keypress="isNumber($event)" />
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-group">
                                                    <label>{{ $t("Meter_Start") }}
                                                    </label>
                                                    <input name="Meter_Start" v-model="Meter_Start" type="text"
                                                        class="form-control" placeholder="Enter Meter Start"
                                                        @keypress="isNumber($event)" required />
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-group">
                                                    <label>{{ $t("Meter_End") }}
                                                    </label>
                                                    <input name="Meter_End" v-model="Meter_End" type="text"
                                                        class="form-control" placeholder="Enter Meter End" required
                                                        @keypress="isNumber($event)" />
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-group">
                                                    <label>{{ $t("Meter_Offloaded_Qty") }}
                                                    </label>
                                                    <input name="Meter_Offloaded_Qty" v-model="Meter_Offloaded_Qty"
                                                        type="text" class="form-control" placeholder="Enter Name"
                                                        readonly>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="col">
                                                    <div>
                                                        <label class="m-1">{{ $t("Upload_Photos") }}</label>
                                                        <div class="input-group">
                                                            <input type="file" class="form-control  " accept="image/*"
                                                                multiple @change="UploadPhotos">
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        <div v-if="invoiceDetails != null && invoiceDetails.length != 0">
                                            <h5> {{ $t("Dnote_Details") }} </h5>
                                            <div class="table-responsive ">
                                                <table id="table1"
                                                    class="table table-bordered datatable_fake_class table-striped table-hover table-sm"
                                                    style="color: #194894">
                                                    <thead>
                                                        <tr>
                                                            <!-- <th>Site Id</th> -->
                                                            <!-- <th>Product No</th> -->
                                                            <th>{{ $t("Product_Name") }}</th>
                                                            <th>{{ $t("Dnote_No") }}</th>
                                                            <!-- <th>Product Quantity</th> -->
                                                            <!-- <th>Product Quantity</th> -->
                                                            <th>{{ $t("Transporter") }}</th>
                                                            <th>{{ $t("Truck_Number") }}</th>
                                                            <th>{{ $t("Driver_Name") }}</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-if="invoiceDetails.length == 0">
                                                            <td colspan="26" align="center"
                                                                style="background-color: #efefef;">
                                                                ({{ $t("No_Data") }}) </td>
                                                        </tr>
                                                        <tr v-for="(data, index) in invoiceDetails"
                                                            :key="data.Invoice_No">
                                                            <!-- <td>{{ data.Site_Id }}</td> -->
                                                            <!-- <td>{{ data.Product_No }}</td> -->
                                                            <td>{{ data.Product_Name }}</td>
                                                            <td>{{ data.Invoice_No }}</td>
                                                            <!-- <td>{{ data.Product_Quantity }}</td> -->
                                                            <td>{{ data.Transporter }}</td>
                                                            <td>{{ data.Truck_Number }}</td>
                                                            <td>{{ data.Driver_Name }}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                        <!-- Error Message Display -->
                                        <div v-if="errorMessage" class="text-danger">
                                            <span class="text-danger">*</span>{{ errorMessage }}
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal"
                                            @click="CloseEvent()">
                                            {{ $t("Close") }}
                                        </button>
                                        <button type="button" class="btn btn-primary" @click="SaveInvoice(invoiceId)"
                                            v-text="btnValue"></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tab 2 (Manual) -->
                    <div class="tab-pane fade" :class="{ show: activeTab === 'Tab2', active: activeTab === 'Tab2' }"
                        id="nav-tab1" role="tabpanel" aria-labelledby="nav-tab1-tab">
                        <div class="card-body">
                            <div class="form-group row position-relative">
                                <div v-if="formLoading"
                                    class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                                    style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                                    <i class="fa fa-refresh mr-3 mr-3" :class="{ 'fa-spin': formLoading }"></i>
                                    <strong>{{ $t("Please_Wait...") }}</strong>
                                </div>

                                <label class="col-sm-1 col-form-label">{{ $t("Plant_Code") }}</label> <!--Rocode-->
                                <div class="col-md-3">
                                    <v-select name="Site_Id" label="Site_Name" @input="updateSitetab2"
                                        :value="para1.Site_Idtab2" :reduce="Site_Id => Site_Id" :options="sitetab2"
                                        :disabled="IsShiftFlow == 1">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!para.Site_Id" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>

                                <label class="col-sm-1 col-form-label">{{ $t("Date") }}</label>
                                <div class="col-sm-2">
                                    <date-picker id="Start_Date" :value="para1.Start_Datetab2" @input="updateSdatetab2"
                                        :config="options" required autocomplete="off"
                                        :disabled="IsShiftFlow == 1"></date-picker>
                                </div>
                                <label class="col-sm-1 col-form-label">{{ $t("Shift") }}</label>
                                <div class="col-sm-2">
                                    <v-select name="Shift_Id" label="mod_shift_id" :value="para1.Shift_Idtab2"
                                        @input="updateshifttab2" :reduce="Shift_Id => Shift_Id" :options="shiftlisttab2"
                                        :disabled="IsShiftFlow == 1">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!para.Shift_Id" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>

                                <div>&nbsp; &nbsp;</div>
                                <div class="col-md-1">
                                    <button class="btn btn-sm bg-success col" style="color: white;"
                                        @click="displaymanualform()">
                                        {{ $t("Go") }}</button>
                                </div>
                            </div>
                            <div class="box border p-4 position-relative" id="add_data" v-if="showForm">
                                <form @submit.prevent="submitform" class="form-horizontal position-relative">
                                    <div v-if="formLoading2"
                                        class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                                        style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                                        <i class="fa fa-refresh mr-3 mr-3" :class="{ 'fa-spin': formLoading }"></i>
                                        <strong>{{ $t("Please_Wait...") }}</strong>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>{{
                                            $t("Tank") }}</label>
                                        <div class="col-md-4">
                                            <v-select name="Tank" label="Tank_Name" @input="updateTanktab2"
                                                :value="para1.Tank_Nametab2" :reduce="Tank => Tank"
                                                :options="tanklisttab2">
                                                <template #search="{ attributes, events }">
                                                    <input class="vs__search" :required="!para1.Tank_Notab2"
                                                        v-bind="attributes" v-on="events" />
                                                </template>
                                            </v-select>
                                        </div>
                                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                            {{ $t("Dnote_No.") }}</label>
                                        <div class="col-md-4">
                                            <v-select name="Dnote" label="invoicenoqty" @input="updateDnotenotab2"
                                                :value="para1.Dnote_Notab2" :reduce="Dnote => Dnote.Invoice_No"
                                                :options="dnotetab2">
                                                <template #search="{ attributes, events }">
                                                    <input class="vs__search" :required="!para1.Dnote_Notab2"
                                                        v-bind="attributes" v-on="events" />
                                                </template>
                                            </v-select>
                                        </div>
                                    </div>

                                    <div v-if="isTankchartAvl == 1" class="form-group row">
                                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                            {{ $t("Open_Dip") }}</label>
                                        <!-- <div class="col-md-4">
                                            <input name="Opendiptab2" type="text" class="form-control"
                                                :value="para1.Opendiptab2" @input="updateopendip" maxlength="4"
                                                @keypress="isOnlyNumber($event)" placeholder="Enter Open Dip" required />
                                        </div> -->
                                        <div class="col-md-4">
                                            <v-select name="Dip" label="dip_value" @input="updateopendip"
                                                :value="para1.Opendiptab2" :reduce="Dip => Dip.dip_value"
                                                @keypress="isNumber($event)" :options="diplisttab2">
                                                <template #search="{ attributes, events }">
                                                    <input class="vs__search" :required="!para1.Opendiptab2"
                                                        v-bind="attributes" v-on="events" />
                                                </template>
                                            </v-select>
                                        </div>
                                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                            {{ $t("Close_Dip") }}</label>
                                        <div class="col-md-4">
                                            <!-- <input name="closediptab2" type="text" class="form-control"
                                                :value="para1.Closediptab2" @input="updateclosedip" maxlength="4"
                                                @keypress="isOnlyNumber($event)" placeholder="Enter Close Dip" required /> -->
                                            <v-select name="Dip" label="dip_value" @input="updateclosedip"
                                                :value="para1.Closediptab2" :reduce="Dip => Dip.dip_value"
                                                @keypress="isNumber($event)" :options="diplisttab2">
                                                <template #search="{ attributes, events }">
                                                    <input class="vs__search" :required="!para1.Closediptab2"
                                                        v-bind="attributes" v-on="events" />
                                                </template>
                                            </v-select>

                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                            {{ $t("Open_Stock") }}</label>
                                        <div class="col-md-4">
                                            <input name="Openstocktab2" type="text" class="form-control" maxlength="10"
                                                @input="updateopenstock" :value="para1.Openstocktab2"
                                                @keypress="isNumber($event)" placeholder="Enter Open Stock" required
                                                :disabled="isTankchartAvl == 1" />
                                        </div>
                                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                            {{ $t("Close_Stock") }}</label>
                                        <div class="col-md-4">
                                            <input name="Closestocktab2" type="text" class="form-control" maxlength="10"
                                                @input="updateclosestock" :value="para1.Closestocktab2"
                                                @keypress="isNumber($event)" placeholder="Enter Close Stock" required
                                                :disabled="isTankchartAvl == 1" />
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">{{ $t("Received_Qty") }}</label>
                                        <div class="col-md-4">
                                            <input id="netvoltab2" name="netvoltab2" type="text" class="form-control"
                                                :value="para1.Netvoltab2" maxlength="250" disabled />
                                        </div>
                                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>{{
                                            $t("Offloading_Qty")
                                            }}</label>
                                        <div class="col-md-4">
                                            <input name="dipqtytab2" type="text" class="form-control"
                                                v-model="dipqtytab2" @keyup="calculatediffdipnetqtytab2"
                                                @keypress="isNumber($event)" placeholder="Enter Dip Quantity"
                                                required />
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <!-- Driver Details -->
                                        <label class="col-sm-2 col-form-label">{{ $t("Driver_Name") }}</label>
                                        <div class="col-md-4">
                                            <input id="Driver_Name" name="Driver_Name" type="text" class="form-control"
                                                placeholder="Driver Name" :value="para1.Driver_Nametab2" maxlength="250"
                                                disabled />
                                        </div>
                                        <label class="col-sm-2 col-form-label">{{ $t("Truck_Number") }}</label>
                                        <div class="col-md-4">
                                            <input id="Truck_No" name="Truck_No" type="text" class="form-control"
                                                placeholder="Truck Number" :value="para1.Truck_Notab2" maxlength="250"
                                                disabled />
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">{{ $t("Transporter") }}</label>
                                        <div class="col-md-4">
                                            <input id="Transporter" name="Transporter" type="text" class="form-control"
                                                placeholder="Transporter" :value="para1.Transportertab2" maxlength="250"
                                                disabled />
                                        </div>
                                        <label class="col-sm-2 col-form-label">{{ $t("Loaded_Port") }}</label>
                                        <div class="col-md-4">
                                            <input id="loadedport" name="loadedport" type="text" class="form-control"
                                                placeholder="Loaded Port" :value="para1.Supply_Pointtab2"
                                                maxlength="250" disabled />
                                        </div>
                                    </div>

                                    <div v-if="DivisonId != 7" class="form-group row">
                                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                            {{ $t("Meter_No") }}</label>
                                        <div class="col-md-4">
                                            <input name="Meter_No" v-model="Meter_Notab2" type="text"
                                                class="form-control" placeholder="Enter Meter No"
                                                @keypress="isNumber($event)" />
                                        </div>
                                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                            {{ $t("Meter_Start") }}</label>
                                        <div class="col-md-4">
                                            <input name="Meter_Starttab2" v-model="Meter_Starttab2" type="text"
                                                class="form-control" placeholder="Enter Meter Start"
                                                @keypress="isNumber($event)" />
                                        </div>
                                    </div>

                                    <div v-if="DivisonId != 7" class="form-group row">
                                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                            {{ $t("Meter_End") }}</label>
                                        <div class="col-md-4">
                                            <input name="Meter_Endtab2" v-model="Meter_Endtab2" type="text"
                                                class="form-control" placeholder="Enter Meter End"
                                                @keypress="isNumber($event)" />
                                        </div>
                                        <label class="col-sm-2 col-form-label">{{ $t("Meter_Offloaded_Qty") }}</label>
                                        <div class="col-md-4">
                                            <input name="Meter_Offloaded_Qty" v-model="Meter_Offloaded_Qtytab2"
                                                type="text" class="form-control" maxlength="12" placeholder="Enter Name"
                                                readonly>
                                        </div>
                                    </div>

                                    <!-- <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Supervisor</label>
                                        <div class="col-md-4">
                                            <input id="Supervisor" name="Supervisor" type="text" class="form-control"
                                                @input="updatesupervisor" placeholder="Enter Supervisor"
                                                :value="para1.Supervisortab2" maxlength="250" required />
                                        </div>
                                    </div> -->

                                    <!-- Old Logic For Multiple compartment do not remove (25022025) 
                                        
                                        <div class="box border p-4" id="add_data">

                                        <div class="form-group row">
                                            <label class="col-sm-2 col-form-label"><span
                                                    class="text-danger">*</span>Compartment No:</label>
                                            <div class="col-md-4">
                                                <v-select name="Compart" id="Compart" label="Compartment"
                                                    v-model="compartId" :reduce="Compart => Compart.Compart_Id"
                                                    :options="compartmentlist">
                                                    <template #search="{ attributes, events }">
                                                        <input class="vs__search" v-bind="attributes" v-on="events" />
                                                    </template>
                                                </v-select>
                                            </div>
                                            <label class="col-sm-2 col-form-label"><span
                                                    class="text-danger">*</span>Meter
                                                No</label>
                                            <div class="col-md-4">
                                                <input name="Meter_No" v-model="Meter_Notab2" type="text"
                                                    class="form-control" placeholder="Enter Meter No"
                                                    @keypress="isNumber($event)" />
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-sm-2 col-form-label"><span
                                                    class="text-danger">*</span>Meter
                                                Start</label>
                                            <div class="col-md-4">
                                                <input name="Meter_Starttab2" v-model="Meter_Starttab2" type="text"
                                                    class="form-control" placeholder="Enter Meter Start"
                                                    @keypress="isNumber($event)" />
                                            </div>
                                            <label class="col-sm-2 col-form-label"><span
                                                    class="text-danger">*</span>Meter
                                                End </label>
                                            <div class="col-md-4">
                                                <input name="Meter_Endtab2" v-model="Meter_Endtab2" type="text"
                                                    class="form-control" placeholder="Enter Meter End"
                                                    @keypress="isNumber($event)" />
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-sm-2 col-form-label">Meter Offloaded Qty</label>
                                            <div class="col-md-4">
                                                <input name="Meter_Offloaded_Qty" v-model="Meter_Offloaded_Qtytab2"
                                                    type="text" class="form-control" maxlength="12"
                                                    placeholder="Enter Name" readonly>
                                            </div>
                                            <div class="col-md-6 text-right">
                                                <button type="button" class="btn btn-primary"
                                                    @click="addTempData">Add</button>
                                            </div>
                                        </div>

                                    </div> -->

                                    <!-- <div id="table_compart" class="table-responsive mt-3" v-if="tempData.length >= 1">
                                        <table class="table table-bordered table-striped table-hover table-sm"
                                            style="color: #194894">
                                            <thead>
                                                <tr>
                                                    <th>Compartment No</th>
                                                    <th>Meter No</th>
                                                    <th>Meter Start</th>
                                                    <th>Meter End</th>
                                                    <th>Meter Offloaded Qty</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                <tr v-for="(item, index) in tempData" :key="index">
                                                    <td>{{ item.Compar_No }}</td>
                                                    <td>{{ item.Meter_No }}</td>
                                                    <td>{{ item.Meter_Start }}</td>
                                                    <td>{{ item.Meter_End }}</td>
                                                    <td>{{ item.Meter_Offloaded_Qty }}</td>

                                                </tr>
                                            </tbody>
                                        </table>
                                    </div> -->

                                    <div class="form-group row">
                                        <!-- Supervisor Name -->
                                        <label class="col-sm-2 col-form-label">
                                            <span class="text-danger">*</span>{{ $t("Supervisor_Name") }}</label>
                                        <div class="col-md-4">
                                            <input name="Supervisor_Name" v-model="Supervisor_Name" type="text"
                                                class="form-control" maxlength="20" placeholder="Enter Supervisor Name"
                                                required>
                                        </div>
                                    </div>
                                    <div v-if="errorMessagetab2" class="text-danger">
                                        <strong> <span class="text-danger">* </span>{{ errorMessagetab2 }}</strong>
                                    </div>

                                    <div class="form-group row justify-content-end mt-3">
                                        <input type="submit" class="btn btn-primary" :value="btnValue"
                                            :disabled="formLoading2" />
                                    </div>
                                </form>
                            </div>

                            <br>
                            <!-- Move to Next Page -->
                            <div class="form-group row" v-if="IsShiftFlow === 1">
                                <div class="col-sm-4 ml-auto text-right">
                                    <button name="MoveToNextAttendant" type="button" class="btn btn-info"
                                        value="MoveToNextPage" @click="movetonextpage()">
                                        {{ $t("MoveToNextAttendant") }}
                                    </button>
                                </div>
                            </div>

                            <div v-if="prevmanualdecanlist && prevmanualdecanlist.length > 0" style="margin-top: 17px;">
                                <h5>{{ $t("Manual_Decantation_Data") }}</h5>
                                <div class="table-responsive ">
                                    <table id="table1"
                                        class="table table-bordered datatable_fake_class table-striped table-hover table-sm"
                                        style="color: #194894">
                                        <thead>
                                            <tr>
                                                <!-- <th>Action</th> -->

                                                <th>{{ $t("Id") }}</th>
                                                <!-- <th>Site Id</th> -->
                                                <!-- <th>Product No</th> -->
                                                <th>{{ $t("Product_Name") }}</th>
                                                <th>{{ $t("D.Note_No.") }}</th>
                                                <th>{{ $t("Driver_Name") }}</th>
                                                <th>{{ $t("Truck_Number") }}</th>
                                                <th v-if="isTankchartAvl == 1">{{ $t("Open_Dip") }}</th>
                                                <th v-if="isTankchartAvl == 1">{{ $t("Close_Dip") }}</th>
                                                <th>{{ $t("Open_Stock") }}</th>
                                                <th>{{ $t("Close_Stock") }}</th>
                                                <th>{{ $t("Received_Qty") }}</th> <!-- Net Volume -->
                                                <th>{{ $t("Offloading_Qty") }}</th> <!-- Dip Qty -->
                                                <th>{{ $t("Shortage") }}</th> <!-- Net Vol - Dip Qty -->
                                                <!-- <th>Product Quantity</th> -->
                                                <!-- <th>Difference</th> -->
                                                <th>{{ $t("Status") }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- <tr v-for="(data, index) in prevmanualdecanlist" :key="data.id"> -->

                                            <tr v-if="tableLoading">
                                                <td colspan="26" align="center"><strong> Loading data...</strong> </td>
                                            </tr>
                                            <!-- No Data State -->
                                            <tr v-else-if="prevmanualdecanlist.length == 0">
                                                <td colspan="25" style="background-color: #efefef;" class="text-center">
                                                    (No Data)
                                                </td>
                                            </tr>
                                            <!-- Data Rows -->
                                            <tr v-else v-for="(data, index) in prevmanualdecanlist" :key="index">


                                                <td>{{ data.id }}</td>
                                                <!-- <td>{{ data.Site_Id }}</td> -->
                                                <!-- <td>{{ data.Product_No }}</td> -->
                                                <td>{{ data.Product_Name }}</td>
                                                <td>{{ data.Dnote_No }}</td>
                                                <td>{{ data.Driver_Name }}</td>
                                                <td>{{ data.Truck_No }}</td>
                                                <td v-if="isTankchartAvl == 1">{{ data.Open_Dip }}</td>
                                                <td v-if="isTankchartAvl == 1">{{ data.Close_Dip }}</td>
                                                <td>{{ data.Open_Stock }}</td>
                                                <td>{{ data.Close_Stock }}</td>
                                                <td>{{ data.Received_Qty }}</td>
                                                <td>{{ data.Offloading_Qty }}</td>
                                                <!-- <td>{{ (data.Received_Qty - data.Offloading_Qty).toFixed(2) }}</td> -->
                                                <td>{{ isNaN(data.Received_Qty - data.Offloading_Qty) ? 0 :
                                                    (data.Received_Qty
                                                        - data.Offloading_Qty).toFixed(2) }}
                                                </td>
                                                <td v-if="data.Status == 1"> Completed
                                                    <!-- <input type="button" class="btn btn-sm btn-success" value="Added" disabled> -->
                                                </td>
                                                <td v-else-if="data.Status == 2">Pending
                                                    <!-- <input type="button" class="btn btn-sm btn-danger" value="Pending" disabled> -->
                                                </td>
                                                <td v-else-if="data.Status == 4">Approved
                                                    <!-- <input type="button" class="btn btn-sm btn-danger" value="Pending" disabled> -->
                                                </td>
                                                <td v-else-if="data.Status == 0">Pending
                                                    <!-- <input type="button" class="btn btn-sm btn-danger" value="Add" disabled> -->
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>


                        </div>
                        <!-- Tab 2 (Manual) Modal -->
                        <!-- <div class="modal" tabindex="-1" role="dialog" id="AddComparment" data-keyboard="false"
                            data-backdrop="static">

                            <div class="modal-dialog  modal-lg" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Add Comparment Details</h5>

                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                                            @click="CloseEventtab2()">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group row">
                                            <label class="col-sm-3 col-form-label">Compartment No:</label>
                                            <div class="col-md-6">
                                                <v-select name="Compart" id="Compart" label="Compartment"
                                                    v-model="compartId" :reduce="Compart => Compart.Compart_Id"
                                                    :options="compartmentlist">
                                                    <template #search="{ attributes, events }">
                                                        <input class="vs__search" :required="!invoiceId"
                                                            v-bind="attributes" v-on="events" />
                                                    </template>
                                                </v-select>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-group">
                                                    <label>Meter No
                                                    </label>
                                                    <input name="Meter_No" v-model="Meter_Notab2" type="text"
                                                        class="form-control" placeholder="Enter Meter No" required
                                                        maxlength="30" @keypress="isNumber($event)" />
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-group">
                                                    <label>Meter Start
                                                    </label>
                                                    <input name="Meter_Starttab2" v-model="Meter_Starttab2" type="text"
                                                        class="form-control" placeholder="Enter Meter Start"
                                                        @keypress="isNumber($event)" required />
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-group">
                                                    <label>Meter End
                                                    </label>
                                                    <input name="Meter_Endtab2" v-model="Meter_Endtab2" type="text"
                                                        class="form-control" placeholder="Enter Meter End"
                                                        @keypress="isNumber($event)" required />
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-group">
                                                    <label>Meter Offloaded Qty
                                                    </label>
                                                    <input name="Meter_Offloaded_Qty" v-model="Meter_Offloaded_Qtytab2"
                                                        type="text" class="form-control" readonly>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="form-group row justify-content-end">
                                            <button type="button" class="btn btn-primary col-md-1"
                                                @click="addTempData">Add</button>
                                        </div>

                                        <div id="table_compart" class="table-responsive mt-3"
                                            v-if="tempData.length >= 1">
                                            <table class="table table-bordered table-striped table-hover table-sm"
                                                style="color: #194894">
                                                <thead>
                                                    <tr>
                                                        <th>Compartment No</th>
                                                        <th>Meter No</th>
                                                        <th>Meter Start</th>
                                                        <th>Meter End</th>
                                                        <th>Meter Offloaded Qty</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(item, index) in tempData" :key="index">
                                                        <td>{{ item.Compar_No }}</td>
                                                        <td>{{ item.Meter_No }}</td>
                                                        <td>{{ item.Meter_Start }}</td>
                                                        <td>{{ item.Meter_End }}</td>
                                                        <td>{{ item.Meter_Offloaded_Qty }}</td>

                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal"
                                            @click="CloseEventtab2()">Close</button>
                                        <button type="button" class="btn btn-primary" @click="SaveComapart()">Save
                                            changes</button>
                                    </div>
                                </div>
                            </div>
                        </div> -->

                    </div>


                    <!-- Tab 3 (Stock In) -->
                    <div class="tab-pane fade" :class="{ show: activeTab === 'Tab3', active: activeTab === 'Tab3' }"
                        id="nav-tab3" role="tabpanel" aria-labelledby="nav-tab3-tab">
                        <div class="card-body">

                            <div class="form-group row position-relative">
                                <div v-if="formLoading"
                                    class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                                    style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                                    <i class="fa fa-refresh mr-3 mr-3" :class="{ 'fa-spin': formLoading }"></i>
                                    <strong>{{ $t("Please_Wait...") }}</strong>
                                </div>

                                <label class="col-sm-1 col-form-label">{{ $t("Plant_Code") }}</label> <!--Rocode-->
                                <div class="col-md-3">
                                    <v-select name="Site_Id" label="site_name_to" @input="updateSitetab3"
                                        :value="para1.Site_Idtab3" :reduce="site_id_to => site_id_to"
                                        :options="sitetab3" :disabled="IsShiftFlow == 1">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!para1.Site_Idtab3" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                                <label class="col-sm-1 col-form-label">{{ $t("Date") }}</label>
                                <div class="col-sm-2">
                                    <date-picker id="Start_Date" :value="para1.Start_Datetab2" @input="updateSdatetab2"
                                        :config="options" required autocomplete="off"
                                        :disabled="IsShiftFlow == 1"></date-picker>
                                </div>
                                <label class="col-sm-1 col-form-label">{{ $t("Shift") }}</label>
                                <div class="col-sm-2">
                                    <v-select name="Shift_Id" label="mod_shift_id" :value="para1.Shift_Idtab2"
                                        @input="updateshifttab2" :reduce="Shift_Id => Shift_Id" :options="shiftlisttab2"
                                        :disabled="IsShiftFlow == 1">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!para.Shift_Id" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>

                                <div>&nbsp; &nbsp;</div>
                                <div class="col-md-1">
                                    <button class="btn btn-sm bg-success col" style="color: white;"
                                        @click="displaymanualformStockIn()">
                                        {{ $t("Go") }}</button>
                                </div>
                            </div>
                            <div class="box border p-4 position-relative" id="add_data" v-if="showForm">
                                <form @submit.prevent="submitStockInform" class="form-horizontal position-relative">
                                    <div v-if="formLoading2"
                                        class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                                        style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                                        <i class="fa fa-refresh mr-3 mr-3" :class="{ 'fa-spin': formLoading }"></i>
                                        <strong>{{ $t("Please_Wait...") }}</strong>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                            {{ $t("Tank") }}</label>
                                        <div class="col-md-4">
                                            <v-select name="Tank" label="Tank_Name" @input="updateTanktab2"
                                                :value="para1.Tank_Nametab2" :reduce="Tank => Tank"
                                                :options="tanklisttab2">
                                                <template #search="{ attributes, events }">
                                                    <input class="vs__search" :required="!para1.Tank_Notab2"
                                                        v-bind="attributes" v-on="events" />
                                                </template>
                                            </v-select>
                                        </div>
                                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                            {{ $t("Receipt_No.") }}</label>
                                        <div class="col-md-4">
                                            <v-select name="Dnote" label="invoicenoqty" @input="updateDnotenotab2"
                                                :value="para1.Dnote_Notab2" :reduce="Dnote => Dnote.Invoice_No"
                                                :options="dnotetab2">
                                                <template #search="{ attributes, events }">
                                                    <input class="vs__search" :required="!para1.Dnote_Notab2"
                                                        v-bind="attributes" v-on="events" />
                                                </template>
                                            </v-select>
                                        </div>
                                    </div>

                                    <div v-if="isTankchartAvl == 1" class="form-group row">
                                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                            {{ $t("Open_Dip") }}</label>
                                        <div class="col-md-4">
                                            <v-select name="Dip" label="dip_value" @input="updateopendip"
                                                :value="para1.Opendiptab2" :reduce="Dip => Dip.dip_value"
                                                @keypress="isNumber($event)" :options="diplisttab2">
                                                <template #search="{ attributes, events }">
                                                    <input class="vs__search" :required="!para1.Opendiptab2"
                                                        v-bind="attributes" v-on="events" />
                                                </template>
                                            </v-select>
                                        </div>
                                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                            {{ $t("Close_Dip") }}</label>
                                        <div class="col-md-4">
                                            <v-select name="Dip" label="dip_value" @input="updateclosedip"
                                                :value="para1.Closediptab2" :reduce="Dip => Dip.dip_value"
                                                @keypress="isNumber($event)" :options="diplisttab2">
                                                <template #search="{ attributes, events }">
                                                    <input class="vs__search" :required="!para1.Closediptab2"
                                                        v-bind="attributes" v-on="events" />
                                                </template>
                                            </v-select>

                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                            {{ $t("Open_Stock") }}</label>
                                        <div class="col-md-4">
                                            <input name="Openstocktab2" type="text" class="form-control" maxlength="10"
                                                @input="updateopenstock" :value="para1.Openstocktab2"
                                                @keypress="isNumber($event)" placeholder="Enter Open Stock" required
                                                :disabled="isTankchartAvl == 1" />
                                        </div>
                                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                            {{ $t("Close_Stock") }}</label>
                                        <div class="col-md-4">
                                            <input name="Closestocktab2" type="text" class="form-control" maxlength="10"
                                                @input="updateclosestock" :value="para1.Closestocktab2"
                                                @keypress="isNumber($event)" placeholder="Enter Close Stock" required
                                                :disabled="isTankchartAvl == 1" />
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">{{ $t("Received_Qty") }}</label>
                                        <div class="col-md-4">
                                            <input id="netvoltab2" name="netvoltab2" type="text" class="form-control"
                                                :value="para1.Netvoltab2" maxlength="250" disabled />
                                        </div>
                                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>{{
                                            $t("Offloading_Qty")
                                            }}</label>
                                        <div class="col-md-4">
                                            <input name="dipqtytab2" type="text" class="form-control"
                                                v-model="dipqtytab2" @keyup="calculatediffdipnetqtytab2"
                                                @keypress="isNumber($event)" placeholder="Enter Dip Quantity"
                                                required />
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <!-- Driver Details -->
                                        <label class="col-sm-2 col-form-label">{{ $t("Driver_Name") }}</label>
                                        <div class="col-md-4">
                                            <input id="Driver_Name" name="Driver_Name" type="text" class="form-control"
                                                placeholder="Driver Name" :value="para1.Driver_Nametab2" maxlength="250"
                                                disabled />
                                        </div>
                                        <label class="col-sm-2 col-form-label">{{ $t("Truck_Number") }}</label>
                                        <div class="col-md-4">
                                            <input id="Truck_No" name="Truck_No" type="text" class="form-control"
                                                placeholder="Truck Number" :value="para1.Truck_Notab2" maxlength="250"
                                                disabled />
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">{{ $t("Transporter") }}</label>
                                        <div class="col-md-4">
                                            <input id="Transporter" name="Transporter" type="text" class="form-control"
                                                placeholder="Transporter" :value="para1.Transportertab2" maxlength="250"
                                                disabled />
                                        </div>
                                        <!-- Supervisor Name -->
                                        <label class="col-sm-2 col-form-label">{{ $t("Supervisor_Name") }}</label>
                                        <div class="col-md-4">
                                            <input name="Supervisor_Name" v-model="Supervisor_Name" type="text"
                                                class="form-control" maxlength="20" placeholder="Enter Supervisor Name">
                                        </div>
                                    </div>

                                    <div v-if="DivisonId != 7" class="form-group row">
                                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                            {{ $t("Meter_No") }}</label>
                                        <div class="col-md-4">
                                            <input name="Meter_No" v-model="Meter_Notab2" type="text"
                                                class="form-control" placeholder="Enter Meter No"
                                                @keypress="isNumber($event)" />
                                        </div>
                                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                            {{ $t("Meter_Start") }}</label>
                                        <div class="col-md-4">
                                            <input name="Meter_Starttab2" v-model="Meter_Starttab2" type="text"
                                                class="form-control" placeholder="Enter Meter Start"
                                                @keypress="isNumber($event)" />
                                        </div>
                                    </div>

                                    <div v-if="DivisonId != 7" class="form-group row">
                                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                            {{ $t("Meter_End") }}</label>
                                        <div class="col-md-4">
                                            <input name="Meter_Endtab2" v-model="Meter_Endtab2" type="text"
                                                class="form-control" placeholder="Enter Meter End"
                                                @keypress="isNumber($event)" />
                                        </div>
                                        <label class="col-sm-2 col-form-label">{{ $t("Meter_Offloaded_Qty") }}</label>
                                        <div class="col-md-4">
                                            <input name="Meter_Offloaded_Qty" v-model="Meter_Offloaded_Qtytab2"
                                                type="text" class="form-control" maxlength="12" placeholder="Enter Name"
                                                readonly>
                                        </div>
                                    </div>
                                    <div v-if="errorMessagetab2" class="text-danger">
                                        <strong> <span class="text-danger">* </span>{{ errorMessagetab2 }}</strong>
                                    </div>

                                    <div class="form-group row justify-content-end mt-3">
                                        <input type="submit" class="btn btn-primary" :value="btnValuestockin"
                                            :disabled="formLoading2" />
                                    </div>
                                </form>
                            </div>

                            <br>
                            <!-- Move to Next Page -->
                            <div class="form-group row" v-if="IsShiftFlow === 1">
                                <div class="col-sm-4 ml-auto text-right">
                                    <button name="MoveToNextAttendant" type="button" class="btn btn-info"
                                        value="MoveToNextPage" @click="movetonextpage()">
                                        {{ $t("MoveToNextAttendant") }}
                                    </button>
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
import { mapGetters, mapActions } from "vuex";

export default {
    data() {
        return {
            IsShiftFlow: 0, //it will be 1 when ShiftFLow start
            User: typeof User !== "undefined" ? User : "", //this user details get from main blade page
            rocode: null,
            activeTab: 'Tab1',
            options: {
                format: "YYYY-MM-DD", // 24hours
                useCurrent: true
                // format: "YYYY-MM-DD hh:mm", // 12hours
            },

            page_head: {
                name: this.$t("Offloading") // Decandation
            },
            headerprops: {
                headername: this.$t("Offloading"), // Decandation
                issummary: false
            },

            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: "Set"
            },
            redisData: [],
            lastStatus: null,
            invoiceList: [],
            invoiceDetails: [],
            invoiceId: '',
            selectedRow: null,
            Meter_No: 0,
            Meter_Start: 0,
            Meter_End: 0,
            Meter_Offloaded_Qty: 0,
            image: [],
            showForm: false,
            tab1_dipqty: null,
            tempData_Auto: [],
            id_delidata_manual: '',
            Net_Vol: null,
            btnValue: this.$t("Save_Changes"),
            btnValuestockin: this.$t("Save_Stock"),
            errorMessage: null,
            //manual
            compartId: null,
            tempData: [],
            Meter_Notab2: null,
            Meter_Starttab2: null,
            Meter_Endtab2: null,
            Meter_Offloaded_Qtytab2: null,
            Supervisor_Name: '',
            Sid: '',
            dipqtytab2: null,
            netvoltab2: null,
            errorMessagetab2: null

        };
    },
    created() {
        // this.fetchdevisiondata()
        this.fetchsitedata()
            .then(() => { })
            .catch(error => {
                this.$awn.warning(error);
                this.$router.push({ name: "unauthorize" });
            });
        this.fetchsitedatatab2()
            .then(() => {

            })
            .catch(error => {
                this.$awn.warning(error);
                this.$router.push({ name: "unauthorize" });
            });
        this.fetchsitedatatab3()
            .then(() => { })
            .catch(error => {
                this.$awn.warning(error);
                this.$router.push({ name: "unauthorize" });
            });
        //this is for ShfitEnd Flow
        if (this.$route.params.IsShiftFlow != undefined) {
            this.fetchdatabyShift();
        }

    },
    destroyed() {
        this.resetstate();
    },
    watch: {
        Meter_Start() {
            this.calculateDifference();
        },
        Meter_End() {
            this.calculateDifference();
        },
        Meter_Starttab2() {
            this.calculateDifferencetab2();
        },
        Meter_Endtab2() {
            this.calculateDifferencetab2();
        },
        'para1.Start_Datetab2'(newDate) {
            this.updateShiftOptions();
        },
        isManual(newVal) {
            this.activeTab = newVal === 1 ? "Tab2" : "Tab1";
        },
    },
    computed: {
        ...mapGetters("DecantationIndex", [
            "loading",
            "para",
            "site",
            "startdecantationdata",
            //manual
            "sitetab2",
            "sitetab3",
            "para1",
            "shiftlisttab2",
            "tanklisttab2",
            "dnotetab2",
            "prevmanualdecanlist",
            "compartmentlist",
            "isManual",
            "isTankchartAvl",
            "DivisonId",
            "diplisttab2",
            "formLoading",
            "tableLoading",
            "formLoading2"
        ])
    },
    methods: {
        ...mapActions("DecantationIndex", [
            "resetstate",
            "fetchsitedata",
            "setSiteId",
            "startDecantation",
            "EndDecantation",
            "RedisCurrentData",
            "GetInvoiceList",
            "UpdateInvoiceData",
            "getprevdnoteqtytab1",
            //manual
            "fetchsitedatatab2",
            "setSiteIdtab2",
            "setSdatetab2",
            "setShiftIdtab2",
            "updateShiftOptions",
            "setTanktab2",
            "setDnotetab2",
            "setOpendiptab2",
            "setOpenstocktab2",
            "setClosediptab2",
            "setClosestocktab2",
            // "setsupervisortab2",
            "savemanualdecantation",
            "getprevmanualdecan",
            // "saveCompartData" ,
            //Tab3
            "fetchsitedatatab3",
            "setSiteIdtab3"

        ]),
        //If User here by Shift End Flow Then show data of Perticular Shift and Disable all other options
        async fetchdatabyShift() {
            console.log('Data From Manual Sale ');
            const time = this.$route.params.para.Start_Date.split(" ")[0];
            // const time = '2025-02-08';
            var params = {
                IsShiftFlow: this.$route.params.IsShiftFlow,
                // IsShiftFlow: 1,
                Site_Id: {
                    "Site_Id": this.$route.params.para.Site_Id,
                    "Sid": this.$route.params.para.Sid
                },
                Shift_Date: time,
                Shift_Id: this.$route.params.para.Shift_Id,
                // Site_Id: { "Site_Id": 'KP07', "Sid": 38 },
                // Shift_Date: '2025-02-06',
                // Shift_Id: { "Sid": 38, "Site_Id": "KP07", "Open_Time": "2025-02-06 18:21:27", "Close_Time": "2025-02-07 07:42:55", "Shift_Id": 157, "Shift_No": 2, "Status": 1, "mod_shift_id": "Shift 2 - 18:21:27" }
            }
            this.IsShiftFlow = params.IsShiftFlow;//set IsShiftFlow flag
            this.activeTab = this.IsShiftFlow === params.IsShiftFlow ? 'Tab2' : 'Tab1'; // set Active Tab according to Flow
            console.log(params);
            await this.fetchsitedatatab2()
                .then(() => {
                    this.updateSitetab2(params.Site_Id);
                    this.updateSdatetab2(params.Shift_Date);
                })
                .catch(error => {
                    this.$awn.warning(error);
                    this.$router.push({ name: "unauthorize" });
                });
            await this.updateshifttab2(params.Shift_Id);
            this.displaymanualform();
        },
        //This is to redirect Offloading Page
        movetonextpage() {
            //Ask Prompt before Move To Other Page
            this.$swal({
                title: this.$t('Are_you_sure_you_want_to_move_Attandant_Balancing_page..?'),
                text: this.para.Site_Id,
                showCancelButton: true,
                confirmButtonText: 'Yes',
                confirmButtonColor: '#24a0ed',
                focusCancel: true,
                reverseButtons: true,
            }).then((result) => {
                if (result.value) {
                    //Accepting the condition by client                           
                    console.log('Move to Attandant Page With Data');
                    //Redirect to Shift readings => Manual Sale => Offfloading => Attendant Balancing => shiftend report(with report end shift)(07022025)
                    // IsShiftFlow  will be 1 when ShiftFLow start (08022025)
                    this.$router.push({ name: "attendant.balancing", params: { para: this.para1, IsShiftFlow: 1 } }); //Redirect to attendant balancing page with Site and ShiftDetails(07022025) (New Logic Developed)
                }
            });

        },
        changeTab(tab) {
            this.activeTab = tab;
        },
        calculateDifference() {
            this.Meter_Offloaded_Qty = this.Meter_End - this.Meter_Start;
        },
        UploadPhotos() {
            this.image = Array.from(event.target.files);

        },
        updateSite(value) {
            this.lastStatus = null;
            this.redisData = [];
            this.setSiteId(value);
        },
        updateInvoice(value) {
            this.invoiceId = value;
            this.invoiceDetails = [];
            if (value != null) {
                var index = this.invoiceList.findIndex(x => x.id === value);
                this.invoiceDetails.push(this.invoiceList[index]);
                this.tab1_dipqty = null;
                this.errorMessage = null;
                var invoiceno = this.invoiceList[index]['Invoice_No'];
                var sid = this.invoiceList[index]['Sid'];
                var params = {
                    'Invoice_No': invoiceno,
                    'Sid': sid
                };

                this.getprevdnoteqtytab1(params);
            }

        },
        calculateAllowedQtytab1() { // find difference of dip qty and net vol in auto
            let dip_qty = parseFloat(this.tab1_dipqty) || 0; // Convert to number, default to 0
            let net_vol = parseFloat(this.Net_Vol) || 0;
            let diffrence_qty = net_vol - dip_qty;

            if (diffrence_qty > 200 || diffrence_qty < -200) {
                this.btnValue = 'Send For Approval';
            } else {
                this.btnValue = 'Save Changes';
            }

        },
        redisdatalive() {
            let rocode = this.rocode;
            this.lastStatus = null;
            if (rocode == null) {
                this.$awn.warning("Select Ro Code First");
            } else {

                this.RedisCurrentData(rocode).then((response) => {
                    if (response.status == 200) {
                        this.redisData = response.data.redisData;
                        this.lastStatus = response.data.lastStatus.Go_Status;
                        // this.$awn.success('current Data');
                    }
                })
                    .catch((error) => {
                        this.$awn.warning(error);

                    });
            }
        },
        startdecantation() {
            let rocode = this.rocode;
            this.lastStatus = null;
            this.startDecantation(rocode).then((response) => {
                if (response.status == 200) {
                    this.lastStatus = response.data.Startdecantation[0].Go_Status;
                    this.$awn.success(response.data.message);
                }
            })
                .catch((error) => {
                    this.$awn.warning(error);

                });
        },
        enddecantation() {
            let rocode = this.rocode;
            this.lastStatus = null;
            this.EndDecantation(rocode).then((response) => {
                if (response.status == 200) {
                    this.lastStatus = (response.data.Enddecantation[0] === undefined) ? [] : response.data.Enddecantation[0].Go_Status;
                    this.$awn.success(response.data.message);
                }
            })
                .catch((error) => {
                    this.$awn.warning(error);

                });
        },
        AddInvoice(data) {
            this.invoiceId = null;
            this.selectedRow = data;
            this.Net_Vol = data.Net_Volume;
            var getInvoce = {
                'Para1': data.Product_Name,
                'Sid': data.Sid
            }
            this.GetInvoiceList(getInvoce)
                .then((response) => {
                    if (response.status == 200) {
                        this.invoiceList = response.data.invoiceList;
                        this.invoiceDetails = [];
                        if (data.Go_Status == 1) {
                            $('#AddInvoice').modal('show');
                        }
                        // this.lastStatus = response.data.Enddecantation[0].Go_Status;
                        // this.$awn.success('Invoice List ');
                    }
                })
                .catch((error) => {
                    this.$awn.warning(error);

                });
        },
        SaveInvoice(Invoice_No) {  //automation
            if (Invoice_No != null && this.tab1_dipqty != null) {
                if (this.invoiceDetails.length > 0) {
                    var dnote_qty = this.invoiceDetails[0]['Product_Quantity'];
                    var dip_qty = parseFloat(this.tab1_dipqty);
                    var PrevInvoiceSumtab1 = this.para.PrevInvoiceSumtab1 ? parseFloat(this.para.PrevInvoiceSumtab1) : 0;
                    var total_qtytab1 = dip_qty + PrevInvoiceSumtab1;
                    var newreceivedqty = this.Net_Vol;   // Net Volume
                    this.invoiceDetails[0]['Net_Volume'] = newreceivedqty;
                }
                if ((parseFloat(total_qtytab1) <= parseFloat(dnote_qty))) {
                    var MeterData_Json = {
                        'Compar_No': 1,
                        'Meter_No': this.Meter_No,
                        'Meter_Start': this.Meter_Start,
                        'Meter_End': this.Meter_End,
                        'Meter_Offloaded_Qty': this.Meter_Offloaded_Qty,
                    };
                    this.tempData_Auto.push(MeterData_Json); // for saving data into 'extra' json

                    var MeterData = {
                        'Meter_No': this.Meter_No,
                        'Meter_Start': this.Meter_Start,
                        'Meter_End': this.Meter_End,
                        'Meter_Offloaded_Qty': this.Meter_Offloaded_Qty,
                        'BtnValue': this.btnValue,
                        'Dip_Qty': this.tab1_dipqty,
                        'CompartmentData': this.tempData_Auto, //also save compartment data in extra json
                        'New_Received_Qty': newreceivedqty
                    }
                    var InvoiceData = {
                        'id': Invoice_No,
                        'invoiceDetails': this.invoiceDetails[0],
                        'ManualData': this.selectedRow,
                        'image': this.image,
                        'MeterData': MeterData
                    }
                    this.UpdateInvoiceData(InvoiceData)
                        .then((response) => {
                            if (response.status == 200) {
                                // this.lastStatus = response.data.Enddecantation[0].Go_Status;
                                $('#AddInvoice').modal('hide');
                                this.redisdatalive();
                                if (this.btnValue == "Save Changes") {
                                    this.$awn.success(response.data.message);
                                } else {
                                    this.$awn.success("Dnote Sent For Approval");
                                }
                                this.tab1_dipqty = null; // empty dip qty when close the modal
                                this.errorMessage = null;
                                this.btnValue = "Save Changes";
                                this.Meter_No = 0;
                                this.Meter_Start = 0;
                                this.Meter_End = 0;
                                this.Meter_Offloaded_Qty = 0;
                            }
                        })
                        .catch((error) => {
                            this.$awn.warning(error);
                        });
                } else {
                    // this.$awn.warning('Dip Quantity Cannot Be Greater Than Dnote Quantity...');
                    this.errorMessage = 'Offloading Quantity  Cannot Be Greater Than Dnote Quantity...';
                }
            } else {
                this.$awn.warning('Select Invoice Number...');
            }
        },
        CloseEvent() {
            $('#AddInvoice').modal('hide');
            this.tab1_dipqty = null; // empty dip qty when close the modal
            this.errorMessage = null;
        },
        //manual
        updateSitetab2(value) {
            this.setSiteIdtab2(value);
            this.compartId = "";
            this.Meter_Notab2 = "";
            this.Meter_Starttab2 = "";
            this.Meter_Endtab2 = "";
            this.Meter_Offloaded_Qtytab2 = "";
            this.Supervisor_Name = "";
            this.dipqtytab2 = "";
            this.errorMessagetab2 = "";
        },
        updateSitetab3(value) {
            this.setSiteIdtab3(value);
            this.compartId = "";
            this.Meter_Notab2 = "";
            this.Meter_Starttab2 = "";
            this.Meter_Endtab2 = "";
            this.Meter_Offloaded_Qtytab2 = "";
            this.Supervisor_Name = "";
            this.dipqtytab2 = "";
            this.errorMessagetab2 = "";
        },
        updateSdatetab2(value) {
            this.setSdatetab2(value);
        },
        updateshifttab2(value) {
            this.setShiftIdtab2(value);
        },
        updateTanktab2(value) {
            this.setTanktab2(value);
        },
        updateDnotenotab2(value) {
            this.setDnotetab2(value);
            // this.tab1_dipqty = null;
            this.errorMessagetab2 = null;
        },
        displaymanualform() {
            if (this.para1.Site_Idtab2 && this.para1.Start_Datetab2 && this.para1.Shift_Idtab2) {
                this.showForm = true; // Set form to visible
                this.getprevmanualdecan();
            } else {
                this.$awn.warning("Please Select Data First!");
            }
        },
        displaymanualformStockIn() {
            if (this.para1.Site_Idtab3 && this.para1.Start_Datetab2 && this.para1.Shift_Idtab2) {
                this.showForm = true; // Set form to visible
                this.getprevmanualdecan();
            } else {
                this.$awn.warning("Please Select Data First!");
            }
        },
        // updateopendip(e) {
        //     if (e.target.value == null) {
        //         this.errorMessagetab2 = "";
        //     }
        //     if (!this.para1.Tank_Notab2) {
        //         this.setOpendiptab2(null);
        //         return this.$awn.warning("Please Select Tank First!");
        //     }
        //     var opendip = e.target.value;
        //     if (/^\d{1,4}$/.test(opendip) && Number.isInteger(Number(opendip))) {
        //         this.setOpendiptab2(e.target.value).then(response => {
        //             this.errorMessagetab2 = null;
        //             if (response != null && response != "") {
        //                 e.target.value = null;
        //                 this.setOpenstocktab2(null);
        //                 this.errorMessagetab2 = response; // show error when tank chart is not available for site
        //             }
        //         });
        //     } else {
        //         return this.$awn.warning("Invalid Dip Value !");
        //     }
        // },

        updateopendip(value) {
            if (value == null) {
                this.errorMessagetab2 = "";
            }
            if (!this.para1.Tank_Notab2) {
                this.setOpendiptab2(null);
                return this.$awn.warning("Please Select Tank First!");
            }
            this.setOpendiptab2(value);
        },
        updateopenstock(e) {
            this.setOpenstocktab2(e.target.value);
        },
        // updateclosedip(e) {
        //     if (!this.para1.Tank_Notab2) {
        //         this.setClosediptab2(null);
        //         return this.$awn.warning("Please Select Tank First!");
        //     }
        //     let closedip = e.target.value;
        //     let maxHeight = this.para1.MaxTankHeight;
        //     let opendip = this.para1.Opendiptab2;

        //     if (closedip !== "" && parseFloat(closedip) > maxHeight) {
        //         this.errorMessagetab2 = "Close Dip Cannot Be Greater Than Max Height In Tank Chart";
        //     }
        //     else if (opendip > parseFloat(closedip) && closedip !== "") {
        //         this.errorMessagetab2 = "Close Dip Cannot Be Less Than Open Dip";
        //     }
        //     else {
        //         this.errorMessagetab2 = "";
        //     }
        //     if (/^\d{1,4}$/.test(opendip) && Number.isInteger(Number(opendip))) { // Only Integer and 4 digits allowed
        //         this.setClosediptab2(closedip).then(response => {
        //             this.errorMessagetab2 = null;
        //             if (response != null && response != "") {
        //                 this.setClosestocktab2(null);
        //                 this.errorMessagetab2 = response; // show error when tank chart is not available for site
        //             }
        //         });
        //     } else {
        //         return this.$awn.warning("Invalid Dip Value !");
        //     }
        // },

        updateclosedip(value) {
            if (!this.para1.Tank_Notab2) {
                this.setClosediptab2(null);
                return this.$awn.warning("Please Select Tank First!");
            }
            let closedip = value;
            let maxHeight = this.para1.MaxTankHeight;
            let opendip = this.para1.Opendiptab2;
            if (opendip > parseFloat(closedip) && closedip !== "") {
                this.errorMessagetab2 = "Close Dip Cannot Be Less Than Open Dip";
            } else {
                this.errorMessagetab2 = '';
            }
            this.setClosediptab2(closedip);
        },
        updateclosestock(e) {
            var openstock = parseFloat(this.para1.Openstocktab2);
            this.setClosestocktab2(e.target.value);
            // if(e.target.value < openstock) {
            //     this.$awn.warning("Close Stock Cannot Be Less Than Open Stock !");
            // } else {
            //     this.setClosestocktab2(e.target.value);
            // }
        },
        calculatediffdipnetqtytab2() { // change btn value in manual (save / approve)
            var dipqtytab2 = parseFloat(this.dipqtytab2);
            // var netvol = this.netvoltab2;
            var netvol = this.para1.Netvoltab2;
            let diffrence_qtytab2 = netvol - dipqtytab2;
            if (diffrence_qtytab2 > 200 || diffrence_qtytab2 < -200) {
                this.btnValue = 'Send For Approval';
            } else {
                this.btnValue = 'Save Changes';
            }
        },
        // updatesupervisor(e) {
        //     this.setsupervisortab2(e.target.value);
        // },


        //**********OLD LOGIC FOR MULTIPLE COMPARTMENT DO NOT REMOVE (25022025)****************

        // submitform() { // manual
        //     var dipqtytab2 = parseFloat(this.dipqtytab2);
        //     var netvoltab2 = parseFloat(this.para1.Netvoltab2);
        //     var dnoteqtytab2 = parseFloat(this.para1.Dnote_Notab2); // Invoice No
        //     var selectedDnote = this.dnotetab2.find(item => item.Invoice_No == dnoteqtytab2); // Find index in array of dropdown for dnote 
        //     var previnvoicesum = this.para1.PrevInvoiceSum ? parseFloat(this.para1.PrevInvoiceSum) : 0;

        //     var total_qty = (previnvoicesum + dipqtytab2);
        //     if (selectedDnote) {
        //         var DnoteQuantity = parseFloat(selectedDnote.Product_Quantity); // Product Quantity of selected Dnote No
        //         var Invoice_Id = selectedDnote.Invoice_Id;
        //         var Invoice_Date = selectedDnote.Invoice_Generate_Date
        //     }

        //     if (this.para1.Site_Idtab2 != null && this.para1.Start_Datetab2 != null && this.para1.Shift_Idtab2 != null && this.para1.Netvoltab2 != null) {
        //         if (netvoltab2 <= DnoteQuantity) {
        //             if (total_qty <= DnoteQuantity) {
        //                 this.errorMessagetab2 = "";
        //                 if (this.tempData.length === 0) {
        //                     if (this.compartId != null && this.Meter_Starttab2 != null && this.Meter_Endtab2 != null) {
        //                         const compartIdToCheck = String(this.compartId);
        //                         const isDuplicate = this.tempData.some(
        //                             (item) => String(item.Compar_No) === compartIdToCheck
        //                         );

        //                         if (isDuplicate) {
        //                             // this.$awn.warning("This Compartment is already added.");
        //                             this.errorMessagetab2 = "This Compartment is already added.";
        //                             return;
        //                         }

        //                         this.Meter_Offloaded_Qtytab2 = this.Meter_Endtab2 - this.Meter_Starttab2;
        //                         var MeterData = {
        //                             // 'id': this.id_delidata_manual,
        //                             // 'Sid': this.Sid,
        //                             'Compar_No': this.compartId,
        //                             'Meter_No': this.Meter_Notab2,
        //                             'Meter_Start': this.Meter_Starttab2,
        //                             'Meter_End': this.Meter_Endtab2,
        //                             'Meter_Offloaded_Qty': this.Meter_Offloaded_Qtytab2,
        //                         }
        //                         this.tempData.push(MeterData);

        //                         this.compartId = "";
        //                         this.Meter_Notab2 = "";
        //                         this.Meter_Starttab2 = "";
        //                         this.Meter_Endtab2 = "";
        //                         this.Meter_Offloaded_Qtytab2 = "";
        //                     } else {
        //                         // this.$awn.warning("Please add at least one item.");
        //                         this.errorMessagetab2 = "Please Add Atleast One Item.";
        //                         return;
        //                     }
        //                 }

        //                 var total_meter_qty = this.tempData.reduce((sum, item) => sum + parseFloat(item.Meter_Offloaded_Qty || 0), 0); // sum of all meter_offload_qty

        //                 var params = {
        //                     Sid: this.para1.Sidtab2,
        //                     Site_Id: this.para1.Site_Idtab2,
        //                     Shift_Id: this.para1.Shift_Idtab2,
        //                     Tank_No: this.para1.Tank_Notab2,
        //                     Product_No: this.para1.Product_Notab2,
        //                     Invoice_No: this.para1.Dnote_Notab2,
        //                     Start_Height: this.para1.Opendiptab2,
        //                     Start_Volume: this.para1.Openstocktab2,
        //                     End_Height: this.para1.Closediptab2,
        //                     End_Volume: this.para1.Closestocktab2,
        //                     Driver_Name: this.para1.Driver_Nametab2,
        //                     Transaporter_Name: this.para1.Transportertab2,
        //                     Truck_No: this.para1.Truck_Notab2,
        //                     CompartmentData: this.tempData,
        //                     Dip_Qty: this.dipqtytab2,
        //                     BtnValue: this.btnValue,
        //                     Dnote_Qty: DnoteQuantity,
        //                     Invoice_Id: Invoice_Id,
        //                     Invoice_Date: Invoice_Date,
        //                     Meter_Offloaded_Qty: total_meter_qty
        //                     // Supervisor: this.para1.supervisortab2
        //                 };

        //                 this.savemanualdecantation(params).then((response) => {
        //                     // this.$awn.success(response);
        //                     if (this.btnValue == "Save Changes") {
        //                         this.$awn.success(response);
        //                     } else {
        //                         this.$awn.success("Dnote Sent For Approval");
        //                     }
        //                     this.setTanktab2(null);
        //                     this.setDnotetab2(null);
        //                     this.setOpendiptab2(null);
        //                     this.setOpenstocktab2(null);
        //                     this.setClosediptab2(null);
        //                     this.setClosestocktab2(null);
        //                     this.tempData = [];
        //                     this.getprevmanualdecan();
        //                     this.dipqtytab2 = null;
        //                     // this.netvoltab2 = null;
        //                     // this.para1.Netvoltab2 = null;
        //                     this.btnValue = "Save Changes";
        //                 })
        //                     .catch((error) => {
        //                         this.$awn.warning(error);
        //                     });;
        //             } else {
        //                 this.errorMessagetab2 = 'Received Quantity Cannot Be Greater Than Dnote Quantity...';
        //             }
        //         }
        //         else {
        //             this.errorMessagetab2 = 'Offloading Quantity Cannot Be Greater Than Dnote Quantity...';
        //         }
        //     } else {
        //         this.$awn.warning("Please Select Data First!");
        //     }
        // },


        //NEW LOGIC 
        submitform() { // manual            
            var dipqtytab2 = parseFloat(this.dipqtytab2);
            var netvoltab2 = parseFloat(this.para1.Netvoltab2);
            var dnotenotab2 = this.para1.Dnote_Notab2; // Invoice No

            // var selectedDnote = this.dnotetab2.find(item => item.Invoice_No == dnoteqtytab2); // Find index in array of dropdown for dnote 
            var selectedDnote = this.dnotetab2.find(item => item.Invoice_No == dnotenotab2); // Find index in array of dropdown for dnote 

            var previnvoicesum = this.para1.PrevInvoiceSum ? parseFloat(this.para1.PrevInvoiceSum) : 0;

            var total_qty = (previnvoicesum + dipqtytab2);
            if (selectedDnote) {
                var DnoteQuantity = parseFloat(selectedDnote.Product_Quantity); // Product Quantity of selected Dnote No
                var Invoice_Id = selectedDnote.Invoice_Id;
                var Invoice_Date = selectedDnote.Invoice_Generate_Date
            }

            var allowednoteqty = DnoteQuantity + 500; // add 500 in received qty for variation(23052025)

            if (this.para1.Site_Idtab2 != null && this.para1.Start_Datetab2 != null && this.para1.Shift_Idtab2 != null && this.para1.Netvoltab2 != null && netvoltab2 > 0) {
                if (netvoltab2 <= allowednoteqty) {
                    if (total_qty <= allowednoteqty) {
                        this.errorMessagetab2 = "";
                        if (this.DivisonId != 7) { // When Divison id = 7  =>Rwanda => Do Not Add Meter Details
                            if (this.Meter_Notab2 != null && this.Meter_Starttab2 != null && this.Meter_Endtab2 != null
                                && this.Meter_Notab2 != "" && this.Meter_Starttab2 != "" && this.Meter_Endtab2 != "") {
                                this.Meter_Offloaded_Qtytab2 = this.Meter_Endtab2 - this.Meter_Starttab2;
                                var params = {
                                    Sid: this.para1.Sidtab2,
                                    Site_Id: this.para1.Site_Idtab2,
                                    Shift_Id: this.para1.Shift_Idtab2,
                                    Tank_No: this.para1.Tank_Notab2,
                                    Product_No: this.para1.Product_Notab2,
                                    Invoice_No: this.para1.Dnote_Notab2,
                                    Start_Height: this.para1.Opendiptab2,
                                    Start_Volume: this.para1.Openstocktab2,
                                    End_Height: this.para1.Closediptab2,
                                    End_Volume: this.para1.Closestocktab2,
                                    Driver_Name: this.para1.Driver_Nametab2,
                                    Transaporter_Name: this.para1.Transportertab2,
                                    Truck_No: this.para1.Truck_Notab2,
                                    Dip_Qty: this.dipqtytab2,
                                    BtnValue: this.btnValue,
                                    Dnote_Qty: DnoteQuantity,
                                    Invoice_Id: Invoice_Id,
                                    Invoice_Date: Invoice_Date,
                                    Meter_No: this.Meter_Notab2,
                                    Meter_Start: this.Meter_Starttab2,
                                    Meter_End: this.Meter_Endtab2,
                                    Meter_Offloaded_Qty: this.Meter_Offloaded_Qtytab2,
                                    Supervisor_Name: this.Supervisor_Name
                                };

                                this.savemanualdecantation(params).then((response) => {
                                    // this.$awn.success(response);
                                    if (this.btnValue == "Save Changes") {
                                        this.$awn.success(response);
                                    } else {
                                        this.$awn.success("Dnote Sent For Approval");
                                    }
                                    this.setTanktab2(null);
                                    this.setDnotetab2(null);
                                    this.setOpendiptab2(null);
                                    this.setOpenstocktab2(null);
                                    this.setClosediptab2(null);
                                    this.setClosestocktab2(null);
                                    this.tempData = [];
                                    this.getprevmanualdecan();
                                    this.dipqtytab2 = null;
                                    // this.netvoltab2 = null;
                                    // this.para1.Netvoltab2 = null;
                                    this.btnValue = "Save Changes";
                                    this.Meter_Notab2 = null;
                                    this.Meter_Starttab2 = null;
                                    this.Meter_Endtab2 = null;
                                    this.Meter_Offloaded_Qtytab2 = null;
                                    this.Supervisor_Name = '';
                                })
                                    .catch((error) => {
                                        this.$awn.warning(error);
                                    });;
                            } else {
                                // this.$awn.warning("Please add at least one item.");
                                this.errorMessagetab2 = "Please Add Meter Details.";
                                return;
                            }
                        } else {
                            var params = {
                                Sid: this.para1.Sidtab2,
                                Site_Id: this.para1.Site_Idtab2,
                                Shift_Id: this.para1.Shift_Idtab2,
                                Tank_No: this.para1.Tank_Notab2,
                                Product_No: this.para1.Product_Notab2,
                                Invoice_No: this.para1.Dnote_Notab2,
                                Start_Height: this.para1.Opendiptab2,
                                Start_Volume: this.para1.Openstocktab2,
                                End_Height: this.para1.Closediptab2,
                                End_Volume: this.para1.Closestocktab2,
                                Driver_Name: this.para1.Driver_Nametab2,
                                Transaporter_Name: this.para1.Transportertab2,
                                Truck_No: this.para1.Truck_Notab2,
                                Dip_Qty: this.dipqtytab2,
                                BtnValue: this.btnValue,
                                Dnote_Qty: DnoteQuantity,
                                Invoice_Id: Invoice_Id,
                                Invoice_Date: Invoice_Date,
                                Supervisor_Name: this.Supervisor_Name
                            };
                            this.savemanualdecantation(params).then((response) => {
                                // this.$awn.success(response);
                                if (this.btnValue == "Save Changes") {
                                    this.$awn.success(response);
                                } else {
                                    this.$awn.success("Dnote Sent For Approval");
                                }
                                this.setTanktab2(null);
                                this.setDnotetab2(null);
                                this.setOpendiptab2(null);
                                this.setOpenstocktab2(null);
                                this.setClosediptab2(null);
                                this.setClosestocktab2(null);
                                this.tempData = [];
                                this.getprevmanualdecan();
                                this.dipqtytab2 = null;
                                this.Supervisor_Name = '';
                                // this.netvoltab2 = null;
                                // this.para1.Netvoltab2 = null;
                                this.btnValue = "Save Changes";
                            })
                                .catch((error) => {
                                    this.$awn.warning(error);
                                });;
                        }
                    } else {
                        this.errorMessagetab2 = 'Offloading Quantity Cannot Be Greater Than Dnote Quantity...';
                    }
                }
                else {
                    this.errorMessagetab2 = 'Received Quantity Cannot Be Greater Than Dnote Quantity...';
                }
            } else {
                this.$awn.warning("Please Select Data First!");
            }
        },


        submitStockInform() { // Stock In
            var dipqtytab2 = parseFloat(this.dipqtytab2);
            var netvoltab2 = parseFloat(this.para1.Netvoltab2);
            var dnotenotab2 = this.para1.Dnote_Notab2; // Invoice No
            var selectedDnote = this.dnotetab2.find(item => item.Invoice_No == dnotenotab2); // Find index in array of dropdown for dnote 
            var previnvoicesum = this.para1.PrevInvoiceSum ? parseFloat(this.para1.PrevInvoiceSum) : 0;
            var total_qty = (previnvoicesum + dipqtytab2);
            if (selectedDnote) {
                var DnoteQuantity = parseFloat(selectedDnote.Product_Quantity); // Product Quantity of selected Dnote No
                var Invoice_Id = selectedDnote.Invoice_Id;
                var Invoice_Date = selectedDnote.Invoice_Generate_Date
            }
            var allowednoteqty = DnoteQuantity + 200; // add 200 in received qty for variation
            if (this.para1.Site_Idtab3 != null && this.para1.Start_Datetab2 != null && this.para1.Shift_Idtab2 != null && this.para1.Netvoltab2 != null && netvoltab2 > 0) {
                if (netvoltab2 <= allowednoteqty) {
                    if (total_qty <= allowednoteqty) {
                        this.errorMessagetab2 = "";
                        if (this.DivisonId != 7) { // When Divison id = 7  =>Rwanda => Do Not Add Meter Details
                            if (this.Meter_Notab2 != null && this.Meter_Starttab2 != null && this.Meter_Endtab2 != null
                                && this.Meter_Notab2 != "" && this.Meter_Starttab2 != "" && this.Meter_Endtab2 != "") {
                                this.Meter_Offloaded_Qtytab2 = this.Meter_Endtab2 - this.Meter_Starttab2;
                                var params = {
                                    Sid: this.para1.Sidtab3,
                                    Site_Id: this.para1.Site_Idtab3,
                                    Shift_Id: this.para1.Shift_Idtab2,
                                    Tank_No: this.para1.Tank_Notab2,
                                    Product_No: this.para1.Product_Notab2,
                                    Invoice_No: this.para1.Dnote_Notab2,
                                    Start_Height: this.para1.Opendiptab2,
                                    Start_Volume: this.para1.Openstocktab2,
                                    End_Height: this.para1.Closediptab2,
                                    End_Volume: this.para1.Closestocktab2,
                                    Driver_Name: this.para1.Driver_Nametab2,
                                    Transaporter_Name: this.para1.Transportertab2,
                                    Truck_No: this.para1.Truck_Notab2,
                                    Dip_Qty: this.dipqtytab2,
                                    BtnValue: this.btnValuestockin,
                                    Dnote_Qty: DnoteQuantity,
                                    Invoice_Id: Invoice_Id,
                                    Invoice_Date: Invoice_Date,
                                    Meter_No: this.Meter_Notab2,
                                    Meter_Start: this.Meter_Starttab2,
                                    Meter_End: this.Meter_Endtab2,
                                    Meter_Offloaded_Qty: this.Meter_Offloaded_Qtytab2,
                                    Supervisor_Name: this.Supervisor_Name
                                };

                                this.savemanualdecantation(params).then((response) => {
                                    // this.$awn.success(response);
                                    if (this.btnValuestockin == "Save Stock") {
                                        this.$awn.success(response);
                                    }
                                    this.setTanktab2(null);
                                    this.setDnotetab2(null);
                                    this.setOpendiptab2(null);
                                    this.setOpenstocktab2(null);
                                    this.setClosediptab2(null);
                                    this.setClosestocktab2(null);
                                    this.tempData = [];
                                    this.getprevmanualdecan();
                                    this.dipqtytab2 = null;
                                    // this.netvoltab2 = null;
                                    // this.para1.Netvoltab2 = null;
                                    this.btnValuestockin = "Save Stock";
                                    this.Meter_Notab2 = null;
                                    this.Meter_Starttab2 = null;
                                    this.Meter_Endtab2 = null;
                                    this.Meter_Offloaded_Qtytab2 = null;
                                    this.Supervisor_Name = '';
                                })
                                    .catch((error) => {
                                        this.$awn.warning(error);
                                    });;
                            } else {
                                // this.$awn.warning("Please add at least one item.");
                                this.errorMessagetab2 = "Please Add Meter Details.";
                                return;
                            }
                        } else {
                            var params = {
                                Sid: this.para1.Sidtab2,
                                Site_Id: this.para1.Site_Idtab2,
                                Shift_Id: this.para1.Shift_Idtab2,
                                Tank_No: this.para1.Tank_Notab2,
                                Product_No: this.para1.Product_Notab2,
                                Invoice_No: this.para1.Dnote_Notab2,
                                Start_Height: this.para1.Opendiptab2,
                                Start_Volume: this.para1.Openstocktab2,
                                End_Height: this.para1.Closediptab2,
                                End_Volume: this.para1.Closestocktab2,
                                Driver_Name: this.para1.Driver_Nametab2,
                                Transaporter_Name: this.para1.Transportertab2,
                                Truck_No: this.para1.Truck_Notab2,
                                Dip_Qty: this.dipqtytab2,
                                BtnValue: this.btnValuestockin,
                                Dnote_Qty: DnoteQuantity,
                                Invoice_Id: Invoice_Id,
                                Invoice_Date: Invoice_Date,
                                Supervisor_Name: this.Supervisor_Name
                            };
                            this.savemanualdecantation(params).then((response) => {
                                if (this.btnValuestockin == "Save Stock") {
                                    this.$awn.success(response);
                                } else {
                                    this.$awn.success("Dnote Sent For Approval");
                                }
                                this.setTanktab2(null);
                                this.setDnotetab2(null);
                                this.setOpendiptab2(null);
                                this.setOpenstocktab2(null);
                                this.setClosediptab2(null);
                                this.setClosestocktab2(null);
                                this.tempData = [];
                                this.getprevmanualdecan();
                                this.dipqtytab2 = null;
                                this.Supervisor_Name = '';
                                // this.netvoltab2 = null;
                                // this.para1.Netvoltab2 = null;
                                this.btnValuestockin = "Save Stock";
                            })
                                .catch((error) => {
                                    this.$awn.warning(error);
                                });;
                        }
                    } else {
                        this.errorMessagetab2 = 'Offloading Quantity Cannot Be Greater Than Dnote Quantity...';
                    }
                }
                else {
                    this.errorMessagetab2 = 'Received Quantity Cannot Be Greater Than Dnote Quantity...';
                }
            } else {
                this.$awn.warning("Please Select Data First!");
            }
        },
        calculateDifferencetab2() {
            this.Meter_Offloaded_Qtytab2 = this.Meter_Endtab2 - this.Meter_Starttab2;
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
        isOnlyNumber: function (evt) { // checks for only integer values for dip values
            evt = evt || window.event;
            var charCode = evt.which || evt.keyCode;

            // Allow only numbers (0-9)
            if (charCode < 48 || charCode > 57) {
                evt.preventDefault();
            }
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

.nav-link.disabled {
    pointer-events: none;
    opacity: 0.6;
}
</style>