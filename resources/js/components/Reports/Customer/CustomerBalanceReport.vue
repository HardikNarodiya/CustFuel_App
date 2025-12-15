<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <div class="card-body">
                <!-- Full screen loader -->
                <!-- <loadingoverlay-component v-if="loading"></loadingoverlay-component> -->
                <!-- Simple loader -->
                <!-- <loadingtable-component v-if="loading"></loadingtable-component> -->
                <form @submit.prevent="submitForm" class="form-horizontal">
                    <div class="card-body">
                        <div class="form-group row position-relative">
                            <!-- 🔄 Spinner Overlay -->
                            <div v-if="formLoading"
                                class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                                style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                                <i class="fa fa-refresh mr-3" :class="{ 'fa-spin': formLoading }"></i>
                                <strong> {{ $t("Please_Wait...") }}</strong>
                            </div>
                            <!-- <div class="form-group row"> -->
                            <label class="col-sm-2 col-form-label">{{ $t("Customer") }}</label>
                            <div class="col-md-3">
                                <v-select name="Cust_Id" label="Customer_Name" @input="updatecustomer"
                                    :value="para.Cust_Id" :reduce="(Cust_Id) => Cust_Id.Cust_Id" :options="customer"
                                    :disabled="user.Role_Id === 5">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!para.Cust_Id" v-bind="attributes"
                                            v-on="events" />
                                    </template>
                                </v-select>
                            </div>
                            <div class="col-md-1">
                                <vue-button-spinner class="btn btn-primary btn-block btn-sm" :isLoading="tableLoading"
                                    :disabled="tableLoading">
                                    <template v-if="!tableLoading">{{ $t("Go") }}</template>
                                    <template v-if="tableLoading">{{ $t("Wait...") }}</template>
                                </vue-button-spinner>
                            </div>

                            <div class="col-md-1">
                                <download-excel :data="excel" name="CustomerBalanceReport.xls">
                                    <input type="button" class="btn btn-block btn-sm btn-success" value="XLS"
                                        :disabled="reportdata.length == 0" />
                                </download-excel>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="form-group row">
                        <div class="col-md-1">
                            <download-excel :data="excel" name="CustomerBalanceReport.xls">
                                <input type="button" class="btn btn-block btn-sm btn-success" value="XLS"
                                    :disabled="reportdata.length == 0" />
                            </download-excel>
                        </div>

                        <div class="col-md-10"></div>
                    </div> -->
                </form>
                <!-- alarm list summary here -->
                <!-- <datatable v-if="!loading" v-bind="$data" /> -->
                <!-- <datatable class="table-scroll" v-if="!loading" v-bind="$data" :data="reportdata" /> -->
                <div class="table-responsive"
                    :style="(reportdata.length > 0) ? { maxHeight: '500px', overflowY: 'auto' } : {}">
                    <table class="table table-striped table-hover table-bordered text-center table-sm"
                        style="color: #194894">
                        <thead>
                            <tr>
                                <th>{{ $t("Sr_No") }}</th>
                                <th>{{ $t("Customer_Number") }}</th>
                                <th class="text-left">{{ $t("Customer_Name") }}</th>
                                <th>{{ $t("Customer_Type") }}</th>
                                <th>{{ $t("Currency") }}</th>
                                <th>{{ $t("Credit_Left") }}</th>
                                <th style="display: none;">{{ $t("Credit_Left") }}</th>

                            </tr>
                        </thead>
                        <tbody>
                            <tr v-if="tableLoading">
                                <td colspan="15"><strong>{{ $t("Loading_data...") }} </strong></td>
                            </tr>
                            <tr v-else-if="reportdata.length === 0">
                                <td class="text-center" colspan="10">({{ $t("No_Data") }})</td>
                            </tr>
                            <tr v-else v-for="(list, index) in reportdata" :key="list.id">
                                <td>{{ index + 1 }}</td>
                                <td>{{ list.customer_no }}</td>
                                <td class="text-left">{{ list.customer_name }}</td>
                                <td>{{ list.customer_type }}</td>
                                <td v-if="list.payment_currency == 1">ZMW</td>
                                <td v-else-if="list.payment_currency == 2">USD</td>
                                <td v-else-if="list.payment_currency == 3">RWF</td>
                                <td v-else>RS</td>
                                <!-- If No Currency Available In Customer_Details table then we are taking it as 'RS'-->
                                <!-- <td>{{ list.credit_left }}</td> -->
                                <td>{{ Number(list.credit_left).toLocaleString() }}</td>
                                <td style="display: none;">{{ list.credit_notused }}</td>


                                <!-- <td>
                                    <div :class="(list.EntryType) == 'Credit' ? 'bg-success' : 'bg-danger'"
                                        style="color: white">
                                        {{ list.EntryType }}
                                    </div>
                                </td> -->
                                <!-- :class="(list.EntryType) == 'Credit' ? 'bg-success' : 'bg-danger'"
                                    style="color: white"> -->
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
export default {
    data() {
        return {
            page_head: {
                name: "Customer Balance Report",
            },
            options: {
                // format: "YYYY-MM-DD hh:mm",
                format: "YYYY-MM-DD HH:mm", // 24hours
                useCurrent: true,
            },
            tblClass: "table-bordered",
            tblStyle: "color:#194894",
            total: 0,
            query: {},
            Pagination: false,
            HeaderSettings: false,
            headerprops: {
                headername: "Customer Balance Report",
                issummary: true,
                isadd_icon: false,
                isrestore_icon: false,
            },
        };
    },
    created() {
        this.fetchcustomer()
            .then(() => { })
            .catch((error) => {
                this.$awn.warning(error);
                this.$router.push({ name: "unauthorize" });
            });
        var d1 = {
            Cust_Id: -1
        };
        this.fetchdata(d1);
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("CustomerBalanceIndex", [
            "formLoading",
            "tableLoading",
            "para",
            "customer",
            "reportdata",
            "excel",
            "user"
        ]),
    },
    methods: {
        ...mapActions("CustomerBalanceIndex", [
            "resetstate",
            "fetchcustomer",
            "fetchdata",
            "setcustomer",
        ]),
        updatecustomer(value) {
            this.setcustomer(value);
        },
        submitForm() {
            this.fetchdata().then(response => {
                // this.$awn.success(response);
            })
                .catch((error) => {
                    this.$awn.warning(error);
                });
        },
    },
};
</script>
