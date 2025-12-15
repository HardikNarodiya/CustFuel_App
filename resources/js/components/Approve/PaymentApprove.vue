<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <div class="card-body">
                <!-- Full screen loader -->
                <loadingoverlay-component v-if="loading"></loadingoverlay-component>
                <!-- Simple loader -->
                <!-- <loadingtable-component v-if="loading"></loadingtable-component> -->
                <!-- Site Summary Here -->
                <!-- <datatable v-if="!loading" v-bind="$data" :data="site" /> -->
                <div class="table-responsive"
                    :style="(custpaylist.length > 0) ? { maxHeight: '650px', overflowY: 'auto' } : {}">
                    <!-- <datatable v-if="!loading" v-bind="$data" :data="custpaylist" /> -->
                    <table id="table1" class="table table-striped table-hover text-center table-bordered table-sm"
                        style="color: #194894">
                        <thead>
                            <tr>
                                <th>{{ $t("Action") }}</th>
                                <th>{{ $t("Customer_No") }}</th>
                                <th>{{ $t("Customer_Name") }}</th>
                                <th>{{ $t("Mobile_No") }}</th>
                                <th>{{ $t("Amount") }}</th>
                                <th>{{ $t("Payment_Date") }}</th>
                                <th>{{ $t("Reference_No") }}</th>
                                <th>{{ $t("Paymet_Receipt") }}</th>
                                <th>{{ $t("Status") }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Loading State -->
                            <tr v-if="tableLoading">
                                <td colspan="26" align="center"><strong> {{ $t("Loading_data...") }}</strong></td>
                            </tr>

                            <!-- No Data State -->
                            <tr v-else-if="custpaylist.length == 0">
                                <td colspan="25" align="center" style="background-color: #efefef;">({{ $t("No_Data") }})
                                </td>
                            </tr>

                            <!-- Data Rows -->
                            <tr v-else v-for="data in custpaylist" :key="data.id">

                                <td>
                                    <DeleteButton :row="data, xprops" />
                                </td>
                                <td><strong> {{ data.Customer_No }}</strong></td>
                                <td>{{ data.Customer_Name }}</td>
                                <td>{{ data.Mobile_No }}</td>
                                <td class="text-right"><strong>{{ Number(data.Amount).toLocaleString() }}</strong></td>
                                <td>{{ data.Pay_Date }}</td>
                                <td>{{ data.Ref_No }}</td>
                                <td>
                                    <ImageData :row="data" />
                                </td>
                                <td>
                                    <Status :row="data, xprops" />
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { mapGetters, mapActions } from "vuex";
import Status from "../Extra/Comp/TdPaymentlsitStatus.vue";
import ImageData from "../Extra/Comp/TdShowImage.vue";
import DeleteButton from "../Extra/Comp/DeleteButton.vue";

export default {
    components: {
        DeleteButton,
        Status,
        ImageData
    },
    data() {
        return {
            page_head: {
                name: this.$t("Customer_Payment_Detail"),
            },
            tblClass: "table-bordered",
            tblStyle: "color:#194894",
            columns: [
                {
                    title: this.$t("Action"),
                    field: "Delete",
                    tdComp: DeleteButton,
                    thClass: "text-center",
                    tdClass: "text-center"
                },
                { title: this.$t("Customer_No"), field: "Customer_No" },
                { title: this.$t("Customer_Name"), field: "Customer_Name" },
                { title: this.$t("Mobile_No"), field: "Mobile_No" },
                // { title: "Amount", field: "Amount" },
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
                // { title: "Payment Method", field: "Method" },
                { title: this.$t("Payment_Date"), field: "Pay_Date" },
                { title: this.$t("Reference_No"), field: "Ref_No" },
                {
                    title: this.$t("Paymet_Receipt"),
                    field: "Image",
                    tdComp: Image,
                    thClass: "text-center",
                    tdClass: "text-center",
                },
                // { title: "Address", field: "Address" },
                {
                    title: this.$t("Status"),
                    field: "Flag",
                    tdComp: Status,
                    thClass: "text-center",
                    tdClass: "text-center"
                }
            ],
            total: 0,
            summary: {},
            query: {},
            Pagination: false,
            HeaderSettings: false,
            xprops: {
                module: "PaymentApproveIndex",
                title: this.$t("Are_you_sure_?"),
                // button: "Status",
                btnvalue: "Payment Status",
                btnaction: "updatepaystatus",
                btnbackaction: "fetchdata",
                // editroute: "customer.edit",
                deletebtnclass: "btn-danger",
                deletebtnvalue: "Delete",
                deleteaction: "deletepayment",
                deletetitle: this.$t("Are_you_sure_You_want_to_Delete_?"),
            },
            headerprops: {
                headername: this.$t("Payment_Detail_Approve"),
                issummary: true,
                isadd_icon: false,
                add_icon: "fa fa-plus",
                add_route: "customer.create",
                add_title: "Add Customer",
                isrestore_icon: false
            }
        };
    },
    created() {
        this.fetchdata()
            .then(() => { })
            .catch(error => {
                this.$awn.warning(error);
                this.$router.push({ name: "unauthorize" });
            });
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("PaymentApproveIndex", ["loading", "tableLoading", "custpaylist"])
    },
    methods: {
        ...mapActions("PaymentApproveIndex", ["resetstate", "fetchdata"])
    }
};
</script>
<style scoped></style>
