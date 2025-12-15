<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <div class="card-body">

                <!-- <datatable v-if="!loading" v-bind="$data" :data="userrole" /> -->
                <div class="table-responsive"
                    :style="(userrole.length > 0) ? { maxHeight: '650px', overflowY: 'auto' } : {}">
                    <!-- <datatable v-if="!loading" v-bind="$data" :data="indexedData" /> -->
                    <table class="table table-striped table-hover text-center table-bordered table-sm"
                        style="color: #194894">
                        <thead>
                            <tr>
                                <th>{{ $t("Edit") }}</th>
                                <th>{{ $t("Role_Name") }}</th>
                                <th>{{ $t("Description") }}</th>
                                <th>{{ $t("Page_Permission") }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Loading State -->
                            <tr v-if="tableLoading">
                                <td colspan="26" align="center"><strong> {{ $t("Loading_data...") }}</strong></td>
                            </tr>

                            <!-- No Data State -->
                            <tr v-else-if="userrole.length == 0">
                                <td colspan="25" align="center" style="background-color: #efefef;">
                                    ({{ $t("No_Data") }})
                                </td>
                            </tr>

                            <!-- Data Rows -->
                            <tr v-else v-for="(data, index) in userrole" :key="data.id">

                                <td>
                                    <Editbutton :row="data, xprops" />
                                </td>
                                <td>{{ data.Role_Name }}</td>
                                <td>{{ data.Discription }}</td>
                                <td>
                                    <Configbutton :row="data, xprops" />
                                </td>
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
                name: this.$t("User_Role")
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
                { title: this.$t("Role_Name"), field: "Role_Name" },
                { title: this.$t("Description"), field: "Discription" },
                {
                    title: this.$t("Page_Permission"),
                    tdComp: Configbutton,
                    visible: true,
                    thClass: "text-center",
                    tdClass: "text-center"
                },
            ],
            total: 0,
            summary: {},
            query: {},
            Pagination: false,
            HeaderSettings: false,
            xprops: {
                module: "UserroleIndex",
                title: this.$t("Are_you_sure?"),
                button: "Delete",
                btnvalue: "Delete",
                btnclass: "btn-danger",
                btnaction: "deletedata",
                btnbackaction: "fetchdata",
                editroute: "userrole.edit",
                configroute: "pagepermission.summary",
                configbtnvalue: this.$t("Page_Permission")
            },
            headerprops: {
                headername: this.$t("User_Role_Detail"),
                issummary: true,
                isadd_icon: false,
                add_icon: "fa fa-plus",
                add_route: "role.create",
                add_title: this.$t("Add_Role"),
                isrestore_icon: false
            }
        };
    },
    created() {
        this.fetchdata();
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("UserroleIndex", ["loading", "tableLoading", "userrole"])
    },
    methods: {
        ...mapActions("UserroleIndex", ["resetstate", "fetchdata"])
    }
};
</script>
<style scoped></style>
