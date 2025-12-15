<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <div class="card-body">
                <form @submit.prevent="submitForm" class="form-horizontal">
                    <div class="card-body">
                        <div class="form-group row position-relative">
                            <!-- 🔄 Spinner Overlay -->
                            <div v-if="formLoading"
                                class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                                style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                                <i class="fa fa-refresh mr-3" :class="{ 'fa-spin': formLoading }"></i>
                                <strong> {{ $t("Please_Wait...") }}</strong>
                            </div>
                            <div class="form-group row w-100">
                                <label class="col-sm-2 col-form-label">{{ $t("Plant_Code") }}</label>
                                <div class="col-md-3">
                                    <v-select name="Site_Id" label="Site_Name" @input="updateSite" :value="para.Site_Id"
                                        :reduce="Site_Id => Site_Id.Site_Id" :options="site">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!para.Site_Id" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                                <label class="col-sm-2 col-form-label">{{ $t("Tank") }}</label>
                                <div class="col-md-3">
                                    <v-select name="Tank" label="Tank_Name" @input="updateTank" :value="para.Tank"
                                        :reduce="Tank => Tank" :options="tanklist">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!para.Tank" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                            </div>
                            <div class="form-group row w-100">
                                <label class="col-sm-2 col-form-label">{{ $t("Start_Date") }}</label>
                                <div class="col-md-3">
                                    <date-picker id="Start_Date" :value="para.Start_Date" @input="updateSdate"
                                        :config="options" required autocomplete="off"></date-picker>
                                </div>
                                <!-- <div class="col-md-1"></div> -->
                                <label class="col-sm-2 col-form-label">{{ $t("End_Date") }}</label>
                                <div class="col-md-3">
                                    <date-picker id="End_Date" :value="para.End_Date" @input="updateEdate"
                                        :config="options" required autocomplete="off"></date-picker>
                                </div>
                                <div class="col-md-1">
                                    <vue-button-spinner class="btn btn-primary btn-block btn-sm"
                                        :isLoading="tableLoading" :disabled="tableLoading">
                                        <template v-if="!tableLoading">{{ $t("Go") }}</template>
                                        <template v-if="tableLoading">{{ $t("Wait...") }}</template>
                                    </vue-button-spinner>
                                </div>
                                <div class="col-md-1">
                                    <download-excel :data="excel" name="InventoryReport.xls">
                                        <input type="button" class="btn btn-block btn-sm btn-success" value="XLS"
                                            :disabled="inventory.length == 0" />
                                    </download-excel>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                <!-- inventory Summary Here -->
                <!-- <datatable v-if="!loading" v-bind="$data" /> -->
                <!-- <div class="table-responsive">
                    <datatable v-if="!loading" v-bind="$data" :data="inventory" />
                </div> -->
                <div class="table-responsive"
                    :style="(inventory.length > 0) ? { maxHeight: '650px', overflowY: 'auto' } : {}">
                    <table id="table1"
                        class="table table-bordered datatable_fake_class table-striped table-hover table-sm text-center"
                        style="color: #194894">
                        <thead>
                            <tr>
                                <th>{{ $t("Date_and_Time") }}</th>
                                <th>{{ $t("Tank") }}</th>
                                <th>{{ $t("Product") }}</th>
                                <th>{{ $t("Opening_Stock(Ltr.)") }}</th>
                                <th>{{ $t("Closing_Stock(Ltr.)") }}</th>
                                <th>{{ $t("Receipt(Ltr.)") }}</th>
                                <th>{{ $t("Dip_Sales(Ltr.)") }}</th>
                                <th>{{ $t("Transaction_Sales(Ltr.)") }}</th>
                                <th>{{ $t("Variation(Ltr.)") }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-if="tableLoading">
                                <td colspan="14"><strong>{{ $t("Loading_data...") }} </strong></td>
                            </tr>
                            <tr v-else-if="inventory.length == 0">
                                <td colspan="14" align="center" style="background-color: #efefef;">({{ $t("No_Data") }})
                                </td>
                            </tr>
                            <tr v-else v-for="(data, index) in inventory">
                                <td>{{ data.Inventory_Date }}</td>
                                <td>{{ data.Tank_No }}</td>
                                <td>{{ data.Product_Name }}</td>
                                <!-- <td>{{ data.Opening_Stock }}</td> -->
                                <td>{{ isNaN(parseFloat(data.Opening_Stock)) ? '' :
                                    parseFloat(data.Opening_Stock).toLocaleString('en-US', {
                                        minimumFractionDigits: 2, maximumFractionDigits: 2
                                    }) }}</td>
                                <!-- <td>{{ data.Closing_Stock }}</td> -->
                                <td>{{ isNaN(parseFloat(data.Closing_Stock)) ? '' :
                                    parseFloat(data.Closing_Stock).toLocaleString('en-US', {
                                        minimumFractionDigits: 2, maximumFractionDigits: 2
                                    }) }}</td>
                                <!-- <td>{{ data.Delivered_Volume }}</td> -->
                                <td>{{ isNaN(parseFloat(data.Delivered_Volume)) ? '' :
                                    parseFloat(data.Delivered_Volume).toLocaleString('en-US', {
                                        minimumFractionDigits: 2, maximumFractionDigits: 2
                                    }) }}</td>
                                <!-- <td>{{ data.Dip_Sale }}</td> -->
                                <td>{{ isNaN(parseFloat(data.Dip_Sale)) ? '' :
                                    parseFloat(data.Dip_Sale).toLocaleString('en-US', {
                                        minimumFractionDigits: 2, maximumFractionDigits: 2
                                    }) }}</td>
                                <!-- <td>{{ data.Total_Transaction_Volume }}</td> -->
                                <td>{{ isNaN(parseFloat(data.Total_Transaction_Volume)) ? '' :
                                    parseFloat(data.Total_Transaction_Volume).toLocaleString('en-US', {
                                        minimumFractionDigits: 2, maximumFractionDigits: 2
                                    }) }}</td>
                                <!-- <td>{{ data.Variation }}</td> -->
                                <td>{{ isNaN(parseFloat(data.Variation)) ? '' :
                                    parseFloat(data.Variation).toLocaleString('en-US', {
                                        minimumFractionDigits: 2, maximumFractionDigits: 2
                                    }) }}</td>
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
// import orderBy from "lodash/orderBy";
// const purify = o => JSON.parse(JSON.stringify(o)); // purify data
export default {
    data() {
        return {
            page_head: {
                name: "Hourly Inventory Report"
            },
            options: {
                format: "YYYY-MM-DD HH:mm", // 24hours
                // format: "YYYY-MM-DD hh:mm",
                useCurrent: true
            },
            tblClass: "table-bordered",
            tblStyle: "color:#194894",
            // columns: [
            //     { title: "Inventory Id", field: "Inventory_Id" },
            //     { title: "Inventory Date", field: "Inventory_Date" },
            //     { title: "Tank No", field: "Tank_No" },
            //     { title: "Product Name", field: "Product_Name" },
            //     { title: "Volume", field: "Volume" },
            //     { title: "Ullage", field: "Ullage" },
            //     { title: "Height", field: "Height" },
            //     { title: "Temperature", field: "Temperature" },
            //     { title: "Water", field: "Water" },
            //     { title: "Water Height", field: "Water_Height" },
            //     { title: "DensityStatus", field: "Density_Status" },
            //     { title: "DensityActual", field: "DensityActual" },
            //     { title: "DensityAt15Deg", field: "DensityAt15Deg" },
            //     { title: "HOS Received Date", field: "Received_Date" }
            // ],
            total: 0,
            query: {},
            Pagination: false,
            HeaderSettings: false,
            headerprops: {
                headername: "Hourly Inventory Report",
                issummary: true,
                isadd_icon: false,
                isrestore_icon: false
            }
        };
    },
    created() {
        this.fetchsitedata()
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
        ...mapGetters("HourlyInventoryIndex", [
            "formLoading",
            "tableLoading",
            "para",
            "site",
            "inventory",
            "tanklist",
            "excel",
        ])
    },
    methods: {
        ...mapActions("HourlyInventoryIndex", [
            "resetstate",
            "fetchsitedata",
            "fetchdata",
            "setSdate",
            "setEdate",
            "setSiteId",
            "setTank"
        ]),
        updateSdate(value) {
            this.setSdate(value);
        },
        updateEdate(value) {
            this.setEdate(value);
        },
        updateSite(value) {
            this.setSiteId(value);
        },
        updateTank(value) {
            this.setTank(value);
        },
        submitForm() {

            this.fetchdata();
        }
    }
};
</script>
