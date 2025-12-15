<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <div class="card-body">
                <form @submit.prevent="submitForm" class="form-horizontal">
                    <div class="card-body">
                        <!-- <div class="form-group row"> -->
                        <div class="form-group row position-relative">
                            <!-- 🔄 Spinner Overlay -->
                            <div v-if="formLoading"
                                class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                                style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                                <i class="fa fa-refresh mr-3" :class="{ 'fa-spin': formLoading }"></i>
                                <strong>{{ $t("Please_Wait...") }}</strong>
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
                                <div class="col-md-2"></div>
                                <div class="col-md-1">
                                    <vue-button-spinner class="btn btn-primary btn-block btn-sm"
                                        :isLoading="tableLoading" :disabled="tableLoading">
                                        <template v-if="!tableLoading">{{ $t("Go") }}</template>
                                        <template v-if="tableLoading">{{ $t("Wait...") }}</template>
                                    </vue-button-spinner>
                                </div>
                                <div class="col-md-1">
                                    <download-excel :data="excel" name="AuditTrailsReport.xls">
                                        <input type="button" class="btn btn-block btn-sm btn-success" value="XLS"
                                            :disabled="reportdata.length == 0 || tableLoading" />
                                    </download-excel>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                <!-- Data show in table -->
                <!-- <div class="table-responsive"> -->
                <pagination v-if="!tableLoading" :data="Object.assign({}, reportdata)"
                    @pagination-change-page="submitForm" :limit="2">
                </pagination>
                <div class="table-responsive"
                    :style="(reportdata?.data.length > 0) ? { maxHeight: '650px', overflowY: 'auto' } : {}">
                    <!-- <datatable v-if="!loading" v-bind="$data" :data="transactions.data" /> -->
                    <!-- <datatable v-if="!loading" v-bind="$data" :data="reportdata.data" /> -->
                    <!-- </div> -->
                    <table class="table table-striped table-hover table-bordered  text-center table-sm"
                        style="color: #194894">
                        <thead>
                            <tr>
                                <th>{{ $t("Plant_Code") }}</th>
                                <th>{{ $t("Module") }}</th>
                                <th>{{ $t("Operation") }}</th>
                                <th>{{ $t("Old_value") }}</th>
                                <th>{{ $t("New_Value") }}</th>
                                <th>{{ $t("Created_By") }}</th>
                                <th>{{ $t("Created_Date") }}</th>
                            </tr>
                        </thead>
                        <tbody>

                            <tr v-if="tableLoading">
                                <td colspan="15"><strong>{{ $t("Loading_data...") }} </strong></td>
                            </tr>
                            <tr v-else-if="reportdata.length === 0">
                                <td class="text-center" colspan="10">({{ $t("No_Data") }})</td>
                            </tr>
                            <!-- <pagination v-if="!tableLoading" :data="Object.assign({}, reportdata)"
                                @pagination-change-page="submitForm" :limit="2">
                            </pagination> -->
                            <tr v-else v-for="(list, index) in reportdata.data" :key="list.id">
                                <td>{{ list.Site_Id }}</td>
                                <td>{{ list.Module }}</td>
                                <td>{{ list.Operation }}</td>
                                <td>{{ list.Old_Value }}</td>
                                <td>{{ list.New_Value }}</td>
                                <td>{{ list.Created_By }}</td>
                                <td>{{ list.Created_Date }}</td>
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
                name: this.$t("Audit_Trails_Report"),
            },
            options: {
                // format: "YYYY-MM-DD hh:mm",
                format: "YYYY-MM-DD HH:mm", // 24hours
                useCurrent: true,
            },
            tblClass: "table-bordered",
            tblStyle: "color:#194894",
            // columns: [
            //     { title: "Ro Code", field: "Site_Id" },
            //     { title: "Module", field: "Module" },
            //     { title: "Operation", field: "Operation" },
            //     { title: "Old Value", field: "Old_Value" },
            //     { title: "New Value", field: "New_Value" },
            //     { title: "Created By", field: "Created_By" },
            //     { title: "Created Date", field: "Created_Date" }
            // ],
            data: [],
            total: 0,
            query: {},
            Pagination: false,
            HeaderSettings: false,
            headerprops: {
                headername: this.$t("Audit_Trails_Report"),
                issummary: true,
                isadd_icon: false,
                isrestore_icon: false,
            },
        };
    },
    created() {
        if (!this.reportdata.data) this.reportdata.data = [];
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
        ...mapGetters("AuditTrailsIndex", [
            "formLoading",
            "tableLoading",
            "site",
            "para",
            "reportdata",
            "excel",
        ]),
    },
    methods: {
        ...mapActions("AuditTrailsIndex", [
            "resetstate",
            "fetchsitedata",
            "fetchdata",
            "setSiteId",
            "setSdate",
            "setEdate",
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
        submitForm(page) {
            if (typeof page === "undefined") {
                page = 1;
            }
            this.fetchdata(page)
                .then(response => { })
                .catch((error) => {
                    this.$awn.warning(error);
                });
        },
    },
};
</script>
