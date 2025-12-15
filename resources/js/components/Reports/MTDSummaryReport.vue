<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <div class="card-body">
                <form @submit.prevent="submitForm" class="form-horizontal">
                    <div class="form-group row position-relative">
                        <!-- 🔄 Spinner Overlay -->
                        <div v-if="formLoading"
                            class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                            style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                            <i class="fa fa-refresh mr-3" :class="{ 'fa-spin': formLoading }"></i>
                            <strong> {{ $t("Please_Wait...") }}</strong>
                        </div>
                        <!-- Division as country -->
                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>{{ $t("Country")
                        }}</label>
                        <div class="col-md-3">
                            <v-select name="Division" label="Division_Name" @input="updateDivision"
                                placeholder="Select Country" :value="para.Division_Id" :reduce="Division => Division.id"
                                :options="divisionlist">
                                <template #search="{ attributes, events }">
                                    <input class="vs__search" :required="!para.Division_Id" v-bind="attributes"
                                        v-on="events" />
                                </template>
                            </v-select>
                        </div>

                        <label class="col-sm-2 col-form-label">{{ $t("Select_Date") }}</label>
                        <div class="col-md-3">
                            <date-picker id="Date" :value="para.Date" @input="updatedate" :config="options" required
                                autocomplete="off"></date-picker>
                        </div>
                        <div class="col-md-1">
                            <!-- 'Go' button uses tableLoading -->
                            <vue-button-spinner class="btn btn-primary btn-block btn-sm" :isLoading="tableLoading"
                                :disabled="tableLoading">
                                <template v-if="!tableLoading">{{ $t("Go") }}</template>
                                <template v-else>{{ $t("Wait...") }}</template>
                            </vue-button-spinner>
                        </div>
                        <div class="col-md-1">
                            <download-excel :data="excel" name="MTDSummaryReport.xls">
                                <input type="button" class="btn btn-block btn-sm btn-success" value="XLS"
                                    :disabled="reportdata.length == 0" />
                            </download-excel>
                        </div>
                    </div>
                </form>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-striped text-center table-sm"
                        style="color: #194894">
                        <thead>
                            <tr>
                                <th rowspan="2">{{ $t("Customer_No") }}</th>
                                <th rowspan="2">{{ $t("Customer_Name") }}</th>
                                <th colspan="3">{{ $t("MTD_Sales_(ltr)") }}</th>
                                <th colspan="3">{{ $t("Without_VAT_Amount") }}</th>
                                <th colspan="3">{{ $t("With_VAT_Amount") }}</th>
                                <th colspan="2">{{ $t("Price/Ltr") }}</th>
                                <th colspan="2">{{ $t("Discount/Ltr") }}</th>
                            </tr>
                            <tr>
                                <th>Petrol</th>
                                <th>Diesel</th>
                                <th>Total</th>
                                <th>Petrol</th>
                                <th>Diesel</th>
                                <th>Total</th>
                                <th>Petrol</th>
                                <th>Diesel</th>
                                <th>Total</th>
                                <th>Petrol</th>
                                <th>Diesel</th>
                                <th>Petrol</th>
                                <th>Diesel</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-if="tableLoading">
                                <td colspan="15"><strong>{{ $t("Loading_data...") }} </strong></td>
                            </tr>
                            <tr v-else-if="reportdata.length === 0">
                                <td colspan="15">({{ $t("No_Data") }})</td>
                            </tr>
                            <tr v-else v-for="(list, index) in reportdata" :key="index">
                                <td>{{ list.Customer_No }}</td>
                                <td>{{ list.Customer_Name }}</td>

                                <!-- MTD Sales (ltr) -->
                                <!-- <td>{{ list.petrol_volume }}</td> -->
                                 <td>{{ isNaN(parseFloat(list.petrol_volume)) ? '' :
                                    parseFloat(list.petrol_volume).toLocaleString('en-US', {
                                        minimumFractionDigits: 2, maximumFractionDigits: 2
                                    }) }}</td>
                                <!-- <td>{{ list.diesel_volume }}</td> -->
                                 <td>{{ isNaN(parseFloat(list.diesel_volume)) ? '' :
                                    parseFloat(list.diesel_volume).toLocaleString('en-US', {
                                        minimumFractionDigits: 2, maximumFractionDigits: 2
                                    }) }}</td>
                                <!-- <td>{{ list.total_volume }}</td> -->
                                 <td>{{ isNaN(parseFloat(list.total_volume)) ? '' :
                                    parseFloat(list.total_volume).toLocaleString('en-US', {
                                        minimumFractionDigits: 2, maximumFractionDigits: 2
                                    }) }}</td>

                                <!-- Without VAT Amount -->
                                <td>{{ Number(list.petrol_amount1).toLocaleString() }}</td>
                                <td>{{ Number(list.diesel_amount1).toLocaleString() }}</td>
                                <td>{{ Number(list.total_amount1).toLocaleString() }}</td>

                                <!-- With VAT Amount -->
                                <td>{{ Number(list.petrol_amount).toLocaleString() }}</td>
                                <td>{{ Number(list.diesel_amount).toLocaleString() }}</td>
                                <td>{{ Number(list.total_amount).toLocaleString() }}</td>

                                <!-- Product Price/Ltr -->
                                <td>{{ list.petrol_price }}</td>
                                <td>{{ list.diesel_price }}</td>

                                <!-- Discount Price/Ltr -->
                                <td>{{ list.petrol_discount }}</td>
                                <td>{{ list.diesel_discount }}</td>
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
                name: "MTD Summary Report"
            },
            options: {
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
                headername: "MTD Summary Report",
                issummary: true,
                isadd_icon: false,
                isrestore_icon: false
            }
        };
    },
    created() {
        this.fetchCountry();
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("MTDSummaryReport", ["formLoading", "tableLoading", "para", "reportdata", "excel", "divisionlist"])
    },
    methods: {
        ...mapActions("MTDSummaryReport", [
            "resetstate",
            "setdate",
            "fetchdata",
            "fetchCountry",
            "setDivisionId",
        ]),
        updateDivision(value) {
            this.setDivisionId(value);
        },
        updatedate(value) {
            this.setdate(value);
        },
        submitForm() {
            this.fetchdata();
        }
    }
};
</script>
