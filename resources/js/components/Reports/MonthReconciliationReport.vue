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
                                <strong>{{ $t("Please_Wait...") }}</strong>
                            </div>
                            <div class="form-group row w-100">
                                <!-- Division as country -->
                                <label class="col-sm-2 col-form-label">{{ $t("Country") }}</label>
                                <div class="col-md-3">
                                    <v-select name="Division" label="Division_Name" @input="updateDivision"
                                        :value="para.Division_Id" :reduce="Division => Division.id" :options="division">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!para.Division_Id" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                                <label class="col-sm-2 col-form-label">{{ $t("Plant_Code") }}</label>
                                <div class="col-md-3">
                                    <v-select name="Site_Id" label="Site_Name" @input="updateSite" :value="para.Site_Id"
                                        :reduce="Site_Id => Site_Id" :options="site">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!para.Site_Id" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                            </div>
                            <div class="form-group row w-100">
                                <label class="col-sm-2 col-form-label">{{ $t("Month") }}</label>
                                <div class="col-md-3">
                                    <v-select name="selectedMonth" label="Month" @input="updateMonth"
                                        :value="para.Month" :reduce="(month) => month" :options="monthList">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" v-bind="attributes" v-on="events"
                                                :required="!para.Month" />
                                        </template>
                                    </v-select>
                                </div>

                                <!-- PRODUCT-->
                                <label class="col-sm-2 col-form-label">{{ $t("Product") }}</label>
                                <div class="col-md-3">
                                    <v-select name="ProName" label="Product_Name" @input="updateproduct"
                                        :value="para.Product_Name" :reduce="(Product) => Product" :options="productlist"
                                        required>
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" v-bind="attributes" v-on="events"
                                                :required="!para.Product_Name" />
                                            <!-- :required="!para.Product_Name" -->
                                        </template>
                                    </v-select>
                                </div>
                                <div class="col-md-1">
                                    <vue-button-spinner class="btn btn-primary btn-block btn-sm"
                                        :isLoading="tableLoading" :disabled="tableLoading">
                                        <template v-if="!tableLoading">{{ $t("Go") }}</template>
                                        <template v-if="tableLoading">{{ $t("Wait...") }}</template>
                                    </vue-button-spinner>
                                </div>
                                <div class="col-md-1">
                                    <download-excel :data="excel" name="ReconciliationReport.xls">
                                        <input type="button" class="btn btn-block btn-sm btn-success" value="XLS"
                                            :disabled="reconciliationlist.length == 0" />
                                    </download-excel>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                <!-- Reconciliation data list summary here -->
                <!-- <datatable v-if="!loading" v-bind="$data" /> -->
                <!-- <div class="table-responsive" style=" height: 500px; overflow: auto;">
                    <datatable v-if="!loading" v-bind="$data" :data="reconciliationlist"
                        :columns="para.ReportType == 1 ? columns : columnswithoutProduct" />
                </div> -->
                <div class="table-responsive"
                    :style="(reconciliationlist.length > 0) ? { maxHeight: '650px', overflowY: 'auto' } : {}">
                    <table class="table table-bordered table-striped table-hover table-sm text-center"
                        style="color: #194894">
                        <thead>
                            <tr>
                                <th>{{ $t("Plant_Code") }}</th>
                                <th>{{ $t("Shift_Id") }}</th>
                                <th v-if="para.ReportType == 1">{{ $t("Product") }}</th>
                                <th>{{ $t("Open_Time") }}</th>
                                <th>{{ $t("Close_Time") }}</th>
                                <th>{{ $t("Physical_Open_Stock") }}</th>
                                <th>{{ $t("Offloaded_Stock") }}</th>
                                <th>{{ $t("Stock_Transfer") }}</th>
                                <th>{{ $t("DaySales") }}</th>
                                <th v-if="para.ReportType == 1">{{ $t("Open_Book_Stock") }}</th>
                                <th>{{ $t("Close_Book_Stock") }}</th>
                                <th>{{ $t("Physical_Close_Stock") }}</th>
                                <th>{{ $t("Accum._Short") }}</th>
                                <th>{{ $t("Day_Short") }}</th>
                                <th>{{ $t("Accum._Sale") }}</th>
                                <th>{{ $t("Short(%)") }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Loading State -->
                            <tr v-if="tableLoading">
                                <td :colspan="para.ReportType == 1 ? 16 : 15">
                                    <strong>{{ $t("Loading_data...") }}</strong>
                                </td>
                            </tr>

                            <!-- No Data State -->
                            <tr v-else-if="reconciliationlist.length === 0">
                                <td :colspan="para.ReportType == 1 ? 16 : 15" style="background-color: #efefef;">
                                    ({{ $t("No_Data") }})
                                </td>
                            </tr>

                            <!-- Data Rows -->
                            <tr v-else v-for="(data, index) in reconciliationlist" :key="index">
                                <td>{{ data.Site_Id }}</td>
                                <td>{{ data.Shift_Id }}</td>
                                <td v-if="para.ReportType == 1">{{ data.Product_Name }}</td>
                                <td>{{ data.Open_Time }}</td>
                                <td>{{ data.Close_Time }}</td>
                                <!-- <td>{{ data.Opening_Stock }}</td> -->
                                <td>{{ isNaN(parseFloat(data.Opening_Stock)) ? '' :
                                    parseFloat(data.Opening_Stock).toLocaleString('en-US', {
                                        minimumFractionDigits: 2, maximumFractionDigits: 2
                                    }) }}</td>
                                <!-- <td>{{ data.Receipt }}</td> -->
                                <td>{{ isNaN(parseFloat(data.Receipt)) ? '' :
                                    parseFloat(data.Receipt).toLocaleString('en-US', {
                                        minimumFractionDigits: 2, maximumFractionDigits: 2
                                    }) }}</td>
                                <td>0.00</td>
                                <!-- <td>{{ data.Transaction_Sale }}</td> -->
                                <td>{{ isNaN(parseFloat(data.Transaction_Sale)) ? '' :
                                    parseFloat(data.Transaction_Sale).toLocaleString('en-US', {
                                        minimumFractionDigits: 2, maximumFractionDigits: 2
                                    }) }}</td>
                                <!-- <td v-if="para.ReportType == 1">{{ data.Open_Book_Stock }}</td> -->
                                <td v-if="para.ReportType == 1">{{ isNaN(parseFloat(data.Open_Book_Stock)) ? '' :
                                    parseFloat(data.Open_Book_Stock).toLocaleString('en-US', {
                                        minimumFractionDigits: 2, maximumFractionDigits: 2
                                    }) }}</td>
                                <td>{{ para.ReportType == 1 ? data.Dip_sale : data.Dip_sale_old }}</td>
                                <!-- <td>{{ data.Close_Stock }}</td> -->
                                <td>{{ isNaN(parseFloat(data.Close_Stock)) ? '' :
                                    parseFloat(data.Close_Stock).toLocaleString('en-US', {
                                        minimumFractionDigits: 2, maximumFractionDigits: 2
                                    }) }}</td>
                                <!-- <td>{{ data.Variation }}</td> -->
                                <td>{{ isNaN(parseFloat(data.Variation)) ? '' :
                                    parseFloat(data.Variation).toLocaleString('en-US', {
                                        minimumFractionDigits: 2, maximumFractionDigits: 2
                                    }) }}</td>
                                <!-- <td>{{ data.Accum_Short }}</td> -->
                                <td>{{ isNaN(parseFloat(data.Accum_Short)) ? '' :
                                    parseFloat(data.Accum_Short).toLocaleString('en-US', {
                                        minimumFractionDigits: 2, maximumFractionDigits: 2
                                    }) }}</td>
                                <!-- <td>{{ data.Accum_Sale }}</td> -->
                                <td>{{ isNaN(parseFloat(data.Accum_Sale)) ? '' :
                                    parseFloat(data.Accum_Sale).toLocaleString('en-US', {
                                        minimumFractionDigits: 2, maximumFractionDigits: 2
                                    }) }}</td>
                                <td>{{ data.Short }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
// INCOMPLETE
import { mapGetters, mapActions } from "vuex";
// import orderBy from "lodash/orderBy";
// const purify = o => JSON.parse(JSON.stringify(o)); // purify data
export default {
    data() {
        return {
            page_head: {
                name: "Month Reconciliation Report"
            },
            options: {
                format: "YYYY-MM-DD", // 24hours
                useCurrent: true
            },
            tblClass: "table-bordered",
            tblStyle: "color:#194894",
            columns: [
                { title: "Plantcode", field: "Site_Id" },
                { title: "Shift Id", field: "Shift_Id" },
                { title: "Product", field: "Product_Name" },
                { title: "Open Time", field: "Open_Time" },
                { title: "Close Time", field: "Close_Time" },
                { title: "Physical Open Stock", field: "Opening_Stock" },
                { title: "Offloaded Stock", field: "Receipt" },
                { title: "Stock Transfer", field: "0.00" },
                { title: "DaySales", field: "Transaction_Sale" },
                { title: "Open Book Stock", field: "Open_Book_Stock" },
                { title: "Close Book Stock", field: "Dip_sale" }, // Book Stock (old name)
                // { title: "Close Book Stock", field: "Dip_sale_old" },
                { title: "Physical Close Stock", field: "Close_Stock" },
                { title: "Accum. Short", field: "Variation" },
                { title: "Day Short", field: "Accum_Short" },
                { title: "Accum. Sale", field: "Accum_Sale" },
                { title: "Short(%)", field: "Short" },

            ],
            columnswithoutProduct: [
                { title: "Plantcode", field: "Site_Id" },
                { title: "Shift Id", field: "Shift_Id" },
                { title: "Open Time", field: "Open_Time" },
                { title: "Close Time", field: "Close_Time" },
                { title: "Physical Open Stock", field: "Opening_Stock" },
                { title: "Offloaded Stock", field: "Receipt" },
                { title: "Stock Transfer", field: "0.00" },
                { title: "DaySales", field: "Transaction_Sale" },
                { title: "Book Stock", field: "Dip_sale" },
                { title: "Close Book Stock", field: "Dip_sale_old" },
                { title: "Physical Close Stock", field: "Close_Stock" },
                { title: "Accum. Short", field: "Variation" },
                { title: "Day Short", field: "Accum_Short" },
                { title: "Accum. Sale", field: "Accum_Sale" },
                { title: "Short(%)", field: "Short" },
            ],
            total: 0,
            query: {},
            Pagination: false,
            HeaderSettings: false,
            headerprops: {
                headername: "Month Reconciliation Report",
                issummary: true,
                isadd_icon: false,
                isrestore_icon: false
            },
            monthList: []
        };
    },
    created() {
        this.generateMonthList();
        this.fetchdevisiondata().then(() => { })
            .catch(error => {
                this.$awn.warning(error);
                this.$router.push({ name: "unauthorize" });
            });
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("MonthReconciliationIndex", [
            "formLoading",
            "tableLoading",
            "fetchsitedata",
            "para",
            "site",
            "excel",
            "reconciliationlist",
            "dayshift",
            "productlist",
            "reporttype",
            "division",
        ])
    },
    methods: {
        ...mapActions("MonthReconciliationIndex", [
            "resetstate",
            // "fetchsitedata",
            "fetchdevisiondata",
            "fetchdata",
            "setSdate",
            "setEdate",
            "setSiteId",
            "setType",
            "setreporttype",
            "setproduct",
            "setMonth",
            "setDivisionId"
        ]),
        generateMonthList() {
            let months = [
                "Jan", "Feb", "Mar", "Apr", "May", "Jun",
                "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
            ];

            let currentDate = new Date();
            let monthList = new Set(); // Use Set to avoid duplicate values

            for (let i = 0; i < 6; i++) { // Last 5 months + current month
                let year = currentDate.getFullYear();
                let monthIndex = currentDate.getMonth(); // 0-based index

                monthList.add(`${months[monthIndex]} ${year}`);

                // Move to the previous month safely
                currentDate.setMonth(currentDate.getMonth() - 1);
                currentDate.setDate(1); // Reset to the first day to avoid date overflow issues
            }

            this.monthList = Array.from(monthList); // Convert Set to Array
        },

        updateDivision(value) {
            this.setDivisionId(value);
        },
        updateMonth(selected) {
            this.setMonth(selected);
        },
        updateSdate(value) {
            this.setSdate(value);
        },
        updateEdate(value) {
            this.setEdate(value);
        },
        updateSite(items) {
            this.setSiteId(items);
        },
        updateproduct(items) {
            this.setproduct(items);
        },
        submitForm() {
            this.fetchdata();
        }
    }
};
</script>
