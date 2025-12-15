<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <div class="card-body">
                <!-- Full screen loader -->
                <!-- <loadingoverlay-component v-if="loading"></loadingoverlay-component> -->
                <form @submit.prevent="submitForm" class="form-horizontal">

                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">{{ $t("Select_Date") }}</label>
                        <div class="col-md-3">
                            <date-picker id="Date" :value="para.Date" @input="updatedate" :config="options" required
                                autocomplete="off"></date-picker>
                        </div>
                        <div class="col-md-1">
                            <vue-button-spinner class="btn btn-primary btn-block btn-sm" :isLoading="tableLoading"
                                :disabled="tableLoading">
                                <template v-if="!tableLoading">{{ $t("Go") }}</template>
                                <template v-if="tableLoading">{{ $t("Wait...") }}</template>
                            </vue-button-spinner>
                        </div>
                        <div class="col-md-1">
                            <download-excel :data="excel" name="DailySalesSummaryReport.xls">
                                <input type="button" class="btn btn-block btn-sm btn-success" value="XLS"
                                    :disabled="reportdata.length == 0" />
                            </download-excel>
                        </div>
                    </div>
                </form>
                <div class="table-responsive">
                    <table class="table table-striped table-hover table-bordered text-center table-sm"
                        style="color: #194894">
                        <thead>
                            <tr>
                                <th>{{ $t("Sr_No") }}</th>
                                <th>{{ $t("Plant_Code") }}</th>
                                <th>{{ $t("Plant_Name") }}</th>
                                <th>{{ $t("Daily") }}</th>
                                <th>{{ $t("MTD") }}</th>
                                <th>{{ $t("Projected") }}</th>
                                <th>{{ $t("Target") }}</th>
                                <th>{{ $t("Achieved(%)") }}</th> <!--  Calculation -> (mtd/targer)*100 -->
                                <th>{{ $t("Petrol_Accume_Short") }}</th>
                                <th>{{ $t("Petrol_Accume_Sale") }}</th>
                                <!--Accume Shorts are derived from month reconcilation report[exact same] -->
                                <th>{{ $t("Diesel_Accume_Short") }}</th>
                                <th>{{ $t("Diesel_Accume_Sale") }}</th>
                                <th>{{ $t("Total_Short") }}</th>
                                <th>{{ $t("Short(%)") }}</th><!-- (Total Short/MTD)*100-->
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-if="tableLoading">
                                <td colspan="15"><strong>{{ $t("Loading_data...") }} </strong></td>
                            </tr>
                            <tr v-else-if="reportdata.length === 0">
                                <td class="text-center" colspan="15">({{ $t("No_Data") }})</td>
                            </tr>
                            <tr v-else v-for="(list, index) in reportdata" :key="list.id">
                                <td>{{ index + 1 }}</td>
                                <td>{{ list.Site_Id }}</td>
                                <td>{{ list.Site_Name }}</td>
                                <!-- <td>{{ list.daily }}</td> -->
                                <td>{{ isNaN(parseFloat(list.daily)) ? '' :
                                    parseFloat(list.daily).toLocaleString('en-US', {
                                        minimumFractionDigits: 2, maximumFractionDigits: 2
                                    }) }}</td>
                                <!-- <td>{{ list.mtd }}</td> -->
                                <td>{{ isNaN(parseFloat(list.mtd)) ? '' :
                                    parseFloat(list.mtd).toLocaleString('en-US', {
                                        minimumFractionDigits: 2, maximumFractionDigits: 2
                                    }) }}</td>
                                <!-- <td>{{ list.projected }}</td> -->
                                <td>{{ isNaN(parseFloat(list.projected)) ? '' :
                                    parseFloat(list.projected).toLocaleString('en-US', {
                                        minimumFractionDigits: 2, maximumFractionDigits: 2
                                    }) }}</td>
                                <!-- <td>{{ list.target }}</td> -->
                                <td>{{ isNaN(parseFloat(list.target)) ? '' :
                                    parseFloat(list.target).toLocaleString('en-US', {
                                        minimumFractionDigits: 2, maximumFractionDigits: 2
                                    }) }}</td>
                                <td>{{ list.achieve }}</td>
                                <!-- <td>{{ list.Petrol_Accumeshort }}</td> -->
                                <td>{{ isNaN(parseFloat(list.Petrol_Accumeshort)) ? '' :
                                    parseFloat(list.Petrol_Accumeshort).toLocaleString('en-US', {
                                        minimumFractionDigits: 2, maximumFractionDigits: 2
                                    }) }}</td>
                                <!-- <td>{{ list.Petrol_Accumesale }}</td> -->
                                <td>{{ isNaN(parseFloat(list.Petrol_Accumesale)) ? '' :
                                    parseFloat(list.Petrol_Accumesale).toLocaleString('en-US', {
                                        minimumFractionDigits: 2, maximumFractionDigits: 2
                                    }) }}</td>
                                <!-- <td>{{ list.Diesel_Accumeshort }}</td> -->
                                <td>{{ isNaN(parseFloat(list.Diesel_Accumeshort)) ? '' :
                                    parseFloat(list.Diesel_Accumeshort).toLocaleString('en-US', {
                                        minimumFractionDigits: 2, maximumFractionDigits: 2
                                    }) }}</td>
                                <!-- <td>{{ list.Diesel_Accumesale }}</td> -->
                                <td>{{ isNaN(parseFloat(list.Diesel_Accumesale)) ? '' :
                                    parseFloat(list.Diesel_Accumesale).toLocaleString('en-US', {
                                        minimumFractionDigits: 2, maximumFractionDigits: 2
                                    }) }}</td>
                                <!-- <td>{{ (parseFloat(list.Petrol_Accumeshort || 0) + parseFloat(list.Diesel_Accumeshort ||
                                    0)).toFixed(2) }}</td> -->
                                <td>{{
                                    (parseFloat(list.Petrol_Accumeshort || 0) + parseFloat(list.Diesel_Accumeshort ||
                                        0))
                                        .toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })
                                }}</td>
                                <td>
                                    {{ (parseFloat(list.mtd) > 0
                                        ? ((parseFloat(list.Petrol_Accumeshort || 0) + parseFloat(list.Diesel_Accumeshort ||
                                            0)) / parseFloat(list.mtd) * 100).toFixed(2) : '0.00') }}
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
                name: "Daily Sales Summary Report"
            },
            options: {
                // format: "YYYY-MM-DD hh:mm",
                format: "YYYY-MM-DD", // 24hours
                useCurrent: true
            },
            tblClass: "table-bordered",
            tblStyle: "color:#194894",
            total: 0,
            query: {},
            Pagination: false,
            HeaderSettings: false,
            headerprops: {
                headername: "Daily Sales Summary Report",
                issummary: true,
                isadd_icon: false,
                isrestore_icon: false
            }
        };
    },
    created() {
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("DailySalesSummary", ["tableLoading", "para", "reportdata", "excel"])
    },
    methods: {
        ...mapActions("DailySalesSummary", [
            "resetstate",
            "setdate",
            "fetchdata",
        ]),
        updatedate(value) {
            this.setdate(value);
        },
        submitForm() {
            this.fetchdata();
        }
    }
};
</script>
