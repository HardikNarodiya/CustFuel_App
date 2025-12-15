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

                        <div class="form-group row" :style="(user.Role_Id == 5) ? 'display:none;' : ''">
                            <label class="col-sm-2 col-form-label">
                                <span class="text-danger">*</span>
                                {{ $t("Customer") }}</label>
                            <!-- CUSTOMER-->
                            <div class="col-md-10">
                                <v-select name="Cust_Id" label="Customer_Name" @input="updatecustomer"
                                    :value="para.Cust_Id" :reduce="(Cust_Id) => Cust_Id.Cust_Id" :options="customer"
                                    :disabled="user.Role_Id == 5">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!para.Cust_Id" v-bind="attributes"
                                            v-on="events" />
                                    </template>
                                </v-select>
                            </div>
                        </div>
                        <!-- <div class="form-group row">
                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>Mode Of Payment</label>
                        <div class="col-md-10">
                            <v-select name="Method_Name" label="Method_Name" @input="updatemethod" :value="para.Method"
                                :reduce="(Method_Type) => Method_Type.Method_Name
                                    " :options="methods_list">
                                <template #search="{ attributes, events }">
                                    <input class="vs__search"  v-bind="attributes"
                                        v-on="events" />
                                </template>
                            </v-select>
                        </div> -->
                        <!-- </div> -->

                        <!-- Customer_Currency -->

                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">
                                {{ $t("Customer_Currency") }}</label>
                            <div class="col-md-10">
                                <v-select name="Currency" label="Currencytype" :value="para.CustCurrency"
                                    :reduce="(currency) => currency.Currencytype" :options="currency" disabled>
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!para.CustCurrency" v-bind="attributes"
                                            v-on="events" />
                                    </template>
                                </v-select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">{{ $t("Reference_No") }}</label>
                            <div class="col-sm-10">
                                <input name="Ref_No" type="text" class="form-control" placeholder="" maxlength="70"
                                    :value="para.Ref_No" @input="updatereference" />
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">{{ $t("Description") }}</label>
                            <div class="col-sm-10">
                                <input name="Description" type="text" class="form-control" placeholder="" maxlength="70"
                                    :value="para.Description" @input="updatedescription" />
                            </div>
                        </div>

                        <!-- Pay_Currency -->
                        <div class="form-group row" v-if="[1, 3, 19].includes(User.id)">
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("Pay_Currency") }}</label>
                            <div class="col-md-10">
                                <v-select name="Currency" label="Currencytype" @input="updatecurrency"
                                    :value="para.Paycurrency" :reduce="(currency) => currency.Currencytype"
                                    :options="currency">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!para.Paycurrency" v-bind="attributes"
                                            v-on="events" />
                                    </template>
                                </v-select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("Amount") }}</label>
                            <!-- Amount-->
                            <div class="col-md-10">
                                <input name="Amount" type="text" class="form-control" placeholder="0.00" maxlength="10"
                                    @keypress="isNumber($event)" @input="updateamount" :value="para.Amount" required />
                            </div>
                        </div>

                        <!-- <div class="form-group row">
                        <label class="col-sm-2 col-form-label"
                            >Payment Date</label
                        >
                        <div class="col-md-3">
                            <date-picker
                                id="Pay_Date"
                                :value="para.Pay_Date"
                                @input="updatePdate"
                                :config="options"
                                required
                            ></date-picker>
                        </div>
                    </div> -->

                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("Payment_Receipt") }}</label>
                            <div class="col-sm-10">
                                <input name="Payment_Image" type="file" @input="updatePaymentImage" class="form-control"
                                    ref="fileInput" accept="image/*,application/pdf" multiple required />
                            </div>
                            <!-- :value="driver.Document_2" -->
                        </div>
                        <!-- <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Image</label>
                        Image
                        <div class="col-sm-10">
                            <input
                                name="File"
                                type="file"
                                @input="updateimage"
                                class="form-control"
                            />
                        </div>
                    </div> -->
                    </div>
                </div>
                <cardfooter-component :footerprops="footerprops"></cardfooter-component>
            </form>
        </div>
        <div class="form-group row"></div>
        <!-- Latest Order Detials -->
        <div class="form-group row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-gradient-navy border-0">
                        <h4 class="card-title">
                            <i class="fas fa-wallet"></i> &nbsp; {{ $t("Payments") }}
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="row" v-if="loading">
                            <div class="col-md-12">
                                <div class="alert text-center">
                                    <i class="fa fa-spin fa-refresh"></i>
                                    {{ $t("Loading") }}
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive"
                            :style="(paylist.length > 0) ? { maxHeight: '350px', overflowY: 'auto' } : {}">
                            <table id="table1" class="table table-striped table-hover table-bordered table-sm"
                                style="color: #194894">
                                <thead>
                                    <tr>
                                        <th>{{ $t("Index") }}</th>
                                        <th>{{ $t("Customer_No") }}</th>
                                        <th>{{ $t("Customer_Name") }}</th>
                                        <th>{{ $t("Payment_Date") }}</th>
                                        <th>{{ $t("Amount") }}</th>
                                        <th>{{ $t("Reference_No") }}</th>
                                        <th>{{ $t("Description") }}</th>
                                        <th>{{ $t("Payment_Status") }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Loading State -->
                                    <tr v-if="tableLoading">
                                        <td colspan="26" align="center"><strong> {{ $t("Loading_data...") }}</strong>
                                        </td>
                                    </tr>

                                    <!-- No Data State -->
                                    <tr v-else-if="paylist.length == 0">
                                        <td colspan="25" align="center" style="background-color: #efefef;">
                                            ({{ $t("No_Data") }})
                                        </td>
                                    </tr>

                                    <!-- Data Rows -->
                                    <tr v-else v-for="(data, index) in paylist" :key="data.id">
                                        <td>{{ index + 1 }}</td>
                                        <td>{{ data.Customer_No }}</td>
                                        <td>{{ data.Customer_Name }}</td>
                                        <td>{{ data.Create_Date }}</td>
                                        <!-- <td class="text-right">{{ Number(data.Amount).toLocaleString() }}</td> -->

                                        <td
                                            v-if="['RWF', 'MWK', 'MZN'].includes(payment.Payment_CurrencyType) && payment.ExchangeRate != 0">
                                            {{ (Number(data.Amount) * payment.ExchangeRate).toLocaleString() }}
                                        </td>

                                        <td
                                            v-else-if="payment.Payment_CurrencyType === 'USD' && payment.ExchangeRate != 0">
                                            {{ (Number(data.Amount) / payment.ExchangeRate).toLocaleString() }}
                                        </td>

                                        <td v-else>
                                            {{ Number(data.Amount).toLocaleString() }}
                                        </td>

                                        <td>{{ data.Ref_No }}</td>
                                        <td>{{ data.Description }}</td>
                                        <td class="text-center">
                                            <div :class="data.stclass">
                                                <a style="color:white">{{ data.Flag }}</a>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import { mapGetters, mapActions } from "vuex";
import Status from "../../Extra/Comp/TdPaymentlsitStatus.vue";
export default {
    data() {
        return {
            User: User,
            options: {
                // format: "YYYY-MM-DD hh:mm",
                format: "YYYY-MM-DD HH:mm", // 24hours
                useCurrent: true,
            },
            payment: payment,
            tblClass: "table-bordered",
            tblStyle: "color:#194894",
            columns: [
                { title: this.$t("Customer_No"), field: "Customer_No" },
                { title: this.$t("Customer_Name"), field: "Customer_Name" },
                { title: this.$t("Payment_Date"), field: "Create_Date" },
                { // this is for displaying amount with coma
                    title: this.$t("Amount"),
                    tdComp: {
                        functional: true,
                        render(h, { props }) {
                            const amount = Number(props.row.Amount || 0);
                            return h("span", amount.toLocaleString());
                        }
                    },
                    thClass: "text-center",
                    tdClass: "text-right",
                },
                { title: this.$t("Reference_No"), field: "Ref_No" },
                { title: this.$t("Description"), field: "Description" },
                {
                    title: this.$t("Payment_Status"),
                    field: "Flag",
                    tdComp: Status,
                    tdStyle: "width:8%",
                    tdClass: "text-center",
                    thClass: "text-center",
                },
            ],
            total: 0,
            query: {},
            Pagination: false,
            HeaderSettings: false,
            page_head: {
                name: this.$t("Create_Payment"),
            },
            headerprops: {
                headername: this.$t("Payment_Create"),
                issummary: false,
            },
            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: this.$t("Create"),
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
        this.fetchcurrency()
            .then(() => {
                this.fetchdata();
                this.fetchpayments();
            })
            .catch(error => {
            });

    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("PaymentIndex", [
            "loading",
            "formLoading",
            "tableLoading",
            "user",
            "para",
            "customer",
            "paylist",
            "methods_list",
            "currency"
        ]),
    },
    methods: {
        ...mapActions("PaymentIndex", [
            "resetstate",
            "fetchdata",
            "fetchpayments",
            "setcustomer",
            "setmethod",
            "setdescription",
            "setamount",
            "setimage",
            "setPdate",
            "setreference",
            "createpayment",
            "setpaycurrency",
            "fetchcurrency"
        ]),
        updatecustomer(value) {
            this.setcustomer(value);
        },
        updatemethod(value) {
            this.setmethod(value);
        },
        updatedescription(e) {
            this.setdescription(e.target.value);
        },
        updateamount(e) {
            let value = e.target.value;
            // remove all commas
            value = value.replace(/,/g, '');
            this.setamount(value);
        },
        updatereference(e) {
            this.setreference(e.target.value);
        },
        updatePdate(value) {
            this.setPdate(value);
        },
        updatePaymentImage(e) {
            let file = e.target.files;
            this.setimage(file);
        },
        updatecurrency(value) {
            this.setpaycurrency(value);
        },
        submitform() {
            var ispaymentcreate = false;
            var message = '';
            if (this.para.Paycurrency == 'USD' && this.para.Amount >= 10) {
                ispaymentcreate = true;
                message = 'Payment Amount Required Minimum 10';
            } else if (this.para.Paycurrency != 'USD' && this.para.Amount >= 100) {
                ispaymentcreate = true;
                message = 'Payment Amount Required Minimum 100';
            }
            if (ispaymentcreate) {
                this.createpayment()
                    .then((response) => {
                        this.resetstate();
                        this.fetchcurrency();
                        this.$refs.fileInput.value = '';
                        this.$awn.success(response.message);
                        this.fetchdata();
                        this.fetchpayments();
                        // this.$router.push({ name: "dashboard.detail" });
                    })
                    .catch((error) => {
                        this.$awn.warning(error);
                    });
            } else {
                this.$awn.warning(message);
                return;
            }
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
    },
};
</script>

<style scoped>
/* div.loading {
  position: fixed;
  top: 0;
  left: 0;
  background-color: #101010b0;
  z-index: 10;
} */

.picture-input {
    position: relative;
    z-index: 2;
}

.loadingoverlay-component {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 1;
}
</style>
