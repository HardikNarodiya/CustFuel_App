<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <div class="card-body">
                <form @submit.prevent="submitform" class="form-horizontal">
                    <!-- Full screen loader -->
                    <!-- <loadingoverlay-component v-if="loading"></loadingoverlay-component> -->
                    <!-- Simple loader -->
                    <!-- <loadingtable-component v-if="loading"></loadingtable-component> -->
                    <!-- Simple type text input form -->
                    <div class="position-relative">
                        <div v-if="formLoading"
                            class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                            style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                            <i class="fa fa-refresh mr-3" :class="{ 'fa-spin': formLoading }"></i>
                            <strong> {{ $t("Please_Wait...") }}</strong>
                        </div>

                        <div class="form-group row">
                            <!-- customer no -->
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("Mdu_No") }}
                            </label>
                            <div class="col-sm-10">
                                <input name="Mdu_No" type="text" class="form-control" @input="updateMduno"
                                    maxlength="20" placeholder="Enter MDU Number.." :value="para.Mdu_No" required
                                    disabled />
                            </div>
                        </div>
                        <div class="form-group row">
                            <!-- Division as country -->
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("Country") }}
                            </label>
                            <div class="col-md-10">
                                <v-select name="Country" label="Division_Name" @input="updateCountry"
                                    placeholder="Select Country" :value="para.Country" :reduce="country => country"
                                    :options="countrylist">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!para.Country" v-bind="attributes"
                                            v-on="events" />
                                    </template>
                                </v-select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("Product") }}
                            </label>
                            <div class="col-md-10">
                                <v-select name="Product" label="Product_Name" @input="updateProduct"
                                    placeholder="Select Product" :value="para.Product_Name" :reduce="product => product"
                                    :options="productlist">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!para.Product_Name" v-bind="attributes"
                                            v-on="events" />
                                    </template>
                                </v-select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">
                                {{ $t("Capacity") }}</label>
                            <div class="col-sm-10">
                                <input name="Capacity" type="text" class="form-control" maxlength="8"
                                    @input="updateCapacity" @keypress="isNumber($event)" placeholder="Enter Capacity.."
                                    :value="para.Capacity" required />
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">
                                {{ $t("Current_Volume") }}</label>
                            <div class="col-sm-10">
                                <input name="Current_Volume" type="text" class="form-control" maxlength="8"
                                    @input="updateNetvolume" @keypress="isNumber($event)"
                                    placeholder="Enter Current Volume.." :value="para.Netvolume" />
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("Unit_Price") }}</label>
                            <div class="col-sm-10">
                                <input name="Unit_Price" type="text" class="form-control" maxlength="5"
                                    @input="updateUnitprice" @keypress="isNumber($event)"
                                    placeholder="Enter Unit Price.." :value="para.Unitprice" required />
                            </div>
                        </div>
                        <div class="form-group row">
                            <!-- Driver Name -->
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                Driver Name
                            </label>
                            <div class="col-sm-10">
                                <input name="Driver_Name" type="text" class="form-control" @input="updateDriverName"
                                    maxlength="50" placeholder="Enter Driver Name.." :value="para.DName" required />
                            </div>
                        </div>
                        <div class="form-group row">
                            <!-- Driver Email -->
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                Driver Email
                            </label>
                            <div class="col-sm-10">
                                <input name="Driver_Email" type="text" class="form-control" @input="updateDriverEmail"
                                    maxlength="50" placeholder="Enter Driver Email.." :value="para.DEmail" required />
                            </div>
                        </div>
                        <div class="form-group row">
                            <!-- Driver Mob -->
                            <label class="col-sm-2 col-form-label">
                                Driver No
                            </label>
                            <div class="col-sm-10">
                                <input name="Driver_No" type="text" class="form-control" @input="updateDriverNo"
                                    maxlength="20" placeholder="Enter Driver Mobile Number.." :value="para.DMobileNo" />
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">{{ $t("Latitude") }}</label>
                            <div class="col-sm-10">
                                <input name="Latitude" type="text" class="form-control" placeholder="Enter MDU Latitude"
                                    @input="updateLatitude" :value="para.Latitude" @keypress="isNumber($event)"
                                    maxlength="13" />
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">{{ $t("Longitude") }}</label>
                            <div class="col-sm-10">
                                <input name="Longitude" type="text" class="form-control" @input="updateLongitude"
                                    placeholder="Enter MDU Longitude" :value="para.Longitude" maxlength="13"
                                    @keypress="isNumber($event)" />
                            </div>
                        </div>
                    </div>
                    <cardfooter-component :footerprops="footerprops"></cardfooter-component>
                </form>
            </div>
        </div>
    </div>
</template>
<script>
import { mapGetters, mapActions } from "vuex";
export default {
    data() {
        return {
            page_head: {
                name: this.$t("MDU_Update")
            },
            headerprops: {
                headername: this.$t("MDU_-_Update"), //Customer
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
        if (!this.$route.params.id) {
            this.$router.push({ name: "mdu.mduindex" });
        } else {
            this.fetchCountry();
            this.fetcheditdata(this.DecodeValue(this.$route.params.id));
        }
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("MDUDataIndex", [
            "loading",
            "para",
            "formLoading",
            "countrylist",
            "productlist"
        ])
    },
    methods: {
        ...mapActions("MDUDataIndex", [
            "resetstate",
            "fetcheditdata",
            "updatemdudata",
            "fetchCountry",
            "setCountryId",
            "setProductId",
            "setMduno",
            "setCapacity",
            "setNetvolume",
            "setUnitprice",
            "setDriverName",
            "setDriverEmail",
            "setDriverNo",
            "setLatitude",
            "setLongitude",
        ]),
        updateMduno(e) {
            let val = e.target.value;
            val = val.toUpperCase();
            this.setMduno(val);
        },
        updateCountry(value) {
            this.setCountryId(value);
        },
        updateProduct(value) {
            this.setProductId(value);
        },
        updateCapacity(e) {
            this.setCapacity(e.target.value);
        },
        updateNetvolume(e) {
            this.setNetvolume(e.target.value);
        },
        updateUnitprice(e) {
            this.setUnitprice(e.target.value);
        },
        updateDriverName(e) {
            this.setDriverName(e.target.value);
        },
        updateDriverEmail(e) {
            this.setDriverEmail(e.target.value);
        },
        updateDriverNo(e) {
            this.setDriverNo(e.target.value);
        },
        updateLatitude(e) {
            this.setLatitude(e.target.value);
        },
        updateLongitude(e) {
            this.setLongitude(e.target.value);
        },
        submitform() {
            this.updatemdudata()
                .then(response => {
                    this.$awn.success(response.message);
                    this.$router.push({ name: "mdu.mduindex" });
                })
                .catch(error => {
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
        //Decode value
        DecodeValue(val) {
            //Decode the value
            return atob(val);
        },
    }
};
</script>
<style>
@keyframes blinker {
    50% {
        opacity: 0;
    }
}
</style>
