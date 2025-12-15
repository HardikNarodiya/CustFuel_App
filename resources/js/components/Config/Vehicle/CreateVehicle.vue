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
                        <div class="form-group row" :style="(UserRole.Role_Id == 5) ? 'display:none;' : ''">
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("Customer") }}</label>
                            <div class="col-sm-4">
                                <v-select name="Customer" label="Customer_Name"
                                    :value="UserRole.Role_Id == 5 || UserRole.Role_Id == 7 ? UserRole.Login_Id : para.Customer_No"
                                    @input="updatecustomer" :reduce="Customer => Customer.Cust_Id"
                                    placeholder="Select Customer" :options="customerlist"
                                    :disabled="UserRole.Role_Id == 5 || UserRole.Role_Id == 7">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!para.Customer_No" v-bind="attributes"
                                            v-on="events" />
                                    </template>
                                </v-select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">{{ $t("Vehicle_No") }}</label>
                            <div class="col-sm-4">
                                <input name="Vehicle_No" type="text" class="form-control" :value="para.Vehicle_No"
                                    @input="updatevehicleno" placeholder="Enter Vehicle No.." minlength="4"
                                    maxlength="40">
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
                    </div>
                </div>
                <!-- <div v-if="tableLoading" class="form-group row">
                    <div class="col-md-10 text-center">
                        <strong> {{ $t("Loading_data...") }}</strong>
                    </div>
                </div> -->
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
                name: this.$t("Create_Vehicle")
            },
            headerprops: {
                headername: this.$t("Vehicle_-_Create"),
                issummary: false
            },
            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: this.$t("Save"),
                disabled: false
            },
            localPara: { ...this.para }
        };
    },
    watch: {
        tableLoading(newVal) {
            this.footerprops.disabled = newVal;
        }
    },
    created() {
        //get country list
        this.fetchCustomer();
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("VehicleIndex", ["loading", "para", "UserRole", "customerlist", "tableLoading"])
    },
    methods: {
        ...mapActions("VehicleIndex", [
            "resetstate",
            "createdata",
            "fetchCustomer",
            "setvehicleno",
            "setname",
            "setmobileno",
            "setcustomer"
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
        submitform() {
            if (this.para.Vehicle_No == null || this.para.Vehicle_No == '' && this.para.Driver_Name == null || this.para.Driver_Name == '' && this.para.Mobile_No == null || this.para.Mobile_No == '') {
                this.$awn.warning("Please fill Atleast One Detail.");
                return
            }
            // Create local copy of `para`
            this.localPara = { ...this.para };
            if (this.UserRole.Role_Id == 5) {
                this.localPara.Customer_No = this.customerlist[0].Cust_Id;  // Work with the local copy
            }
            if (this.UserRole.Role_Id == 7) {
                this.localPara.Customer_No = this.customerlist[0].Cust_Id;  // Work with the local copy
            }
            this.createdata(this.localPara)
                .then(response => {
                    this.$awn.success(response.message);
                    this.$router.push({ name: "oparations.vehicles" });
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
        }
    }
};
</script>

<style></style>
