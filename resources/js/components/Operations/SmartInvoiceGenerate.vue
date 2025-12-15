<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <div class="card-body">
                <!-- Plant Details -->
                <form @submit.prevent="submitForm" class="form-horizontal">
                    <div class="card-body">
                        <div class="form-group row position-relative">
                            <div v-if="formLoading"
                                class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                                style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                                <i class="fa fa-refresh mr-3" :class="{ 'fa-spin': formLoading }"></i>
                                <strong>{{ $t("Please_Wait...") }}</strong>
                            </div>
                            <label class="col-sm-2 col-form-label">{{ $t("Plant_Code") }}</label>
                            <div class="col-md-3">
                                <v-select name="Site_Id" label="Site_Name" @input="updateSite" :value="para.Site_Id"
                                    :reduce="Site_Id => Site_Id" :options="site">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!para.Site_Id" v-bind="attributes"
                                            v-on="events" />
                                    </template>
                                </v-select>
                            </div>
                            <label class="col-sm-2 col-form-label">
                                <span class="text-danger">*</span>CustomerTpin</label>
                            <div class="col-sm-4">
                                <input name="Cusmtpin" type="text" class="form-control" maxlength="10"
                                    placeholder="Enter Cusmtpin" @keypress="isNumber($event)" :value="TrxData.Cusmtpin"
                                    @input="updateCusmtpin" required />
                            </div>

                            <!-- <label class="col-sm-1 col-form-label">{{ $t("Date") }}</label>
                            <div class="col-md-2">
                                <date-picker id="Start_Date" :value="para.Start_Date" @input="updateSdate"
                                    :config="options" required autocomplete="off"></date-picker>
                            </div>
                            <label class="col-sm-1 col-form-label">{{ $t("Shift") }}</label>
                            <div class="col-md-3">
                                <v-select name="Shift_Id" label="mod_shift_id" :value="para.Shift_Id"
                                    @input="updateshift" :reduce="Shift_Id => Shift_Id" :options="shiftlist">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!para.Shift_Id" v-bind="attributes"
                                            v-on="events" />
                                    </template>
                                </v-select>
                            </div> -->
                        </div>
                    </div>
                </form>

                <!-- Transactions Details -->


                <fieldset class="box border p-4" style="border: 2px solid #0000FF; padding: 10px; position: relative;">
                    <legend style="color: #0000FF; font-weight: bold; padding: 10px 10px;">
                        Transaction For Smart Invoice
                    </legend>
                    <!-- <br> -->

                    <!-- Start Form -->
                    <form @submit.prevent="SaveGenInvoice">

                        <!-- Second MOP -->
                        <div v-if="TrxData.MOP == 'CARD'">
                            <!-- CARD -->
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
                                <!-- enable and show only when MOP is CARD -->
                                <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                    {{ $t("Amount") }}</label>
                                <div class="col-sm-4">
                                    <input name="Amount" type="text" class="form-control" maxlength="12"
                                        @keypress="isNumber($event)" placeholder="Enter Amount" :value="TrxData.Amount"
                                        @input="updateamount" required />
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
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                    {{ $t("Attendant") }}
                                </label>
                                <div class="col-sm-4">
                                    <v-select name="Attendant" label="First_Name" :value="TrxData.Attendant_Name"
                                        :reduce="attendant => attendant" placeholder="Select Attendant"
                                        :options="attendantlist" @input="updateattendant">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!TrxData.Attendant" v-bind="attributes"
                                                v-on="events" />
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

                        <!-- CASH Part -->
                        <!-- Forth MOP -->
                        <div v-else-if="TrxData.MOP == 'CASH'">
                            <!-- CASH FORM -->
                            <div class="card shadow-sm border-0 mb-1">
                                <div class="card-body">
                                    <div class="row mb-3">
                                        <!-- MOP -->
                                        <div class="col-md-4">
                                            <label class="form-label">
                                                <span class="text-danger">*</span> Mode of Payment
                                            </label>
                                            <v-select name="MOP" label="Mop_Type" :value="TrxData.MOP"
                                                :reduce="MOP => MOP.Mop_Type" placeholder="Select MOP"
                                                :options="MOPlist" @input="updatemop">
                                                <template #search="{ attributes, events }">
                                                    <input class="vs__search" :required="!TrxData.MOP"
                                                        v-bind="attributes" v-on="events" />
                                                </template>
                                            </v-select>
                                        </div>

                                        <!-- Product -->
                                        <div class="col-md-4">
                                            <label class="form-label">
                                                <span class="text-danger">*</span> Product
                                            </label>
                                            <v-select name="Product" label="Product_Name" :value="TrxData.Product"
                                                :reduce="Product => Product" placeholder="Select Product"
                                                :options="productlist" @input="updateproduct">
                                                <template #search="{ attributes, events }">
                                                    <input class="vs__search" :required="!TrxData.Product"
                                                        v-bind="attributes" v-on="events" />
                                                </template>
                                            </v-select>
                                        </div>

                                        <!-- Volume -->
                                        <div class="col-md-4">
                                            <label class="form-label">
                                                <span class="text-danger">*</span> Volume
                                            </label>
                                            <input name="Volume" type="text" class="form-control" maxlength="10"
                                                placeholder="Enter Volume" @keypress="isNumber($event)"
                                                :value="TrxData.Volume" @input="updatevolume" required />
                                        </div>
                                    </div>

                                    <!-- Second Row -->
                                    <div class="row mb-3">
                                        <!-- Price -->
                                        <div class="col-md-4">
                                            <label class="form-label">
                                                <span class="text-danger">*</span> {{ $t("Price") }}
                                            </label>
                                            <input name="Price" type="text" class="form-control" :value="TrxData.Price"
                                                @input="updateprice" disabled />
                                        </div>

                                        <!-- Amount -->
                                        <div class="col-md-4">
                                            <label class="form-label">
                                                <span class="text-danger">*</span> {{ $t("Amount") }}
                                            </label>
                                            <input name="Amount" type="text" class="form-control" maxlength="12"
                                                :value="TrxData.Amount" @input="updateamount" disabled />
                                        </div>

                                        <!-- Action Button -->
                                        <div class="ml-auto col-md-4 d-flex align-items-end">
                                            <button v-if="para.Site_Id != null" type="submit" class="btn btn-primary"
                                                style="width: auto;" :disabled="tableLoading">
                                                <i class="fa fa-check"></i> Generate Invoice
                                            </button>
                                        </div>

                                    </div>

                                    <!-- Loading -->
                                    <div v-if="tableLoading" class="text-center py-2">
                                        <strong>{{ $t("Loading_data...") }}</strong>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- <br> -->
                        <!-- ================================================================================================================================= -->
                        <!-- Save Button Card And Cash -->
                        <!-- <div v-if="TrxData.MOP == 'CARD' || TrxData.MOP == 'CASH'">
                            <div class=" form-group row" v-if="para.Site_Id != null">
                                <div class=" col-sm-4 ml-auto text-right">
                                    <input name="Save_trx" type="submit" class="btn btn-primary"
                                        value="Generate Invoice" :disabled="tableLoading" />
                                </div>
                            </div>
                        </div> -->
                    </form>
                    <!-- End Form -->
                </fieldset>

            </div>
        </div>
        <!-- Modal -->
        <!-- <div v-if="showInvoiceModal" class="modal fade show" style="display:block;">
            <div class="modal-dialog modal-md">
                <div class="modal-content p-3">
                    <div class="modal-header">
                        <h5 class="modal-title">Invoice Generated</h5>
                        <button type="button" class="close" @click="showInvoiceModal = false">&times;</button>
                    </div>
                    <div class="modal-body text-center">

                        <img :src="`https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=${encodeURIComponent(InvoiceQr.qrCodeUrl)}`"
                            alt="QR Code" />
                            <br>

                        <button class="btn btn-success" @click="downloadInvoice">Download Invoice</button>
                    </div>
                </div>
            </div>
        </div> -->
        <div v-if="showInvoiceModal" class="modal fade show" style="display:block;">
            <div class="modal-dialog modal-md">
                <div class="modal-content p-3">
                    <div class="modal-header">
                        <h5 class="modal-title">Invoice Generated</h5>
                        <button type="button" class="close" @click="showInvoiceModal = false">&times;</button>
                    </div>

                    <div class="modal-body text-center">
                        <!-- QR CODE -->
                        <img :src="`https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=${encodeURIComponent(InvoiceQr.qrCodeUrl)}`"
                            alt="QR Code" @load="qrLoaded = true" @error="qrLoaded = false" />
                        <br>

                        <!-- SHOW BUTTON ONLY AFTER QR IS LOADED -->
                        <button v-if="qrLoaded" class="btn btn-success mt-2" @click="downloadInvoice">
                            Download Invoice
                        </button>

                        <!-- OPTIONAL LOADER -->
                        <div v-else class="spinner-border text-primary mt-2" role="status">
                            <span class="sr-only">Loading QR...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- <h5>{{ InvoiceQr }}</h5> -->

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
                name: this.$t("Smart_Invoice")
            },
            headerprops: {
                headername: this.$t("Smart_Invoice"),
                issummary: false
            },

            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: "Set"
            },
            showInvoiceModal: false,
            qrLoaded: false,
        };
    },
    watch: {
        'para.Start_Date'(newDate) {
            this.updateShiftOptions();
        },
    },
    created() {
        this.fetchsite();
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("SmartInvoiceGenerateIndex", [
            "para",
            "formLoading",
            "tableLoading",
            "TrxData",
            "site",
            "shiftlist",
            "productlist",
            "shiftdatelist",
            "attendantlist",
            "MOPlist",
            "Machinelist",
            "MobilepayMachinelist",
            "InvoiceQr"
        ])
    },
    methods: {
        ...mapActions("SmartInvoiceGenerateIndex", [
            "resetstate",
            "fetchsitedata",
            "setSiteId",
            "updateShiftOptions",
            "setSdate",
            "setShiftId",
            "setprice",
            "setamount",
            "setmop",
            "setproduct",
            "setvolume",
            "setmachinetype",
            "setattendant",
            "SaveSmartInvoice",
            "setCusmtpin"
        ]),
        //On page load fetch sites
        async fetchsite() {
            const getsitedata = await this.fetchsitedata();
            //this is only for SiteUser
            if (this.User.Role_Id === 4) {
                await this.FindShiftDates(getsitedata[0].Site_Id).then(response => {
                }).catch(error => {
                    this.$awn.warning(error);
                });
            }
        },
        updateSite(value) {
            this.setSiteId(value);
        },
        updateSdate(value) {
            this.setSdate(value);
        },
        updateshift(value) {
            this.setShiftId(value);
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
        updateproduct(value) {
            this.setproduct(value);
        },
        updatevolume(e) {
            this.setvolume(e.target.value);
        },
        updatemachinetype(value) {
            this.setmachinetype(value);
        },
        updateattendant(value) {
            this.setattendant(value);
        },
        updateCusmtpin(e) {
            this.setCusmtpin(e.target.value);
        },
        //save Smart Invoice
        SaveGenInvoice() {
            if (!this.TrxData.Cusmtpin) {
                this.$awn.warning("Please Enter Customer Tpin..");
                return;
            }
            this.SaveSmartInvoice().then(response => {
                if (response.resultCd == '000') {
                    this.invoiceQr = response?.saveinvoice?.Data1 || null;
                    this.invoiceData = response?.saveinvoice || null;
                    //set reset trx data after save
                    this.$awn.success(response.resultMsg);
                    this.showInvoiceModal = !!this.InvoiceQr.qrCodeUrl;
                    this.fetchsite();
                    this.setproduct(null);
                    this.setvolume(null);
                    this.setamount(null);
                    // this.resetTrxData();
                } else {
                    this.$awn.warning(response.resultMsg);
                }
            }).catch(error => {
                this.$awn.warning(error);
            });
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
        generateInvoice() {
            this.$store.dispatch("SaveSmartInvoice")
                .then((res) => {
                    this.invoiceQr = res.saveinvoice?.Data1;
                    this.invoiceData = res.saveinvoice;
                    this.showInvoiceModal = true;
                })
                .catch(err => {
                    alert(err);
                });
        },
        downloadInvoice() {
            window.open(this.InvoiceQr.qrCodeUrl, "_blank");
        }
    }
};
</script>
<style scoped></style>