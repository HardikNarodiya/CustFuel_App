<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <form @submit.prevent="submitform" class="form-horizontal">
                <div class="card-body">
                    <div class="position-relative">
                        <div v-if="formLoading"
                            class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                            style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                            <i class="fa fa-refresh mr-3" :class="{ 'fa-spin': formLoading }"></i>
                            <strong> {{ $t("Please_Wait...") }}</strong>
                        </div>
                        <div class="form-group row">
                            <!-- Disabled Field Order No -->
                            <label class="col-sm-2 col-form-label">Order No</label>
                            <div class="col-md-10">
                                <input name="orderno" type="text" class="form-control" :value="para.orderno"
                                    placeholder="OrderNo" disabled />
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("Plant_Code") }}</label>
                            <!-- RO Code-->
                            <div class="col-md-10">
                                <v-select name="Site_Id" label="Site_Name" @input="updatesite" :value="para.Site_Id"
                                    :reduce="(Site_Id) => Site_Id.Site_Id" :options="sitelist">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!para.Site_Id" v-bind="attributes"
                                            v-on="events" />
                                    </template>
                                </v-select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <!-- PRODUCT-->
                            <!-- <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>Product</label>
                        <div class="col-md-10">
                            <v-select name="Product" label="Product" @input="updateproduct" :value="para.Product"
                                :reduce="(Product) => Product" :options="productlist">
                                <template #search="{ attributes, events }">
                                    <input class="vs__search" :required="!para.Product" v-bind="attributes"
                                        v-on="events" />
                                </template>
                            </v-select>
                        </div> -->
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("Product") }}</label>

                            <div class="col-md-5">
                                <div class="form-check form-check-inline">
                                    <span v-for="product in productlist" :key="product.Product_No"
                                        style="margin-right: 20px;">
                                        <input type="radio" :value="product.Product_No" v-model="selectedProductNo"
                                            @change="updateproduct(product)" />
                                        <strong> {{ product.Product }}</strong>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <!-- Quantity -->
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("Quantity") }}</label>
                            <div class="col-md-10">
                                <input name="Qty" type="text" class="form-control" :value="para.Qty" @input="updateqty"
                                    placeholder="Enter Quantity" maxlength="10" @keypress="isNumber($event)" required />
                            </div>
                        </div>

                        <div class="form-group row">
                            <!-- Disabled Field Customer Price -->
                            <label class="col-sm-2 col-form-label">{{ $t("Customer_Price") }}</label>
                            <div class="col-md-10">
                                <input name="custprice" type="text" class="form-control" :value="para.custprice"
                                    placeholder="Customer Price" disabled />
                            </div>
                        </div>

                        <div class="form-group row">
                            <!-- Disabled Field Customer Amt -->
                            <label class="col-sm-2 col-form-label">{{ $t("Customer_Amount") }}</label>
                            <div class="col-md-10">
                                <input name="custamt" type="text" class="form-control" :value="para.custamt"
                                    placeholder="Customer Amount" disabled />
                            </div>
                        </div>
                        <div class="form-group row">
                            <!-- Reference No -->
                            <label class="col-sm-2 col-form-label">{{ $t("Reference_No") }}</label>
                            <div class="col-md-10">
                                <input name="Reference_No" type="text" class="form-control"
                                    placeholder="Enter Reference No" @input="updaterefno" maxlength="50"
                                    :value="para.Reference_No" />
                            </div>
                        </div>

                        <div class="form-group row">
                            <!-- VEHICLE-->
                            <label class="col-sm-2 col-form-label">
                                <span class="text-danger">*</span>{{ $t("Vehicle") }}</label>
                            <div class="col-md-10">
                                <v-select id="Vehicle_No" name="Vehicle_No" label="Vehicle_No" @input="updatevehicle"
                                    :value="para.Vehicle_No" :reduce="(Vehicle_No) => Vehicle_No" :options="vehicle">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" v-bind="attributes" v-on="events" />
                                    </template>
                                </v-select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">{{ $t("Driver_Name") }}</label>
                            <div class="col-md-10">
                                <!-- <input id="Driver_Name" name="Driver_Name" type="text" class="form-control"
                                placeholder="Driver Name" :value="para.Driver_Name" maxlength="250" disabled /> -->
                                <v-select id="Driver_Name" name="Driver_Name" label="Driver_Name" @input="updatedriver"
                                    :value="para.Driver_Name" :reduce="(driver) => driver" :options="driver">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" v-bind="attributes" v-on="events" />
                                    </template>
                                </v-select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">{{ $t("Driver_No") }}</label>
                            <div class="col-md-10">
                                <input id="Driver_No" name="Driver_No" type="text" class="form-control"
                                    placeholder="Driver No" :value="para.Driver_No" maxlength="250" disabled />
                            </div>
                        </div>
                    </div>
                </div>
                <cardfooter-component :footerprops="footerprops"></cardfooter-component>
            </form>
        </div>
    </div>
</template>
<script>
import { mapGetters, mapActions } from "vuex";
export default {
    data() {
        return {
            selectedProductNo: null,
            page_head: {
                name: this.$t("Update_-_Order")
            },
            headerprops: {
                headername: this.$t("Update_-_Order"),
                issummary: false
            },
            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: this.$t("Update"),
                disabled: false
            },

        };
    },
    watch: {
        formLoading(newVal) {
            this.footerprops.disabled = newVal;
        }
    },
    created() {
        this.resetstate();
        if (this.$route.params.id)
            this.fetcheditdata(this.DecodeValue(this.$route.params.id)).then(() => {
                this.selectedProductNo = this.para.Product_No;
            });
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("ProcessingOrderIndex", [
            "loading",
            "formLoading",
            "para",
            "sitelist",
            "productlist",
            "vehicle",
            "driver"
        ])
    },
    methods: {
        ...mapActions("ProcessingOrderIndex", [
            "resetstate",
            "fetcheditdata",
            "setSiteId",
            "setproduct",
            "setproqty",
            "setrefno",
            "setvehicle",
            "updatedata",
            "setdriver"
            // "fetchcustprice"
        ]),
        updatesite(value) {
            this.setSiteId(value);
            this.selectedProductNo = null;
        },
        updateproduct(value) {
            this.setproduct(value);
        },
        updateqty(e) {
            this.setproqty(e.target.value);
            // if (this.para.Site_Id != null && this.para.custid != null && this.para.Product != null && this.para.Qty != null) {
            //     var data = {
            //         Site_Id: this.para.Site_Id,
            //         Cust_Id: this.para.custid,
            //         Product: this.para.Product,
            //         Qty: this.para.Qty,
            //         Noofvehicles: this.para.noofvehicles
            //     }
            //     this.fetchcustprice(data).then((response) => {
            //         if (response != "") {
            //             this.$awn.warning(response);
            //         }
            //     });
            // }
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
        submitform() {

            if (this.para.Product_No == null) {
                return this.$awn.warning('Please Choose Product First');
            }
            this.updatedata(this.DecodeValue(this.$route.params.id))
                .then(response => {
                    this.$awn.success(response.message);
                    this.$router.push({ name: "order.processing" });
                })
                .catch(error => {
                    this.$awn.warning(error);
                });
        },
        //Decode value
        DecodeValue(val) {
            //Decode the value
            return atob(val);
        },
    }
};
</script>

<style></style>
