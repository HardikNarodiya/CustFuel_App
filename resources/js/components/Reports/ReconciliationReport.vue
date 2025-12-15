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
                            <div class="form-group row w-100">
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
                                <!-- when need to add day wise then remove display none -->
                                <label class="col-sm-2 col-form-label" style="display: none;">Detail</label>
                                <div class="col-md-4" style="display: none;">
                                    <v-select name="Type" label="Type_Name" @input="updateType" :value="para.Type_Id"
                                        :reduce="Type => Type.Type_Id" :options="dayshift">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!para.Type_Id" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>

                                <label class="col-sm-2 col-form-label">{{ $t("Report_Type") }}</label>
                                <div class="col-md-2">
                                    <v-select name="Product" label="Product" @input="updatereporttype"
                                        :value="para.ReportType" :reduce="(Product) => Product.ReportType"
                                        :options="reporttype">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" v-bind="attributes" v-on="events" />
                                        </template>
                                    </v-select>
                                </div>

                                <label v-if="para.ReportType == 1" class="col-sm-1 col-form-label">{{ $t("Product")
                                }}</label>
                                <div v-if="para.ReportType == 1" class="col-md-2">
                                    <v-select name="ProName" label="Product_Name" @input="updateproduct"
                                        :value="para.Product_Name" :reduce="(Product) => Product"
                                        :options="productlist">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" v-bind="attributes" v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                            </div>


                            <div class="form-group row w-100">
                                <label class="col-sm-2 col-form-label">{{ $t("Start_Date") }}</label>
                                <div class="col-md-3">
                                    <date-picker id="Start_Date" :value="para.Start_Date" @input="updateSdate"
                                        :config="options" required autocomplete="off"></date-picker>
                                </div>
                                <!-- <div class="col-md-1"></div> -->
                                <label class="col-sm-2 col-form-label">{{ $t("End_Date") }}</label>
                                <div class="col-md-3">
                                    <date-picker id="End_Date" :value="para.End_Date" @input="updateEdate"
                                        :config="options" required autocomplete="off"></date-picker>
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
                <!-- <div class="table-responsive">
                    <datatable v-if="!loading" v-bind="$data" :data="reconciliationlist"
                        :columns="para.ReportType == 1 ? columns : columnswithoutProduct" />
                </div> -->
                <div class="table-responsive" style="max-height: 500px; overflow: auto;">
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
                                <td :colspan="para.ReportType == 1 ? 16 : 15"><strong>{{ $t("Loading_data...") }}
                                    </strong></td>
                            </tr>

                            <!-- No Data State -->
                            <tr v-else-if="reconciliationlist.length === 0">
                                <td :colspan="para.ReportType == 1 ? 16 : 15" style="background-color: #efefef;">({{
                                    $t("No_Data") }})
                                </td>
                            </tr>

                            <!-- Data Rows -->
                            <tr v-else v-for="(data, index) in reconciliationlist" :key="index">
                                <td>{{ data.Site_Id }}</td>
                                <td>{{ data.Shift_Id }}</td>
                                <td v-if="para.ReportType == 1">{{ data.Product_Name }}</td>
                                <td>{{ data.Open_Time }}</td>
                                <td>{{ data.Close_Time }}</td>
                                <td>{{ data.Opening_Stock }}</td>
                                <td>{{ data.Receipt }}</td>
                                <td>0.00</td>
                                <td>{{ data.Transaction_Sale }}</td>
                                <td v-if="para.ReportType == 1">{{ data.Open_Book_Stock }}</td>
                                <td>{{ para.ReportType == 1 ? data.Dip_sale : data.Dip_sale_old }}</td>
                                <td>{{ data.Close_Stock }}</td>
                                <td>{{ data.Variation }}</td>
                                <td>{{ data.Accum_Short }}</td>
                                <td>{{ data.Accum_Sale }}</td>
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
                name: "Reconciliation Report"
            },
            options: {
                format: "YYYY-MM-DD", // 24hours
                useCurrent: true
            },
            tblClass: "table-bordered",
            tblStyle: "color:#194894",
            columns: [
                { title: "PlantCode", field: "Site_Id" },
                { title: "Shift Id", field: "Shift_Id" },
                { title: "Product", field: "Product_Name" },
                { title: "Open Time", field: "Open_Time" },
                { title: "Close Time", field: "Close_Time" },
                { title: "Open Stock", field: "Opening_Stock" },
                { title: "Offloaded Stock", field: "Receipt" },
                { title: "Stock Transfer", field: "0.00" },
                { title: "DaySales", field: "Transaction_Sale" },
                { title: "Book Stock", field: "Dip_sale" },
                { title: "CumBook Stock", field: "Cuml_Bookstock" },
                { title: "Close Stock", field: "Close_Stock" },
                { title: "Day Short", field: "Variation" },
                { title: "Accum. Short", field: "Accum_Short" },
                { title: "Accum. Sale", field: "Accum_Sale" },
                { title: "Short(%)", field: "Short" },
            ],
            columnswithoutProduct: [
                { title: "Rocode", field: "Site_Id" },
                { title: "Shift Id", field: "Shift_Id" },
                { title: "Open Time", field: "Open_Time" },
                { title: "Close Time", field: "Close_Time" },
                { title: "Open Stock", field: "Opening_Stock" },
                { title: "Offloaded Stock", field: "Receipt" },
                { title: "Stock Transfer", field: "0.00" },
                { title: "DaySales", field: "Transaction_Sale" },
                { title: "Book Stock", field: "Dip_sale" },
                { title: "CumBook Stock", field: "Cuml_Bookstock" },
                { title: "Close Stock", field: "Close_Stock" },
                { title: "Day Short", field: "Variation" },
                { title: "Accum. Short", field: "Accum_Short" },
                { title: "Accum. Sale", field: "Accum_Sale" },
                { title: "Short(%)", field: "Short" },
            ],
            total: 0,
            query: {},
            Pagination: false,
            HeaderSettings: false,
            headerprops: {
                headername: "Reconciliation Report",
                issummary: true,
                isadd_icon: false,
                isrestore_icon: false
            }
        };
    },
    created() {
        this.fetchsitedata()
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
        ...mapGetters("ReconciliationIndex", [
            "formLoading",
            "tableLoading",
            "loading",
            "para",
            "site",
            "excel",
            "reconciliationlist",
            "dayshift",
            "productlist",
            "reporttype"
        ])
    },
    methods: {
        ...mapActions("ReconciliationIndex", [
            "resetstate",
            "fetchsitedata",
            "fetchdata",
            "setSdate",
            "setEdate",
            "setSiteId",
            "setType",
            "setreporttype",
            "setproduct"
        ]),
        updateSdate(value) {
            this.setSdate(value);
        },
        updateEdate(value) {
            this.setEdate(value);
        },
        updatereporttype(value) {
            // set Column according to Shift and Day 
            if (this.para.Type_Id != null) {
                if (this.para.Type_Id == 2) {
                    this.columns[1].title = "Shift Id";
                    this.columns[1].field = "Shift_Id";
                } else {
                    this.columns[1].title = "Day";
                    this.columns[1].field = "Day_Id";
                }
            } else {
                this.columns[1].title = "Shift Id";
                this.columns[1].field = "Shift_Id";
            }
            this.setreporttype(value);
        },
        updateSite(items) {
            this.setSiteId(items);
        },
        updateproduct(items) {
            this.setproduct(items);
        },
        //currently not in use
        updateType(value) {
            // set Column according to Shift and Day 
            if (value == 2) {
                this.columnswithoutProduct[1].title = "Shift Id";
                this.columnswithoutProduct[1].field = "Shift_Id";
            } else {
                this.columnswithoutProduct[1].title = "Day";
                this.columnswithoutProduct[1].field = "Day_Id";
            }
            this.setType(value);
            this.para.ReportType != null ? this.updateproduct(this.para.ReportType) : this.updateproduct(null);
        },
        submitForm() {
            this.fetchdata();
        }
    }
};
</script>
