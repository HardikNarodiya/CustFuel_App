<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <div class="card-body">
                <!-- Full screen loader -->
                <loadingoverlay-component v-if="loading"></loadingoverlay-component>
                <!-- Simple loader -->
                <!-- <loadingtable-component v-if="loading"></loadingtable-component> -->
                <form @submit.prevent="submitForm" class="form-horizontal">
                    <div class="card-body">
                        <div class="form-group row">
                            <label class="col-sm-1 col-form-label">State</label>
                            <div class="col-md-2">
                                <v-select name="Division" label="Division_Name" @input="updateDivision"
                                    :value="para.Division_Id" :reduce="Division => Division.id" :options="division">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!para.Division_Id" v-bind="attributes"
                                            v-on="events" />
                                    </template>
                                </v-select>
                            </div>
                            <div class="col-md-1"></div>
                            <label class="col-sm-1 col-form-label">District</label>
                            <div class="col-md-2">
                                <v-select name="Subdivision" label="District_Name" @input="updateSubdivision"
                                    :value="para.District_Id" :reduce="Subdivision => Subdivision.id"
                                    :options="subdivision">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!para.District_Id" v-bind="attributes"
                                            v-on="events" />
                                    </template>
                                </v-select>
                            </div>
                            <div class="col-md-1"></div>
                            <label class="col-sm-1 col-form-label">Report type</label>
                            <div class="col-md-2">
                                <v-select name="reporttype" label="name" @input="updateReporttype" :value="para.Report_Type"
                                    :reduce="reporttype => reporttype.type" :options="type">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!para.Report_Type" v-bind="attributes"
                                            v-on="events" />
                                    </template>
                                </v-select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-1 col-form-label">{{ $t("Start_Date") }}</label>
                            <div class="col-md-2">
                                <date-picker id="Start_Date" :value="para.Start_Date" @input="updateSdate" :config="options"
                                    required autocomplete="off"></date-picker>
                            </div>
                            <div class="col-md-1"></div>
                            <label class="col-sm-1 col-form-label">{{ $t("End_Date") }}</label>
                            <div class="col-md-2">
                                <date-picker id="End_Date" :value="para.End_Date" @input="updateEdate" :config="options"
                                    required autocomplete="off"></date-picker>
                            </div>
                            <div class="offset-md-3 col-md-1">
                                <vue-button-spinner class="btn btn-primary btn-block btn-sm" :isLoading="loading"
                                    :disabled="loading">
                                    <template v-if="!loading">Go</template>
                                    <template v-if="loading">Wait...</template>
                                </vue-button-spinner>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-md-1">
                            <download-excel :data="excel" name="Receipt Report.xls">
                                <input type="button" class="btn btn-block btn-sm btn-success" value="XLS" />
                            </download-excel>
                        </div>
                        <!--  -->
                    </div>
                    <div class="col-md-10"></div>
                </form>
                <!-- data list summary here -->
                <!-- <datatable v-if="!loading" v-bind="$data" :data="datalist" /> -->

                <table id="table1" class="table table-bordered" v-if="para.Report_Type == 1">
                    <thead>
                        <tr>
                            <th>RO Code</th>
                            <th>RO Name</th>
                            <th>Date</th>
                            <th>Invoice Qty(Ltrs)</th>
                            <th>Actual Qty(Ltrs)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="data in datalist" :key="data.id">
                            <td>{{ data.Site_Id }}</td>
                            <td>{{ data.Site_Name }}</td>
                            <td>{{ data.delivery_date }}</td>
                            <td>{{ data.invoice_qty }}</td>
                            <td>{{ data.actual_qty }}</td>
                        </tr>
                    </tbody>
                </table>
                <table id="table1" class="table table-bordered" v-else>
                    <thead>
                        <tr>
                            <th>RO Code</th>
                            <th>RO Name</th>
                            <th>Month</th>
                            <th>Invoice Qty(Ltrs)</th>
                            <th>Actual Qty(Ltrs)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="data in datalist" :key="data.id">
                            <td>{{ data.Site_Id }}</td>
                            <td>{{ data.Site_Name }}</td>
                            <td>{{ data.delivery_month }}</td>
                            <td>{{ data.invoice_qty }}</td>
                            <td>{{ data.actual_qty }}</td>
                        </tr>
                    </tbody>
                </table>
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
                name: "Division Wise Receipt Report"
            },
            options: {
                // format: "YYYY-MM-DD hh:mm",
                format: "YYYY-MM-DD HH:mm", // 24hours
                useCurrent: true
            },
            headerprops: {
                headername: "Division Wise Receipt Report",
                issummary: true,
                isadd_icon: false,
                isrestore_icon: false
            }
        };
    },
    created() {
        this.fetchdivisiondata()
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
        ...mapGetters("DivReceiptReportIndex", [
            "loading",
            "para",
            "division",
            "subdivision",
            "datalist",
            "type",
            "excel"
        ])
    },
    methods: {
        ...mapActions("DivReceiptReportIndex", [
            "resetstate",
            "fetchdivisiondata",
            "fetchdata",
            "setSdate",
            "setEdate",
            "setDivisionId",
            "setSubdivId",
            "setReporttype"
        ]),
        updateSdate(value) {
            this.setSdate(value);
        },
        updateEdate(value) {
            this.setEdate(value);
        },
        updateDivision(value) {
            this.setDivisionId(value);
        },
        updateSubdivision(value) {
            this.setSubdivId(value);
        },
        updateReporttype(value) {
            this.setReporttype(value);
        },
        submitForm() {
            this.fetchdata();
        }
    }
};
</script>
