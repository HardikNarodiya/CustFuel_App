<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <div class="card-body">
                <!-- Full screen loader -->
                <!-- <loadingoverlay-component v-if="loading"></loadingoverlay-component> -->
                <!-- Simple loader -->
                <!-- <loadingtable-component v-if="loading"></loadingtable-component> -->
                <form @submit.prevent="submitForm" class="form-horizontal">
                    <div class="card-body">
                        <div class="form-group row position-relative">
                            <!-- 🔄 Spinner Overlay -->
                            <div v-if="formLoading"
                                class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                                style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                                <i class="fa fa-refresh mr-3" :class="{ 'fa-spin': formLoading }"></i>
                                <strong>{{ $t("Please_Wait...") }}</strong>
                            </div>
                            <div class="form-group row w-100">
                                <label class="col-sm-2 col-form-label">{{ $t("Start_Date") }}</label>
                                <div class="col-md-3">
                                    <date-picker id="Start_Date" :value="para.Start_Date" @input="updateSdate"
                                        :config="options" required autocomplete="off"></date-picker>
                                </div>
                                <label class="col-sm-2 col-form-label">{{ $t("End_Date") }}</label>
                                <div class="col-md-3">
                                    <date-picker id="End_Date" :value="para.End_Date" @input="updateEdate"
                                        :config="options" required autocomplete="off"></date-picker>
                                </div>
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
                                <div class="col-md-2"></div>
                                <div class="col-md-1">
                                    <vue-button-spinner class="btn btn-primary btn-block btn-sm"
                                        :isLoading="tableLoading" :disabled="tableLoading">
                                        <template v-if="!tableLoading">{{ $t("Go") }}</template>
                                        <template v-if="tableLoading">{{ $t("Wait...") }}</template>
                                    </vue-button-spinner>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                <!-- ttreceipt Summary Here -->
                <!-- <datatable v-if="!loading" v-bind="$data" /> -->
                <!-- <div class="table-responsive " style="color: #194894">
                    <datatable v-if="!loading" v-bind="$data" :data="ttreceipt" />
                </div> -->
                <div class="table-responsive">
                    <table id="table1"
                        class="table table-bordered datatable_fake_class table-striped table-hover table-sm text-center"
                        style="color: #194894">
                        <thead>
                            <tr>
                                <th>{{ $t("Delivery_Id") }}</th>
                                <th>{{ $t("Start_Time") }}</th>
                                <th>{{ $t("End_Time") }}</th>
                                <th>{{ $t("Tank_No") }}</th>
                                <th>{{ $t("Product_Name") }}</th>
                                <th>{{ $t("Start_Volume") }}</th>
                                <th>{{ $t("End_Volume") }}</th>
                                <th>{{ $t("Start_Temperature") }}</th>
                                <th>{{ $t("End_Temperature") }}</th>
                                <th>{{ $t("Net_Volume") }}</th>
                                <th>{{ $t("Invoice_No") }}</th>
                                <th>{{ $t("Invoice_Date") }}</th>
                                <th>{{ $t("Invoice_Qty") }}</th>
                                <th>{{ $t("HOS_Received_Date") }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-if="tableLoading">
                                <td colspan="15"><strong>{{ $t("Loading_data...") }} </strong></td>
                            </tr>
                            <tr v-else-if="ttreceipt.length == 0">
                                <td colspan="15" align="center" style="background-color: #efefef;">({{ $t("No_Data") }})
                                </td>
                            </tr>
                            <tr v-else v-for="(data, index) in ttreceipt">
                                <td>{{ data.Delivery_Id }}</td>
                                <td>{{ data.Start_Time }}</td>
                                <td>{{ data.End_Time }}</td>
                                <td>{{ data.Tank_No }}</td>
                                <td>{{ data.Product_Name }}</td>
                                <!-- <td>{{ data.Start_Volume }}</td> -->
                                 <td>{{ isNaN(parseFloat(data.Start_Volume)) ? '' :
                                    parseFloat(data.Start_Volume).toLocaleString('en-US', {
                                        minimumFractionDigits: 2, maximumFractionDigits: 2
                                    }) }}</td>
                                <!-- <td>{{ data.End_Volume }}</td> -->
                                 <td>{{ isNaN(parseFloat(data.End_Volume)) ? '' :
                                    parseFloat(data.End_Volume).toLocaleString('en-US', {
                                        minimumFractionDigits: 2, maximumFractionDigits: 2
                                    }) }}</td>
                                <td>{{ data.Start_Temp }}</td>
                                <td>{{ data.End_Temp }}</td>
                                <!-- <td>{{ data.Net_Volume }}</td> -->
                                 <td>{{ isNaN(parseFloat(data.Net_Volume)) ? '' :
                                    parseFloat(data.Net_Volume).toLocaleString('en-US', {
                                        minimumFractionDigits: 2, maximumFractionDigits: 2
                                    }) }}</td>
                                <td>{{ data.Invoice_No }}</td>
                                <td>{{ data.Invoice_Date }}</td>
                                <!-- <td>{{ data.Invoice_Qty }}</td> -->
                                 <td>{{ isNaN(parseFloat(data.Invoice_Qty)) ? '' :
                                    parseFloat(data.Invoice_Qty).toLocaleString('en-US', {
                                        minimumFractionDigits: 2, maximumFractionDigits: 2
                                    }) }}</td>
                                <td>{{ data.ReceivedDate }}</td>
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
                name: "TT Receipt Report"
            },
            options: {
                format: "YYYY-MM-DD", // 24hours
                useCurrent: true
            },
            tblClass: "table-bordered datatable_fake_class table-striped table-hover table-sm",
            tblStyle: "color:#194894",
            // columns: [
            //     { title: "Delivery Id", field: "Delivery_Id" },
            //     { title: "Start Time", field: "Start_Time" },
            //     { title: "End Time", field: "End_Time" },
            //     { title: "Tank No", field: "Tank_No" },
            //     { title: "Product Name", field: "Product_Name" },
            //     { title: "Start Volume", field: "Start_Volume" },
            //     { title: "End Volume", field: "End_Volume" },
            //     { title: "Start Temperature", field: "Start_Temp" },
            //     { title: "End Temperature", field: "End_Temp" },
            //     { title: "Net Volume", field: "Net_Volume" },
            //     { title: "Invoice No", field: "Invoice_No" },
            //     { title: "Invoice Date", field: "Invoice_Date" },
            //     { title: "Invoice Qty", field: "Invoice_Qty" },
            //     { title: "HOS Received Date", field: "ReceivedDate" }
            // ],
            total: 0,
            query: {},
            Pagination: false,
            HeaderSettings: false,
            headerprops: {
                headername: "TT Receipt Report",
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
        ...mapGetters("TTReceiptIndex", [
            "formLoading",
            "tableLoading",
            "para",
            "site",
            "ttreceipt"
        ])
    },
    methods: {
        ...mapActions("TTReceiptIndex", [
            "resetstate",
            "fetchsitedata",
            "fetchdata",
            "setSdate",
            "setEdate",
            "setSiteId",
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
        submitForm() {
            this.fetchdata()
                .then(response => {
                    // this.$awn.success(response);
                })
                .catch(error => {
                    this.$awn.warning(error);
                    //Display error in sweet alert
                })
        }
    }
};
</script>
