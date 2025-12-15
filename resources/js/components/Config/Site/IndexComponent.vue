<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <div class="card-body">
                <div class="table-responsive"
                    :style="(site.length > 0) ? { maxHeight: '650px', overflowY: 'auto' } : {}">
                    <!-- <datatable v-if="!loading" v-bind="$data" :data="site" /> -->
                    <table class="table table-striped table-hover text-center table-bordered table-sm"
                        style="color: #194894">
                        <thead>
                            <tr>
                                <th>{{ $t("Edit") }}</th>
                                <th>{{ $t("Config") }}</th>
                                <th>{{ $t("Plant_Code") }}</th>
                                <th>{{ $t("Plant_Name") }}</th>
                                <th>{{ $t("Dealer_Name") }}</th>
                                <th>{{ $t("Country") }}</th>
                                <th>{{ $t("Location") }}</th>
                                <th>{{ $t("Sales_Area") }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Loading State -->
                            <tr v-if="tableLoading">
                                <td colspan="26" align="center"><strong> {{ $t("Loading_data...") }}</strong></td>
                            </tr>

                            <!-- No Data State -->
                            <tr v-else-if="site.length == 0">
                                <td colspan="25" align="center" style="background-color: #efefef;">
                                    ({{ $t("No_Data") }})
                                </td>
                            </tr>

                            <!-- Data Rows -->
                            <tr v-else v-for="(data, index) in site" :key="data.id">

                                <td>
                                    <Editbutton :row="data, xprops" />
                                </td>
                                <td>
                                    <Configbutton :row="data, xprops" />
                                </td>
                                <td>{{ data.Site_Id }}</td>
                                <td>{{ data.Site_Name }}</td>
                                <td>{{ data.Dealer_Name }}</td>
                                <td>{{ data.Division }}</td>
                                <td>{{ data.City }}</td>
                                <td>{{ data.Sales_Area }}</td>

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
import Editbutton from "../../Extra/Table/EditbuttonComponent.vue";
import Configbutton from "../../Extra/Table/ConfigbuttonComponent.vue";

export default {
    components: {
        Editbutton,
        Configbutton
    },
    data() {
        return {
            page_head: {
                name: this.$t("Plant_Detail")
            },
            tblClass: "table-bordered",
            tblStyle: "color:#194894",
            columns: [
                {
                    title: this.$t("Edit"),
                    tdComp: Editbutton,
                    visible: true,
                    thClass: "text-center",
                    tdClass: "text-center"
                },
                {
                    title: this.$t("Config"),
                    tdComp: Configbutton,
                    visible: true,
                },
                { title: this.$t("Plant_Code"), field: "Site_Id" },
                { title: this.$t("Plant_Name"), field: "Site_Name" },
                // { title: "RO No", field: "Depo_No" },
                { title: this.$t("Dealer_Name"), field: "Dealer_Name" },
                { title: this.$t("Country"), field: "Division" },
                // { title: "Location", field: "District" },
                { title: this.$t("Location"), field: "City" },
                { title: this.$t("Sales_Area"), field: "Sales_Area" }
            ],
            total: 0,
            summary: {},
            query: {},
            Pagination: false,
            HeaderSettings: false,
            xprops: {
                module: "SiteIndex",
                title: "Are you sure?",
                button: "Delete",
                btnvalue: "Delete",
                btnclass: "btn-danger",
                btnaction: "deletedata",
                btnbackaction: "fetchdata",
                editroute: "site.edit",
                configroute: "config.summary",
                configbtnvalue: this.$t("Configure")
            },
            headerprops: {
                headername: this.$t("Plant_Detail"),
                issummary: true,
                isadd_icon: true,
                add_icon: "fa fa-plus",
                add_route: "site.create",
                add_title: "Add Site",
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
        ...mapGetters("SiteIndex", ["loading", "tableLoading", "site"])
    },
    methods: {
        ...mapActions("SiteIndex", ["resetstate", "fetchdata"])
    }
};
</script>
<style scoped></style>
