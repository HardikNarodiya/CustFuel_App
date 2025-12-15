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
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("Plant_Code") }}</label>
                            <div class="col-sm-10">
                                <input name="Site_Id" type="text" class="form-control" :value="para.Site_Id"
                                    @input="updatesiteid" required="required" disabled />
                            </div>
                        </div>
                        <!-- <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Tank No</label>
                        <div class="col-sm-10">
                            <input
                                name="Tank_No"
                                type="text"
                                class="form-control"
                                :value="para.Tank_No"
                                @input="updatetankno"
                                required="required"
                                disabled
                            />
                        </div>
                    </div> -->
                        <inputtext-component :inputprops="inputTankNo" :value="para.Tank_No"
                            :action="updatetankno"></inputtext-component>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("Product") }}</label>
                            <div class="col-md-10">
                                <v-select name="Product" label="Product_Name" @input="updateproductno"
                                    :value="para.Product_No" :reduce="Product => Product.Product_No"
                                    :options="productlist">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!para.Product_No" v-bind="attributes"
                                            v-on="events" />
                                    </template>
                                </v-select>
                            </div>
                        </div>
                        <inputtext-component :inputprops="inputTankDia" :value="para.Tank_Dia"
                            :action="updatetankdia"></inputtext-component>
                        <inputtext-component :inputprops="inputCapacity" :value="para.Capacity"
                            :action="updatecapacity"></inputtext-component>
                        <inputtext-component :inputprops="inputDeliveryDelay" :value="para.Delivery_Delay"
                            :action="updatedeliverydelay"></inputtext-component>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("Probe_Type") }}</label>
                            <div class="col-md-10">
                                <v-select name="Probe_Type" label="Probe_Name" @input="updateprobetype"
                                    :value="para.Probe_Type" :reduce="Probe_Type => Probe_Type.Probe_Type"
                                    :options="probelist">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!para.Probe_Type" v-bind="attributes"
                                            v-on="events" />
                                    </template>
                                </v-select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("Probe_Address") }}</label>
                            <div class="col-sm-10">
                                <input name="Probe_Address" type="text" class="form-control" :value="para.Probe_Address"
                                    @input="updateprobeaddress" required="required" />
                            </div>
                        </div>
                        <inputtext-component :inputprops="inputProbeoffset" :value="para.Probe_Offset"
                            :action="updateprobeoffset"></inputtext-component>
                        <inputtext-component :inputprops="inputWateroffset" :value="para.Water_Offset"
                            :action="updatewateroffset"></inputtext-component>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">{{ $t("Water_Float_Available") }}</label>
                            <div class="col-md-10">
                                <input name="IsWater_Float" type="checkbox" :value="para.IsWater_Float"
                                    @input="updateiswaterfloat" checked="checked" />
                            </div>
                        </div>
                        <inputtext-component :inputprops="inputOverflowcapacity" :value="para.Overflow_Capacity"
                            :action="updateoverflowcapacity"></inputtext-component>
                        <inputtext-component :inputprops="inputLowproduct" :value="para.Low_Product"
                            :action="updatelowproduct"></inputtext-component>
                        <inputtext-component :inputprops="inputHighvolume" :value="para.High_Volume"
                            :action="updatehighvolume"></inputtext-component>
                        <inputtext-component :inputprops="inputHighwater" :value="para.High_Water"
                            :action="updatehighwater"></inputtext-component>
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
            page_head: {
                name: this.$t("Create_Tank")
            },
            headerprops: {
                headername: this.$t("Tank_-_Create"),
                issummary: false
            },
            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: this.$t("Save"),
                disabled: false
            },
            inputSiteId: {
                label: this.$t("Plant_Code"),
                propertyname: "Site_Id",
                placeholder: "enter Plant code..",
                required: "required"
            },
            inputTankNo: {
                label: this.$t("Tank_No"),
                propertyname: "Tank_No",
                placeholder: "enter tank no..",
                required: "required"
            },
            inputTankDia: {
                label: this.$t("Tank_Diameter"),
                propertyname: "Tank_Dia",
                placeholder: "enter tank diameter(mm)..",
                required: "required"
            },
            inputCapacity: {
                label: this.$t("Capacity"),
                propertyname: "Capacity",
                placeholder: "enter capacity..",
                required: "required"
            },
            inputDeliveryDelay: {
                label: this.$t("Delivery_Delay"),
                propertyname: "Delivery_Delay",
                placeholder: "enter delivery delay..",
                required: "required"
            },
            inputProbeoffset: {
                label: this.$t("Probe_Offset"),
                propertyname: "Probe_Offset",
                placeholder: "enter probe offset..",
                required: "required"
            },
            inputWateroffset: {
                label: this.$t("Water_Offset"),
                propertyname: "Water_Offset",
                placeholder: "enter water offset..",
                required: "required"
            },
            inputOverflowcapacity: {
                label: this.$t("Overflow_Capacity"),
                propertyname: "Overflow_Capacity",
                placeholder: "enter overflow capacity..",
                required: "required"
            },
            inputLowproduct: {
                label: this.$t("Low_Product"),
                propertyname: "Low_Product",
                placeholder: "enter low product.."
            },
            inputHighvolume: {
                label: this.$t("High_Volume"),
                propertyname: "High_Volume",
                placeholder: "enter high volume.."
            },
            inputHighwater: {
                label: this.$t("High_Water"),
                propertyname: "High_Water",
                placeholder: "enter high water..",
                required: "required"
            }
        };
    },
    watch: {
        formLoading(newVal) {
            this.footerprops.disabled = newVal;
        }
    },
    created() {
        // this.fetchproduct();
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("TankIndex", [
            "loading",
            "formLoading",
            "para",
            "probelist",
            "productlist"
        ])
    },
    methods: {
        ...mapActions("TankIndex", [
            "resetstate",
            "setsiteid",
            "settankno",
            "setproduct",
            "settankdia",
            "setcapacity",
            "setdeliverydelay",
            "setprobetype",
            "setprobeaddress",
            "setprobeoffset",
            "setwateroffset",
            "setiswaterfloat",
            "setoverflowcapacity",
            "setlowproduct",
            "sethighvolume",
            "sethighwater",
            "createdata"
        ]),
        updatesiteid(e) {
            this.setsiteid(e.target.value);
        },
        updatetankno(e) {
            this.settankno(e.target.value);
        },
        updateproductno(value) {
            this.setproduct(value);
        },
        updatetankdia(e) {
            this.settankdia(e.target.value);
        },
        updatecapacity(e) {
            this.setcapacity(e.target.value);
        },
        updatedeliverydelay(e) {
            this.setdeliverydelay(e.target.value);
        },
        updateprobetype(value) {
            this.setprobetype(value);
        },
        updateprobeaddress(e) {
            this.setprobeaddress(e.target.value);
        },
        updateprobeoffset(e) {
            this.setprobeoffset(e.target.value);
        },
        updatewateroffset(e) {
            this.setwateroffset(e.target.value);
        },
        updateiswaterfloat(e) {
            let value = 1;
            if (!e.target.checked) value = 0;
            this.setiswaterfloat(value);
        },
        updateoverflowcapacity(e) {
            this.setoverflowcapacity(e.target.value);
        },
        updatelowproduct(e) {
            this.setlowproduct(e.target.value);
        },
        updatehighvolume(e) {
            this.sethighvolume(e.target.value);
        },
        updatehighwater(e) {
            this.sethighwater(e.target.value);
        },
        submitform() {
            this.createdata()
                .then(response => {
                    this.$awn.success(response);
                    // this.$router.push({ name: "config.summary" });
                    this.$router.go(-1);
                })
                .catch(error => {
                    this.$awn.warning(error);
                });
        }
    }
};
</script>

<style></style>
