<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <div class="card-body">
                <!-- Full screen loader -->
                <loadingoverlay-component v-if="loading"></loadingoverlay-component>
                <!-- Simple loader -->
                <!-- <loadingtable-component v-if="loading"></loadingtable-component> -->
                <form @submit.prevent="submitForm" class="form-horizontal">
                    <div class="card-body">
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">{{ $t("Plant_Code") }}</label> <!-- As Ro Code-->
                            <div class="col-md-3">
                                <v-select name="Site_Id" label="Site_Name" @input="updateSite" :value="para.Site_Id"
                                    :reduce="Site_Id => Site_Id.Site_Id" :options="site">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!para.Site_Id" v-bind="attributes"
                                            v-on="events" />
                                    </template>
                                </v-select>
                            </div>
                            <label class="col-sm-1 col-form-label">{{ $t("Date") }}</label>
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
                            </div>
                        </div>
                    </div>

                </form>
                <!-- ------------------------------------------------------------------------------------------------------------------------------------------ -->
                <!-- Form Of Discount Data add  -->

                <label for="shift_status" :class="para.Shift_Id.Status == 1 ? 'text-danger' : 'text-success'"
                    v-if="para.Shift_Id != null">{{ $t("Selected_Shift_is") }}
                    {{ para.Shift_Id.Status == 1 ? 'Closed' : 'Open Now' }} </label>
                <fieldset class="box border p-4" style="border: 2px solid #0000FF; padding: 5px; position: relative;">
                    <legend style="color: #0000FF; font-weight: bold; padding: 10px 10px;">{{ $t("Discount_Sale") }}
                    </legend>

                    <!-- Start Form -->
                    <form @submit.prevent="SavebtnTrx">
                        <!-- Discount Sale AS MOP(DISCOUNT) -->
                        <!-- DISCOUNT -->
                        <!-- First row -->
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("Customer") }}</label>
                            <div class="col-sm-4">
                                <!-- customer must be disable until site has not select -->
                                <v-select name="Customer" label="Customer_Name" :value="TrxData.Customer"
                                    :reduce="Customers => Customers.id" :options="customerlist" @input="updatecustomer"
                                    :disabled="TrxData.Site_Id == null">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!TrxData.Customer" v-bind="attributes"
                                            v-on="events" />
                                    </template>
                                </v-select>
                            </div>
                            <label class="col-sm-2 col-form-label">
                                <span class="text-danger">*</span>{{ $t("Volume") }}</label>
                            <div class="col-sm-4">
                                <input name="Volume" type="text" class="form-control" maxlength="10"
                                    @keypress="isNumber($event)" :value="TrxData.Volume" @input="updatevolume"
                                    placeholder="Enter Volume" required />
                            </div>

                        </div>
                        <!-- second row -->
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("Vehicle") }}</label>
                            <div class="col-sm-4">
                                <v-select name="Vehicle" label="Vehicle_No" :value="TrxData.Vehicle"
                                    :reduce="vehicles => vehicles.id" :options="vehiclelist" @input="updatevehicle">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!TrxData.Vehicle" v-bind="attributes"
                                            v-on="events" />
                                    </template>
                                </v-select>
                            </div>

                            <!-- Price Should Be Always Disabled -->
                            <label class="col-sm-2 col-form-label">{{ $t("Price") }}</label>
                            <div class="col-sm-4">
                                <input name="Price" type="text" class="form-control" @keypress="isNumber($event)"
                                    :value="TrxData.Price" @input="updateprice" disabled />
                            </div>
                        </div>
                        <!-- Third row -->
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("Product") }}</label>
                            <div class="col-sm-4">
                                <v-select name="Product" label="product" :value="TrxData.Product"
                                    :reduce="Product => Product" :options="productdata" @input="updateproduct">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!TrxData.Product" v-bind="attributes"
                                            v-on="events" />
                                    </template>
                                </v-select>
                            </div>

                            <label class="col-sm-2 col-form-label">{{ $t("Amount") }}</label>
                            <div class="col-sm-4">
                                <input name="Amount" type="text" class="form-control" maxlength="7"
                                    @keypress="isNumber($event)" :value="TrxData.Amount" @input="updateamount"
                                    disabled />
                            </div>
                        </div>
                        <!-- Forth row -->
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("Attendant") }}</label>
                            <div class="col-sm-4">
                                <v-select name="Attendant" label="First_Name" :value="TrxData.Attendant_Name"
                                    :reduce="attendant => attendant" :options="attendantlist" @input="updateattendant">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!TrxData.Attendant_Name"
                                            v-bind="attributes" v-on="events" />
                                    </template>
                                </v-select>
                            </div>
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("Discount_Slip_No") }}</label>
                            <div class="col-sm-4">
                                <input name="DiscountSlipNo" type="text" class="form-control" maxlength="7"
                                    @keypress="isNumber($event)" placeholder="Enter Discount Slip No"
                                    :value="TrxData.DiscountSlipNo" @input="updatediscountslipno" required />
                            </div>
                        </div>
                        <!-- Fifth row -->
                        <div class=" form-group row">
                            <div class=" col-sm-4 ml-auto text-right">
                                <input name="Save_trx" type="submit" class="btn btn-primary" value="Save"
                                    :disabled="para.Shift_Id == null" />
                            </div>
                        </div>

                    </form>
                    <!-- End Form -->
                </fieldset>

            </div>
        </div>
    </div>
</template>
<script>
// import { options } from "laravel-mix";
import { mapGetters, mapActions } from "vuex";
export default {
    data() {
        return {
            options: {
                format: "YYYY-MM-DD", // 24hours
                useCurrent: true
                // format: "YYYY-MM-DD hh:mm", // 12hours
            },

            page_head: {
                name: this.$t("Discount_Sale_Data")
            },
            headerprops: {
                headername: this.$t("Discount_Sale_Data"),
                issummary: false
            },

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
        this.fetchsitedata()
            .then(() => { })
            .catch(error => {
                this.$awn.warning(error);
                this.$router.push({ name: "unauthorize" });
            });
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("RoDiscountSaleIndex", [
            "loading",
            "para",
            "site",
            "shiftlist",
            "productdata",
            "attendantlist",
            "TrxData",
            "customerlist",
            "vehiclelist"
        ])
    },
    methods: {
        ...mapActions("RoDiscountSaleIndex", [
            "resetstate",
            "resetTrxData",
            "fetchsitedata",
            "FetchManualShiftData",
            "updateShiftOptions",
            "setSiteId",
            "setSdate",
            "setShiftId",
            "setproduct",
            "setvolume",
            "setprice",
            "setamount",
            "setattendant",
            "setcustomer",
            "setvehicle",
            "setdiscountslipno",
            "SaveDiscountTrxRecord",
        ]),
        updateSite(value) {
            this.setSiteId(value);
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
            this.setvolume(e.target.value);
        },
        updateprice(e) {
            this.setprice(e.target.value);
        },
        updateamount(e) {
            this.setamount(e.target.value);
        },
        updateattendant(value) {
            this.setattendant(value);
        },
        updatecustomer(value) {

            this.setcustomer(value)
                .then(() => { })
                .catch(error => {
                    this.$awn.warning(error);
                });
        },
        updatevehicle(value) {
            this.setvehicle(value);
        },
        updatediscountslipno(e) {
            this.setdiscountslipno(e.target.value);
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
        //save transaction+
        SavebtnTrx() {
            this.SaveDiscountTrxRecord().then(response => {
                //set reset trx data after save
                this.$awn.success(response.data.message);
                this.resetTrxData();
            })
                .catch(error => {
                    this.$awn.warning(error.data.message);
                });
        },
    }
};
</script>
<style scoped></style>