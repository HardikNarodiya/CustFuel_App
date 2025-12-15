<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <div class="card-body">
                <div class="row">
                    <div class="form-group col-md-3">
                        <!-- <div class="col col-form-label">
                            <button type="button" class="btn btn-success " @click="ExportUsers()">
                                Export All Users
                            </button>
                        </div> -->
                    </div>
                    <div class="form-group col-md-9 row" align="right">
                        <div class="col-md-9 col-form-label">
                            <i class="fas fa-fw fa-search"></i>
                            <label for="search" class="col-form-label">{{ $t("Search:") }}</label>
                        </div>
                        <div class="col-md-3">
                            <input id="myInput" class="form-control" type="search" :placeholder="typeValue"
                                @input="search" style="margin-top: 7px" />
                        </div>
                    </div>
                </div>
                <div class="form-group row">
                    <!-- <div v-if="!loading" class="table-responsive" style=" height: 500px; overflow: auto;">
                        <datatable v-if="!loading" v-bind="$data" :data="indexedData" />
                    </div> -->


                    <div class="table-responsive"
                        :style="(vehiclelist.data.length > 0) ? { maxHeight: '650px', overflowY: 'auto' } : {}">
                        <table id="table1"
                            class="table table-bordered datatable_fake_class table-striped table-hover table-sm text-center"
                            style="color: #194894">
                            <thead>
                                <tr>
                                    <th>{{ $t("Edit") }}</th>
                                    <th>{{ $t("Action") }}</th>
                                    <th>{{ $t("Index") }}</th>
                                    <th>{{ $t("Customer_No") }}</th>
                                    <th>{{ $t("Customer_Name") }}</th>
                                    <th>{{ $t("Vehicle_No") }}</th>
                                    <th>{{ $t("Driver") }}</th>
                                    <th>{{ $t("Driver_No") }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="tableLoading">
                                    <td colspan="25">
                                        <strong>{{ $t("Loading_data...") }}</strong>
                                    </td>
                                </tr>
                                <tr v-else-if="vehiclelist.data.length == 0">
                                    <td colspan="25" align="center" style="background-color: #efefef;">
                                        ({{ $t("No_Data") }})
                                    </td>
                                </tr>
                                <tr v-else v-for="(data) in indexedData">
                                    <td>
                                        <div class="btn-group table_button">
                                            <router-link :to="{
                                                name: xprops.editroute,
                                                params: { id: EncodeValue(data.id) },
                                            }" class="btn btn-success btn-sm" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </router-link>
                                        </div>
                                    </td>
                                    <td>
                                        <Deletebutton :row="data, xprops" />
                                    </td>
                                    <td> {{ data.index }}</td>
                                    <td> {{ data.customer_no }}</td>
                                    <td> {{ data.customer_name }}</td>
                                    <td> {{ data.Vehicle_No }}</td>
                                    <td> {{ data.Driver_Name }}</td>
                                    <td> {{ data.Driver_No }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <pagination class="pagination justify-content-end" v-if="!tableLoading"
                    :data="Object.assign({}, vehiclelist)" @pagination-change-page="submitForm" :limit="2"
                    style="margin-top: 5px"></pagination>
                <!-- </div> -->
            </div>
        </div>
    </div>
</template>

<script>
import { mapGetters, mapActions } from "vuex";
// import Status from "../../Extra/Comp/TdCustomerStatus.vue";
import Editbutton from "../../Extra/Table/EditbuttonComponent.vue";
import Deletebutton from "../../Extra/Table/DeletebuttonComponent.vue";

// import Configbutton from "../../Extra/Table/ConfigbuttonComponent.vue";

export default {
    components: {
        Deletebutton,
    },

    data() {
        return {
            typeValue: "",
            typeStatus: false,
            displayTextArray: [
                "You Can Search with Customer No..",
                "You Can Search with Customer Name..",
                "You Can Search with Vehicle No..",
            ],
            typingSpeed: 50,
            erasingSpeed: 50,
            newTextDelay: 1000,
            displayTextArrayIndex: 0,
            charIndex: 0,
            tblClass: "table-bordered",
            tblStyle: "color:#194894",
            columns: [
                {
                    title: this.$t("Edit"),
                    tdComp: Editbutton,
                    visible: true,
                    thClass: "text-center",
                    tdClass: "text-center",
                },
                {
                    title: this.$t("Action"),
                    tdComp: Deletebutton,
                    visible: true,
                    thClass: "text-center",
                    tdClass: "text-center",
                },
                { title: this.$t("Index"), field: "index", visible: true },
                { title: this.$t("Customer_No"), field: "customer_no" },
                { title: this.$t("Customer_Name"), field: "customer_name" },
                { title: this.$t("Vehicle_No"), field: "Vehicle_No" },
                { title: this.$t("Driver"), field: "Driver_Name" },
                { title: this.$t("Driver_No"), field: "Driver_No" },


                // {
                //     title: "Change Status",
                //     tdComp: Statusbtn,
                //     visible: true,
                //     thClass: "text-center",
                //     tdClass: "text-center"
                // },
            ],
            data: [],
            total: 0,
            page: 1,
            summary: {},
            query: {},
            Pagination: false,
            HeaderSettings: false,
            page_head: {
                name: this.$t("Vehicle_Detail"),
            },
            xprops: {
                module: "VehicleIndex",
                title: this.$t("Are_you_sure_?"),
                button: "Delete",
                btnvalue: "Delete",
                btnclass: "btn-danger",
                btnaction: "deletecustomer",
                btnbackaction: "fetchdata",
                editroute: "vehicle.edit",
            },
            headerprops: {
                headername: this.$t("Vehicle_Detail"),
                issummary: true,
                isadd_icon: true,
                add_icon: "fa fa-plus",
                add_route: "vehicle.create",
                add_title: this.$t("Add_Vehicle"),
                isrestore_icon: false,
            },
        };
    },
    created() {
        if (!this.vehiclelist.data) this.vehiclelist.data = [];
        setTimeout(this.typeText, this.newTextDelay + 200); //this is for search placeholder
        this.fetchdata(this.page)
            .then(() => { })
            .catch((error) => {
                this.$awn.warning(error);
                this.$router.push({ name: "unauthorize" });
            });
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("VehicleIndex", ["loading", "vehiclelist", "tableLoading"]),
        //set Index no in vehicle list
        indexedData() {
            var startIndex = '';
            startIndex = (this.vehiclelist.current_page - 1) * this.vehiclelist.per_page;
            if (!this.vehiclelist.current_page) {
                startIndex = 0;
            }
            return this.vehiclelist.data.map((item, index) => {
                return { ...item, index: startIndex + index + 1 };
            });
        }
    },
    methods: {
        ...mapActions("VehicleIndex", ["resetstate", "fetchdata", "deletecustomer", "VehicleSearchdata"]),

        //Encode the value
        EncodeValue(val) {
            return btoa(val);
        },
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
                this.VehicleSearchdata(e.target.value);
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
<style scoped>
.datatable-container {
    overflow-x: auto;
    /* Add scroll bar to horizontal axis */
    white-space: nowrap;
    /* Prevent content from wrapping */
}
</style>
