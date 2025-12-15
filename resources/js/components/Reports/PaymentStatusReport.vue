<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <div class="card-body">
                <!-- <loadingoverlay-component v-if="loading"></loadingoverlay-component> -->

                <form @submit.prevent="submitForm" class="form-horizontal">
                    <div class="card-body">
                        <!-- <div class="form-group row"> -->
                        <div class="form-group row position-relative">
                            <!-- 🔄 Spinner Overlay -->
                            <div v-if="formLoading"
                                class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                                style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                                <i class="fa fa-refresh mr-3" :class="{ 'fa-spin': formLoading }"></i>
                                <strong> {{ $t("Please_Wait...") }}</strong>
                            </div>
                            <div class="form-group row w-100">
                                <label class="col-sm-2 col-form-label">{{ $t("Start_Date") }}</label>
                                <div class="col-md-3">
                                    <date-picker id="Start_Date" :value="para.Start_Date" @input="updateSdate"
                                        :config="options" required autocomplete="off"></date-picker>
                                </div>
                                <label class="col-sm-2 col-form-label">{{ $t("End_Date") }}</label>
                                <div class="col-md-3">
                                    <date-picker id="End_Date" :value="para.End_Date" @input="updateEdate"
                                        :config="options" required autocomplete="off"></date-picker>
                                </div>
                            </div>

                            <div class="form-group row w-100">
                                <label class="col-sm-2 col-form-label">{{ $t("Customer") }}</label>
                                <div class="col-md-3">
                                    <v-select name="Cust_Id" label="Customer_Name" @input="updatecustomer"
                                        :value="para.Cust_Id" :reduce="(Cust_Id) => Cust_Id.Cust_Id"
                                        :options="customer">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!para.Cust_Id" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                                <div class="offset-md-2 col-md-1">
                                    <vue-button-spinner class="btn btn-primary btn-block btn-sm"
                                        :isLoading="tableLoading" :disabled="tableLoading">
                                        <template v-if="!tableLoading">{{ $t("Go") }}</template>
                                        <template v-if="tableLoading">{{ $t("Wait...") }}</template>
                                    </vue-button-spinner>
                                </div>
                                <div class="col-md-1">
                                    <download-excel :data="excel" name="PaymentStatusReport.xls">
                                        <input type="button" class="btn btn-block btn-sm btn-success" value="XLS"
                                            :disabled="record.length == 0" />
                                    </download-excel>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table id="table1"
                                class="table table-bordered datatable_fake_class table-striped table-hover table-sm text-center"
                                style="color: #194894">
                                <thead>
                                    <tr>
                                        <th>{{ $t("Date") }}</th>
                                        <th>{{ $t("Customer_No") }}</th>
                                        <th>{{ $t("Customer_Name") }}</th>
                                        <th>{{ $t("Amount_Paid") }}</th>
                                        <th>{{ $t("Ref_No") }}</th>
                                        <th>{{ $t("Payment_Date") }}</th>
                                        <th>{{ $t("Approved_By") }}</th>
                                        <th>{{ $t("Payment_Receipt") }}</th>
                                        <th>{{ $t("Approval_Status") }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-if="tableLoading">
                                        <td colspan="15"><strong>{{ $t("Loading_data...") }} </strong></td>
                                    </tr>
                                    <tr v-else-if="record.length === 0">
                                        <td colspan="15" align="center" style="background-color: #efefef;">({{
                                            $t("No_Data") }})</td>
                                    </tr>
                                    <tr v-else v-for="data in record" :key="data.id || data.Ref_No">
                                        <td>{{ data.Create_Date }}</td>
                                        <td>{{ data.Customer_No }}</td>
                                        <td>{{ data.Customer_Name }}</td>
                                        <td>{{ Number(data.Amount).toLocaleString() }}</td>
                                        <td>{{ data.Ref_No == 'null' ? '-' : data.Ref_No }}</td>
                                        <td>{{ data.Pay_Date }}</td>
                                        <td>{{ data.Modified_By }}</td>
                                        <td>
                                            <TdShowImage :row="data" />
                                        </td>
                                        <td>
                                            <div :class="data.Flag == 0 ? 'bg-danger' : 'bg-success'"
                                                style="color: white; text-align: center;">
                                                {{ data.Flag == 0 ? 'Pending' : 'Approved' }}
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script>
import { mapGetters, mapActions } from "vuex";
import TdShowImage from "../Extra/Comp/TdShowImage.vue";

export default {
    components: {
        TdShowImage,
    },
    data() {
        return {
            page_head: {
                name: "Payment Status Report"
            },
            options: {
                format: "YYYY-MM-DD",
                useCurrent: true
            },
            headerprops: {
                headername: "Payment Status Report",
                issummary: true,
                isadd_icon: false,
                isrestore_icon: false
            }
        };
    },
    created() {
        this.fetchcustomer().catch(error => {
            this.$awn.warning(error);
            this.$router.push({ name: "unauthorize" });
        });
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("PaymentStatusReport", [
            "formLoading",
            "tableLoading",
            "para",
            "customer",
            "record",
            "excel"
        ])
    },
    methods: {
        ...mapActions("PaymentStatusReport", [
            "resetstate",
            "fetchcustomer",
            "fetchdata",
            "setSdate",
            "setEdate",
            "setcustomer"
        ]),
        updateSdate(value) {
            this.setSdate(value);
        },
        updateEdate(value) {
            this.setEdate(value);
        },
        updatecustomer(value) {
            this.setcustomer(value);
        },
        submitForm() {
            this.fetchdata();
        }
    }
};
</script>
