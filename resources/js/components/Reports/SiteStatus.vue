<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    <strong> {{ $t("Status_Report") }}</strong>
                    <img src="/images/refresh-icon.jpg" class="pointer" alt="Relcon" style="width: 2%; float: right"
                        @click="ResetState" />
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive"
                    :style="(reportdata.length > 0) ? { maxHeight: '650px', overflowY: 'auto' } : {}">
                    <table id="table1" class="table table-striped table-hover table-bordered table-sm"
                        style="color: #194894">
                        <thead>
                            <tr>
                                <th class="text-center">{{ $t("Action") }}</th>
                                <th>{{ $t("Plant_Code") }}</th>
                                <th>{{ $t("Plant_Name") }}</th>
                                <th>{{ $t("Plant_Status") }}</th>
                                <th>{{ $t("Last_Connection") }}</th>
                                <th>{{ $t("Country") }}</th>
                                <!-- Division in database -->
                                <th>{{ $t("Location") }}</th>
                                <!-- District in database -->
                                <th>{{ $t("BOS_Version") }}</th>
                                <th>{{ $t("FCC_Version") }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Loading State -->
                            <tr v-if="tableLoading">
                                <td colspan="26" align="center"><strong> {{ $t("Loading_data...") }}</strong></td>
                            </tr>

                            <!-- No Data State -->
                            <tr v-else-if="reportdata.length == 0">
                                <td colspan="25" align="center" style="background-color: #efefef;">({{ $t("No_Data") }})
                                </td>
                            </tr>

                            <!-- Data Rows -->
                            <tr v-else v-for="data in reportdata" :key="data.id">
                                <td class="text-center">
                                    <router-link :to="{
                                        name: 'status.summary',
                                        params: { id: EncodeValue(data.id) }
                                    }" class="btn btn-info btn-sm" title="View Detail">
                                        <i class="fas fa-eye"></i>
                                    </router-link>
                                </td>

                                <td>{{ data.Site_Id }}</td>
                                <td>{{ data.Site_Name }}</td>
                                <td :class="data.Status_Class">
                                    <strong>{{ data.Site_Status }}</strong>
                                </td>
                                <td>{{ data.Last_Connection }}</td>
                                <td>{{ data.Division }}</td>
                                <td>{{ data.Subdivision }}</td>
                                <td>{{ data.BOS_Version }}</td>
                                <td>{{ data.FCC_Version }}</td>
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
                name: this.$t("Status_Report")
            },
            options: {
                format: "YYYY-MM-DD hh:mm",
                //   format: "YYYY-MM-DD HH:mm", // 24hours
                useCurrent: true
            },
            tblClass: "table-bordered",
            tblStyle: "color:#194894",
            columns: [
                { title: "Site Id", field: "Site_Id" },
                { title: "Site Name", field: "Site_Name" },
                { title: "Site Status", field: "Site_Status" },
                { title: "Last_Connection", field: "Last_Connection" },
                { title: "District", field: "Division" },
                { title: "State", field: "Subdivision" }
            ],
            total: 0,
            query: {},
            Pagination: false,
            HeaderSettings: false,
            headerprops: {
                headername: "Status Report",
                issummary: true,
                isadd_icon: false,
                isrestore_icon: false
            }
        };
    },
    created() {
        this.fetchdata()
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
        ...mapGetters("SiteStatusIndex", ["loading", "reportdata", "tableLoading"])
    },
    methods: {
        ...mapActions("SiteStatusIndex", ["resetstate", "fetchdata"]),

        ResetState() {
            this.resetstate();
            this.fetchdata()
                .then(() => { })
                .catch(error => {
                    this.$awn.warning(error);
                    this.$router.push({ name: "unauthorize" });
                });
        },
        //Encode the value
        EncodeValue(val) {
            return btoa(val);
        },
    }
};
</script>
<style>
.pointer {
    cursor: pointer;
}

.table-data {
    width: auto;
    height: 500px;
    overflow: scroll;
}

th {
    top: -1px;
    position: sticky;
    background: #ffffff;
    color: rgb(25, 72, 148);
    z-index: 1;
}
</style>
