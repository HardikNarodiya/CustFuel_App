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
                            <!-- <div class="col-md-1"></div> -->
                            <label class="col-sm-2 col-form-label">{{ $t("Select_Type") }}</label>
                            <div class="col-md-3">
                                <v-select name="Type_Name" label="Type_Name" @input="updatereporttype"
                                    :value="para.Type_Id" :reduce="Type_Name => Type_Name.Type_Id"
                                    :options="mastertype">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!para.Type_Id" v-bind="attributes"
                                            v-on="events" />
                                    </template>
                                </v-select>
                            </div>
                            <!-- <div class="col-md-1"></div> -->
                            <div class="col-md-1">
                                <vue-button-spinner class="btn btn-primary btn-block btn-sm" :isLoading="tableLoading"
                                    :disabled="tableLoading">
                                    <template v-if="!tableLoading">{{ $t("Go") }}</template>
                                    <template v-if="tableLoading">{{ $t("Wait...") }}</template>
                                </vue-button-spinner>
                            </div>
                        </div>
                    </div>
                </form>
                <!-- daily sales list summary here -->
                <!-- Dispenser Table -->
                <div class="table-responsive">
                    <table id="tableTank" class="table table-striped table-hover table-bordered table-sm text-center"
                        style="color: #194894" v-if="para.Type_Id == 1">
                        <thead>
                            <tr>
                                <th>{{ $t("Site_Id") }}</th>
                                <th>{{ $t("Dispenser_No") }}</th>
                                <th>{{ $t("Make") }}</th>
                                <th>{{ $t("Type") }}</th>
                                <th>{{ $t("Pump_No") }}</th>
                                <th>{{ $t("No._Of_Nozzle") }}</th>
                                <th>{{ $t("Physical_Address") }}</th>
                                <th>{{ $t("Loop_Id") }}</th>
                                <th>{{ $t("Module_Address") }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-if="tableLoading">
                                <td colspan="10"><strong>{{ $t("Loading_data...") }} </strong></td>
                            </tr>
                            <tr v-else-if="masterlist.length == 0 && para.Type_Id == 1">
                                <td colspan="10" align="center" style="background-color: #efefef;"> ({{ $t("No_Data")
                                }}) </td>
                            </tr>
                            <tr v-else v-for="data in masterlist" :key="data.id">
                                <td>{{ data.Site_Id }}</td>
                                <td>{{ data.DU_No }}</td>
                                <td>{{ data.Dispenser_Type }}</td>
                                <td>{{ data.Type }}</td>
                                <td>{{ data.Pump_No }}</td>
                                <td>{{ data.nzlcount }}</td>
                                <td>{{ data.Phy_Add }}</td>
                                <td>{{ data.Loop_Id }}</td>
                                <td>{{ data.Module_Address }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <!-- Tank Table -->
                <div class="table-responsive">
                    <table id="tableTank" class="table table-striped table-hover table-bordered table-sm text-center"
                        style="color: #194894" v-if="para.Type_Id == 2">
                        <thead>
                            <tr>
                                <th>{{ $t("Site_Id") }}</th>
                                <th>{{ $t("Tank_No") }}</th>
                                <th>{{ $t("Diameter") }}</th>
                                <th>{{ $t("Capacity") }}</th>
                                <th>{{ $t("Probe_Type") }}</th>
                                <th>{{ $t("Probe_Address") }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-if="tableLoading">
                                <td colspan="10"><strong>{{ $t("Loading_data...") }} </strong></td>
                            </tr>
                            <tr v-else-if="masterlist.length == 0 && para.Type_Id == 2">
                                <td colspan="10" align="center" style="background-color: #efefef;"> ({{ $t("No_Data")
                                }}) </td>
                            </tr>
                            <tr v-else v-for="data in masterlist" :key="data.id">
                                <td>{{ data.Site_Id }}</td>
                                <td>{{ data.Tank_No }}</td>
                                <td>{{ data.Tank_Dia }}</td>
                                <!-- <td>{{ data.Capacity }}</td> -->
                                <td>{{ isNaN(parseFloat(data.Capacity)) ? '' :
                                    parseFloat(data.Capacity).toLocaleString('en-US', {
                                        minimumFractionDigits: 2, maximumFractionDigits: 2
                                    }) }}</td>
                                <td>{{ data.Probe_Type }}</td>
                                <td>{{ data.Probe_Address }}</td>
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
                name: "Master Report"
            },
            headerprops: {
                headername: "Master Data Report",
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
        ...mapGetters("MasterReportIndex", [
            "formLoading",
            "tableLoading",
            "para",
            "site",
            "mastertype",
            "masterlist"
        ])
    },
    methods: {
        ...mapActions("MasterReportIndex", [
            "resetstate",
            "fetchsitedata",
            "fetchdata",
            "setSiteId",
            "setmastertype",
        ]),
        updateSite(value) {
            this.setSiteId(value);
        },
        updatereporttype(value) {
            this.setmastertype(value);
        },
        submitForm() {
            this.fetchdata();
        }
    }
};
</script>
