<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <div class="card-body">
                <!-- Full screen loader -->

                <div v-if="!loading" class="table-responsive"
                    :style="(mdulist?.data.length > 0) ? { maxHeight: '650px', overflowY: 'auto' } : {}">
                    <!-- <datatable v-if="!loading" v-bind="$data" :data="customer" /> -->

                    <table id="table1" class="table table-striped table-hover text-center table-bordered table-sm"
                        style="color: #194894">
                        <thead>
                            <tr>
                                <th>{{ $t("Edit") }}</th>
                                <th>{{ $t("Action") }}</th>
                                <th>{{ $t("Bowser_No") }}</th>
                                <th>{{ $t("Product_Name") }}</th>
                                <th>{{ $t("Country") }}</th>
                                <th>{{ $t("Unitprice") }}</th>
                                <th>{{ $t("Driver_Name") }}</th>
                                <th>{{ $t("Driver Email") }}</th>
                                <th>{{ $t("Latitude") }}</th>
                                <th>{{ $t("Longitude") }}</th>
                                <th>{{ $t("Createdate") }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Loading State -->
                            <tr v-if="tableLoading">
                                <td colspan="26" align="center"><strong> {{ $t("Loading_data...") }}</strong></td>
                            </tr>

                            <!-- No Data State -->
                            <tr v-else-if="mdulist?.data.length == 0">
                                <td colspan="25" align="center" style="background-color: #efefef;">({{ $t("No_Data") }})
                                </td>
                            </tr>

                            <!-- Data Rows -->
                            <tr v-else v-for="data in mdulist?.data" :key="data.id">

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
                                <td>{{ data.Mdu_No }}</td>
                                <td>{{ data.Product_Name }}</td>
                                <td>{{ data.Country }}</td>
                                <td>{{ data.Unitprice }}</td>
                                <td>{{ data.DName }}</td>
                                <td>{{ data.DEmail }}</td>
                                <td>{{ data.Latitude }}</td>
                                <td>{{ data.Longitude }}</td>
                                <td>{{ data.Createdate }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <br>
                <pagination class="pagination justify-content-center" v-if="!loading" :data="Object.assign({}, mdulist)"
                    @pagination-change-page="submitForm" :limit="2" style="margin-top: 5px"></pagination>
                <!-- </div> -->
            </div>
        </div>
    </div>
</template>
<script>
import { mapGetters, mapActions } from "vuex";
import Deletebutton from "../../Extra/Table/DeletebuttonComponent.vue";
// import Configbutton from "../../Extra/Table/ConfigbuttonComponent.vue";

export default {
    components: {
        Deletebutton
    },
    data() {
        return {
            typeValue: "",
            typeStatus: false,
            displayTextArray: [
                // "You Can Search with Customer No..",
                // "You Can Search with Customer Name..",
                // "You Can Search with Mobile No..",
                // "You Can Search with Customer Type..",
                // "You Can Search with Customer Email..",
                // "You Can Search with Customer Country..",
            ],
            typingSpeed: 50,
            erasingSpeed: 50,
            newTextDelay: 1000,
            displayTextArrayIndex: 0,
            charIndex: 0,

            tblClass: "table-bordered",
            tblStyle: "color:#194894",
            columns: [],
            page: 1,
            data: [],
            total: 0,
            summary: {},
            query: {},
            Pagination: false,
            HeaderSettings: false,
            page_head: {
                name: this.$t("Bowser_Details"),
            },
            xprops: {
                module: "MDUDataIndex",
                title: this.$t("Are_you_sure_?"),
                button: "Delete",
                btnvalue: "Delete",
                btnclass: "btn-danger",
                btnaction: "deletemdu", // js page action method
                btnbackaction: "fetchdata", // js page action method
                editroute: "mdu.mduupdate",
                btncolor: '#0080FF',
                cancel: true,
            },
            headerprops: {
                headername: this.$t("Bowser_Details"),
                issummary: true,
                isadd_icon: true,
                add_icon: "fa fa-plus",
                add_route: "mdu.mducreate",
                add_title: this.$t("Add_New_Bowser"),
                isrestore_icon: false,
            },
        };
    },
    created() {
        if (!this.mdulist.data) this.mdulist.data = [];
        // setTimeout(this.typeText, this.newTextDelay + 200); //this is for search placeholder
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
        ...mapGetters("MDUDataIndex", ["loading", "tableLoading", "mdulist"]),
    },
    methods: {
        ...mapActions("MDUDataIndex", [
            "resetstate",
            "fetchdata",
            "deletemdu"
        ]),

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
