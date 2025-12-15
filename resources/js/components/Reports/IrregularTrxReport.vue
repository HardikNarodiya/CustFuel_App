<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <div class="card-body">
                <form @submit.prevent="submitForm" class="form-horizontal">
                    <div class="card-body">
                        <div class="form-group row position-relative">
                            <!-- 🔄 Spinner Overlay -->
                            <div v-if="formLoading"
                                class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                                style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                                <i class="fa fa-refresh mr-3" :class="{ 'fa-spin': formLoading }"></i>
                                <strong>{{ $t("Please_Wait...") }}</strong>
                            </div>
                            <div class="form-group row w-100">
                                <label class="col-sm-1 col-form-label">{{ $t("Plant_Code") }}</label>
                                <div class="col-md-3">
                                    <v-select name="Site_Id" label="Site_Name" @input="updateSite" :value="para.Site_Id"
                                        :reduce="(Site_Id) => Site_Id.Site_Id" :options="sitelist">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!para.Site_Id" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                            </div>
                            <div class="form-group row w-100">
                                <label class="col-sm-1 col-form-label">Start Date</label>
                                <div class="col-md-2">
                                    <date-picker id="Start_Date" :value="para.Start_Date" @input="updateSdate"
                                        :config="optiondate" style="text-align: center;" required
                                        autocomplete="off"></date-picker>
                                </div>
                                <div class="col-md-1">
                                    <date-picker id="Start_Time" :value="para.Start_Time" @input="updateStime"
                                        :config="optiontime" style="text-align: center;" required
                                        autocomplete="off"></date-picker>
                                </div>
                                <!-- <div class="col-md-1"></div> -->
                                <label class="col-sm-1 col-form-label">End Date</label>
                                <div class="col-md-2">
                                    <date-picker id="End_Date" :value="para.End_Date" @input="updateEdate"
                                        :config="optiondate" style="text-align: center;" required
                                        autocomplete="off"></date-picker>
                                </div>
                                <div class="col-md-1">
                                    <date-picker id="End_Time" :value="para.End_Time" @input="updateEtime"
                                        :config="optiontime" style="text-align: center;" required
                                        autocomplete="off"></date-picker>
                                </div>
                                <div class="offset-md-3 col-md-1">
                                    <vue-button-spinner class="btn btn-primary btn-block btn-sm"
                                        :isLoading="tableLoading" :disabled="tableLoading">
                                        <template v-if="!tableLoading">Go</template>
                                        <template v-if="tableLoading">Wait...</template>
                                    </vue-button-spinner>
                                </div>
                            </div>


                            <div class="form-group row w-100">
                                <div class="col-md-1">
                                    <download-excel :data="excel" name="IrregularTransactionReport.xls">
                                        <input :disabled="transactions.length == 0 || tableLoading" type="button"
                                            class="btn btn-block btn-sm btn-success" value="XLS" />
                                    </download-excel>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                <!-- transactions Summary Here -->
                <!-- <datatable v-if="!loading" v-bind="$data" /> -->
                <div class="table-responsive"
                    :style="(transactions.length > 0) ? { maxHeight: '650px', overflowY: 'auto' } : {}">
                    <table id="table1"
                        class="table table-bordered datatable_fake_class table-striped table-hover table-sm text-center"
                        style="color: #194894">
                        <thead>
                            <tr>
                                <th>{{ $t("Plant_Code") }}</th>
                                <th>{{ $t("Plant_Name") }}</th>
                                <th>{{ $t("Trx_Date") }}</th>
                                <th>{{ $t("Pump_No") }}</th>
                                <th>{{ $t("Nozzle_No") }}</th>
                                <th>{{ $t("Product_Name") }}</th>
                                <th>{{ $t("Start_Tot.") }}</th>
                                <th>{{ $t("End_Tot.") }}</th>
                                <th>{{ $t("Difference") }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-if="tableLoading">
                                <td colspan="25"><strong>{{ $t("Loading_data...") }} </strong></td>
                            </tr>
                            <tr v-else-if="transactions.length == 0">
                                <td colspan="25" align="center" style="background-color: #efefef;">
                                    ({{ $t("No_Data") }})
                                </td>
                            </tr>
                            <tr v-else v-for="(data, index) in transactions">
                                <td><strong>{{ data.Site_Id }}</strong></td>
                                <td>{{ data.Site_Name }}</td>
                                <td class="text-nowrap">{{ data.Transaction_Date }}</td>
                                <td>{{ data.Pump_No }}</td>
                                <td>{{ data.Nozzle_No }}</td>
                                <td>{{ data.Product_Name }}</td>
                                <td>{{ data.TodayStartTotalizer }}</td>
                                <td>{{ data.PreviusEndTotalizer }}</td>
                                <td><strong>{{ data.diffrenceTotalizer }}</strong></td>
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
import jsPDF from "jspdf";
import "jspdf-autotable";
// import orderBy from "lodash/orderBy";
// const purify = o => JSON.parse(JSON.stringify(o)); // purify data
export default {
    data() {
        return {
            page_head: {
                name: "Irregular Transaction Report"
            },
            optiondate: {
                format: "YYYY-MM-DD", // 24hours
                useCurrent: true
                // format: "YYYY-MM-DD hh:mm", // 12hours
            },
            optiontime: {
                format: "HH:mm", // 24hours
                useCurrent: true
                // format: "YYYY-MM-DD hh:mm", // 12hours
            },
            tblClass: "table-bordered",
            tblStyle: "color:#194894",
            pageSizeOptions: [5, 10, 15, 20],
            columns: [
                { title: "Site Id", field: "Site_Id" },
                { title: "Site Name", field: "Site_Name" },
                { title: "Transaction Date", field: "Transaction_Date" },
                { title: "Pump No", field: "Pump_No" },
                { title: "Start Totalizer", field: "TodayStartTotalizer" },
                { title: "End Totalizer", field: "PreviusEndTotalizer" },
                { title: "Diffrence", field: "diffrenceTotalizer" }
            ],
            data: [],
            total: 0,
            query: {},
            Pagination: false,
            HeaderSettings: false,
            page: 1,
            headerprops: {
                headername: "Irregular Transactions Report",
                issummary: true,
                isadd_icon: false,
                isrestore_icon: false
            },
        };
    },

    created() {
        this.setCurrentDate();
        this.calculateOneMonthAgoDate();
        this.fetchautosites()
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
        ...mapGetters("IrregularTrxReportIndex", [
            "formLoading",
            "tableLoading",
            "para",
            "sitelist",
            "transactions",
            "excel",
            "Role_Id"
        ])
    },
    methods: {
        ...mapActions("IrregularTrxReportIndex", [
            "resetstate",
            "fetchautosites",
            "fetchtrxdata",
            "setSiteId",
            "setSdate",
            "setStime",
            "setEtime",
            "setEdate",
            "setCurrentDate",
            "calculateOneMonthAgoDate"
        ]),
        updateSite(value) {
            this.setSiteId(value);
        },
        updateSdate(value) {
            this.setSdate(value);
        },
        updateStime(value) {
            this.setStime(value);
        },
        updateEdate(value) {
            this.setEdate(value);
        },
        updateEtime(value) {
            this.setEtime(value);
        },
        submitForm() {
            this.fetchtrxdata();
        },
    }
};
</script>
<style>
.table-scroll {
    height: 570px;
    overflow: auto;
    margin-top: 20px;
}

th {
    top: -1px;
    position: sticky;
    background: #ffffff;
    /* color: black; */
    z-index: 10;
}
</style>
