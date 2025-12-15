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

                        <!-- <div class="form-group row">
                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>Ro Code</label>
                        <div class="col-md-10">
                            <v-select name="Ro_Name" label="Site_Name" @input="updateroname" :value="para.Ro_Name"
                                :reduce="Ro_Name => Ro_Name" :options="rolist">
                                <template #search="{ attributes, events }">
                                    <input class="vs__search" :required="!para.Ro_Name" v-bind="attributes"
                                        v-on="events" />
                                </template>
</v-select>
</div>
</div> -->
                        <div class="form-group row" v-if="User.Role_Id === 1 || User.Role_Id === 2">
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("Customer") }}</label>
                            <div class="col-md-10">
                                <v-select name="Customer_No" label="Customer_No" @input="updateCustomerNo"
                                    :value="para.Customer_Details" :reduce="Customer_Details => Customer_Details"
                                    :options="customerlist">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!para.Customer_Details" v-bind="attributes"
                                            v-on="events" />
                                    </template>
                                </v-select>
                            </div>
                        </div>
                        <div class="form-group row" v-else-if="User.Role_Id === 5"
                            :style="(User.Role_Id == 5) ? 'display:none;' : ''">
                            <label class="col-sm-2 col-form-label">
                                <span class="text-danger">*</span>{{ $t("Customer") }}
                            </label>
                            <div class="col-md-10">
                                <v-select name="Customer_No" label="Customer_No" @input="updateCustomerNo"
                                    :value="para.Customer_Details" :reduce="Customer_Details => Customer_Details"
                                    :options="customerlist" disabled>
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!para.Customer_Details" v-bind="attributes"
                                            readonly />
                                    </template>
                                </v-select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("First_Name") }}</label>
                            <div class="col-md-10">
                                <input type="text" class="form-control" placeholder="Enter First Name.." maxlength="40"
                                    @input="updatefirstName" :value="para.firstName" />
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("Mobile_No") }}</label>
                            <div class="col-sm-10">
                                <input name="Mobile_No" type="text" class="form-control" maxlength="20"
                                    placeholder="Enter Mobile No.." @keypress="isNumber($event)" :value="para.Mobile_No"
                                    @input="updatemobileno" required />
                            </div>
                        </div>
                        <div class=" form-group row">
                            <label class="col-sm-2 col-form-label"><span class="text-danger"></span>
                                {{ $t("Email_Id") }}</label>
                            <div class="col-md-10">
                                <input type="text" class="form-control" placeholder="Enter Email Id.."
                                    @input="updatelastName" :value="para.lastName" />
                            </div>
                        </div>

                        <!-- <div class="form-group row">
                        <label class="col-sm-2 col-form-label"><span class="text-danger"></span>TAG ID</label>
                        <div class="col-md-10">
                            <input type="text" class="form-control" @input="updateTAGID" :value="para.TAGID" />
                        </div>
                    </div> -->

                        <div class=" form-group row">
                            <label class="col-sm-2 col-form-label"><span class="text-danger"></span>
                                {{ $t("User_Role") }}</label>
                            <div class="col-md-10">
                                <input type="text" class="form-control" name="Role_Id" value="Authorised" readonly />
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
            User: User,
            page_head: {
                name: this.$t("Create_Authorised")
            },
            headerprops: {
                headername: this.$t("Authorised_-_Create"),
                issummary: false
            },
            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: this.$t("Save"),
                disabled: false
            },
            inputName: {
                label: this.$t("Name"),
                propertyname: "Name",
                placeholder: this.$t("Enter_user_name.."),
                required: "required"
            },
            inputLoginid: {
                label: this.$t("Login_Id"),
                propertyname: "Login_Id",
                placeholder: this.$t("Enter_login_id.."),
                required: "required"
            },

        };
    },
    watch: {
        formLoading(newVal) {
            this.footerprops.disabled = newVal;
        }
    },
    created() {
        // this.fetchrocode();
        this.customer();
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("AuthorisedIndex", [
            "loading",
            "formLoading",
            "para",
            "rolelist",
            // "rolist",
            "customerlist",
            "usertypelist"
        ])
    },
    methods: {
        ...mapActions("AuthorisedIndex", [
            "resetstate",
            "setfirstname",
            "setlastname",
            "settagid",
            // "setroname",
            "setCustomerNo",
            "setusertype",
            "createdata",
            "fetchrocode",
            "setmobileno",
            "customer"
        ]),
        updatefirstName(e) {
            this.setfirstname(e.target.value);
        },
        updatelastName(e) {
            this.setlastname(e.target.value);
        },
        updateTAGID(e) {
            this.settagid(e.target.value);
        },
        updateCustomerNo(value) {
            this.setCustomerNo(value);
        },
        updatemobileno(e) {
            this.setmobileno(e.target.value);
        },
        submitform() {
            if (this.para.Customer_Details == null) {
                this.$awn.warning("Please Select Customer No.");
                return;
            }
            if (this.para.firstName == null) {
                this.$awn.warning("Please Enter First Name");
                return;
            }
            this.createdata()
                .then(response => {
                    this.$awn.success(response.message);
                    this.$router.push({ name: "authorised.summary" });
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
