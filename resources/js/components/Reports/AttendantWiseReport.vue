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
                                        :reduce="Site_Id => Site_Id" :options="site">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!para.Site_Id" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>

                                <label class="col-sm-2 col-form-label">{{ $t("Attendant") }}</label>
                                <div class="col-md-3">
                                    <v-select name="Attendant" label="First_Name" @input="updateAttendant"
                                        :reduce="attendant => attendant" :options="attendantlist">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" v-bind="attributes" v-on="events" />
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
                                    <download-excel :data="excel" name="AttendantWiseReport.xls">
                                        <input type="button" class="btn btn-block btn-sm btn-success" value="XLS"
                                            :disabled="record.length == 0" />
                                    </download-excel>
                                </div>
                            </div>

                            <!-- <div class="form-group row w-100">
                                <div class="col-md-1">
                                    <download-excel :data="excel" name="AttendantWiseReport.xls">
                                        <input type="button" class="btn btn-block btn-sm btn-success" value="XLS"
                                            :disabled="record.length == 0" />
                                    </download-excel>
                                </div>
                                <div class="col-md-7"></div>
                                <div class="offset-md-3 col-md-1">
                                    <vue-button-spinner class="btn btn-primary btn-block btn-sm" :isLoading="tableLoading"
                                        :disabled="tableLoading">
                                        <template v-if="!tableLoading">Go</template>
                                        <template v-if="tableLoading">Wait...</template>
                                    </vue-button-spinner>
                                </div>
                            </div> -->
                        </div>

                        <div class="table-responsive">
                            <table id="table1"
                                class="table table-bordered datatable_fake_class table-striped table-hover table-sm text-center"
                                style="color: #194894">
                                <thead>
                                    <tr>
                                        <th>{{ $t("Date") }}</th>
                                        <th>{{ $t("Station_Name") }}</th>
                                        <th>{{ $t("Attendant_Name") }}</th>
                                        <th>{{ $t("Shift") }}</th>
                                        <th>{{ $t("Total_Sales(Ltrs)") }}</th>
                                        <th>{{ $t("Credit_Sales(Ltrs)") }}</th>
                                        <th>{{ $t("Cash_Sales(Ltrs)") }}</th>
                                        <th>{{ $t("Cash_Amount(Value)") }}</th>
                                        <!-- <th>Total Sales(Value)</th> -->
                                        <th>{{ $t("Cash_Collected") }}</th>
                                        <th>{{ $t("Expected_Cash") }}</th>
                                        <th>{{ $t("Shortage") }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-if="tableLoading">
                                        <td colspan="15"><strong>{{ $t("Loading_data...") }} </strong></td>
                                    </tr>
                                    <tr v-else-if="record.length == 0">
                                        <td colspan="15" align="center" style="background-color: #efefef;">({{
                                            $t("No_Data") }})
                                        </td>
                                    </tr>
                                    <tr v-else v-for="(data, index) in record">
                                        <td>{{ data.Date }}</td>
                                        <td> {{ data.Site_Name }}</td>
                                        <td> {{ data.Attendant_Name }}</td>
                                        <td> {{ data.Shift_Name }}</td>
                                        <!-- <td> {{ data.Attendant_Volume }}</td> -->
                                        <td>{{ isNaN(parseFloat(data.Attendant_Volume)) ? '' :
                                            parseFloat(data.Attendant_Volume).toLocaleString('en-US', {
                                                minimumFractionDigits: 2, maximumFractionDigits: 2
                                            }) }}</td>
                                        <!-- <td>{{ data.credit_sale }}</td> -->
                                        <td>{{ isNaN(parseFloat(data.credit_sale)) ? '' :
                                            parseFloat(data.credit_sale).toLocaleString('en-US', {
                                                minimumFractionDigits: 2, maximumFractionDigits: 2
                                            }) }}</td>
                                        <!-- <td>{{ data.cash_sale }}</td> -->
                                        <td>{{ isNaN(parseFloat(data.cash_sale)) ? '' :
                                            parseFloat(data.cash_sale).toLocaleString('en-US', {
                                                minimumFractionDigits: 2, maximumFractionDigits: 2
                                            }) }}</td>
                                        <td>{{ Number(data.cash_amount).toLocaleString() }}</td>
                                        <!-- <td> {{ data.Attendant_Amount }}</td> -->
                                        <td>{{ Number(data.Cash_Collected).toLocaleString() }}</td>
                                        <td>{{ Number(data.cash_amount).toLocaleString() }}</td>
                                        <td>{{ Number((data.cash_amount || 0) - (data.Cash_Collected ||
                                            0)).toLocaleString({
                                                minimumFractionDigits: 2, maximumFractionDigits: 2
                                            }) }}</td>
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
// import orderBy from "lodash/orderBy";
// const purify = o => JSON.parse(JSON.stringify(o)); // purify data
export default {
    data() {
        return {
            page_head: {
                name: "Attendant Wise Report"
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
            HeaderSettings: false,
            headerprops: {
                headername: "Attendant Wise Report",
                issummary: true,
                isadd_icon: false,
                isrestore_icon: false
            }
        }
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
        ...mapGetters("AttendantWiseReport", [
            "formLoading",
            "tableLoading",
            "para",
            "site",
            "attendantlist",
            "record",
            "excel"
        ])
    },
    methods: {
        ...mapActions("AttendantWiseReport", [
            "resetstate",
            "fetchsitedata",
            "fetchdata",
            "setSdate",
            "setEdate",
            "setSiteId",
            "setAttendant"
        ]),
        updateSdate(value) {
            this.setSdate(value);
        },
        updateEdate(value) {
            this.setEdate(value);
        },
        updateSite(items) {
            this.setSiteId(items);
        },
        updateAttendant(items) {
            this.setAttendant(items);
        },
        submitForm() {
            this.fetchdata();
        }
    }
}
</script>