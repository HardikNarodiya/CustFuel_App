<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <!-- <cardheader-component :headerprops="headerprops"></cardheader-component> -->
            <!--<div class="card-header bg-gradient-navy border-0">
                        <h4 class="card-title">
                            Completed Orders
                        </h4>
                    </div> -->
            <div class="card-header">
                <!-- <h5 class="card-title">
                    {{ $t("Completed_Order") }}
                    <img src="/images/refresh-icon.jpg" class="pointer" alt="Relcon" style="width: 2%; float: right"
                        @click="ResetState" />
                </h5> -->

                <h5 class="card-title d-flex justify-content-between align-items-center" style="margin-bottom: 0px;">
                    <strong>{{ $t("Completed_Order") }}</strong>
                    <div class="d-flex align-items-center">
                        <button type="button" class="fas fa-file-excel text-700"
                            style="color: #22850a; background: none; border: none; font-size: 130%; margin: 0; outline: none; box-shadow: none;"
                            @click="ExportCompletedOrder()">
                        </button>
                        <img src="/images/refresh-icon.jpg" class="pointer" alt="Relcon"
                            style="width: 24px; height: 24px; cursor: pointer;" @click="ResetState" />
                    </div>
                </h5>
            </div>

            <div class="card-body ">

                <div class="form-group row" v-if="UserRole.Role_Id == 1 || UserRole.Role_Id == 2">

                    <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                        {{ $t("Customer") }}</label>
                    <!-- CUSTOMER-->
                    <div class="col-md-3">
                        <v-select name="Cust_Id" label="Customer_Name" @input="updatecustomer" :value="para.cus"
                            :reduce="cus => cus" :options="customer" v-model="customer_model"
                            :disabled="UserRole.Role_Id == 5 || tableLoading">
                            <template #search="{ attributes, events }">
                                <input class="vs__search" :required="!para.cus" v-bind="attributes" v-on="events" />
                            </template>
                        </v-select>
                    </div>
                    <div>&nbsp; &nbsp;</div>
                    <div class="col-md-1">
                        <button class="btn btn-sm bg-success col" style="color: white;" @click="getcompletedorder()"
                            :disabled="UserRole.Role_Id == 5 || tableLoading"> Go</button>
                    </div>
                </div>

                <!-- Search bar -->
                <form @submit.prevent="SearchOrder">
                    <div class="form-group col-md-12 d-flex justify-content-end align-items-center"
                        v-if="UserRole.Role_Id == 5">
                        <input id="myInput" class="form-control me-1" type="text" :placeholder="typeValue"
                            v-model="ordernoinput" style="margin-top: 7px; max-width: 300px;" />
                        <button type="submit" class="btn btn-primary" data-bs-toggle="tooltip" data-bs-placement="top"
                            title="Tap to find your order">
                            <i class="fas fa-fw fa-search"></i>
                        </button>
                    </div>
                </form>

                <div class="table-responsive"
                    :style="(completedorder?.data?.length > 0) ? { maxHeight: '650px', overflowY: 'auto' } : {}">
                    <table class="table table-striped table-hover text-center table-bordered table-sm"
                        style="color: #194894">
                        <thead>
                            <tr>
                                <th>{{ $t("PlantCode") }}</th>
                                <th>{{ $t("PlantName") }}</th>
                                <th>{{ $t("Order_Number") }}</th>
                                <th>{{ $t("Vehicle_No") }}</th>
                                <th>{{ $t("Order_Amount") }}</th>
                                <th>{{ $t("Fuel_Amount") }}</th>
                                <th>{{ $t("Fuel_Qty") }}</th>
                                <th>{{ $t("Product") }}</th>
                                <th>{{ $t("Order_Qty") }}</th>
                                <th>{{ $t("Driver_Name") }}</th>
                                <th>{{ $t("Order_Date") }}</th>
                                <th>{{ $t("Actions") }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Loading State -->
                            <tr v-if="tableLoading">
                                <td colspan="26" align="center"><strong> {{ $t("Loading_data...") }}</strong></td>
                            </tr>
                            <!-- No Data State -->
                            <tr v-else-if="completedorder?.data.length == 0">
                                <td colspan="25" align="center" style="background-color: #efefef;">
                                    ({{ $t("No_Data") }})
                                </td>
                            </tr>
                            <!-- Data Rows -->
                            <tr v-else v-for="(data, index) in completedorder?.data" :key="data.id">
                                <td>{{ data.Site_Id }}</td>
                                <td>{{ data.Site_Name }}</td>
                                <td><strong>{{ data.Order_No }}</strong></td>
                                <td>{{ data.Vehicle_No }}</td>
                                <!-- <td class="text-right">{{ Number(data.Amount).toLocaleString() }}</td>
                                <td class="text-right">{{ Number(data.FuelAmount).toLocaleString() }}</td> -->
                                <td
                                    v-if="['RWF', 'MWK', 'MZN'].includes(payment.Payment_CurrencyType) && payment.ExchangeRate != 0">
                                    {{ (Number(data.Amount) * payment.ExchangeRate).toLocaleString() }}
                                </td>

                                <td v-else-if="payment.Payment_CurrencyType === 'USD' && payment.ExchangeRate != 0">
                                    {{ (Number(data.Amount) / payment.ExchangeRate).toLocaleString() }}
                                </td>

                                <td v-else>
                                    {{ Number(data.Amount).toLocaleString() }}
                                </td>
                                <td
                                    v-if="['RWF', 'MWK', 'MZN'].includes(payment.Payment_CurrencyType) && payment.ExchangeRate != 0">
                                    {{ (Number(data.FuelAmount) * payment.ExchangeRate).toLocaleString() }}
                                </td>

                                <td v-else-if="payment.Payment_CurrencyType === 'USD' && payment.ExchangeRate != 0">
                                    {{ (Number(data.FuelAmount) / payment.ExchangeRate).toLocaleString() }}
                                </td>

                                <td v-else>
                                    {{ Number(data.FuelAmount).toLocaleString() }}
                                </td>
                                <td>
                                    <FuelQty :row="data" />
                                </td>
                                <td>{{ data.Product_Name }}</td>
                                <td>{{ data.Volume }}</td>
                                <td>{{ data.Driver_Name }}</td>
                                <td>{{ data.Create_Date }}</td>
                                <td>
                                    <a :href="`/order/invoice?data=${encodeURIComponent(JSON.stringify(data))}`"
                                        class="btn btn-info btn-sm" target="_blank">
                                        Receipt
                                    </a>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                </div>
                <pagination class="pagination justify-content-center" v-if="!tableLoading"
                    :data="Object.assign({}, completedorder)" @pagination-change-page="submitForm" :limit="2"
                    style="margin-top: 5px"></pagination>
            </div>
            <!-- </div> -->
        </div>
        <!-- </div> -->
    </div>
</template>
<script>
import { mapGetters, mapActions } from "vuex";
import FuelQty from "../Extra/Comp/TdCompleteOrderFuelQty.vue";
// import Status from "../Extra/Comp/TdOrderStatus.vue";
// import Deletebutton from "../Extra/Table/DeletebuttonComponent.vue";
export default {
    components: {
        FuelQty
    },
    data() {
        return {
            customer_model: null,
            errors: "Please Pay First.",
            amount: "Your Final Amount is:",
            payment: payment,
            page_head: {
                name: "Completed Order",
            },
            tblClass: "table-bordered",
            tblStyle: "color:#194894",
            columns: [

                { title: this.$t("PlantCode"), field: "Site_Id" },
                { title: this.$t("PlantName"), field: "Site_Name" },
                //   { title: "Customer Name", field: "Customer_Name" },
                { title: this.$t("Order_Number"), field: "Order_No" },
                { title: this.$t("Vehicle_No"), field: "Vehicle_No" },
                // { title: "Order Amount", field: "Amount" },
                { // this is for displaying amount with coma
                    title: this.$t("Order_Amount"),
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
                // { title: "Fuel Amount", field: "FuelAmount" },
                { // this is for displaying amount with coma
                    title: this.$t("Fuel_Amount"),
                    tdComp: {
                        functional: true,
                        render(h, { props }) {
                            const amount = Number(props.row.FuelAmount || 0);
                            return h("span", amount.toLocaleString());
                        }
                    },
                    thClass: "text-center",
                    tdClass: "text-right",
                },
                { title: this.$t("Fuel_Qty"), field: "Cust_Pirce", tdComp: FuelQty },
                { title: this.$t("Product"), field: "Product_Name" },
                { title: this.$t("Order_Qty"), field: "Volume" },
                { title: this.$t("Driver_Name"), field: "Driver_Name" },
                // { title: "Driver No", field: "Driver_No" },
                { title: this.$t("Order_Date"), field: "Create_Date" },
                {
                    title: this.$t("Actions"),
                    field: "actions",
                    tdComp: {
                        functional: true,
                        render(createElement, context) {
                            return createElement(
                                'a',
                                {
                                    attrs: {
                                        href: `/order/invoice?data=${encodeURIComponent(JSON.stringify(context.props.row))}`, // Replace with your actual route path
                                        class: 'btn btn-info btn-sm',
                                        target: "_blank"
                                    }
                                },
                                'Receipt'
                            );
                        }
                    },
                    tdClass: "text-center",
                    thClass: "text-center",
                }

                // {
                //     title: "Order Status",
                //     field: "Order_Status",
                //     tdComp: FuelQty,
                //     tdStyle: "width:8%",
                //     tdClass: "text-center",
                //     thClass: "text-center",
                // },
            ],
            data: [],
            total: 0,
            page: 1,
            summary: {},
            query: {},
            Pagination: false,
            HeaderSettings: false,
            headerprops: {
                headername: this.$t("Completed_Order"),
                issummary: false,
            },
            typeValue: "",
            typeStatus: false,
            displayTextArray: [
                "You Can Search with Order No..",
                "You Can Search with Plant Code..",
                "You Can Search with Qty..",
                "You Can Search with Vehicle No.."
            ],
            typingSpeed: 50,
            erasingSpeed: 50,
            newTextDelay: 1000,
            displayTextArrayIndex: 0,
            charIndex: 0,
            ordernoinput: ""
        };
    },
    created() {
        this.resetstate();
        setTimeout(this.typeText, this.newTextDelay + 200); //this is for search placeholder
        this.fetchdata({ custid: this.customer_model, page: this.page }).then(() => {
            if (this.UserRole.Role_Id == 5) {
                this.customer_model = this.customer && this.customer.length > 0 ? this.customer[0]['Customer_Name'] : null;
            }
        });
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("CompleteOrderIndex", [
            "loading",
            "tableLoading",
            // "Role_Id",
            "para",
            "UserRole",
            "completedorder",
            "customer"
        ]),
        indexedData() {
            var startIndex = '';
            startIndex = (this.completedorder.current_page - 1) * this.completedorder.per_page;
            if (!this.completedorder.current_page) {
                startIndex = 0;
            }
            return this.completedorder.data.map((item, index) => {
                return { ...item, index: startIndex + index + 1 };
            });
        }
    },
    methods: {
        ...mapActions("CompleteOrderIndex", [
            "resetstate",
            "fetchdata",
            "setcustomer",
            "SearchOrderByOrderNo",
            "ExportExcel"
        ]),
        updatecustomer(value) {
            this.setcustomer(value);
        },
        getcompletedorder() {
            if (this.para.cus != null) {
                let custo = this.customer_model.Cust_Id;
                // this.fetchdata(custo);
                this.fetchdata({ custid: custo, page: this.page });
            } else {
                // this.fetchdata(this.customer_model)
                this.fetchdata({ custid: this.customer_model, page: this.page });
            }
        },
        submitForm(page) {
            if (typeof page === "undefined") {
                page = 1;
            }
            this.fetchdata({ custid: this.customer_model, page: page });
        },
        ResetState() {
            var custid = null;
            this.fetchdata({ custid: custid, page: this.page })
                .then(() => { })
                .catch((error) => {
                    this.$awn.warning(error);
                    this.$router.push({ name: "unauthorize" });
                });
        },
        typeText() {
            if (
                this.charIndex <
                this.displayTextArray[this.displayTextArrayIndex].length
            ) {
                if (!this.typeStatus) this.typeStatus = true;
                this.typeValue += this.displayTextArray[
                    this.displayTextArrayIndex
                ].charAt(this.charIndex);
                this.charIndex += 1;
                setTimeout(this.typeText, this.typingSpeed);
            } else {
                this.typeStatus = false;
                setTimeout(this.eraseText, this.newTextDelay);
            }
        },
        eraseText() {
            if (this.charIndex > 0) {
                if (!this.typeStatus) this.typeStatus = true;
                this.typeValue = this.displayTextArray[
                    this.displayTextArrayIndex
                ].substring(0, this.charIndex - 1);
                this.charIndex -= 1;
                setTimeout(this.eraseText, this.erasingSpeed);
            } else {
                this.typeStatus = false;
                this.displayTextArrayIndex += 1;
                if (this.displayTextArrayIndex >= this.displayTextArray.length)
                    this.displayTextArrayIndex = 0;
                setTimeout(this.typeText, this.typingSpeed + 1000);
            }
        },
        SearchOrder() {
            var orderno = this.ordernoinput;
            if (orderno == null || orderno == "") {
                this.fetchdata({ custid: this.customer_model, page: this.page }).then(() => {
                    if (this.UserRole.Role_Id == 5) {
                        this.customer_model = this.customer && this.customer.length > 0 ? this.customer[0]['Customer_Name'] : null;
                    }
                });
            } else {
                this.SearchOrderByOrderNo(orderno);
            }
        },
        ExportCompletedOrder() {
            this.ExportExcel();
        }
    },
};
</script>

<style>
#table-scroll {
    height: 200px;
    overflow: auto;
    margin-top: 20px;
}

th {
    top: 0;
    position: sticky;
    background: #ffffff;
    color: black;
}

.pointer {
    cursor: pointer;
}
</style>
