<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <form @submit.prevent="submitform" class="form-horizontal">
                <div class="card-body">
                    <div class="position-relative">
                        <div v-if="tableLoading"
                            class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                            style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                            <i class="fa fa-refresh mr-3" :class="{ 'fa-spin': tableLoading }"></i>
                            <strong> {{ $t("Please_Wait...") }}</strong>
                        </div>
                        <div class="form-group row" :style="(UserRole.Role_Id == 8) ? 'display:none;' : ''">
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("Customer") }}</label>
                            <div class="col-sm-4">
                                <v-select name="Customer" label="Customer_Name" :value="para.Customer_No"
                                    @input="updatecustomer" :reduce="Customer => Customer.Cust_Id"
                                    placeholder="Select Customer" :options="customerlist" disabled>
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!para.Customer_No" v-bind="attributes"
                                            v-on="events" />
                                    </template>
                                </v-select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("Asset_No") }}</label>
                            <div class="col-sm-4">
                                <input name="Vehicle_No" type="text" class="form-control" :value="para.Vehicle_No"
                                    @input="updatevehicleno" placeholder="Enter Asset No.." minlength="4" maxlength="12"
                                    required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">{{ $t("Driver_Name") }}</label>
                            <div class="col-sm-4">
                                <input name="Driver_Name" type="text" class="form-control" maxlength="20"
                                    placeholder="Enter Driver Name.." :value="para.Driver_Name" @input="updatename" />
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">{{ $t("Mobile_No") }}</label>
                            <div class="col-sm-4">
                                <input name="Mobile_No" type="text" class="form-control" maxlength="20"
                                    placeholder="Enter Mobile No.." @keypress="isNumber($event)" :value="para.Mobile_No"
                                    @input="updatemobileno" />
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">{{ $t("Capacity") }}</label>
                            <div class="col-sm-4">
                                <input name="Capacity" type="text" class="form-control" maxlength="15"
                                    placeholder="Enter Capacity " @keypress="isNumber($event)" :value="para.Capacity"
                                    @input="updatecapacity" />
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">{{ $t("Asset_Latitude") }}</label>
                            <div class="col-sm-4">
                                <input name="Asset_Latitude" type="text" class="form-control" maxlength="15"
                                    placeholder="Enter Asset Latitude" @keypress="isNumber($event)"
                                    :value="para.Asset_latitude" @input="updateassetlatitude" />
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">{{ $t("Asset_Longitude") }}</label>
                            <div class="col-sm-4">
                                <input name="Asset_Longitude" type="text" class="form-control" maxlength="15"
                                    placeholder="Enter Asset Longitude" @keypress="isNumber($event)"
                                    :value="para.Asset_longitude" @input="updateassetlongitude" />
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
            page_head: {
                name: this.$t("Update_Asset")
            },
            headerprops: {
                headername: this.$t("Asset_-_Update"),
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
        tableLoading(newVal) {
            this.footerprops.disabled = newVal;
        }
    },
    created() {
        if (!this.$route.params.id) {
            this.$router.push({ name: "mdu.mducustvehicle.index" });
        }
        this.resetstate();
        this.fetchCustomer();
        this.fetcheditdata(this.DecodeValue(this.$route.params.id));
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("MduCustVehicleDataIndex", ["loading", "para", "UserRole", "customerlist", "tableLoading"])
    },
    methods: {
        ...mapActions("MduCustVehicleDataIndex", [
            "resetstate",
            "updatevehicledata",
            "fetcheditdata",
            "fetchCustomer",
            "setvehicleno",
            "setname",
            "setmobileno",
            "setcustomer",
            "setcapacity",
            "setassetlatitude",
            "setassetlongitude",
        ]),
        updatevehicleno(e) {
            let data = e.target.value;
            let value = data.replace(/[^\x20-\x7E]/g, " ");
            this.setvehicleno(value);
        },
        updatename(e) {
            this.setname(e.target.value);
        },
        updatemobileno(e) {
            this.setmobileno(e.target.value);
        },
        updatecustomer(value) {
            this.setcustomer(value);
        },
        updatecapacity(e) {
            this.setcapacity(e.target.value);
        },
        updateassetlatitude(e) {
            this.setassetlatitude(e.target.value);
        },
        updateassetlongitude(e) {
            this.setassetlongitude(e.target.value);
        },
        submitform() {
            this.updatevehicledata()
                .then(response => {
                    this.$awn.success(response.message);
                    this.$router.push({ name: "mdu.mducustvehicle.index" });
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

<style></style>
