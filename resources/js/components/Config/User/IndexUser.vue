<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <div class="card-body">
                <div class="row">
                    <div class="form-group col-md-5">
                    </div>
                    <div class="form-group col-md-7 row" align="right">
                        <div class="col-md-7 col-form-label">
                            <i class="fas fa-fw fa-search"></i>
                            <label for="search" class="col-form-label">{{ $t("Search") }}:</label>
                        </div>
                        <div class="col-md-5">
                            <input id="myInput" class="form-control" type="search" :placeholder="typeValue"
                                :disabled="tableLoading" v-model="searchData" @input="search" style="margin-top: 7px" />
                        </div>
                    </div>
                </div>
                <div class="table-responsive"
                    :style="(user?.data.length > 0) ? { maxHeight: '650px', overflowY: 'auto' } : {}">
                    <!-- <datatable v-if="!loading" v-bind="$data" :data="indexedData" /> -->
                    <table class="table table-striped table-hover text-center table-bordered table-sm"
                        style="color: #194894">
                        <thead>
                            <tr>
                                <th>{{ $t("Index") }}</th>
                                <th>{{ $t("Edit") }}</th>
                                <th>{{ $t("Name") }}</th>
                                <th>{{ $t("Login_Id") }}</th>
                                <th>{{ $t("Role") }}</th>
                                <th>{{ $t("User_Type") }}</th>
                                <th>{{ $t("Created_By") }}</th>
                                <th>{{ $t("Plant_Permission") }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Loading State -->
                            <tr v-if="tableLoading">
                                <td colspan="26" align="center"><strong> {{ $t("Loading_data...") }}</strong></td>
                            </tr>

                            <!-- No Data State -->
                            <tr v-else-if="user?.data.length == 0">
                                <td colspan="25" align="center" style="background-color: #efefef;">
                                    ({{ $t("No_Data") }})
                                </td>
                            </tr>

                            <!-- Data Rows -->
                            <tr v-else v-for="(data, index) in user?.data" :key="data.id">

                                <td>{{ index + 1 }}</td>
                                <td>
                                    <Editbutton :row="data, xprops" />
                                </td>
                                <td>{{ data.Name }}</td>
                                <td>{{ data.Login_Id }}</td>
                                <td>{{ data.Role_Name }}</td>
                                <td>{{ data.User_Type_Name }}</td>
                                <td>{{ data.Create_By }}</td>
                                <td>
                                    <Configbutton :row="data, xprops" />
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <pagination class="pagination justify-content-center" v-if="!tableLoading"
                    :data="Object.assign({}, user)" @pagination-change-page="submitForm" :limit="2"
                    style="margin-top: 5px"></pagination>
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
            searchData: null,
            typeValue: "",
            typeStatus: false,
            displayTextArray: [
                "Search with User Name..",
                "Search with User Login Id..",
            ],
            typingSpeed: 50,
            erasingSpeed: 50,
            newTextDelay: 1000,
            displayTextArrayIndex: 0,
            charIndex: 0,
            page_head: {
                name: this.$t("User_Detail")
            },
            tblClass: "table-bordered",
            tblStyle: "color:#194894",
            columns: [
                { title: this.$t("Index"), field: "index", visible: true },
                {
                    title: this.$t("Edit"),
                    tdComp: Editbutton,
                    visible: true,
                    thClass: "text-center",
                    tdClass: "text-center"
                },
                { title: this.$t("Name"), field: "Name" },
                { title: this.$t("Login_Id"), field: "Login_Id" },
                { title: this.$t("Role"), field: "Role_Name" },
                { title: this.$t("User_Type"), field: "User_Type_Name" },
                { title: this.$t("Created_By"), field: "Create_By" },
                {
                    title: this.$t("Plant_Permission"),
                    tdComp: Configbutton,
                    visible: true,
                    thClass: "text-center",
                    tdClass: "text-center"
                },
            ],
            page: 1,
            data: [],
            total: 0,
            summary: {},
            query: {},
            Pagination: false,
            HeaderSettings: false,
            xprops: {
                module: "UserIndex",
                title: this.$t("Are_you_sure?"),
                button: "Delete",
                btnvalue: "Delete",
                btnclass: "btn-danger",
                btnaction: "deletedata",
                btnbackaction: "fetchdata",
                editroute: "user.edit",
                configroute: "sitepermission.summary",
                configbtnvalue: "Plant Permission"
            },
            headerprops: {
                headername: this.$t("User_Detail"),
                issummary: true,
                isadd_icon: true,
                add_icon: "fa fa-plus",
                add_route: "user.create",
                add_title: "Add User",
                isrestore_icon: false
            }
        };
    },
    created() {
        if (!this.user.data) this.user.data = [];
        setTimeout(this.typeText, this.newTextDelay + 200); //this is for search placeholder
        this.fetchdata(this.page)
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
        ...mapGetters("UserIndex", ["loading", "tableLoading", "user", "rolelist"]),
    },
    methods: {
        ...mapActions("UserIndex", ["resetstate", "fetchdata", "UserSearchdata"]),

        submitForm(page) {
            if (typeof page === "undefined") {
                page = 1;
            }
            this.fetchdata(page);
        },
        search(e) {
            if (e.target.value.length == 0) {
                this.fetchdata();
            } else if (e.target.value.length > 3) {
                this.UserSearchdata(e.target.value);
            }
        },
        typeText() {
            if (
                this.charIndex <
                this.displayTextArray[this.displayTextArrayIndex].length
            ) {
                if (!this.typeStatus) this.typeStatus = true;
                this.typeValue += this.displayTextArray[
                    this.displayTextArrayIndex
                ].charAt(this.charIndex);
                this.charIndex += 1;
                setTimeout(this.typeText, this.typingSpeed);
            } else {
                this.typeStatus = false;
                setTimeout(this.eraseText, this.newTextDelay);
            }
        },
        eraseText() {
            if (this.charIndex > 0) {
                if (!this.typeStatus) this.typeStatus = true;
                this.typeValue = this.displayTextArray[
                    this.displayTextArrayIndex
                ].substring(0, this.charIndex - 1);
                this.charIndex -= 1;
                setTimeout(this.eraseText, this.erasingSpeed);
            } else {
                this.typeStatus = false;
                this.displayTextArrayIndex += 1;
                if (this.displayTextArrayIndex >= this.displayTextArray.length)
                    this.displayTextArrayIndex = 0;
                setTimeout(this.typeText, this.typingSpeed + 1000);
            }
        },
    },
};
</script>
<style scoped></style>
