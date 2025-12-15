<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <form @submit.prevent="submitform" class="form-horizontal">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover text-center table-bordered table-sm"
                            style="color: #194894">
                            <thead>
                                <tr>
                                    <th>
                                        <input id="Chk_SelectAll" type="checkbox" @click="selectAll"
                                            v-model="allselected" />&nbsp;&nbsp;Select All
                                    </th>
                                    <th>Menu</th>
                                    <th>Description</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Loading State -->
                                <tr v-if="tableLoading">
                                    <td colspan="26" align="center"><strong> {{ $t("Loading_data...") }}</strong></td>
                                </tr>

                                <!-- No Data State -->
                                <tr v-else-if="pagelist.length == 0">
                                    <td colspan="25" align="center" style="background-color: #efefef;">
                                        ({{ $t("No_Data") }})
                                    </td>
                                </tr>

                                <!-- Data Rows -->
                                <tr v-else v-for="page in pagelist" :key="page.id">
                                    <td>
                                        <input :name="'check' + page.id" type="checkbox" :value="page.Permission_Name"
                                            @input="updatechkaccess" v-model="roleaccess" />
                                    </td>
                                    <td>{{ page.Menu_Name }}</td>
                                    <td>{{ page.Page_Description }}</td>
                                </tr>
                            </tbody>
                        </table>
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
                name: "Page Permission"
            },
            headerprops: {
                headername: "Page Permission",
                issummary: true,
                isadd_icon: false,
                add_icon: "fa fa-plus",
                add_route: "page.create",
                add_title: "Add Page",
                isrestore_icon: false
            },
            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: "Save",
                disabled: false
            }
        };
    },
    watch: {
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
        ...mapGetters("PagePermissionIndex", [
            "loading",
            "formLoading",
            "tableLoading",
            "pagelist",
            "roleaccess",
            "allselected"
        ])
    },
    methods: {
        ...mapActions("PagePermissionIndex", [
            "resetstate",
            "fetchdata",
            "updateroledata",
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
            this.updateroledata()
                .then(response => {
                    this.$awn.success(response.message);
                    // this.$router.push({ name: "pagepermission.summary" });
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
