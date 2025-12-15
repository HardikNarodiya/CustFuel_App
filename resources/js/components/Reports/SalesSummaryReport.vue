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
                <!-- daily sales list summary here -->
                <!-- <datatable v-if="!loading" v-bind="$data" /> -->
                <div class="table-responsive">
                    <datatable v-if="!loading" v-bind="$data" :data="reportdata" />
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
                name: "Sales Summary Report"
            },
            options: {
                // format: "YYYY-MM-DD hh:mm",
                format: "YYYY-MM-DD HH:mm", // 24hours
                useCurrent: true
            },
            tblClass: "table-bordered",
            tblStyle: "color:#194894",
            columns: [
                { title: "Plant Code", field: "Site_Id" },
                { title: "Plant Name", field: "Site_Name" },
                { title: "Country", field: "Division" },
                { title: "Location", field: "Location" },
                { title: "Daily", field: "Dayend_Sale" },
                { title: "MTD", field: "Month_Sale" },
                { title: "Projected", field: "" },
                { title: "Target", field: "" },
                { title: "Achived (%)", field: "" },
                { title: "Petrol Short", field: "" },
                { title: "Diesel Short", field: "" },
                { title: "Total short", field: "" },
                { title: "Short (%)", field: "" },
                // { title: "Total Revenue for the Month(Rs)", field: "Month_Revenue" },
                // { title: "Total Revenue for the Year(Rs)", field: "Year_Revenue" },
            ],
            total: 0,
            query: {},
            Pagination: false,
            HeaderSettings: false,
            headerprops: {
                headername: "Sales Summary Report",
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
        ...mapGetters("SaleSummaryIndex", ["loading", "para", "reportdata"])
    },
    methods: {
        ...mapActions("SaleSummaryIndex", ["resetstate", "fetchdata"])
    }
};
</script>
