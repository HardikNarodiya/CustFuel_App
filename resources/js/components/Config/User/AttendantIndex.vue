<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <div class="card-body">

                <!-- <datatable v-if="!loading" v-bind="$data" :data="processedUser" /> -->
                <div class="table-responsive"
                    :style="(processedUser.length > 0) ? { maxHeight: '650px', overflowY: 'auto' } : {}">
                    <table id="table1" class="table table-striped table-hover text-center table-bordered table-sm"
                        style="color: #194894">
                        <thead>
                            <tr>
                                <th>{{ $t("Action") }}</th>
                                <th>{{ $t("Edit") }}</th>
                                <th>{{ $t("Plant_Code") }}</th>
                                <th>{{ $t("Plant_Name") }}</th>
                                <th>{{ $t("Name") }}</th>
                                <th>{{ $t("Tag_Id") }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Loading State -->
                            <tr v-if="tableLoading">
                                <td colspan="26" align="center"><strong> {{ $t("Loading_data...") }}</strong></td>
                            </tr>

                            <!-- No Data State -->
                            <tr v-else-if="processedUser.length == 0">
                                <td colspan="25" align="center" style="background-color: #efefef;">
                                    ({{ $t("No_Data") }})
                                </td>
                            </tr>

                            <!-- Data Rows -->
                            <tr v-else v-for="(data, index) in processedUser" :key="data.id">

                                <td>
                                    <Deletebutton :row="data, xprops" />
                                </td>
                                <td>
                                    <Editbutton :row="data, xprops" />
                                </td>
                                <td>{{ data.Site_Id }}</td>
                                <td>{{ data.Site_Name }}</td>
                                <td>{{ data.First_Name }}</td>
                                <td>{{ data.Tag_Id }}</td>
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
import Deletebutton from "../../Extra/Table/DeletebuttonComponent.vue";

export default {
    components: {
        Editbutton,
        Deletebutton
    },
    data() {
        return {
            page_head: {
                name: this.$t("Attendant_Detail")
            },
            tblClass: "table-bordered",
            tblStyle: "color:#194894",
            columns: [
                {
                    title: this.$t("Action"),
                    tdComp: Deletebutton,
                    visible: true,
                    thClass: "text-center",
                    tdClass: "text-center"
                },
                {
                    title: this.$t("Edit"),
                    tdComp: Editbutton,
                    visible: true,
                    thClass: "text-center",
                    tdClass: "text-center"
                },
                { title: this.$t("Plant_Code"), field: "Site_Id" },
                { title: this.$t("Plant_Name"), field: "Site_Name" },
                { title: this.$t("Name"), field: "First_Name" },
                // { title: "Login Id", field: "Login_Id" },
                // { title: "Role", field: "Role_Name" },
                { title: this.$t("Tag_Id"), field: "Tag_Id" },
                // { title: "Created By", field: "Created_By" },
                // {
                //     title: "Site Permission",
                //     tdComp: Configbutton,
                //     visible: true,
                //     thClass: "text-center",
                //     tdClass: "text-center"
                // },
            ],
            total: 0,
            summary: {},
            query: {},
            Pagination: false,
            HeaderSettings: false,
            xprops: {
                module: "AttendantIndex",
                title: this.$t("Are_you_sure?"),
                button: "Delete",
                btnvalue: "Delete",
                btnclass: "btn-danger",
                btnaction: "deleteAttendant",
                btnbackaction: "fetchdata",
                editroute: "attendant.edit",
                configroute: "sitepermission.summary",
                configbtnvalue: this.$t("Site_Permission")
            },
            headerprops: {
                headername: this.$t("Attendant_Detail"),
                issummary: true,
                isadd_icon: true,
                add_icon: "fa fa-plus",
                add_route: "attendant.create",
                add_title: this.$t("Add_User"),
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
        ...mapGetters("AttendantIndex", ["loading", "tableLoading", "user", "rolelist"]),
        processedUser() {
            return this.user.map(item => {
                return {
                    ...item,
                    Site_Name: item.site_name ? item.site_name.Site_Name : ''
                };
            });
        }

    },
    methods: {
        ...mapActions("AttendantIndex", ["resetstate", "fetchdata", "deleteAttendant"])
    }
};
</script>
<style scoped></style>
