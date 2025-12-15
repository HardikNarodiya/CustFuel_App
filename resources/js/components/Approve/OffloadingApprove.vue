<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <div class="card-body">
                <form @submit.prevent="submitForm" class="form-horizontal">
                    <div class="card-body">
                        <div class="form-group row">
                            <!-- <label class="col-sm-2 col-form-label">RO Code</label>
                            <div class="col-md-4">
                                <v-select name="Site_Id" label="Site_Name" @input="updateSite" :value="para.Site_Id"
                                    :reduce="Site_Id => Site_Id.Site_Id" :options="site">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!para.Site_Id" v-bind="attributes"
                                            v-on="events" />
                                    </template>
</v-select>
</div> -->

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
                            <div class="col-md-1">
                                <vue-button-spinner class="btn btn-primary btn-block btn-sm" :isLoading="tableLoading"
                                    :disabled="tableLoading">
                                    <template v-if="!tableLoading">{{ $t("Go") }}</template>
                                    <template v-if="tableLoading">{{ $t("Wait...") }}</template>
                                </vue-button-spinner>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive"
                        :style="(recordlist.length > 0) ? { maxHeight: '650px', overflowY: 'auto' } : {}">
                        <table class="table table-bordered table-striped table-hover table-sm" style="color: #194894">
                            <thead>
                                <tr>
                                    <th>{{ $t("Approve") }}</th>
                                    <th>{{ $t("Delete") }}</th>
                                    <th>{{ $t("Plant_Code") }} </th>
                                    <th>{{ $t("Plant_Name") }}</th>
                                    <th>{{ $t("Tank_No") }}</th>
                                    <th>{{ $t("Product") }}</th>
                                    <th>{{ $t("Dnote_No") }}</th>
                                    <th>{{ $t("Loaded_From") }}</th>
                                    <th>{{ $t("Dnote_Qty") }}</th>
                                    <th>{{ $t("Driver_Name") }}</th>
                                    <th>{{ $t("Truck_No") }}</th>
                                    <th>{{ $t("Trasporter_Name") }}</th>
                                    <th>{{ $t("Open_Dip") }}</th>
                                    <th>{{ $t("Close_Dip") }}</th>
                                    <th>{{ $t("Open_Stock") }}</th>
                                    <th>{{ $t("Close_Stock") }}</th>
                                    <th>{{ $t("Offloading_Stock") }}</th> <!-- Net Volume-->
                                    <th>{{ $t("Received_Qty") }}</th> <!-- Dip Qty-->
                                    <th>{{ $t("Shortage") }}</th>
                                    <th>{{ $t("Generate_Date") }}</th>
                                    <!-- <th>Status</th> -->
                                    <!-- <th>View Image</th> -->
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Loading State -->
                                <tr v-if="tableLoading">
                                    <td colspan="26" align="center"><strong> {{ $t("Loading_data...") }}</strong></td>
                                </tr>

                                <!-- No Data State -->
                                <tr v-else-if="recordlist.length == 0">
                                    <td colspan="25" align="center" style="background-color: #efefef;">
                                        ({{ $t("No_Data") }})
                                    </td>
                                </tr>

                                <!-- Data Rows -->
                                <tr v-else v-for="(data, index) in recordlist" :key="data.id">
                                    <td><input type="button" class="btn btn-sm btn-success" value="Approve"
                                            @click="ApproveOffloading(data)"></td>
                                    <td><input type="button" class="btn btn-sm btn-danger" value="Delete"
                                            @click="Deleteoffloading(data)">
                                    </td>
                                    <td>{{ data.Site_Id }}</td>
                                    <td>{{ data.Site_Name }}</td>
                                    <td>{{ data.Tank_No }}</td>
                                    <td>{{ data.Product_Name }}</td>
                                    <td>{{ data.Invoice_No }}</td>
                                    <td>{{ data.Location_Name }}</td>
                                    <td>{{ data.Product_Qty }}</td>
                                    <td>{{ data.Driver_Name }}</td>
                                    <td>{{ data.Truck_No }}</td>
                                    <td>{{ data.Transporter }}</td>
                                    <td>{{ data.Open_Dip }}</td>
                                    <td>{{ data.Close_Dip }}</td>
                                    <td>{{ data.Open_Stock }}</td>
                                    <td>{{ data.Close_Stock }}</td>
                                    <td>{{ data.Received_Qty }}</td>
                                    <td>{{ data.Invoice_Qty }}</td>
                                    <td>{{ (data.Received_Qty - data.Invoice_Qty).toFixed(2) }}</td>
                                    <td>{{ data.Sys_Gen_Time }}</td>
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
                // format: "YYYY-MM-DD hh:mm", // 12hours
            },

            page_head: {
                name: this.$t("Offloading_Approve")
            },
            headerprops: {
                headername: this.$t("Offloading_Approve"),
                issummary: false
            },
            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: "Set"
            },
            User: User,

        };
    },
    created() {
        // this.fetchdevisiondata()        
        // this.fetchsitedata()
        //     .then(response => { })
        //     .catch(error => { });
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("OffloadingApprove", [
            "loading",
            "tableLoading",
            "formLoading",
            "para",
            // "site",
            "recordlist"
        ]),
    },
    methods: {
        ...mapActions("OffloadingApprove", [
            "resetstate",
            // "fetchsitedata",
            // "setSiteId",
            "setSdate",
            "setEdate",
            "fetchpendingoffloading",
            "approveoffloading",
            "deleteoffloading"
        ]),
        // updateSite(value) {
        //     this.setSiteId(value);
        // },
        updateSdate(value) {
            this.setSdate(value);
        },
        updateEdate(value) {
            this.setEdate(value);
        },
        submitForm() {
            this.fetchpendingoffloading();
        },
        ApproveOffloading(data) {
            let deliveryid = data.id;
            let siteid = data.Site_Id;
            var user = this.User;
            var approvedata = {
                id: deliveryid,
                Site_Id: siteid,
                UserName: user.Name
            };
            //Ask Prompt before Save Readings ask user
            this.$swal({
                title: 'Do you Want Offloading Data Approve ?',
                text: 'Plant Code ' + siteid + ' &  D.Note No. ' + data.Invoice_No,
                showCancelButton: true,
                confirmButtonText: 'Yes',
                confirmButtonColor: '#24a0ed',
                focusCancel: true,
                reverseButtons: true,
            }).then((result) => {
                if (result.value) {
                    //Accepting the condition by client                           
                    this.approveoffloading(approvedata).then(response => {
                        if (response.status == 200) {
                            this.$awn.success(response.message);
                            this.fetchpendingoffloading();
                        } else {
                            this.$awn.warning(response.message);
                        }
                    });
                }
            });
        },
        Deleteoffloading(data) {
            let deliveryid = data.id;
            let siteid = data.Site_Id;
            var user = this.User;
            var deletedata = {
                id: deliveryid,
                Site_Id: siteid,
                UserName: user.Name
            };
            //Ask Prompt before Save Readings ask user
            this.$swal({
                title: 'Do you Want Delete Offloading Data ?',
                text: 'Plant Code ' + siteid + ' &  D.Note No. ' + data.Invoice_No,
                showCancelButton: true,
                confirmButtonText: 'Yes',
                confirmButtonColor: '#24a0ed',
                focusCancel: true,
                reverseButtons: true,
            }).then((result) => {
                if (result.value) {
                    //Accepting the condition by client                           
                    this.deleteoffloading(deletedata).then(response => {
                        if (response.status == 200) {
                            this.$awn.success(response.message);
                            this.fetchpendingoffloading();
                        } else {
                            this.$awn.warning(response.message);
                        }
                    });
                }
            });

        }
    }
};
</script>
