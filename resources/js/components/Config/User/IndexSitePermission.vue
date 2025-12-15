<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <form @submit.prevent="submitform" class="form-horizontal">
                <div class="card-body">
                    <div class="position-relative">
                        <div v-if="formLoading"
                            class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                            style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                            <i class="fa fa-refresh mr-3" :class="{ 'fa-spin': formLoading }"></i>
                            <strong> {{ $t("Please_Wait...") }}</strong>
                        </div>
                        <div class="col-md-5">
                            <strong>{{ $t("Login_Id") }} :- <span class="text-danger">
                                    {{ user.Login_Id }}</span></strong>
                            &nbsp;&nbsp;
                            <strong v-if="user.User_Type != 1">{{ $t("User_Type") }}:- <span class="text-danger">
                                    {{ user.User_Type == 2 ? 'COUNTRY USER' : (user.User_Type == 3 ?
                                        'OPERATIONS DATA COORDINATOR USER' :
                                        (user.User_Type == 4 ? 'DEALER' : (user.User_Type == 5) ? 'CLIENT USER' :
                                            'UNKNOWN'))
                                    }}</span></strong>
                        </div>
                        <br>
                        <!-- For Admin and Dealer show all sites in table -->
                        <div class="table-responsive"
                            :style="(sitelist.length > 0) ? { maxHeight: '550px', overflowY: 'auto' } : {}">
                            <table class="table table-striped table-hover table-bordered table-sm"
                                style="color: #194894" v-if="usertype == 1 || usertype == 4">
                                <thead>
                                    <tr>
                                        <th>
                                            <input id="Chk_SelectAll" type="checkbox" @click="selectAll"
                                                v-model="allselected" />&nbsp;&nbsp;{{ $t("Select_All") }}
                                        </th>
                                        <th>{{ $t("Plant_Code") }}</th>
                                        <th>{{ $t("Plant_Name") }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Loading State -->
                                    <tr v-if="tableLoading">
                                        <td colspan="26" align="center"><strong> {{ $t("Loading_data...") }}</strong>
                                        </td>
                                    </tr>

                                    <!-- No Data State -->
                                    <tr v-else-if="sitelist.length == 0">
                                        <td colspan="25" align="center" style="background-color: #efefef;">
                                            ({{ $t("No_Data") }})
                                        </td>
                                    </tr>

                                    <!-- Data Rows -->
                                    <tr v-else v-for="site in sitelist" :key="site.id">
                                        <td>
                                            <input :name="'check' + site.id" type="checkbox" :value="site.id"
                                                @input="updatechkaccess" v-model="siteaccess" />
                                        </td>
                                        <td>{{ site.Site_Id }}</td>
                                        <td>{{ site.Site_Name }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- For Division user show all divisions in table  (Country as division)-->
                        <div class="table-responsive"
                            :style="(divisionlist.length > 0) ? { maxHeight: '550px', overflowY: 'auto' } : {}">
                            <table class="table table-striped table-hover table-bordered table-sm"
                                style="color: #194894" v-if="usertype == 2 || usertype == 3">
                                <thead>
                                    <tr>
                                        <th>
                                            <input id="Chk_SelectAll" type="checkbox" @click="selectAll"
                                                v-model="allselected" />&nbsp;&nbsp;{{ $t("Select_All") }}
                                        </th>
                                        <th>{{ $t("Country_Code") }}</th>
                                        <th>{{ $t("Country_Name") }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Loading State -->
                                    <tr v-if="tableLoading">
                                        <td colspan="26" align="center"><strong> {{ $t("Loading_data...") }}</strong>
                                        </td>
                                    </tr>

                                    <!-- No Data State -->
                                    <tr v-else-if="sitelist.length == 0">
                                        <td colspan="25" align="center" style="background-color: #efefef;">
                                            ({{ $t("No_Data") }})
                                        </td>
                                    </tr>

                                    <!-- Data Rows -->
                                    <tr v-else v-for="division in divisionlist" :key="division.id">
                                        <td>
                                            <input :name="'check' + division.id" type="checkbox" :value="division.id"
                                                @input="updatechkaccess" v-model="divisionaccess" />
                                        </td>
                                        <td>{{ division.Division_Code }}</td>
                                        <td>{{ division.Division_Name }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <cardfooter-component :footerprops="footerprops"></cardfooter-component>
            </form>
        </div>
    </div>
</template>

<script>
import { mapGetters, mapActions } from "vuex";

export default {
    data() {
        return {
            page_head: {
                name: this.$t("Plant_Permission")
            },
            headerprops: {
                headername: this.$t("Plant_Permission"),
                issummary: true,
                isadd_icon: false,
                add_icon: "fa fa-plus",
                isrestore_icon: false
            },
            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: this.$t("Save"),
                disabled: false
            }
        };
    },
    watch: {
        formLoading(newVal) {
            this.footerprops.disabled = newVal;
        },
        tableLoading(newVal) {
            this.footerprops.disabled = newVal;
        }

    },
    created() {
        this.fetchdata(this.DecodeValue(this.$route.params.id));
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("SitePermissionIndex", [
            "loading",
            "formLoading",
            "tableLoading",
            "sitelist",
            "divisionlist",
            "subdivisionlist",
            "siteaccess",
            "user",
            "divisionaccess",
            "allselected",
            "usertype"
        ])
    },
    methods: {
        ...mapActions("SitePermissionIndex", [
            "resetstate",
            "fetchdata",
            "updateusersitepermissiondata",
            "setaccess",
            "setselectall"
        ]),
        updatechkaccess(e) {
            let ischecked = 0;
            if (e.target.checked) {
                ischecked = 1;
            }
            let value = e.target.value;
            var data = {
                ischecked,
                value
            };
            this.setaccess(data);
        },
        submitform() {
            this.updateusersitepermissiondata()
                .then(response => {
                    this.$awn.success(response.message);
                    // this.$router.push({ name: "sitepermission.summary" });
                })
                .catch(error => {
                    this.$awn.warning(error);
                });
        },
        selectAll(e) {
            this.setselectall(e.target.checked);
        },
        //Decode value
        DecodeValue(val) {
            //Decode the value
            return atob(val);
        },
    }
};
</script>
<style scoped></style>
