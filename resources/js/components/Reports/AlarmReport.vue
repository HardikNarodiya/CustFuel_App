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
                                <strong> {{ $t("Please_Wait...") }}</strong>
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
                                <label class="col-sm-2 col-form-label">{{ $t("RO_Code") }}</label>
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
                            </div>
                        </div>
                    </div>
                </form>
                <!-- alarm list summary here -->
                <!-- <datatable v-if="!loading" v-bind="$data" /> -->
                <!-- <div class="table-responsive">
                    <datatable v-if="!loading" v-bind="$data" :data="alarmlist" />
                </div> -->

                <div class="table-responsive">
                    <table id="table1"
                        class="table table-bordered datatable_fake_class table-striped table-hover table-sm text-center"
                        style="color: #194894">
                        <thead>
                            <tr>
                                <th>{{ $t("Alarm_Id") }}</th>
                                <th>{{ $t("Occurrence_Time") }}</th>
                                <th>{{ $t("Normalize_Time") }}</th>
                                <th>{{ $t("Acknowledge_Time") }}</th>
                                <th>{{ $t("Priority") }}</th>
                                <th>{{ $t("Device") }}</th>
                                <th>{{ $t("Discription") }}</th>
                                <th>{{ $t("HOS_Received_Date") }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-if="tableLoading">
                                <td colspan="15"><strong>{{ $t("Loading_data...") }} </strong></td>
                            </tr>
                            <tr v-else-if="alarmlist.length == 0">
                                <td colspan="15" align="center" style="background-color: #efefef;">({{ $t("No_Data") }})
                                </td>
                            </tr>
                            <tr v-else v-for="(data, index) in alarmlist">
                                <td>{{ data.Alarm_Id }}</td>
                                <td>{{ data.Date }}</td>
                                <td>{{ data.Clear_Time }}</td>
                                <td>{{ data.ACK_Time }}</td>
                                <td>{{ data.Priority }}</td>
                                <td>{{ data.DeviceType }}</td>
                                <td>{{ data.Discription }}</td>
                                <td>{{ data.ReceivedDate }}</td>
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
// import orderBy from "lodash/orderBy";
// const purify = o => JSON.parse(JSON.stringify(o)); // purify data
export default {
    data() {
        return {
            page_head: {
                name: "Alarm Report"
            },
            options: {
                // format: "YYYY-MM-DD hh:mm",
                format: "YYYY-MM-DD HH:mm", // 24hours
                useCurrent: true
            },
            tblClass: "table-bordered",
            tblStyle: "color:#194894",
            // columns: [
            //     { title: "Alarm Id", field: "Alarm_Id" },
            //     { title: "Occurrence Time", field: "Date" },
            //     { title: "Normalize Time", field: "Clear_Time" },
            //     { title: "Acknowledge Time", field: "ACK_Time" },
            //     { title: "Priority", field: "Priority" },
            //     { title: "Device", field: "DeviceType" },
            //     { title: "Discription", field: "Discription" },
            //     { title: "HOS Received Date", field: "ReceivedDate" }
            // ],
            total: 0,
            query: {},
            Pagination: false,
            HeaderSettings: false,
            headerprops: {
                headername: "Alarm Report",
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
        ...mapGetters("AlarmIndex", [
            "formLoading",
            "tableLoading",
            "para",
            "site",
            "alarmlist"
        ])
    },
    methods: {
        ...mapActions("AlarmIndex", [
            "resetstate",
            "fetchsitedata",
            "fetchdata",
            "setSdate",
            "setEdate",
            "setSiteId",
        ]),
        updateSdate(value) {
            this.setSdate(value);
        },
        updateEdate(value) {
            this.setEdate(value);
        },
        updateSite(value) {
            this.setSiteId(value);
        },
        submitForm() {
            this.fetchdata();
        }
    }
};
</script>
