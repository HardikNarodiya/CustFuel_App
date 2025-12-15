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
                                <label class="col-sm-2 col-form-label">{{ $t("Start_Date") }}</label>
                                <div class="col-md-3">
                                    <date-picker id="Start_Date" :value="para.Start_Date" @input="updateSdate"
                                        :config="options" required autocomplete="off"></date-picker>
                                </div>
                                <label class="col-sm-2 col-form-label">{{ $t("End_Date") }}</label>
                                <div class="col-md-3">
                                    <date-picker id="Start_Date" :value="para.End_Date" @input="updateEdate"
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
                                    <download-excel :data="excel" name="GoodsReceiptReport.xls">
                                        <input type="button" class="btn btn-block btn-sm btn-success" value="XLS"
                                            :disabled="recordlist.length == 0" />
                                    </download-excel>
                                </div>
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

                    <div class="table-responsive"
                        :style="(recordlist.length > 0) ? { maxHeight: '650px', overflowY: 'auto' } : {}">
                        <table id="table1"
                            class="table table-bordered datatable_fake_class table-striped table-hover table-sm text-center"
                            style="color: #194894">
                            <thead>
                                <tr>
                                    <th>{{ $t("Plant_Code") }}</th>
                                    <th>{{ $t("Dnote_No.") }}</th>
                                    <th>{{ $t("Product") }}</th>
                                    <th>{{ $t("Dnote_Quantity") }}</th>
                                    <th>{{ $t("Transporter") }}</th>
                                    <th>{{ $t("Driver") }}</th>
                                    <th>{{ $t("Truck_Number") }}</th>
                                    <th>{{ $t("Invoice_Date") }}</th>
                                    <th>{{ $t("Meter_Qty") }}</th> <!-- Sum of Meter_Offloaded_Qty -->
                                    <th>{{ $t("Received_Qty") }}</th>
                                    <!-- Sum of 'Net_Vol' from deliverydata manual dnotewise-->
                                    <th>{{ $t("Offloading_Qty") }}</th>
                                    <!-- Sum of 'Invoice_Qty' from deliverydata manual dnotewise-->
                                    <th>{{ $t("Shortage") }}</th> <!-- Net Vol - Dip Qty -->
                                    <th>{{ $t("Status") }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="tableLoading">
                                    <td colspan="15"><strong>{{ $t("Loading_data...") }} </strong></td>
                                </tr>
                                <tr v-else-if="recordlist.length == 0">
                                    <td colspan="26" align="center" style="background-color: #efefef;"> ({{
                                        $t("No_Data") }}) </td>
                                </tr>
                                <tr v-else v-for="(data, index) in recordlist" :key="data.id">
                                    <td>{{ data.Site_Id }}</td>
                                    <td>{{ data.Dnote_No }}</td>
                                    <td>{{ data.Product_Name }}</td>
                                    <td>{{ data.Product_Quantity }}</td>
                                    <td>{{ data.Transporter }}</td>
                                    <td>{{ data.Driver_Name }}</td>
                                    <td>{{ data.Truck_Number }}</td>
                                    <td>{{ data.Invoice_Date }}</td>
                                    <!-- <td>{{ data.meter_qty }}</td> -->
                                    <td>{{ isNaN(parseFloat(data.meter_qty)) ? '' :
                                        parseFloat(data.meter_qty).toLocaleString('en-US', {
                                            minimumFractionDigits: 2, maximumFractionDigits: 2
                                        }) }}</td>
                                    <!-- <td>{{ data.net_qty }}</td> -->
                                    <td>{{ isNaN(parseFloat(data.net_qty)) ? '' :
                                        parseFloat(data.net_qty).toLocaleString('en-US', {
                                            minimumFractionDigits: 2, maximumFractionDigits: 2
                                        }) }}</td>
                                    <!-- <td>{{ data.dip_qty }}</td> -->
                                    <td>{{ isNaN(parseFloat(data.dip_qty)) ? '' :
                                        parseFloat(data.dip_qty).toLocaleString('en-US', {
                                            minimumFractionDigits: 2, maximumFractionDigits: 2
                                        }) }}</td>
                                    <td>{{ isNaN(data.net_qty - data.dip_qty) ? 0 : (data.net_qty
                                        - data.dip_qty).toFixed(2) }} <!-- Net Vol - Dip Qty -->
                                    </td>
                                    <td :class="(data.FCC_Ack == 0 ? 'text-danger' : 'text-success')">
                                        <strong> {{ data.FCC_Ack == 0 ? 'Pending' : 'Used' }}</strong>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>
<script>
import { mapGetters, mapActions } from "vuex";

export default {
    data() {
        return {
            options: {
                format: "YYYY-MM-DD", // 24hours
                useCurrent: true
            },

            page_head: {
                name: "Goods Receipt Report"
            },
            headerprops: {
                headername: "Goods Receipt Report",
                issummary: false
            },

            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: "Set"
            }
        };
    },
    created() {
        // this.fetchdevisiondata()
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
        ...mapGetters("GoodsReceiptReportIndex", [
            "formLoading",
            "tableLoading",
            "para",
            "site",
            "excel",
            "recordlist"
        ])
    },
    methods: {
        ...mapActions("GoodsReceiptReportIndex", [
            "resetstate",
            "fetchsitedata",
            "FetchGoodsReceiptData",
            "setSiteId",
            "setSdate",
            "setEdate"
        ]),
        updateSite(value) {
            this.setSiteId(value);
        },
        updateSdate(value) {
            this.setSdate(value);
        },
        updateEdate(value) {
            this.setEdate(value);
        },
        submitForm() {
            this.FetchGoodsReceiptData();
        },
    }
};
</script>