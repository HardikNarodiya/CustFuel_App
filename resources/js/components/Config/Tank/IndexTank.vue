<template>
    <div>
        <!-- <div class="card"> -->
        <!-- Header of the page Apply cardprops details -->
        <!-- <cardheader-component :headerprops="headerprops"></cardheader-component>
            <div class="card-body"> -->

        <!-- Add new button here -->
        <router-link :to="{ name: 'tank.create' }" class="btn btn-info btn-icon-split mb-4 btn-sm"
            :class="['btn btn-info btn-icon-split mb-4 btn-sm', (tableLoading == true) ? 'disabled' : '']"
            :aria-disabled="tableLoading">
            <span class="icon text-white-50">
                <i class="fas fa-plus"></i>
            </span>
            <span class="text">{{ $t("Add_Tank") }}</span>
        </router-link>

        <router-link :to="{
            name: 'tankchart.upload', params: { Site_Id: EncodeValue(para.Site_Id) }
        }" :class="['btn btn-info btn-icon-split mb-4 btn-sm', (tableLoading == true) ? 'disabled' : '']"
            :aria-disabled="tableLoading">
            <span class="icon text-white-50">
                <i class="fas fa-plus"></i>
            </span>
            <span class="text">{{ $t("Add_Tank_Chart") }}</span>
        </router-link>

        <!-- <datatable v-if="!loading" v-bind="$data" :data="tank" /> -->
        <table class="table table-striped table-hover text-center table-bordered table-sm" style="color: #194894">
            <thead>
                <tr>
                    <th>{{ $t("Edit") }}</th>
                    <th>{{ $t("Delete") }}</th>
                    <th>{{ $t("Plant_Code") }}</th>
                    <th>{{ $t("Tank") }}</th>
                    <th>{{ $t("Product") }}</th>
                    <th>{{ $t("Diameter") }}</th>
                    <th>{{ $t("Capacity") }}</th>
                    <th>{{ $t("Probe_Type") }}</th>
                    <th>{{ $t("Probe_Address") }}</th>
                </tr>
            </thead>
            <tbody>
                <!-- Loading State -->
                <tr v-if="tableLoading">
                    <td colspan="26" align="center"><strong> {{ $t("Loading_data...") }}</strong></td>
                </tr>

                <!-- No Data State -->
                <tr v-else-if="tank.length == 0">
                    <td colspan="25" align="center" style="background-color: #efefef;">
                        ({{ $t("No_Data") }})
                    </td>
                </tr>
                <!-- Data Rows -->
                <tr v-else v-for="(data, index) in tank" :key="data.id">
                    <td>
                        <Editbutton :row="data, xprops" />
                    </td>
                    <td>
                        <Deletebutton :row="data, xprops" />
                    </td>
                    <td>{{ data.Site_Id }}</td>
                    <td>{{ data.Tank_No }}</td>
                    <td>{{ data.Product_Name }}</td>
                    <td>{{ data.Tank_Dia }}</td>
                    <td>{{ data.Capacity }}</td>
                    <td>{{ data.Probe_Name }}</td>
                    <td>{{ data.Probe_Address }}</td>

                </tr>
            </tbody>
        </table>
    </div>
    <!-- </div>
    </div> -->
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
                name: this.$t("Tank_Detail")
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
                    title: this.$t("Delete"),
                    tdComp: Deletebutton,
                    visible: true,
                    thClass: "text-center",
                    tdClass: "text-center"
                },
                { title: this.$t("Plant_Code"), field: "Site_Id" },
                { title: this.$t("Tank"), field: "Tank_No" },
                { title: this.$t("Product"), field: "Product_Name" },
                { title: this.$t("Diameter"), field: "Tank_Dia" },
                { title: this.$t("Capacity"), field: "Capacity" },
                { title: this.$t("Probe_Type"), field: "Probe_Name" },
                { title: this.$t("Probe_Address"), field: "Probe_Address" }
            ],
            total: 0,
            summary: {},
            query: {},
            Pagination: false,
            HeaderSettings: false,
            xprops: {
                module: "TankIndex",
                title: this.$t("Are_you_sure?"),
                button: "Delete",
                btnvalue: "Delete",
                btnclass: "btn-danger",
                btnaction: "deletedata",
                btnbackaction: "fetchdata",
                editroute: "tank.edit"
            },
            headerprops: {
                headername: this.$t("Tank_Detail"),
                issummary: true,
                isadd_icon: false,
                add_icon: "fas fa-plus",
                add_route: "tank.create",
                add_title: this.$t("Add_Tank"),
                isrestore_icon: true
            }
        };
    },
    created() {
        this.fetchdata(this.DecodeValue(this.$route.params.id));
        // this.fetchproduct();
    },
    destroyed() {
        // this.resetstate();
    },
    computed: {
        ...mapGetters("TankIndex", ["loading", "tableLoading", "tank", "para"])
    },
    methods: {
        ...mapActions("TankIndex", ["resetstate", "fetchdata"]),

        //Encode the value
        EncodeValue(val) {
            return btoa(val);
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
