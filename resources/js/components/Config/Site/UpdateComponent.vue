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
                        <!-- <inputtext-component
                        :inputprops="inputSid"
                        :value="para.Site_Id"
                        :action="updatesiteid"
                    ></inputtext-component> -->
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("Plant_Code") }}</label>
                            <div class="col-sm-10">
                                <input name="Site_Id" type="text" class="form-control" :value="para.Site_Id"
                                    @input="updatesiteid" required="required" disabled />
                            </div>
                        </div>
                        <inputtext-component :inputprops="inputName" :value="para.Site_Name"
                            :action="updatesitename"></inputtext-component>
                        <!-- <inputtext-component
                        :inputprops="inputDepoNo"
                        :value="para.Depo_No"
                        :action="updatedepono"
                    ></inputtext-component> -->
                        <inputtext-component :inputprops="inputDealer" :value="para.Dealer_Name"
                            :action="updatedealer"></inputtext-component>
                        <inputtext-component :inputprops="inputMobile" :value="para.Mobile_No"
                            :action="updatemobile"></inputtext-component>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("Country") }}</label>
                            <div class="col-md-10">
                                <v-select name="Division_Id" label="Division_Name" @input="updatedivision"
                                    :value="para.Division_Id" :reduce="Division_Id => Division_Id.id"
                                    :options="divisionlist">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!para.Division_Id" v-bind="attributes"
                                            v-on="events" />
                                    </template>
                                </v-select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">{{ $t("Location") }}</label>
                            <div class="col-md-10">
                                <v-select name="District_Id" label="District_Name" @input="updatedistrict"
                                    :value="para.District_Id" :reduce="District_Id => District_Id.id"
                                    :options="districtlist">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" v-bind="attributes" v-on="events" />
                                    </template>
                                </v-select>
                            </div>
                        </div>
                        <inputtext-component :inputprops="inputAddress1" :value="para.Address1"
                            :action="updateaddress1"></inputtext-component>
                        <inputtext-component :inputprops="inputAddress2" :value="para.Address2"
                            :action="updateaddress2"></inputtext-component>
                        <inputtext-component :inputprops="inputAddress3" :value="para.Address3"
                            :action="updateaddress3"></inputtext-component>
                        <inputtext-component :inputprops="inputCity" :value="para.City"
                            :action="updatecity"></inputtext-component>
                        <inputtext-component :inputprops="inputPincode" :value="para.Pincode"
                            :action="updatepincode"></inputtext-component>
                        <inputtext-component :inputprops="inputContact" :value="para.Contact"
                            :action="updatecontact"></inputtext-component>
                        <inputtext-component :inputprops="inputEmail" :value="para.Email"
                            :action="updateemail"></inputtext-component>
                        <inputtext-component :inputprops="inputSalesArea" :value="para.Sales_Area"
                            :action="updatesalesarea"></inputtext-component>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">{{ $t("Plant_TargetSale") }} </label>
                            <div class="col-md-10">
                                <input type="text" class="form-control" name="sitetargetsale" :value="para.Target_Sale"
                                    placeholder="Enter Plant Traget Sale" @input="updatesitetargetsale"
                                    @keypress="isNumber($event)" />
                            </div>
                        </div>
                        <!-- it is working but use from maintenance (05052025) -->
                        <!-- <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Plant Petty Cash </label>
                        <div class="col-md-10">
                            <input type="text" class="form-control" name="sitepettycash" :value="para.Petty_Cash"
                                @input="updatesitepettycash" placeholder="Enter Plant Petty Cash" maxlength="20"
                                @keypress="isNumber($event)" />
                        </div>
                    </div> -->
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">{{ $t("Plant_Manual") }}</label>
                            <div class="col-md-10">
                                <input type="checkbox" name="sitemanual" :value="para.isManual"
                                    title="Check If Plant Is In Manual Mode" @input="updatesitemanualcheck"
                                    :checked="para.isManual == 1" />
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">{{ $t("Plant_Tankchart") }} </label>
                            <div class="col-md-10">
                                <input type="checkbox" name="sitetankchart" :value="para.isTankchartAvl"
                                    title="Check If Plant Has TankChart" @input="updatesitetankchartcheck"
                                    :checked="para.isTankchartAvl == 1" />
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
                name: this.$t("Update_Plant")
            },
            headerprops: {
                headername: this.$t("Plant_-_Update"),
                issummary: false
            },
            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: this.$t("Update"),
                disabled: false
            },
            inputSid: {
                label: this.$t("Plant_Code"),
                propertyname: "Site_Id",
                placeholder: "Enter Plant code..",
                required: "required"
            },
            inputName: {
                label: this.$t("Plant_Name"),
                propertyname: "Site_Name",
                placeholder: "Enter Plant name..",
                required: "required"
            },
            inputDealer: {
                label: this.$t("Dealer_Name"),
                propertyname: "Dealer_Name",
                placeholder: "Enter dealer name..",
                required: "required"
            },
            inputMobile: {
                label: this.$t("Mobile_No"),
                propertyname: "Mobile_No",
                placeholder: "Enter mobile no..",
                required: "required"
            },
            inputAddress1: {
                label: this.$t("Address_1"),
                propertyname: "Address1",
                placeholder: "Enter address 1..",
                required: "required"
            },
            inputAddress2: {
                label: this.$t("Address_2"),
                propertyname: "Address2",
                placeholder: "Enter address 2.."
            },
            inputAddress3: {
                label: this.$t("Address_3"),
                propertyname: "Address3",
                placeholder: "Enter address 3.."
            },
            inputCity: {
                label: this.$t("City"),
                propertyname: "City",
                placeholder: "Enter city..",
                required: "required"
            },
            inputPincode: {
                label: this.$t("Pincode"),
                propertyname: "Pincode",
                placeholder: "Enter pincode..",
                required: "required"
            },
            inputContact: {
                label: this.$t("Contact"),
                propertyname: "Contact",
                placeholder: "Enter contact..",
                required: "required"
            },
            inputEmail: {
                label: this.$t("Email"),
                propertyname: "Email",
                placeholder: "Enter email..",
                required: "required"
            },
            inputSalesArea: {
                label: this.$t("Sales_Area"),
                propertyname: "Sales_Area",
                placeholder: "Enter sales area..",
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
        this.resetstate();
        this.fetcheditdata(this.DecodeValue(this.$route.params.id));
        this.fetchdivision();
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("SiteIndex", [
            "loading",
            "formLoading",
            "para",
            "divisionlist",
            "districtlist"
        ])
    },
    methods: {
        ...mapActions("SiteIndex", [
            "resetstate",
            "fetcheditdata",
            "setsiteid",
            "setsitename",
            // "setdepono",
            "setdealer",
            "setmobile",
            "setdivision",
            "setdistrict",
            "setaddress1",
            "setaddress2",
            "setaddress3",
            "setcity",
            "setpincode",
            "setcontact",
            "setemail",
            "setsalesarea",
            "setsitemanualcheck",
            "updatedata",
            "fetchdivision",
            "setsitetankchartcheck",
            "setsitetargetsale",
            "setsitepettycash"
        ]),
        updatesiteid(e) {
            this.setsiteid(e.target.value);
        },
        updatesitename(e) {
            this.setsitename(e.target.value);
        },
        // updatedepono(e) {
        //     this.setdepono(e.target.value);
        // },
        updatedealer(e) {
            this.setdealer(e.target.value);
        },
        updatemobile(e) {
            this.setmobile(e.target.value);
        },
        updatedivision(value) {
            this.setdivision(value);
        },
        updatedistrict(value) {
            this.setdistrict(value);
        },
        updateaddress1(e) {
            this.setaddress1(e.target.value);
        },
        updateaddress2(e) {
            this.setaddress2(e.target.value);
        },
        updateaddress3(e) {
            this.setaddress3(e.target.value);
        },
        updatecity(e) {
            this.setcity(e.target.value);
        },
        updatepincode(e) {
            this.setpincode(e.target.value);
        },
        updatecontact(e) {
            this.setcontact(e.target.value);
        },
        updateemail(e) {
            this.setemail(e.target.value);
        },
        updatesalesarea(e) {
            this.setsalesarea(e.target.value);
        },
        updatesitemanualcheck(e) {
            let value = 1;
            if (!e.target.checked) value = 0;
            this.setsitemanualcheck(value);
        },
        updatesitetankchartcheck(e) {
            let value = 1;
            if (!e.target.checked) value = 0;
            this.setsitetankchartcheck(value);
        },
        updatesitetargetsale(e) {
            this.setsitetargetsale(e.target.value);
        },
        updatesitepettycash(e) {
            this.setsitepettycash(e.target.value);
        },
        submitform() {
            // aws notification -
            this.updatedata()
                .then(response => {
                    this.$awn.success(response);
                    this.$router.push({ name: "site.summary" });
                })
                .catch(error => {
                    this.$awn.warning(error);
                });

            // // Sweet Alert -
            // this.updatedata()
            //     .then(() => {
            //         this.$swal({
            //             type: "success",
            //             title: "User Updated Successfully",
            //             showConfirmButton: false,
            //             timer: 2000
            //         });
            //         this.$router.push({ name: "site.summary" });
            //     })
            //     .catch(error => {
            //         this.$swal({
            //             type: "error",
            //             title: error,
            //             showConfirmButton: true,
            //             timer: 5000
            //         });
            //     });
        },
        //Decode value
        DecodeValue(val) {
            //Decode the value
            return atob(val);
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
    }
};
</script>

<style></style>
