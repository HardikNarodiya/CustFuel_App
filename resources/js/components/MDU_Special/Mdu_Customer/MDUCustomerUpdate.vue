<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <div class="card-body">
                <form @submit.prevent="submitform" class="form-horizontal">
                    <!-- Full screen loader -->
                    <loadingoverlay-component v-if="loading"></loadingoverlay-component>
                    <!-- Simple loader -->
                    <!-- <loadingtable-component v-if="loading"></loadingtable-component> -->
                    <!-- Simple type text input form -->
                    <div class="position-relative">
                        <div v-if="tableLoading"
                            class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                            style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                            <i class="fa fa-refresh mr-3 mr-3" :class="{ 'fa-spin': tableLoading }"></i>
                            <strong>{{ $t("Please_Wait...") }}</strong>
                        </div>
                        <div class="form-group row">
                            <!-- customer no -->
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("Customer_No") }}
                            </label>
                            <div class="col-sm-4">
                                <input name="Customerno" label="Customerno" type="text" class="form-control"
                                    minlength="6" placeholder="Enter Customer No.." :value="para.Customer_No"
                                    maxlength="6" @input="updatecustno" @keypress="isNumber($event)" required disabled>
                            </div>
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("Customer_Name") }}</label>
                            <div class="col-sm-4">
                                <input name="Customer_Name" type="text" class="form-control" maxlength="99"
                                    placeholder="Enter Customer Name.." :value="para.Customer_Name"
                                    @input="updatecustname" required />
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">{{ $t("Mobile_No") }}</label>
                            <div class="col-sm-4">
                                <input name="Mobile_No" type="text" class="form-control" minlength="10" maxlength="12"
                                    placeholder="Enter Mobile No.." @keypress="isNumber($event)" :value="para.Mobile_No"
                                    @input="updatemoblieno" />
                            </div>
                            <label class="col-sm-2 col-form-label">{{ $t("Email_Id") }}</label>
                            <div class="col-sm-4">
                                <input name="Email_Id" type="text" class="form-control" placeholder="Enter Email Id.."
                                    :value="para.Email" @input="updateemail" />
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">{{ $t("Address") }}</label>
                            <div class="col-sm-4">
                                <input name="Address" type="text" class="form-control" minlength="50" maxlength="100"
                                    placeholder="Enter Address.." :value="para.Address" @input="updateaddress" />
                            </div>

                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("Customer_Type") }}</label>
                            <div class="col-sm-4">
                                <v-select name="Customer_Type" label="Type" :value="para.Customer_Type"
                                    @input="updatecusttype" :reduce="Type => Type.Type"
                                    placeholder="Select Customer Type" :options="custtypelist" required>
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!para.Customer_Type" v-bind="attributes"
                                            v-on="events" />
                                    </template>
                                </v-select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label"><span class="text-danger"></span>
                                {{ $t("Payment_Currency") }}</label>
                            <div class="col-sm-4">
                                <v-select name="Currency" placeholder="Select Payment Currency" label="Currencytype"
                                    :value="para.Payment_Currency" :options="currencylist"
                                    :reduce="(Currency) => Currency.id" @input="updateCurrency">
                                </v-select>
                            </div>

                            <label class="col-sm-2 col-form-label" v-if="para.Customer_Type === 'Credit'">
                                <span class="text-danger">*</span>
                                {{ $t("Opening_Balance") }}</label>
                            <div class="col-sm-4" v-if="para.Customer_Type === 'Credit'">
                                <input name="Opening_Balance" type="text" class="form-control"
                                    @keypress="isNumber($event)" placeholder="Enter Opening Balance.."
                                    :value="para.Customer_Amount" maxlength="10" @input="updateOPbalance" disabled />
                            </div>
                            <label class="col-sm-2 col-form-label" v-if="para.Customer_Type === 'Advance'">
                                <span class="text-danger">*</span>
                                {{ $t("Advance_Amount") }}</label>
                            <div class="col-sm-4" v-if="para.Customer_Type === 'Advance'">
                                <input name="Customer_Amount" type="text" class="form-control"
                                    @keypress="isNumber($event)" placeholder="Enter Advance Amount.."
                                    :value="para.Customer_Amount" maxlength="10" @input="updateadvanceamt" />
                            </div>

                        </div>
                        <div class="form-group row">
                            <!-- Company Register No. -->
                            <label class="col-sm-2 col-form-label">{{ $t("Company_Register_No.") }}</label>
                            <div class="col-sm-4">
                                <input name="Com_RegisterNo" type="text" class="form-control"
                                    placeholder="Enter Company Register No." :value="para.Company_Register_No"
                                    maxlength="20" @input="updatecompregisterno" />
                            </div>
                            <!-- Conditionally Credit or Advance Amount according to Customer Type-->
                            <label class="col-sm-2 col-form-label" v-if="para.Customer_Type === 'Credit'">
                                <span class="text-danger">*</span>
                                {{ $t("Credit_Limit") }}</label>
                            <div class="col-sm-4" v-if="para.Customer_Type === 'Credit'">
                                <input name="Credit_Amount" type="text" class="form-control"
                                    @keypress="isNumber($event)" placeholder="Enter Credit Amount.."
                                    :value="para.Opening_Balance" maxlength="10" @input="updateCreditAmount" />
                            </div>
                        </div>
                        <div class="col">
                            <button type="submit" class="btn btn-primary  float-right" :disabled="tableLoading">
                                {{ $t("Update") }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- <cardfooter-component :footerprops="footerprops"></cardfooter-component> -->
    <!-- </form> -->
</template>
<script>
import { mapGetters, mapActions } from "vuex";
export default {
    data() {
        return {
            page_head: {
                name: this.$t("Update_MDU_Customer")
            },
            headerprops: {
                headername: this.$t("MDU_Customer_-_Update"), //Customer
                issummary: false
            },
            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: this.$t("Update")
            },
        };
    },
    created() {
        if (!this.$route.params.id) {
            this.$router.push({ name: "mdu.mducustomer.index" });
        }
        this.fetchcurrency().then(response => {
            this.fetcheditdata(this.DecodeValue(this.$route.params.id))
        })
            .catch(error => {
                this.$awn.warning(error);
            });


    },
    destroyed() {
        this.resetstate();

    },
    computed: {
        ...mapGetters("MDUCustomerDataIndex", ["loading", "para", "currencylist", "custtypelist", "tableLoading"])
    },
    methods: {
        ...mapActions("MDUCustomerDataIndex", [
            "fetcheditdata",
            "resetstate",
            "updatemducustomerdata",
            "setcustno",
            "setcustname",
            "setmoblieno",
            "setemail",
            "setaddress",
            "setCustType",
            "setadvanceamt",
            "setOPbalance",
            "setcompregisterno",
            "setcurrencyid",
            "setCreditAmount",
            "fetchcurrency"

        ]),

        // this.setname(e.target.value);
        updatecustno(e) {
            this.setcustno(e.target.value);
        },
        updatecustname(e) {
            this.setcustname(e.target.value);
        },
        updatemoblieno(e) {
            this.setmoblieno(e.target.value);
        },
        updateemail(e) {
            this.setemail(e.target.value);
        },
        updateaddress(e) {
            this.setaddress(e.target.value);
        },
        updatecusttype(value) {
            this.setCustType(value);
        },
        updateadvanceamt(e) {
            this.setadvanceamt(e.target.value);
        },
        updateOPbalance(e) {
            //When Credit customer add value in (Customer_Amount) column
            this.setOPbalance(e.target.value);
        },
        updatecompregisterno(e) {
            this.setcompregisterno(e.target.value);
        },
        updateCurrency(value) {
            this.setcurrencyid(value);
        },
        updateCreditAmount(e) {
            this.setCreditAmount(e.target.value);
        },

        submitform() {
            this.updatemducustomerdata()
                .then(response => {
                    this.$awn.success(response.message);
                    this.$router.push({ name: "mdu.mducustomer.index" });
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
