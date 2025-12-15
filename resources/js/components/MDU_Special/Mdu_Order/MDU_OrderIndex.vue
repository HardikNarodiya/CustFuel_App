<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <!-- <cardheader-component :headerprops="headerprops"></cardheader-component> -->
            <div class="card-header">
                <h5 class="card-title">
                    {{ headnm }}
                    <button type="button" class="btn btn-info btn-sm" @click="ResetState"
                        style="width: 5%; float: right" v-show="isUpdatemode" :disabled="formLoading">
                        {{ $t("New_Order") }}
                        <!-- <img src="/images/refresh-icon.jpg" class="pointer" alt="Relcon"  /> -->
                    </button>
                </h5>
            </div>
            <form @submit.prevent="submitform" class="form-horizontal">
                <div class="card-body">
                    <div class="position-relative">
                        <div v-if="formLoading"
                            class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                            style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                            <i class="fa fa-refresh mr-3" :class="{ 'fa-spin': formLoading }"></i>
                            <strong> {{ $t("Please_Wait...") }}</strong>
                        </div>
                        <div class="form-group row" v-show="isUpdatemode">
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("Order_No") }}</label>
                            <!-- MDU OrderNo-->
                            <div class="col-md-5">
                                <input name="Order_No" type="text" class="form-control" :value="para.Order_No"
                                    disabled />
                            </div>
                        </div>
                        <div class="form-group row" v-show="isUpdatemode">
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("OTP") }}</label>
                            <!-- MDU OTP-->
                            <div class="col-md-5">
                                <input name="OTP" type="text" class="form-control" :value="para.OTP" disabled />
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("Customer") }}</label>
                            <!-- MDU CUSTOMER-->
                            <div class="col-md-5">
                                <v-select name="Cust_Id" label="Customer_Name" :value="para.Custid"
                                    :reduce="cus => cus.id" @input="updatecustomer" :options="mducustomerlist"
                                    :disabled="isUpdatemode">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!para.Custid" v-bind="attributes"
                                            v-on="events" />
                                    </template>
                                </v-select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <!-- PRODUCT-->
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("Product") }}</label>
                            <div class="col-md-5">
                                <div class="form-check form-check-inline">
                                    <span v-for="(product, index) in productlist" :key="product.Product_No"
                                        style="margin-right: 20px;">
                                        <input type="radio" :value="product.Product_No" @change="updateproduct(product)"
                                            v-model="selectedProductNo" />
                                        <strong>{{ product.Product_Name }}</strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <!-- Quantity -->
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("Quantity") }}</label>
                            <div class="col-md-5">
                                <input name="Volume" type="text" class="form-control" :value="para.Volume"
                                    @input="updateqty" placeholder="Enter Quantity" maxlength="10"
                                    @keypress="isNumber($event)" required />
                            </div>
                        </div>

                        <div class="form-group row">
                            <!-- Disabled Field Customer Price -->
                            <label class="col-sm-2 col-form-label">{{ $t("Customer_Price") }}</label>
                            <div class="col-md-5">
                                <input name="Cust_Price" type="text" class="form-control" :value="para.Cust_Price"
                                    placeholder="Customer Price" disabled />
                            </div>
                        </div>

                        <div class="form-group row">
                            <!-- Disabled Field Customer Amt -->
                            <label class="col-sm-2 col-form-label">{{ $t("Customer_Amount") }}</label>
                            <div class="col-md-5">
                                <!-- <input name="custamt" type="text" class="form-control" :value="para.custamt"
                                placeholder="Customer Amount" disabled /> -->
                                <input name="Amount" type="text" class="form-control"
                                    :value="Number(para.Amount).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })"
                                    placeholder="Customer Amount" disabled />
                            </div>
                        </div>
                        <div class="form-group row">
                            <!-- Order Date -->
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("Order_Date") }}</label>
                            <div class="col-md-5">
                                <date-picker id="Order_Date" :value="para.OrderDate" @input="updateOrderdate"
                                    :config="options" required autocomplete="off"></date-picker>
                            </div>
                        </div>
                        <div class="form-group row">
                            <!-- Reference No -->
                            <label class="col-sm-2 col-form-label">{{ $t("Reference_No") }}</label>
                            <div class="col-md-5">
                                <input name="Reference_No" type="text" class="form-control"
                                    placeholder="Enter Reference No" maxlength="50" :value="para.Reference_No"
                                    @input="updaterefno" />
                            </div>
                        </div>

                        <div class="box border p-4">
                            <div class="form-group row">
                                <!-- VEHICLE-->
                                <label class="col-form-label"><span class="text-danger">*</span>
                                    {{ $t("Vehicle") }}</label>
                                <div class="col-sm-3">
                                    <!-- <input name="Vehicle_No" type="text" class="form-control" placeholder="Enter Vehicle No"
                                :value="para.Vehicle_No" /> -->
                                    <v-select id="Vehicle_No" name="Vehicle_No" label="Vehicle_No"
                                        :value="para.Vehicle_No" @input="updatevehicle"
                                        :reduce="(Vehicle_No) => Vehicle_No.Vehicle_No" :options="vehiclelist" required>
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" v-bind="attributes" v-on="events"
                                                :required="!para.Vehicle_No" />
                                        </template>
                                    </v-select>
                                </div>
                                <!-- <div class="col-sm-1"></div> -->
                                <!-- Driver Details -->
                                <label class="col-form-label">{{ $t("Driver_Name") }}</label>
                                <div class="col-sm-2">
                                    <!-- <input id="Driver_Name" name="Driver_Name" type="text" class="form-control"
                                    placeholder="Driver Name" :value="para.Driver_Name" maxlength="250" disabled /> -->
                                    <v-select id="Driver_Name" name="Driver_Name" label="Driver_Name"
                                        @input="updatedriver" :value="para.Driver_Name" :reduce="(driver) => driver"
                                        :options="driverlist">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" v-bind="attributes" v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                                <!-- <div class="col-sm-1"></div> -->
                                <!-- Driver Details -->
                                <label class="col-form-label">{{ $t("Driver_No") }}</label>
                                <div class="col-sm-2">
                                    <input id="Driver_No" name="Driver_No" type="text" class="form-control"
                                        placeholder="Driver No" @keypress="isNumber($event)" :value="para.Driver_No"
                                        maxlength="15" disabled />
                                </div>
                            </div>
                        </div>
                        <!-- <cardfooter-component :footerprops="footerprops"></cardfooter-component> -->
                        <div>&nbsp;</div>
                        <div class="col">
                            <button type="submit" class="btn btn-success btn-block float-right col-md-2"
                                :disabled="formLoading">
                                {{ savebtnName }}
                            </button>
                        </div>
                    </div>
                    <div class="form-group row">&nbsp;</div>
                </div>
            </form>
        </div>
        <div class="form-group row">&nbsp;</div>
        <!-- Latest Order Detials -->
        <div class="form-group row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-gradient-navy border-0">
                        <h4 class="card-title">
                            <i class="fas fa-gas-pump"></i> &nbsp; {{ $t("Bowser_Orders") }}
                            <img src="/images/refresh-icon.jpg" class="pointer" alt="Relcon"
                                style="width: 2%; float: right" @click="RefreshOrder" />
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive"
                            :style="(mduorderlist.length > 0) ? { maxHeight: '650px', overflowY: 'auto' } : {}">
                            <table id="table"
                                class="table table-striped table-hover text-center table-bordered table-sm"
                                style="color: #194894">
                                <thead>
                                    <tr>
                                        <th>Map Bowser</th>
                                        <th>{{ $t("Edit") }}</th>
                                        <th>{{ $t("Action") }}</th>
                                        <th>{{ $t("Index") }}</th>
                                        <th>{{ $t("Bowser") }}</th>
                                        <th>{{ $t("Customer_No") }}</th>
                                        <th>{{ $t("Product") }}</th>
                                        <th>{{ $t("Order_No") }}</th>
                                        <th>{{ $t("OTP") }}</th>
                                        <th>{{ $t("Volume") }}</th>
                                        <th>{{ $t("Unitprice") }}</th>
                                        <th>{{ $t("Amount") }}</th>
                                        <th>{{ $t("Createdate") }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Loading State -->
                                    <tr v-if="tableLoading">
                                        <td colspan="26" align="center"><strong>
                                                {{ $t("Loading_data...") }}</strong>
                                        </td>
                                    </tr>
                                    <!-- No Data State -->
                                    <tr v-else-if="mduorderlist.length == 0">
                                        <td colspan="25" align="center" style="background-color: #efefef;">
                                            ({{ $t("No_Data") }})
                                        </td>
                                    </tr>
                                    <!-- Data Rows -->
                                    <tr v-else v-for="(data, index) in mduorderlist" :key="data.id">
                                        <td>
                                            <button class="btn btn-warning btn-sm" title="MapBowser"
                                                @click="setMapBowser(data)">
                                                <i class="fas fa-link"></i>
                                            </button>
                                        </td>
                                        <td>
                                            <button class="btn btn-success btn-sm" title="Edit"
                                                @click="editOrder(data)">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        </td>
                                        <td>
                                            <Deletebutton :row="data, xprops" />
                                        </td>
                                        <td>{{ index + 1 }}</td>
                                        <td>{{ data.Mdu_No }}</td>
                                        <td>{{ data.Customer_No }}</td>
                                        <td>{{ data.Product_Name }}</td>
                                        <td>{{ data.Order_No }}</td>
                                        <td>{{ data.OTP }}</td>
                                        <td>{{ data.Volume }}</td>
                                        <td>{{ data.Cust_Price }}</td>
                                        <td>{{ data.Amount }}</td>
                                        <td>{{ data.OrderDate }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal For MAP(connect) MDU(Bowser) -->
        <div class="modal fade" data-backdrop="static" data-keyboard="false" id="viewmdulistmodel" tabindex="-1"
            role="dialog" aria-labelledby="viewmdulistLabel" aria-hidden="true">
            <!-- <loadingoverlay-component v-if="loading"></loadingoverlay-component> -->
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title text-uppercase" id="exampleModalLabel">
                            <i class="fas fa-cash"></i> &nbsp;<strong><span class="text-danger">
                                    {{ $t("MAP Bowser") }}</span></strong>
                            &nbsp;
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                            @click="CloseEvent()">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("Bowser") }}</label>
                            <!-- MDU (BOWSER)-->
                            <div class="col-md-5">
                                <v-select name="Mdu_Id" label="Mdu_No" :value="tempData.Mdu_id" :reduce="mdu => mdu.id"
                                    :options="mdulist" @input="updatemdu">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!tempData.Mduid" v-bind="attributes"
                                            v-on="events" />
                                    </template>
                                </v-select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label"> {{ $t("Product") }}</label>
                            <div class="col-md-5">
                                <input id="Product" name="Product" type="text" class="form-control"
                                    :value="tempData.Product_Name" disabled />
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label"> {{ $t("Capacity") }}</label>
                            <div class="col-md-5">
                                <input id="Capacity" name="Capacity" type="text" class="form-control"
                                    :value="tempData.Capacity" disabled />
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label"> {{ $t("Net_Volume") }}</label>
                            <div class="col-md-5">
                                <input id="Net_Volume" name="Net_Volume" type="text" class="form-control"
                                    :value="tempData.Netvolume" disabled />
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
                    <div class="modal-footer">
                        <button type="button" class="btn btn-success" @click="updateMdutoOrder()"
                            :disabled="tableLoading">
                            {{ $t('Update') }}
                        </button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal" @click="CloseEvent()"
                            :disabled="tableLoading">
                            {{ $t("Close") }}</button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</template>
<script>
import { mapGetters, mapActions } from "vuex";
// import * as XLSX from 'xlsx';
import Deletebutton from "../../Extra/Table/DeletebuttonComponent.vue";

export default {
    components: {
        Deletebutton
    },
    data() {
        return {
            headnm: this.$t("Create_Bowser_Order"),
            savebtnName: this.$t("Save_Order"),
            selectedProductNo: null,
            tempData: {
                id: '',
                Mdu_id: '',
                Mdu_No: '',
                Product_Name: '',
                Capacity: '',
                Netvolume: ''
            }, // object to hold temporary data            
            errors: "Please Pay First.",
            amount: "Your Final Amount is:",
            options: {
                format: "YYYY-MM-DD HH:mm", // 24hours
                useCurrent: true,
                minDate: this.getMinDate(),
                // format: "YYYY-MM-DD hh:mm", // 12hours
            },
            // page_head: {
            //     name: this.headnm,
            // },
            tblClass: "table-bordered",
            tblStyle: "color:#194894",
            columns: [
            ],
            total: 0,
            query: {},
            Pagination: false,
            HeaderSettings: false,
            // headerprops: {
            //     headername: this.headnm,
            //     issummary: false
            // },
            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: this.$t("Save_Order"),
            },
            orderFile: null,
            orderfiledata: [],
            xprops: {
                module: "MduOrderDataIndex",
                title: this.$t("Are_you_sure_?"),
                button: "Delete",
                btnvalue: "Delete",
                btnclass: "btn-danger",
                btnaction: "deletemduorder",
                btnbackaction: "fetchdata",
                btncolor: '#0080FF',
                cancel: true,
            },
        };
    },
    created() {
        this.resetstate();
        this.fetchdata();
        this.fetchmdulist();
        this.fetchorders();
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("MduOrderDataIndex", [
            "loading",
            "tableLoading",
            "formLoading",
            "isUpdatemode",
            "para",
            "mdulist",
            "mduorderlist",
            "mducustomerlist",
            "vehiclelist",
            "driverlist",
            "productlist"
        ]),

        page_head() {
            return {
                name: this.headnm,
            };
        },
    },
    methods: {
        ...mapActions("MduOrderDataIndex", [
            "resetstate",
            "fetchdata",
            "fetchmdulist",
            "fetchorders",
            "createmduorder",
            "setupdatedata",
            "updatemduorder",
            "mapmdutoorder",
            "deletemduorder",
            "setcustomer",
            "setproduct",
            "setvolume",
            "setrefno",
            "setvehicle",
            "setdriver",
            "setisUpdatemode",
            "setOrderdate"
        ]),
        //Encode the value
        EncodeValue(val) {
            return btoa(val);
        },
        getMinDate() {
            // Disable the date 0 days ago
            const currentDate = new Date().toLocaleString("en-US", {
                timeZone: "Africa/Lusaka",
            });
            const today = new Date(currentDate);
            today.setDate(today.getDate()); // Subtract 0 days
            return today;
        },
        updatecustomer(value) {
            this.setcustomer(value);
            this.selectedProductNo = null;
        },
        updateproduct(value) {
            this.setproduct(value);
        },
        updateqty(e) {
            this.setvolume(e.target.value);
        },
        updaterefno(e) {
            this.setrefno(e.target.value);
        },
        updatevehicle(value) {
            this.setvehicle(value);
        },
        updatedriver(value) {
            this.setdriver(value);
        },
        updateOrderdate(value) {
            this.setOrderdate(value);
        },
        submitform() {
            //Order qty must be above zero(0);
            if (this.para.Volume <= 0) {
                this.$awn.warning("Order Quantity Must Be Greater Than Zero");
                return;
            } if (!this.selectedProductNo) {
                this.$awn.warning("Please Select Product");
                return;
            } else {
                if (this.isUpdatemode) {
                    this.updatemduorder()
                        .then((response) => {
                            this.resetstate();
                            this.fetchdata();
                            this.fetchorders();
                            this.savebtnName = this.$t("Save_Order");
                            this.headnm = this.$t("Create_MDU_Order");
                            this.setisUpdatemode(false);
                            this.$awn.success(response.message);
                            this.selectedProductNo = null;
                        })
                        .catch((error) => {
                            this.$awn.warning(error);
                        });
                } else {
                    this.createmduorder()
                        .then((response) => {
                            this.resetstate();
                            this.fetchdata();
                            this.fetchorders();
                            this.$awn.success(response.message);
                            this.selectedProductNo = null;
                        })
                        .catch((error) => {
                            this.$awn.warning(error);
                        });
                }
            }
        },
        editOrder(data) {
            this.savebtnName = this.$t("Update_Order");
            this.headnm = this.$t("Update_Bowser_Order");
            this.selectedProductNo = data?.Product_No;
            this.setupdatedata(data);
        },
        ResetState() {
            this.resetstate();
            this.fetchorders();
            this.selectedProductNo = null;
            this.fetchdata()
                .then(() => {
                    this.savebtnName = this.$t("Save_Order");
                    this.headnm = this.$t("Create_Bowser_Order");
                    this.setisUpdatemode(false);
                })
                .catch(error => {
                    this.$awn.warning(error);
                    this.$router.push({ name: "unauthorize" });
                });
        },
        RefreshOrder() {
            this.fetchorders();
        },
        setMapBowser(OrdData) {
            // Show the modal
            this.tempData.RowId = OrdData.id;
            if (OrdData.Mduid == null) {
                this.tempData.Mdu_id = '';
                this.tempData.Mdu_No = '';
                this.tempData.Product_Name = '';
                this.tempData.Capacity = '';
                this.tempData.Netvolume = '';
            } else {
                this.updatemdu(OrdData.Mduid);
            }
            $('#viewmdulistmodel').modal('show');
        },
        CloseEvent() {
            $('#viewmdulistmodel').modal('hide');
        },
        updatemdu(value) {
            if (value != null) {
                const selectedMdu = this.mdulist.find(item => item.id === value);
                if (selectedMdu) {
                    this.tempData.Mdu_id = selectedMdu.id;
                    this.tempData.Mdu_No = selectedMdu.Mdu_No;
                    this.tempData.Product_Name = selectedMdu.Product_Name;
                    this.tempData.Capacity = selectedMdu.Capacity;
                    this.tempData.Netvolume = selectedMdu.Netvolume;
                } else {
                    console.warn("MDU with given ID not found.");
                }
            } else {
                this.tempData.RowId = '';
                this.tempData.Mdu_id = '';
                this.tempData.Mdu_No = '';
                this.tempData.Product_Name = '';
                this.tempData.Capacity = '';
                this.tempData.Netvolume = '';

            }
        },
        updateMdutoOrder() {
            if (this.tempData.Mdu_No == null) {
                return this.$awn.warning('Please Select Bowser First');
            } else {
                this.mapmdutoorder(this.tempData)
                    .then(() => {
                        this.fetchorders();
                        $('#viewmdulistmodel').modal('hide');
                    })
                    .catch(error => {
                        this.$awn.warning(error);
                        this.$router.push({ name: "unauthorize" });
                    });

            }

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

    },
};
</script>
