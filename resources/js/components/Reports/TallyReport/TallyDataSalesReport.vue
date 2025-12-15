<!-- TALLY NEW REPORT (Fetch data from direct trx table) -->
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
                                <!-- Division as country -->
                                <label class="col-sm-2 col-form-label">Country</label>
                                <div class="col-md-3">
                                    <v-select name="Division" label="Division_Name" @input="updateDivision"
                                        :value="para.Division_Id" :reduce="Division => Division.id" :options="division">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!para.Division_Id" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                                <!-- Rocode as Plant Code -->
                                <label class="col-sm-2 col-form-label">{{ $t("Plant_Code") }}</label>
                                <div class="col-md-3">
                                    <v-select name="Site_Id" label="Site_Name" @input="updateSite" :value="para.Site_Id"
                                        :reduce="Site_Id => Site_Id.Site_Id" :options="site">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!para.Site_Id" v-bind="attributes"
                                                v-on="events" />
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
                                    <download-excel :data="excel" name="TallySalesReport.xls">
                                        <input type="button" class="btn btn-block btn-sm btn-success" value="XLS"
                                            :disabled="recordlist.length == 0" />
                                    </download-excel>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                <!-- Tally Report Data -->
                <div class="table-responsive"
                    :style="(recordlist.length > 0) ? { maxHeight: '650px', overflowY: 'auto' } : {}">
                    <table id="table1"
                        class="table table-bordered datatable_fake_class table-striped table-hover table-sm"
                        style="color: #194894">
                        <thead>
                            <tr>
                                <th>{{ $t("Inv_Date") }}</th>
                                <th>{{ $t("Inv_No") }}</th>
                                <th>{{ $t("Reference_No") }}.</th>
                                <th>{{ $t("VOUCHER_TYPE") }}</th>
                                <th>{{ $t("Sales_Ledger") }}</th>
                                <th>{{ $t("Party_Name") }}</th>
                                <th>{{ $t("SKU_Name") }}</th>
                                <th>{{ $t("Godown") }}</th>
                                <th>{{ $t("Qty") }}</th>
                                <th>{{ $t("Base_Price") }}</th>
                                <th>{{ $t("Amount") }}</th>
                                <th>{{ $t("VAT") }}</th>
                                <th>{{ $t("Grand_total") }}</th>
                                <th>{{ $t("NARRATION") }}</th>
                                <!-- <th>shift</th> -->
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-if="tableLoading">
                                <td colspan="15" align="center"><strong>{{ $t("Loading_data...") }} </strong></td>
                            </tr>
                            <tr v-else-if="recordlist.length == 0">
                                <td colspan="26" align="center" style="background-color: #efefef;">
                                    ({{ $t("No_Data") }})
                                </td>
                            </tr>
                            <tr v-else v-for="(data, index) in recordlist" :key="data.id">
                                <td class="text-nowrap">{{ data.Inv_Date }}</td>
                                <td class="text-nowrap">{{ data.Inv_No }}</td>
                                <td class="text-nowrap">{{ data.Reference_No }}</td>
                                <td class="text-nowrap">{{ Edit(data.Voucher_Type) }}</td>
                                <td class="text-nowrap">{{ data.Sales_Ledger }}</td>
                                <td class="text-nowrap">{{ data.Party_Name }}</td>
                                <td class="text-nowrap">{{ Edit(data.SKU_Name) }}</td>
                                <td class="text-nowrap">{{ data.Godown }}</td>
                                <!-- <td class="text-nowrap">{{ data.Qty }}</td> -->
                                <td class="text-nowrap">{{ isNaN(parseFloat(data.Qty)) ? '' :
                                    parseFloat(data.Qty).toLocaleString('en-US', {
                                        minimumFractionDigits: 2, maximumFractionDigits: 2
                                    }) }}</td>
                                <td class="text-nowrap">{{ data.Base_Price }}</td>
                                <td class="text-nowrap">{{ Number(data.Amount).toLocaleString() }}</td>
                                <td class="text-nowrap">{{ Number(data.VAT).toLocaleString() }}</td>
                                <td class="text-nowrap">{{ Number(data.Grand_total).toLocaleString() }}</td>
                                <td class="text-nowrap">{{ data.NARRATION }}</td>
                                <!-- <td>{{ data.Shift }}</td> -->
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
            options: {
                format: "YYYY-MM-DD", // 24hours
                useCurrent: true
                // format: "YYYY-MM-DD hh:mm", // 12hours
            },

            page_head: {
                name: "Tally Sales Report"
            },
            headerprops: {
                headername: "Tally Sales Report",
                issummary: false
            },

            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: "Set"
            }
        };
    },
    watch: {
        'para.Start_Date': function (newStart) {
            // this.validateDateRange(); //temp close
        },
        'para.End_Date': function (newEnd) {
            // this.validateDateRange(); //temp close
        }
    },
    created() {
        this.fetchdevisiondata().then(() => { })
            .catch(error => {
                this.$awn.warning(error);
                this.$router.push({ name: "unauthorize" });
            });
        // this.fetchsitedata()
        //     .then(() => { })
        //     .catch(error => {
        //         this.$awn.warning(error);
        //         this.$router.push({ name: "unauthorize" });
        //     });
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("TallySalesReportIndex", [
            "formLoading",
            "tableLoading",
            "para",
            "site",
            "excel",
            "division",
            "recordlist"
        ]),


    },
    methods: {
        ...mapActions("TallySalesReportIndex", [
            "resetstate",
            "fetchdevisiondata",
            "setDivisionId",
            "fetchsitedata",
            "FetchTallySalesData",
            "setSiteId",
            "setSdate",
            "setEdate"
        ]),
        Edit(value) {
            const Data = value.replace(/&nbsp;/g, ' ');
            return Data;
        },
        updateDivision(value) {
            this.setDivisionId(value);
        },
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
            const Sdate = this.para.Start_Date;
            const Edate = this.para.End_Date;
            const start = new Date(Sdate);
            const end = new Date(Edate);

            // Calculate the difference in milliseconds
            const diffTime = end - start;

            // Convert milliseconds to days
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

            // if (diffDays > 7) {
            //     this.$awn.warning('Date range cannot exceed 1 week');
            //     return;
            //     // console.log('Date range cannot exceed 1 week');
            //     // this.updateSdate(Sdate);
            //     // this.updateEdate(maxEnd);
            // }
            // if (this.para.Site_Id.length == 0) {
            //     return this.$awn.warning('Please Select Plant');
            // }
            this.FetchTallySalesData();
        },
        validateDateRange() {
            const currentDate = new Date().toISOString().split('T')[0];
            const Sdate = this.para.Start_Date;
            const Edate = this.para.End_Date;
            let maxEnd = new Date(Sdate);
            maxEnd.setDate(maxEnd.getDate() + 7); // Limit End_Date to 30 days ahead
            if (Sdate > Edate) {
                // this.$awn.warning('Start Date Can not Be Greater Than End Date');
                this.updateSdate(Sdate);
                this.updateEdate(maxEnd);
            }
            const start = new Date(Sdate);
            const end = new Date(Edate);

            // Calculate the difference in milliseconds
            const diffTime = end - start;

            // Convert milliseconds to days
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

            if (diffDays > 7) {
                this.$awn.warning('Date range cannot exceed 1 week');
                // console.log('Date range cannot exceed 1 week');
                this.updateSdate(Sdate);
                this.updateEdate(maxEnd);
            }
        }
    }
};
</script>