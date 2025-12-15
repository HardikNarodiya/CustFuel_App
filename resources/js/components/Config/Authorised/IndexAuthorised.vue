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
                <!-- User Summary Here -->
                <div class="table-responsive"
                    :style="(processedUser.length > 0) ? { maxHeight: '650px', overflowY: 'auto' } : {}">

                    <!-- <datatable v-if="!loading" v-bind="$data" :data="processedUser" /> -->

                    <table class="table table-striped table-hover text-center table-bordered table-sm"
                        style="color: #194894">
                        <thead>
                            <tr>
                                <th>{{ $t("Delete") }}</th>
                                <th>{{ $t("Edit") }}</th>
                                <th>{{ $t("Name") }}</th>
                                <th>{{ $t("Login_Id") }}</th>
                                <th>{{ $t("Mobile_No") }}</th>
                                <th>{{ $t("Created_By") }}</th>
                                <th>{{ $t("Created_Date") }}</th>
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
                                <td>{{ data.Name }}</td>
                                <td>{{ data.Login_Id }}</td>
                                <td>{{ data.Mobile_No }}</td>
                                <td>{{ data.Create_By }}</td>
                                <td>{{ data.Create_Date }}</td>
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
                name: this.$t("Authorised_Detail")
            },
            tblClass: "table-bordered",
            tblStyle: "color:#194894",
            columns: [
                {
                    title: this.$t("Delete"),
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
                { title: this.$t("Name"), field: "Name" },
                { title: this.$t("Login_Id"), field: "Login_Id" },
                { title: this.$t("Mobile_No"), field: "Mobile_No" },
                { title: this.$t("Created_By"), field: "Create_By" },
                { title: this.$t("Created_Date"), field: "Create_Date" },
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
                module: "AuthorisedIndex",
                title: this.$t("Are_you_sure?"),
                button: this.$t("Delete"),
                btnvalue: "Delete",
                btnclass: "btn-danger",
                btnaction: "deleteAuthorised",
                btnbackaction: "fetchdata",
                editroute: "authorised.edit",
                configroute: "sitepermission.summary",
                configbtnvalue: this.$t("Site_Permission")
            },
            headerprops: {
                headername: this.$t("Authorised_Detail"),
                issummary: true,
                isadd_icon: true,
                add_icon: "fa fa-plus",
                add_route: "authorised.create",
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
        ...mapGetters("AuthorisedIndex", ["loading", "tableLoading", "user", "rolelist"]),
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
        ...mapActions("AuthorisedIndex", ["resetstate", "fetchdata", "deleteAuthorised"])
    }
};
</script>
<style scoped></style>
