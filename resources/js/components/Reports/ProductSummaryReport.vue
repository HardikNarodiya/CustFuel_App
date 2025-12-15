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
                <div class="col-md-1">
                    <download-excel :data="excel" name="ProductSummaryReport.xls">
                        <input type="button" class="btn btn-block btn-sm btn-success" value="XLS"
                            :disabled="excel.length == 0" />
                    </download-excel>
                </div>
                <div class="col-md-1">&puncsp;</div>
                <div class="table-responsive"
                    :style="(reportdata.length > 0) ? { maxHeight: '650px', overflowY: 'auto' } : {}">
                    <datatable v-if="!loading" v-bind="$data" :data="reportdata" />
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
                name: "Product Summary Report"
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
                { title: "Plant Name", field: "site_name" },
                { title: "Product", field: "Product_Name" },
                { title: "Last Close Shift", field: "last_close_time" },
                { title: "Card Sale", field: "card_sale" },
                { title: "Credit Sale", field: "credit_sale" },
                { title: "Cash Sale", field: "cash_sale" },
                { title: "Last Stock", field: "total_end_volume" },
                { title: "Accum. Sale", field: "accume_sale" },
                { title: "Last Stock Data", field: "cash_sale" },
                { title: "Accum. Short", field: "accume_short" },
                { title: "Short(%)", field: "short" }
            ],
            total: 0,
            query: {},
            Pagination: false,
            HeaderSettings: false,
            headerprops: {
                headername: "Product Summary Report",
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
        ...mapGetters("ProductSummaryIndex", ["loading", "para", "reportdata", "excel"])
    },
    methods: {
        ...mapActions("ProductSummaryIndex", ["resetstate", "fetchdata"])
    }
};
</script>
