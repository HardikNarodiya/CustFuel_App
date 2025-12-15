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
                            </div>
                            <div class="form-group row w-100">
                                <label class="col-sm-2 col-form-label">{{ $t("Plant_Code") }}</label>
                                <div class="col-md-3">
                                    <v-select name="Site_Id" label="Site_Name" @input="updateSite" :value="para.Site_Id"
                                        :reduce="(Site_Id) => ({ Sid: Site_Id.Sid, Site_Id: Site_Id.Site_Id })"
                                        :options="site">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!para.Site_Id" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                                <div class="col-md-2"></div>

                                <div class="col-md-1">
                                    <vue-button-spinner class="btn btn-primary btn-block btn-sm"
                                        :isLoading="tableLoading" :disabled="tableLoading">
                                        <template v-if="!tableLoading">{{ $t("Go") }}</template>
                                        <template v-if="tableLoading">{{ $t("Wait...") }}</template>
                                    </vue-button-spinner>
                                </div>
                                <div class="col-md-1">
                                    <download-excel :data="excel" name="ShiftEndReport.xls">
                                        <input type="button" class="btn btn-block btn-sm btn-success" value="XLS"
                                            :disabled="reportdata.length == 0" />
                                    </download-excel>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                <!-- alarm list summary here -->
                <!-- <datatable v-if="!loading" v-bind="$data" /> -->
                <!-- <datatable class="table-scroll" v-if="!loading" v-bind="$data" :data="reportdata" /> -->
                <div class="table-responsive"
                    :style="(reportdata.length > 0) ? { maxHeight: '650px', overflowY: 'auto' } : {}">
                    <table class="table table-striped table-hover table-bordered  text-center table-sm"
                        style="color: #194894">
                        <thead>
                            <tr>
                                <th>{{ $t("Plant_Code") }}</th>
                                <th>{{ $t("Shift_Id") }}</th>
                                <th>{{ $t("Shift_No") }}</th>
                                <th>{{ $t("Open_Time") }}</th>
                                <th>{{ $t("Close_Time") }}</th>
                                <th>{{ $t("Pump") }}</th>
                                <th>{{ $t("Tank") }}</th>
                                <th>{{ $t("Credit") }}</th>
                                <th>{{ $t("Card") }}</th>
                                <th>{{ $t("Offloadings") }}</th>
                                <th>{{ $t("Total_Cash") }}</th>
                                <th>{{ $t("Total_Sale") }}</th>
                                <th>{{ $t("Actual_Deposit") }}</th>
                                <th>{{ $t("Status") }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-if="tableLoading">
                                <td colspan="15"><strong>{{ $t("Loading_data...") }} </strong></td>
                            </tr>
                            <tr v-else-if="reportdata.length === 0">
                                <td class="text-center" colspan="20">({{ $t("No_Data") }})</td>
                            </tr>
                            <tr v-else v-for="(list, index) in reportdata" :key="list.id">
                                <td>{{ list.Site_Id }}</td>
                                <td>{{ list.Shift_Id }}</td>
                                <td>{{ list.Shift_No }}</td>
                                <td>{{ list.Open_Time }}</td>
                                <td>{{ (list.Close_Time) }}</td>
                                <td>{{ (list.pump_cnt) }}</td>
                                <td>{{ (list.tank_cnt) }}</td>
                                <td>{{ (list.credit_sale) }}</td>
                                <td>{{ (list.card_sale) }}</td>
                                <td>{{ (list.delivery_count) }}</td>
                                <!-- <td>{{ (list.cash_sale) }}</td> -->
                                 <td>{{ Number(list.cash_sale).toLocaleString() }}</td>
                                <!-- <td>{{ (list.total_sale) }}</td> -->
                                  <td>{{ isNaN(parseFloat(list.total_sale)) ? '' :
                                    parseFloat(list.total_sale).toLocaleString('en-US', {
                                        minimumFractionDigits: 2, maximumFractionDigits: 2
                                    }) }}</td>
                                <!-- <td>{{ (list.deposit_slip_amount) }}</td> -->
                                 <td>{{ Number(list.deposit_slip_amount).toLocaleString() }}</td>
                                <td :class="list.ShiftStatus == 1 ? 'text-success' : 'text-danger'">
                                    <strong>{{ (list.ShiftStatus == 1 ? 'Completed' : 'Pending') }}</strong>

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
export default {
    data() {
        return {
            page_head: {
                name: this.$t("Shift_End_Report"),
            },
            options: {
                // format: "YYYY-MM-DD hh:mm",
                format: "YYYY-MM-DD HH:mm", // 24hours
                useCurrent: true,
            },
            tblClass: "table-bordered",
            tblStyle: "color:#194894",
            data: [],
            total: 0,
            query: {},
            Pagination: false,
            HeaderSettings: false,
            headerprops: {
                headername: this.$t("Shift_End_Report"),
                issummary: true,
                isadd_icon: false,
                isrestore_icon: false,
            },
        };
    },
    created() {
        this.fetchsitedata()
            .then(() => { })
            .catch((error) => {
                this.$awn.warning(error);
                this.$router.push({ name: "unauthorize" });
            });
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("ShiftEndReport", [
            "formLoading",
            "tableLoading",
            "para",
            "site",
            "reportdata",
            "excel",
            "user"
        ]),
    },
    methods: {
        ...mapActions("ShiftEndReport", [
            "resetstate",
            "fetchsitedata",
            "fetchdata",
            "setSdate",
            "setEdate",
            "setSiteId",
        ]),
        updateSite(value) {
            this.setSiteId(value);
        },
        updateSdate(value) {
            this.setSdate(value);
        },
        updateEdate(value) {
            this.setEdate(value);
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
