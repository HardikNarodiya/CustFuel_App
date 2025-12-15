<template>
    <div>
        <!-- <div class="card"> -->
        <!-- Header of the page Apply cardprops details -->
        <!-- <cardheader-component :headerprops="headerprops"></cardheader-component>
            <div class="card-body"> -->

        <!-- Add new button here -->
        <router-link :to="{
            name: 'dispenser.create'
        }" :class="['btn btn-info btn-icon-split mb-4 btn-sm', (tableLoading == true) ? 'disabled' : '']"
            :aria-disabled="tableLoading">
            <span class="icon text-white-50">
                <i class="fas fa-plus"></i>
            </span>
            <span class="text">{{ $t("Add_Dispenser") }}</span>
        </router-link>

        <div class="table-responsive" :style="(dispenser.length > 0) ? { maxHeight: '650px', overflowY: 'auto' } : {}">
            <!-- <datatable v-if="!loading" v-bind="$data" :data="dispenser" /> -->

            <table class="table table-striped table-hover text-center table-bordered table-sm" style="color: #194894">
                <thead>
                    <tr>
                        <th>{{ $t("Edit") }}</th>
                        <th>{{ $t("Delete") }}</th>
                        <th>{{ $t("Plant_Code") }}</th>
                        <th>{{ $t("Dispenser") }}</th>
                        <th>{{ $t("Make") }}</th>
                        <th>{{ $t("Type") }}</th>
                        <th>{{ $t("Pump_No") }}</th>
                        <th>{{ $t("No_Of_Nozzle") }}</th>
                        <th>{{ $t("Physical_Address") }}</th>
                        <th>{{ $t("Loop_Id") }}</th>
                        <th>{{ $t("Module_Address") }}</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Loading State -->
                    <tr v-if="tableLoading">
                        <td colspan="26" align="center"><strong> {{ $t("Loading_data...") }}</strong></td>
                    </tr>
                    <!-- No Data State -->
                    <tr v-else-if="dispenser.length == 0">
                        <td colspan="25" align="center" style="background-color: #efefef;">
                            ({{ $t("No_Data") }})
                        </td>
                    </tr>
                    <!-- Data Rows -->
                    <tr v-else v-for="(data, index) in dispenser" :key="data.id">
                        <td>
                            <Editbutton :row="data, xprops" />
                        </td>
                        <td>
                            <Deletebutton :row="data, xprops" />
                        </td>
                        <td>{{ data.Site_Id }}</td>
                        <td>{{ data.DU_No }}</td>
                        <td>{{ data.Dispenser_Type }}</td>
                        <td>{{ data.Type }}</td>
                        <td>{{ data.Pump_No }}</td>
                        <td>{{ data.nzlcount }}</td>
                        <td>{{ data.Phy_Add }}</td>
                        <td>{{ data.Loop_Id }}</td>
                        <td>{{ data.Module_Address }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script>
import { mapGetters, mapActions } from "vuex";
import Editbutton from "../../Extra/Table/DUEditbuttonComponent.vue";
import Deletebutton from "../../Extra/Table/DUDeletebuttonComponent.vue";
export default {
    components: {
        Editbutton,
        Deletebutton
    },
    data() {
        return {
            page_head: {
                name: this.$t("Dispenser_Detail")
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
                { title: this.$t("Dispenser"), field: "DU_No" },
                { title: this.$t("Make"), field: "Dispenser_Type" },
                { title: this.$t("Type"), field: "Type" },
                { title: this.$t("Pump_No"), field: "Pump_No" },
                { title: this.$t("No_Of_Nozzle"), field: "nzlcount" },
                { title: this.$t("Physical_Address"), field: "Phy_Add" },
                { title: this.$t("Loop_Id"), field: "Loop_Id" },
                { title: this.$t("Module_Address"), field: "Module_Address" }
            ],
            total: 0,
            summary: {},
            query: {},
            Pagination: false,
            HeaderSettings: false,
            xprops: {
                module: "DUIndex",
                title: this.$t("Are_you_sure?"),
                button: "Delete",
                btnvalue: this.$t("Delete"),
                btnclass: "btn-danger",
                btnaction: "deletedata",
                btnbackaction: "fetchdata",
                editroute: "dispenser.edit"
            },
            headerprops: {
                headername: this.$t("Dispenser_Detail"),
                issummary: true,
                isadd_icon: false,
                add_icon: "fas fa-plus",
                add_route: "dispenser.create",
                add_title: "Add Dispenser",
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
        ...mapGetters("DUIndex", ["loading", "tableLoading", "dispenser"])
    },
    methods: {
        ...mapActions("DUIndex", ["resetstate", "fetchdata"]),
        //Decode value
        DecodeValue(val) {
            //Decode the value
            return atob(val);
        },
    }
};
</script>
<style scoped></style>
