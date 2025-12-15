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
                <!-- TAB1 -> Transaction  TAB2 -> not decide yet -->
                <div class="nav nav-tabs" id="nav-tab" role="tablist">
                    <a class="nav-item nav-link" :class="{ active: activeTab === 'Tab1' }" id="nav-tab1-tab"
                        data-toggle="tab" href="#nav-tab1" role="tab" aria-controls="nav-tab1" aria-selected="true"
                        @click="changeTab('Tab1')"><strong>{{ $t("Transaction") }}</strong></a>

                    <a class="nav-item nav-link" :class="{ active: activeTab === 'Tab2' }" id="nav-tab2-tab"
                        data-toggle="tab" href="#nav-tab2" role="tab" aria-controls="nav-tab2" aria-selected="true"
                        @click="changeTab('Tab2')"><strong>{{ $t("Shift") }}</strong></a>

                    <a class="nav-item nav-link" :class="{ active: activeTab === 'Tab3' }" id="nav-tab3-tab"
                        data-toggle="tab" href="#nav-tab3" role="tab" aria-controls="nav-tab3" aria-selected="true"
                        @click="changeTab('Tab3')"><strong>{{ $t("Pump_&_Tank") }}</strong></a>
                    <a class="nav-item nav-link" :class="{ active: activeTab === 'Tab4' }" id="nav-tab4-tab"
                        data-toggle="tab" href="#nav-tab4" role="tab" aria-controls="nav-tab4" aria-selected="true"
                        @click="changeTab('Tab4')"><strong>{{ $t("Offloading") }}</strong></a>
                    <a class="nav-item nav-link" :class="{ active: activeTab === 'Tab5' }" id="nav-tab5-tab"
                        data-toggle="tab" href="#nav-tab5" role="tab" aria-controls="nav-tab5" aria-selected="true"
                        @click="changeTab('Tab5')"><strong>{{ $t("Tally_Data") }}</strong></a>
                    <a class="nav-item nav-link" :class="{ active: activeTab === 'Tab6' }" id="nav-tab6-tab"
                        data-toggle="tab" href="#nav-tab6" role="tab" aria-controls="nav-tab6" aria-selected="true"
                        @click="changeTab('Tab6')"><strong>{{ $t("Automation") }}</strong></a>

                </div>
                
                <div class="tab-content" id="nav-tabContent">
                    <!-- Tab 1 (Transaction)  -->
                    <div class="tab-pane fade" :class="{ show: activeTab === 'Tab1', active: activeTab === 'Tab1' }"
                        id="nav-tab1" role="tabpanel" aria-labelledby="nav-tab1-tab">

                        <div class="card-body">
                            <div class="form-group row position-relative">
                                <div v-if="formLoading"
                                    class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                                    style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                                    <i class="fa fa-refresh mr-3 mr-3" :class="{ 'fa-spin': formLoading }"></i>
                                    <strong> {{ $t("Please_Wait...") }}</strong>
                                </div>
                                <label class="col-sm-1 col-form-label">{{ $t("Plant_Code") }}</label>
                                <div class="col-md-3">
                                    <v-select name="Site_Id" id="rocodes" label="Site_Name" @input="updateSite"
                                        :value="para.Site_Id"
                                        :reduce="site => ({ Site_Id: site.Site_Id, Sid: site.Sid, isTankchartAvl: site.isTankchartAvl })"
                                        :options="sitelist">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!para.Site_Id" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                                <label class="col-sm-1 col-form-label">{{ $t("Date") }}</label>
                                <div class="col-md-3">
                                    <date-picker id="Start_Date" :value="para.Start_Date" @input="updateSdate"
                                        :config="options" required autocomplete="off"></date-picker>
                                </div>
                                <label class="col-sm-1 col-form-label">{{ $t("Shift") }}</label>
                                <div class="col-md-3">
                                    <v-select name="Shift_Id" label="mod_shift_id" @input="updateShift"
                                        :value="para.Shift_Id" :reduce="(shiftlist) => shiftlist" :options="shiftlist">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!para.Shift_Id" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                            </div>
                            <div class="form-group row d-flex justify-content-end">
                                <div class="col-md-1">
                                    <button class="btn btn-sm bg-primary col" style="color: white;"
                                        @click="FindTrxDataTab1()" :disabled="!para.Shift_Id || tableLoading">{{
                                            $t("Go")
                                        }}
                                    </button>
                                </div>
                                <div class="col-md-1">
                                    <download-excel :data="excel" name="TransactionModification.xls">
                                        <input type="button" class="btn btn-block btn-sm btn-success" value="XLS"
                                            :disabled="excel.length == 0" />
                                    </download-excel>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <!-- Trx table -->
                            <div class="table-responsive">
                                <table id="table1"
                                    class="table table-bordered datatable_fake_class table-striped table-hover table-sm text-center"
                                    style="color: #194894">
                                    <thead>
                                        <tr>
                                            <th class="text-center">{{ $t("Action") }}</th>
                                            <th>{{ $t("Trx_Id") }}</th>
                                            <th>{{ $t("Trx_Date") }}</th>
                                            <th>{{ $t("Product") }}</th>
                                            <th>{{ $t("Price") }}</th>
                                            <th>{{ $t("Volume") }}</th>
                                            <th>{{ $t("Amount") }}</th>
                                            <th>{{ $t("MOP") }}</th>
                                            <th>{{ $t("Order_No") }}</th>
                                            <!-- <th>Order Qty</th> -->
                                            <th>{{ $t("DSM_Name") }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <!-- Loading State -->
                                        <tr v-if="tableLoading">
                                            <td colspan="26"><strong> {{ $t("Loading_data...") }}</strong></td>
                                        </tr>

                                        <!-- No Data State -->
                                        <tr v-else-if="Trxdata.length == 0">
                                            <td colspan="25" style="background-color: #efefef;">({{ $t("No_Data") }})
                                            </td>
                                        </tr>

                                        <!-- Data Rows -->
                                        <tr v-else v-for="(data, index) in Trxdata" :key="index">
                                            <!-- <td class="text-center">
                                                <button class="btn btn-sm btn-success">Edit</button>
                                            </td> -->
                                            <td class="text-center">
                                                <router-link :to="{
                                                    name: 'transaction.modification',
                                                    params: { id: EncodeValue(data.id), data: para }
                                                }" class="btn btn-success btn-sm">
                                                    {{ $t("Edit") }}
                                                </router-link>
                                            </td>
                                            <td>{{ data.Transaction_Id }}</td>
                                            <td>{{ data.Transaction_Date }}</td>
                                            <td>{{ data.Product_Name }}</td>
                                            <td>{{ data.Unit_Price }}</td>
                                            <td>{{ data.Volume }}</td>
                                            <td>{{ Number(data.Amount).toLocaleString() }}</td>
                                            <td>{{ data.MOP }}</td>
                                            <td>{{ data.Depo_No }}</td><!-- OrderNo & Card No -->
                                            <!-- <td>{{ data.Odometer }}</td> Order Qty -->
                                            <td>{{ data.Route_Id2 }}</td><!--DSM Name-->
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <!-- ======================================================================================================================================================== -->
                    <!-- Tab 2 (Shift) -->
                    <div class="tab-pane fade" :class="{ show: activeTab === 'Tab2', active: activeTab === 'Tab2' }"
                        id="nav-tab2" role="tabpanel" aria-labelledby="nav-tab2-tab">
                        <div class="card-body">
                            <div class="form-group row position-relative">
                                <div v-if="formLoading"
                                    class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                                    style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                                    <i class="fa fa-refresh mr-3 mr-3" :class="{ 'fa-spin': formLoading }"></i>
                                    <strong> {{ $t("Please_Wait...") }} </strong>
                                </div>
                                <label class="col-sm-2 col-form-label">{{ $t("Plant_Code") }}</label> <!-- Rocode-->
                                <div class="col-md-4">
                                    <v-select name="Site_Id" label="Site_Name" @input="updateSitetab2"
                                        :value="para1.Site_Id" :reduce="Site_Id => Site_Id.Site_Id" :options="sitelist">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!para1.Site_Id" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="table-responsive ">
                                    <table id="table1"
                                        class="table table-bordered datatable_fake_class table-striped table-hover table-sm text-center"
                                        style="color: #194894">
                                        <thead>
                                            <tr>
                                                <th class="text-center">{{ $t("Action") }}</th>
                                                <th>{{ $t("Plant_Code") }}</th>
                                                <th>{{ $t("Shift_Id") }}</th>
                                                <th>{{ $t("Shift_No") }}</th>
                                                <th>{{ $t("Open_Time") }}</th>
                                                <th>{{ $t("Close_Time") }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- <tr v-if="shiftdata.length == 0">
                                                <td colspan="26" align="center" style="background-color: #efefef;">
                                                    (No Data) </td>
                                            </tr> -->
                                            <!-- Loading State -->
                                            <tr v-if="tableLoading">
                                                <td colspan="26"> <strong>{{ $t("Loading_data...") }}</strong></td>
                                            </tr>

                                            <!-- No Data State -->
                                            <tr v-else-if="shiftdata.length == 0">
                                                <td colspan="25" style="background-color: #efefef;">
                                                    ({{ $t("No_Data") }})
                                                </td>
                                            </tr>
                                            <!-- Data Rows -->
                                            <tr v-else v-for="(data, index) in shiftdata" :key="index">
                                                <!-- <tr v-for="(data, index) in shiftdata" :key="data.id"> -->
                                                <td class="text-center">
                                                    <router-link :to="{
                                                        name: 'shift.modification',
                                                        params: { id: EncodeValue(data.id) }
                                                    }" class="btn btn-success btn-sm">
                                                        {{ $t("Edit") }}
                                                    </router-link>
                                                </td>
                                                <td>{{ data.Site_Id }}</td>
                                                <td>{{ data.Shift_Id }}</td>
                                                <td>{{ data.Shift_No_Letter }}</td>
                                                <td>{{ data.Open_Time }}</td>
                                                <td>{{ data.Close_Time }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- ======================================================================================================================================================== -->
                    <!-- Tab 3 (Pump & Tank Readings) -->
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
                                <label class="col-sm-1 col-form-label">{{ $t("Plant_Code") }}</label>
                                <div class="col-md-3">
                                    <!-- <v-select name="Site_Id" id="rocodes" label="Site_Name" @input="updateSite"
                                        :value="para.Site_Id" :reduce="Site_Id => Site_Id.Site_Id" :options="sitelist">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!para.Site_Id" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select> -->
                                    <v-select name="Site_Id" id="rocodes" label="Site_Name" @input="updateSite"
                                        :value="para.Site_Id"
                                        :reduce="site => ({ Site_Id: site.Site_Id, Sid: site.Sid, isTankchartAvl: site.isTankchartAvl })"
                                        :options="sitelist">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!para.Site_Id" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                                <label class="col-sm-1 col-form-label">{{ $t("Date") }}</label>
                                <div class="col-md-3">
                                    <date-picker id="Start_Date" :value="para.Start_Date" @input="updateSdate"
                                        :config="options" required autocomplete="off"></date-picker>
                                </div>
                                <label class="col-sm-1 col-form-label">{{ $t("Shift") }}</label>
                                <div class="col-md-3">
                                    <v-select name="Shift_Id" label="mod_shift_id" @input="updateShift"
                                        :value="para.Shift_Id" :reduce="(shiftlist) => shiftlist" :options="shiftlist">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!para.Shift_Id" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                            </div>

                            <div class="form-group row d-flex justify-content-end">
                                <div class="col-md-1">
                                    <button class="btn btn-sm bg-primary col" style="color: white;"
                                        @click="FindPumpDataTab3()" :disabled="!para.Shift_Id || tableLoading">
                                        {{ $t("Go") }}
                                    </button>
                                </div>
                                <!-- <div class="col-md-1">
                                    <download-excel :data="excel" name="PumpModification.xls">
                                        <input type="button" class="btn btn-block btn-sm btn-success" value="XLS"
                                            :disabled="excel.length == 0" />
                                    </download-excel>
                                </div> -->
                            </div>
                            <div class="form-group row">
                                <!-- Pump Reading -->
                                <h5 style="color: #0000FF;">{{ $t("Pump_Reading") }}</h5>
                                <div class="table-responsive ">
                                    <table id="table1"
                                        class="table table-bordered datatable_fake_class table-striped table-hover table-sm text-center"
                                        style="color: #194894">
                                        <thead>
                                            <tr>
                                                <th class="text-center">{{ $t("Action") }}</th>
                                                <th>{{ $t("Mode") }}</th>
                                                <th>{{ $t("Status") }}</th>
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
                                            <!-- <tr v-if="pumpdetails.length == 0">
                                                <td colspan="15" align="center" style="background-color: #efefef;">(No
                                                    Data)
                                                </td>
                                            </tr> -->
                                            <!-- Loading State -->
                                            <tr v-if="tableLoading">
                                                <td colspan="26"><strong>{{ $t("Loading_data...") }}</strong></td>
                                            </tr>

                                            <!-- No Data State -->
                                            <tr v-else-if="pumpdetails.length == 0">
                                                <td colspan="25" style="background-color: #efefef;">
                                                    ({{ $t("No_Data") }})
                                                </td>
                                            </tr>
                                            <!-- Data Rows -->
                                            <tr v-else v-for="(data, index) in pumpdetails" :key="index"
                                                :style="{ fontWeight: index === pumpdetails.length - 1 ? 'bold' : 'normal' }">
                                                <!-- <tr v-for="(data, index) in pumpdetails" :key="data.id"  :style="{ fontWeight: index === pumpdetails.length - 1 ? 'bold' : 'normal' }">  -->
                                                <td class="text-center">
                                                    <router-link v-if="index !== pumpdetails.length - 1" :to="{
                                                        name: 'pump.modification',
                                                        params: {
                                                            id: EncodeValue(data.id), Pump_No: data.Pump_No, Nozzle_No: data.Nozzle_No, DU_No: data.DU_No,
                                                            Product_Name: data.Product_Name, Open_Time: data.Open_Time,
                                                            Attendant_Name: data.Attendant_Name, Start_Totalizer: data.Start_Totalizer,
                                                            End_Totalizer: data.End_Totalizer, Rocode: para.Site_Id, Shift_Id: para.Shift_Id.Shift_Id,
                                                            DSM_No: data.Attendant_No, Tot_Sale: data.Difference, Mode: data.Mode, Status: data.Status, isELCSelected: data.isELCSelected,
                                                            pushdata: para
                                                        }
                                                    }" class="btn btn-success btn-sm">
                                                        {{ $t("Edit") }}
                                                    </router-link>
                                                </td>
                                                <td><strong>{{ data.Mode }}</strong></td>
                                                <td :class="(data.Status == 'Active') ? 'text-success' : 'text-danger'">
                                                    <strong> {{ data.Status }}</strong>
                                                </td>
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

                                <!-- Tank Reading -->
                                <h5 style="color: #0000FF;">{{ $t("Tank_Reading") }}</h5>

                                <div class="table-responsive ">
                                    <table id="table1"
                                        class="table table-bordered datatable_fake_class table-striped table-hover table-sm text-center"
                                        style="color: #194894">
                                        <thead>
                                            <tr>
                                                <th class="text-center">{{ $t("Action") }}</th>
                                                <th>{{ $t("Tank_No") }}</th>
                                                <th>{{ $t("Product") }}</th>
                                                <th>{{ $t("Start_Volume") }}</th>
                                                <th>{{ $t("End_Volume") }}</th>
                                                <!-- <th>Tank Sale</th> -->
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- <tr v-if="tankdetails.length == 0">
                                                <td colspan="15" align="center" style="background-color: #efefef;">
                                                    (No Data)</td>
                                            </tr> -->

                                            <!-- Loading State -->
                                            <tr v-if="tableLoading">
                                                <td colspan="26"><strong>{{ $t("Loading_data...") }}</strong></td>
                                            </tr>

                                            <!-- No Data State -->
                                            <tr v-else-if="tankdetails.length == 0">
                                                <td colspan="25" style="background-color: #efefef;">
                                                    ({{ $t("No_Data") }})
                                                </td>
                                            </tr>
                                            <!-- Data Rows -->
                                            <tr v-else v-for="(data, index) in tankdetails" :key="index">
                                                <!-- <tr v-for="(data, index) in tankdetails" :key="data.id"> -->
                                                <td class="text-center">
                                                    <router-link v-if="index !== pumpdetails.length - 1" :to="{
                                                        name: 'tank.modification',
                                                        params: {
                                                            Tank_No: data.Tank_No, Product_Name: data.Product_Name, Start_Vol: data.Ini_Volume,
                                                            End_Vol: data.Final_Volume, Rocode: para.Site_Id, Shift_Id: para.Shift_Id.Shift_Id, Sid: para.Sid,
                                                            isTankchartAvl: para.isTankchartAvl,
                                                            pushdata: para
                                                        }
                                                    }" class="btn btn-success btn-sm">
                                                        {{ $t("Edit") }}
                                                    </router-link>
                                                </td>
                                                <td>{{ data.Tank_No }}</td>
                                                <td>{{ data.Product_Name }}</td>
                                                <td>{{ data.Ini_Volume }}</td>
                                                <td>{{ data.Final_Volume }}</td>
                                                <!-- <td>{{ data.Tank_Sale }}</td> -->
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>


                            </div>
                        </div>
                    </div>

                    <!-- ======================================================================================================================================================== -->
                    <!-- Tab 4 (Offloading) -->
                    <div class="tab-pane fade" :class="{ show: activeTab === 'Tab4', active: activeTab === 'Tab4' }"
                        id="nav-tab4" role="tabpanel" aria-labelledby="nav-tab4-tab">
                        <div class="card-body">
                            <div class="form-group row position-relative">
                                <div v-if="formLoading"
                                    class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                                    style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                                    <i class="fa fa-refresh mr-3" :class="{ 'fa-spin': formLoading }"></i>
                                    <strong>{{ $t("Please_Wait...") }}</strong>
                                </div>
                                <label class="col-sm-1 col-form-label">{{ $t("Plant_Code") }}</label>
                                <div class="col-md-3">
                                    <v-select name="Site_Id" id="rocodes" label="Site_Name" @input="updateSite"
                                        :value="para.Site_Id"
                                        :reduce="site => ({ Site_Id: site.Site_Id, Sid: site.Sid, isTankchartAvl: site.isTankchartAvl })"
                                        :options="sitelist">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!para.Site_Id" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>

                                <label class="col-sm-1 col-form-label">{{ $t("Start_Date") }}</label>
                                <div class="col-md-3">
                                    <date-picker :value="para.Start_Date_offloading" @input="updateSdateOffloading"
                                        :config="options" required autocomplete="off"></date-picker>
                                </div>
                                <label class="col-sm-1 col-form-label">{{ $t("End_Date") }}</label>
                                <div class="col-md-3">
                                    <date-picker id="End_Date" :value="para.End_Date" @input="updateEdate"
                                        :config="options" required autocomplete="off"></date-picker>
                                </div>
                            </div>

                            <div class="form-group row d-flex justify-content-end">
                                <div class="col-md-1">
                                    <button class="btn btn-sm bg-primary col" style="color: white;"
                                        @click="FindOffloadingDataTab4()" :disabled="!para.Site_Id || tableLoading">
                                        {{ $t("Go") }}
                                    </button>
                                </div>
                            </div>

                            <div class="table-responsive ">
                                <table id="table1"
                                    class="table table-bordered datatable_fake_class table-striped table-hover table-sm text-center"
                                    style="color: #194894">
                                    <thead>
                                        <tr>
                                            <th class="text-center">{{ $t("Action") }}</th>
                                            <th>{{ $t("Product") }}</th>
                                            <th>{{ $t("D.note_No") }}</th>
                                            <th>{{ $t("D.note_Qty") }}</th>
                                            <th>{{ $t("Received_Qty") }}</th>
                                            <th>{{ $t("Offloading_Qty") }}</th>
                                            <th>{{ $t("Generate_Date") }}</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- <tr v-if="offloadinglist.length == 0">
                                            <td colspan="15" align="center" style="background-color: #efefef;">
                                                ({{ $t("No_Data") }})</td>
                                        </tr> -->

                                        <!-- Loading State -->
                                        <tr v-if="tableLoading">
                                            <td colspan="26"><strong>{{ $t("Loading_data...") }}</strong></td>
                                        </tr>

                                        <!-- No Data State -->
                                        <tr v-else-if="offloadinglist.length == 0">
                                            <td colspan="25" style="background-color: #efefef;">({{ $t("No_Data") }})
                                            </td>
                                        </tr>
                                        <!-- Data Rows -->
                                        <tr v-else v-for="(data, index) in offloadinglist" :key="index">
                                            <!-- <tr v-for="(data, index) in offloadinglist" :key="data.id"> -->
                                            <td class="text-center">
                                                <router-link :to="{
                                                    name: 'offloading.modification',
                                                    params: {
                                                        id: data.id, invoice_id: data.invoice_id, Product_Name: data.Product_Name, Product_No: data.Product_No, Site_Id: data.Site_Id,
                                                        Sid: para.Sid, Dnote_No: data.Dnote_No, Dnote_Qty: data.Dnote_Qty, Received_Qty: data.Received_Qty, Offloading_Qty: data.Offloading_Qty,
                                                        Generate_Date: data.Sys_Gen_Time, data: para
                                                    }
                                                }" class="btn btn-success btn-sm">
                                                    {{ $t("Edit") }}
                                                </router-link>
                                            </td>
                                            <td>{{ data.Product_Name }}</td>
                                            <td>{{ data.Dnote_No }}</td>
                                            <td>{{ data.Dnote_Qty }}</td>
                                            <td>{{ data.Received_Qty }}</td>
                                            <td>{{ data.Offloading_Qty }}</td>
                                            <td>{{ data.Sys_Gen_Time }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>


                    <!-- ======================================================================================================================================================== -->
                    <!-- Tab 5 (Tally Data) -->
                    <div class="tab-pane fade" :class="{ show: activeTab === 'Tab5', active: activeTab === 'Tab5' }"
                        id="nav-tab5" role="tabpanel" aria-labelledby="nav-tab5-tab">
                        <div class="card-body">
                            <div class="form-group row position-relative">
                                <div v-if="formLoading"
                                    class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                                    style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                                    <i class="fa fa-refresh mr-3" :class="{ 'fa-spin': formLoading }"></i>
                                    <strong>{{ $t("Please_Wait...") }}</strong>
                                </div>
                                <label class="col-sm-1 col-form-label">{{ $t("Plant_Code") }}</label>
                                <div class="col-md-3">
                                    <v-select name="Site_Id" label="Site_Name" @input="updateSiteTab5"
                                        :value="para.Site_Idtab5"
                                        :reduce="site => ({ Site_Id: site.Site_Id, Sid: site.Sid })"
                                        :options="sitelisttab5">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!para.Site_Idtab5" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                                <label class="col-sm-1 col-form-label">{{ $t("Start_Date") }}</label>
                                <div class="col-md-3">
                                    <date-picker :value="para.StartDateTab5" @input="updateSdateTab5" :config="options"
                                        required autocomplete="off"></date-picker>
                                </div>
                                <label class="col-sm-1 col-form-label">{{ $t("End_Date") }}</label>
                                <div class="col-md-3">
                                    <date-picker id="End_Date" :value="para.EndDateTab5" @input="updateEdateTab5"
                                        :config="options" required autocomplete="off"></date-picker>
                                </div>
                            </div>

                            <div class="form-group row d-flex justify-content-end">
                                <div class="col-md-1">
                                    <button class="btn btn-sm bg-primary col" style="color: white;"
                                        @click="FindTallyDataTab5()" :disabled="!para.Site_Idtab5 || tableLoading">
                                        {{ $t("Go") }}
                                    </button>
                                </div>
                            </div>

                            <div class="table-responsive ">
                                <table id="table1"
                                    class="table table-bordered datatable_fake_class table-striped table-hover table-sm text-center"
                                    style="color: #194894">
                                    <thead>
                                        <tr>
                                            <th class="text-center">{{ $t("Site_Id") }}</th>
                                            <th>{{ $t("Date") }}</th>
                                            <th>{{ $t("Shift") }}</th>
                                            <th>{{ $t("Old_Cash") }}</th>
                                            <th>{{ $t("Old_Credit") }}</th>
                                            <th>{{ $t("Old_Card") }}</th>
                                            <th>{{ $t("New_Cash") }}</th>
                                            <th>{{ $t("New_Credit") }}</th>
                                            <th>{{ $t("New_Card") }}</th>
                                            <th>{{ $t("Action") }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- <tr v-if="tallydatalist.length == 0">
                                            <td colspan="15" align="center" style="background-color: #efefef;">
                                                (No Data)</td>
                                        </tr>
                                        <tr v-for="(data, index) in tallydatalist" :key="data.id"> -->
                                        <!-- Loading State -->
                                        <tr v-if="tableLoading">
                                            <td colspan="26"><strong>{{ $t("Loading_data...") }}</strong></td>
                                        </tr>

                                        <!-- No Data State -->
                                        <tr v-else-if="tallydatalist.length == 0">
                                            <td colspan="25" style="background-color: #efefef;">({{ $t("No_Data") }})
                                            </td>
                                        </tr>
                                        <!-- Data Rows -->
                                        <tr v-else v-for="(data, index) in tallydatalist" :key="index">
                                            <td>{{ data.Site_Id }}</td>
                                            <td>{{ data.Date }}</td>
                                            <td>{{ data.Shift }}</td>
                                            <td>{{ data.tally_cash }}</td>
                                            <td>{{ data.tally_credit }}</td>
                                            <td>{{ data.tally_card }}</td>
                                            <td>{{ data.trx_cash }}</td>
                                            <td>{{ data.trx_credit }}</td>
                                            <td>{{ data.trx_card }}</td>
                                            <td><button class="btn btn-sm bg-success col" style="color: white;"
                                                    @click="SettleTallyTab5(data)"> {{ $t("Set_Tally") }}
                                                </button> </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- ======================================================================================================================================================== -->
                    <!-- Tab 6 (Auto Site Modification) -->

                    <div class="tab-pane fade" :class="{ show: activeTab === 'Tab6', active: activeTab === 'Tab6' }"
                        id="nav-tab6" role="tabpanel" aria-labelledby="nav-tab6-tab">
                        <div class="card-body">
                            <!-- Atteched New Component -->
                            <automation-component />
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</template>
<script>
import { mapGetters, mapActions } from "vuex";

import AutomationComponent from "./ModifyAutoSites.vue";

export default {
    components: {
        AutomationComponent
    },
    data() {
        return {
            User: User,
            rocode: null,
            activeTab: 'Tab1',
            options: {
                format: "YYYY-MM-DD", // 24hours
                useCurrent: true
                // format: "YYYY-MM-DD hh:mm", // 12hours
            },
            page_head: {
                name: this.$t("Modification")
            },
            headerprops: {
                headername: this.$t("Modification"),
                issummary: false
            },

            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: "Set"
            },
        };
    },
    // created() {
    //     // this.fetchdevisiondata()
    //     //this is commmon in both transaction and shift
    //     this.fetchsitedata()
    //         .then(() => { })
    //         .catch(error => {
    //             this.$awn.warning(error);
    //             this.$router.push({ name: "unauthorize" });
    //         });

    // },
    async created() {
        try {
            await this.fetchsitedata();

            if (this.$route.query.tab) {
                this.activeTab = this.$route.query.tab;

                // Tab2 - Transaction
                if (this.activeTab === 'Tab1' && this.$route.query.returndata) {
                    try {
                        const returndata = this.$route.query.returndata;
                        console.log(returndata);
                        if (returndata.Sid) {
                            await this.updateSite({
                                Site_Id: returndata.Site_Id,
                                Sid: returndata.Sid || null,
                            });

                            await this.updateSdate(returndata.Start_Date);
                            await this.updateShift(returndata.Shift_Id);

                            this.$nextTick(() => {
                                this.FindTrxDataTab1();
                            });
                        }
                    } catch (e) {
                        console.error("Error parsing returndata or during async operations:", e);
                        this.$awn.warning("Invalid transaction data or failed to process shift.");
                        this.$router.push({ name: "unauthorize" });
                    }
                }

                // Tab2 - Shift
                else if (this.activeTab === 'Tab2' && this.$route.query.siteId) {
                    this.updateSitetab2(this.$route.query.siteId);
                }

                // Tab3 - Pump/Tank
                else if (this.activeTab === 'Tab3' && this.$route.query.pumptankreturndata) {
                    try {
                        const pumptankreturndata = this.$route.query.pumptankreturndata;
                        console.log(pumptankreturndata);
                        if (pumptankreturndata.Sid) {
                            await this.updateSite({
                                Site_Id: pumptankreturndata.Site_Id,
                                Sid: pumptankreturndata.Sid || null,
                            });

                            await this.updateSdate(pumptankreturndata.Start_Date);
                            await this.updateShift(pumptankreturndata.Shift_Id);

                            this.$nextTick(() => {
                                this.FindPumpDataTab3();
                            });
                        }
                    } catch (e) {
                        console.error("Error parsing returndata or during async operations:", e);
                        this.$awn.warning("Invalid transaction data or failed to process shift.");
                        this.$router.push({ name: "unauthorize" });
                    }
                }

                // Tab4 - Offloading
                else if (this.activeTab === 'Tab4' && this.$route.query.Offloadingreturndata) {
                    try {
                        const Offloadingreturndata = this.$route.query.Offloadingreturndata;
                        console.log(Offloadingreturndata);
                        if (Offloadingreturndata.Sid) {
                            await this.updateSite({
                                Site_Id: Offloadingreturndata.Site_Id,
                                Sid: Offloadingreturndata.Sid || null,
                            });

                            await this.updateSdateOffloading(Offloadingreturndata.Start_Date_offloading);
                            await this.updateEdate(Offloadingreturndata.End_Date);

                            this.$nextTick(() => {
                                this.FindOffloadingDataTab4();
                            });
                        }

                    } catch (e) {
                        console.error("Error parsing returndata or during async operations:", e);
                        this.$awn.warning("Invalid transaction data or failed to process shift.");
                        this.$router.push({ name: "unauthorize" });
                    }
                }
                // Tab6 - Offloading
                else if (this.activeTab === 'Tab6' && this.$route.query.returndata) {
                }

                // Optional 
                else {
                    //default logic
                }
            }

        } catch (error) {
            this.$awn.warning(error);
            this.$router.push({ name: "unauthorize" });
        }
    },
    destroyed() {
        this.resetstate();
    },
    watch: {
        '$route.query.tab'(newTab) {
            if (newTab) {
                this.activeTab = newTab;
            }
        },
        'para1.Start_Datetab2'(newDate) {
            this.updateShiftOptions();
        }
    },
    computed: {
        ...mapGetters("ModificationPageIndex", [
            // "loading",
            "formLoading",
            "tableLoading",
            "para",
            "sitelist",
            "shiftlist",
            "Trxdata",
            "excel",
            //tab 2
            "para1",
            "shiftdata",
            //tab 3
            "pumpdetails",
            "tankdetails",
            "offloadinglist",
            //tab 5
            "sitelisttab5",
            "tallydatalist"
        ])
    },
    methods: {
        ...mapActions("ModificationPageIndex", [
            "resetstate",
            "fetchsitedata",
            "setSiteId",
            "setSdate",
            "setEdate",
            "setShiftId",
            "FetchTrxDataForupdate",
            //tab2
            "setSiteIdtab2",
            "FetchSiteShiftData",
            "FethcPumpData",
            //Tab 4 
            "FetchOffloadingData",
            "setSdateOffloading",
            //Tab 5
            "setSiteIdtab5",
            "FetchTallyData",
            "SetSdateTab5",
            "SetEdateTab5",
            "fetchsitedatatab5",
            "settallydata"
        ]),
        //Encode the value
        EncodeValue(val) {
            return btoa(val);
        },
        changeTab(tab) {
            this.activeTab = tab;
        },
        updateSite(value) {
            this.setSiteId(value);
        },
        updateSdate(value) {
            this.setSdate(value);
        },
        updateSdateOffloading(value) {
            this.setSdateOffloading(value);
        },
        updateEdate(value) {
            this.setEdate(value);
        },
        updateShift(value) {
            this.setShiftId(value);
        },
        FindTrxDataTab1() {
            this.FetchTrxDataForupdate();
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
        //tab 2 functions
        updateSitetab2(value) {
            this.setSiteIdtab2(value);
            if (value != null) {
                this.FetchSiteShiftData().then(response => {
                    if (response != '')
                        this.$awn.warning(response.message);
                })
                    .catch(error => {
                        this.$awn.warning(error);
                    });
            }
        },
        //Tab 3 Functions
        FindPumpDataTab3() {
            this.FethcPumpData();
        },

        //Tab 4 functions
        FindOffloadingDataTab4() {
            this.FetchOffloadingData();
        },

        //tab 5 functions
        updateSiteTab5(value) {
            this.setSiteIdtab5(value);
        },
        updateSdateTab5(value) {
            this.SetSdateTab5(value);
        },
        updateEdateTab5(value) {
            this.SetEdateTab5(value);
        },
        FindTallyDataTab5() {
            this.FetchTallyData();
        },
        SettleTallyTab5(rowdata) {
            this.settallydata(rowdata).then(response => {
                if (response.status == 200) {
                    this.$awn.success(response.message);
                    this.FetchTallyData();
                }
            }).catch(error => {
                this.$awn.warning(error);
            });;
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