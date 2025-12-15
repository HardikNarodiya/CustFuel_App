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
                                    <vue-button-spinner class="btn btn-primary btn-block btn-sm"
                                        :isLoading="tableLoading" :disabled="tableLoading">
                                        <template v-if="!tableLoading">{{ $t("Go") }}</template>
                                        <template v-if="tableLoading">{{ $t("Wait...") }}</template>
                                    </vue-button-spinner>
                                </div>
                                <div class="col-md-1">
                                    <download-excel :data="excel" name="OffloadingReport.xls">
                                        <input type="button" class="btn btn-block btn-sm btn-success" value="XLS"
                                            :disabled="recordlist.length == 0" />
                                    </download-excel>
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
                                    <th>{{ $t("DeliveryId") }}</th>
                                    <th>{{ $t("Denote_No") }}</th>
                                    <th>{{ $t("Shift_Id") }}</th>
                                    <th>{{ $t("Shift_No") }}</th>
                                    <th>{{ $t("Tank_No") }}</th>
                                    <th>{{ $t("Product_No") }}</th>
                                    <th>{{ $t("Product_Name") }}</th>
                                    <th>{{ $t("Receive_Date") }}</th>
                                    <th v-if="isTankchartAvl == 1">{{ $t("Open_Dip") }}</th>
                                    <th>{{ $t("Open_Stock") }}</th>
                                    <th v-if="isTankchartAvl == 1">{{ $t("Close_Dip") }}</th>
                                    <th>{{ $t("Close_Stock") }}</th>
                                    <th>{{ $t("Received_Qty(R)") }}</th> <!-- Net Vol-->
                                    <th>{{ $t("Offloading_Qty(O)") }}</th> <!-- Invoice Qty from deliverydata_manual-->
                                    <th>{{ $t("Dip_Short(R-O)") }}</th>
                                    <th>{{ $t("Meter_No") }}</th>
                                    <th>{{ $t("Meter_Receive_Qty(M)") }}</th>
                                    <th>{{ $t("Meter_Short(R-M)") }}</th>
                                    <th>{{ $t("Diif_Meter&Dip") }}</th>
                                    <th>{{ $t("Loaded_From") }}</th>
                                    <th>{{ $t("Driver_Name") }}</th>
                                    <th>{{ $t("Trasporter_Name") }}</th>
                                    <th>{{ $t("Truck_No") }}</th>
                                    <th>{{ $t("SupervisorName") }}</th>
                                    <!-- <th>Status</th> -->
                                    <!-- <th>View Image</th> -->
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="tableLoading">
                                    <td colspan="26"><strong>{{ $t("Loading_data...") }} </strong></td>
                                </tr>
                                <tr v-else-if="recordlist.length == 0">
                                    <td colspan="26" align="center" style="background-color: #efefef;"> ({{
                                        $t("No_Data") }}) </td>
                                </tr>
                                <tr v-else v-for="(data, index) in recordlist" :key="data.id">
                                    <td>{{ data.Site_Id }}</td>
                                    <td>{{ data.Delivery_Id }}</td>
                                    <td>{{ data.Invoice_No }}</td>
                                    <td>{{ data.Shift_Id }}</td>
                                    <td>{{ data.Shift_No }}</td>
                                    <td>{{ data.Tank_No }}</td>
                                    <td>{{ data.Product_No }}</td>
                                    <td>{{ data.Product_Name }}</td>
                                    <td>{{ data.Sys_Gen_Time }}</td>
                                    <!-- <td v-if="isTankchartAvl == 1">{{ data.Start_Height }}</td> -->
                                    <td v-if="isTankchartAvl == 1">{{ isNaN(parseFloat(data.Start_Height)) ? '' :
                                        parseFloat(data.Start_Height).toLocaleString('en-US', {
                                            minimumFractionDigits: 2, maximumFractionDigits: 2
                                        }) }}</td>
                                    <!-- <td>{{ data.Start_Volume }}</td> -->
                                    <td>{{ isNaN(parseFloat(data.Start_Volume)) ? '' :
                                        parseFloat(data.Start_Volume).toLocaleString('en-US', {
                                            minimumFractionDigits: 2, maximumFractionDigits: 2
                                        }) }}</td>
                                    <!-- <td v-if="isTankchartAvl == 1">{{ data.End_Height }}</td> -->
                                    <td v-if="isTankchartAvl == 1">{{ isNaN(parseFloat(data.End_Height)) ? '' :
                                        parseFloat(data.End_Height).toLocaleString('en-US', {
                                            minimumFractionDigits: 2, maximumFractionDigits: 2
                                        }) }}</td>
                                    <!-- <td>{{ data.End_Volume }}</td> -->
                                    <td>{{ isNaN(parseFloat(data.End_Volume)) ? '' :
                                        parseFloat(data.End_Volume).toLocaleString('en-US', {
                                            minimumFractionDigits: 2, maximumFractionDigits: 2
                                        }) }}</td>
                                    <!-- <td>{{ data.received_qty }}</td> -->
                                    <td>{{ isNaN(parseFloat(data.received_qty)) ? '' :
                                        parseFloat(data.received_qty).toLocaleString('en-US', {
                                            minimumFractionDigits: 2, maximumFractionDigits: 2
                                        }) }}</td>
                                    <!-- <td>{{ data.offloading_qty }}</td> -->
                                    <td>{{ isNaN(parseFloat(data.offloading_qty)) ? '' :
                                        parseFloat(data.offloading_qty).toLocaleString('en-US', {
                                            minimumFractionDigits: 2, maximumFractionDigits: 2
                                        }) }}</td>
                                    <td>{{ (parseFloat(data.received_qty) - parseFloat(data.offloading_qty)).toFixed(2)
                                    }}
                                    </td>
                                    <td>{{ data.Meter_No }}</td>
                                    <!-- <td>{{ data.Meter_Offloaded_Qty || 0 }}</td> -->
                                    <td>{{ isNaN(parseFloat(data.Meter_Offloaded_Qty)) ? (0) :
                                        parseFloat(data.Meter_Offloaded_Qty).toLocaleString('en-US', {
                                            minimumFractionDigits: 2, maximumFractionDigits: 2
                                        }) }}</td>
                                    <td>{{ (parseFloat(data.received_qty || 0) - parseFloat(data.Meter_Offloaded_Qty ||
                                        0)).toFixed(2) }}
                                    </td>
                                    <td>{{ ((parseFloat(data.received_qty || 0) - parseFloat(data.Meter_Offloaded_Qty ||
                                        0)) -
                                        (parseFloat(data.received_qty || 0) - parseFloat(data.offloading_qty ||
                                            0))).toFixed(2) }}
                                    </td>
                                    <td>{{ data.loaded_from }}</td>
                                    <td>{{ data.Driver_Name }}</td>
                                    <td>{{ data.Transaporter_Name }}</td>
                                    <td>{{ data.Truck_No }}</td>
                                    <td>{{ data.Supervisor_Name }}</td>
                                    <!-- <td :class="data.Status == 1 ? 'text-success' : 'text-danger'">
                                        <strong>{{ (data.Status == 1) ? 'Completed' : 'Pending' }}</strong>
                                    </td> -->
                                    <!-- <td><button class="btn btn-sm bg-success" style="color: white;"
                                            @click="ViewImagePopup(data.image)"
                                            :disabled="data.image === null || data.image === '' || data.image === '[]' || (Array.isArray(data.image) && data.image.length === 0)">
                                            View Detail</button>
                                    </td> -->
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </form>
                <!-- View Image Modal -->
                <div class="modal fade" data-backdrop="static" data-keyboard="false" id="viewimage" tabindex="-1"
                    role="dialog" aria-labelledby="viewimageLabel" aria-hidden="true">
                    <loadingoverlay-component v-if="tableLoading"></loadingoverlay-component>
                    <div class="modal-dialog modal-xl" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title text-uppercase" id="exampleModalLabel">
                                    <i class="fa fa-image"></i> &nbsp;<span class="text-danger">
                                        View Images</span>
                                    &nbsp;
                                </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <h5 class="text-uppercase text-success" v-if="image.length > 0">
                                    Offloading Photos:
                                </h5>
                                <div class="row form-group">

                                    <div v-for="(image, index) in image" :key="index">
                                        <a :href="'/public/relcon-tech/' + image" target="_blank"
                                            :title="'Image' + (index + 1)">
                                            <img :src="'/public/relcon-tech/' + image" class="imagesize"
                                                @error="handleImageError" :alt="'Image' + (index + 1)" />
                                        </a>
                                    </div>
                                </div>

                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                    Close
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import { mapGetters, mapActions } from "vuex";

export default {
    data() {
        return {
            image: [],
            options: {
                format: "YYYY-MM-DD", // 24hours
                useCurrent: true
                // format: "YYYY-MM-DD hh:mm", // 12hours
            },

            page_head: {
                name: "Offloading Report"
            },
            headerprops: {
                headername: "Offloading Report",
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
        ...mapGetters("OffloadingReportIndex", [
            "formLoading",
            "tableLoading",
            "para",
            "site",
            "excel",
            "recordlist",
            "isTankchartAvl"
        ])
    },
    methods: {
        ...mapActions("OffloadingReportIndex", [
            "resetstate",
            "fetchsitedata",
            "FetchOffloadingData",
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
            this.FetchOffloadingData();
        },
        ViewImagePopup(image) {
            // Show the modal
            if (image != null && image != '[]') {
                this.image = JSON.parse(image);

            } else {
                this.image = [];
            }
            $('#viewimage').modal('show');

        },
        handleImageError(event) {
            event.target.src = '/images/No_Image.jpg';
        }
    }
};
</script>