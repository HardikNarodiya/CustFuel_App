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
                    <div class="card-body position-relative">
                        <div v-if="formLoading"
                            class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                            style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                            <i class="fa fa-refresh mr-3" :class="{ 'fa-spin': formLoading }"></i>
                            <strong> {{ $t("Please_Wait...") }}</strong>
                        </div>
                        <div class="form-group row">
                            <!-- Division as country -->
                            <label class="col-sm-2 col-form-label">{{ $t("Country") }}</label>
                            <div class="col-md-3">
                                <v-select name="Division" label="Division_Name" @input="updateDivision"
                                    :value="para.Division_Id" :reduce="Division => Division.id" :options="division">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!para.Division_Id" v-bind="attributes"
                                            v-on="events" />
                                    </template>
                                </v-select>
                            </div>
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
                        </div>
                        <div class="form-group row">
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

                            <!-- <div class="col-md-1"></div> -->
                            <!-- <label class="col-sm-1 col-form-label">End Date</label>
                            <div class="col-md-3">
                                <date-picker id="End_Date" :value="para.End_Date" @input="updateEdate" :config="options"
                                    required autocomplete="off"></date-picker>
                            </div> -->
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">{{ $t("MOP") }}</label>
                            <div class="col-md-3">
                                <v-select name="MOP" label="Mop_Type" @input="updateMOP" :value="para.MOP"
                                    :reduce="(MOPlist) => MOPlist.Mop_Type" :options="MOPlist">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" v-bind="attributes" v-on="events" />
                                    </template>
                                </v-select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-md-1">
                                <download-excel :data="excel" name="MOPWiseData.xls">
                                    <input type="button" class="btn btn-block btn-sm btn-success" value="XLS"
                                        :disabled="recordlist.length == 0" />
                                </download-excel>
                            </div>
                            <div class="offset-md-10 col-md-1">
                                <vue-button-spinner class="btn btn-primary btn-block btn-sm" :isLoading="tableLoading"
                                    :disabled="tableLoading">
                                    <template v-if="!tableLoading">{{ $t("Go") }}</template>
                                    <template v-if="tableLoading">{{ $t("Wait...") }}</template>
                                </vue-button-spinner>
                            </div>

                        </div>
                    </div>
                    <div class="offset-md-10">
                        <pagination v-if="!loading" :data="Object.assign({}, recordlist)"
                            @pagination-change-page="submitForm" :limit="2">
                        </pagination>
                    </div>
                    <div class="table-responsive"
                        :style="(recordlist.length >= 0 || recordlist.data.length >= 0) ? { maxHeight: '600px', overflowY: 'auto' } : {}">

                        <table id="table1"
                            class="table table-bordered datatable_fake_class table-striped table-hover table-sm text-center"
                            style="color: #194894">
                            <thead>
                                <tr>
                                    <th class="text-center" v-if="User.Role_Id == 1 || User.Role_Id == 2">{{
                                        $t("Action") }}</th>
                                    <th>{{ $t("PlantCode") }}</th>
                                    <th>{{ $t("Trx_Id") }}</th>
                                    <th>{{ $t("Trx_Date") }}</th>
                                    <th>{{ $t("Pump_No") }}</th>
                                    <th>{{ $t("Nozzle_No") }}</th>
                                    <th>{{ $t("Product_Name") }}</th>
                                    <th>{{ $t("Volume") }}</th>
                                    <th>{{ $t("Amount") }}</th>
                                    <th>{{ $t("Price") }}</th>
                                    <th>{{ $t("Start_Tot.") }}</th>
                                    <th>{{ $t("End_Tot.") }}</th>
                                    <th>{{ $t("MOP") }}</th>
                                    <th>{{ $t("Vehicle_No") }}</th>
                                    <th>{{ $t("Tag_Id") }}</th>
                                    <th>{{ $t("Order_No") }}</th>
                                    <th>{{ $t("Order_Qty") }}</th>
                                    <th>{{ $t("Driver_Name") }}</th>
                                    <th>{{ $t("Cust._No") }}</th>
                                    <th>{{ $t("Cust._Name") }}</th>
                                    <th>{{ $t("DSM_Name") }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- <tr v-if="recordlist.length == 0 || recordlist.data.length == 0">
                                    <td colspan="26" align="center" style="background-color: #efefef;"> ({{
                                        $t("No_Data") }}) </td>
                                </tr>
                                <tr v-for="(data, index) in recordlist.data" :key="data.id"> -->
                                <!-- Loading State -->
                                <tr v-if="tableLoading">
                                    <td colspan="26"><strong>{{ $t('Loading_data...') }}</strong></td>
                                </tr>

                                <!-- No Data State -->
                                <tr v-else-if="recordlist.data.length == 0">
                                    <td colspan="25" style="background-color: #efefef;" class="text-center">(No Data)
                                    </td>
                                </tr>

                                <!-- Data Rows -->
                                <tr v-else v-for="(data, index) in recordlist.data" :key="data.id">
                                    <!-- Disabled when MOP is Credit -->
                                    <td class="text-center"><button class="btn btn-sm bg-danger" style="color: white;"
                                            v-if="User.Role_Id == 1 || User.Role_Id == 2"
                                            :disabled="data.MOP == 'CREDIT'" @click="MOPChangePopup(data)">
                                            {{ $t("MopChange") }}</button>
                                    </td>
                                    <td>{{ data.Site_Id }} </td>
                                    <td class="text-nowrap">{{ data.Transaction_Id }} </td>
                                    <td class="text-nowrap">{{ data.Transaction_Date }} </td>
                                    <td>{{ data.Pump_No }} </td>
                                    <td>{{ data.Nozzle_No }} </td>
                                    <td>{{ data.Product_Name }} </td>
                                    <td>{{ data.Volume }} </td>
                                    <td>{{ Number(data.Amount).toLocaleString() }} </td>
                                    <td>{{ data.Unit_Price }} </td>
                                    <td>{{ data.Start_Totalizer }} </td>
                                    <td>{{ data.End_Totalizer }} </td>
                                    <td>{{ data.MOP }} </td>
                                    <td>{{ data.Vehicle_No }} </td>
                                    <td>{{ data.Tag_Id }} </td>
                                    <td class="text-nowrap">{{ data.Depo_No }} </td>
                                    <td>{{ data.Odometer }} </td>
                                    <td>{{ data.Driver_Id }} </td>
                                    <td>{{ data.Route_Id }} </td>
                                    <td>{{ data.Route_Id3 }} </td>
                                    <td class="text-nowrap">{{ data.Route_Id2 }}</td>

                                </tr>
                            </tbody>
                        </table>
                    </div>
                </form>
            </div>
            <!-- MOP Change Modal -->
            <div class="modal fade" data-backdrop="static" data-keyboard="false" id="viewmop" tabindex="-1"
                role="dialog" aria-labelledby="viewmopLabel" aria-hidden="true">
                <!-- <loadingoverlay-component v-if="loading"></loadingoverlay-component> -->
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title text-uppercase" id="exampleModalLabel">
                                <i class="fas fa-cash"></i> &nbsp;<strong><span class="text-danger">
                                        {{ $t("MOP_Change") }}</span></strong>
                                &nbsp;
                            </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                                @click="CloseEvent()">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">{{ $t("Trx_Id") }}</label>
                                <div class="col-md-4">
                                    <input name="Transaction_Id" type="text" class="form-control"
                                        v-model="MOPChange.Transaction_Id" readonly />
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">MOP</label>
                                <div class="col-md-4">
                                    <v-select name="MOP_Type" label="Mop_Type" v-model="MOPChange.MopType"
                                        :reduce="MOP => MOP.Mop_Type" :options="MOPlist">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!MOPChange.MopType" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                            </div>
                            <!-- If MOP is Card -->
                            <div class="form-group row" v-if="MOPChange.MopType == 'CARD'">
                                <label class="col-sm-3 col-form-label">{{ $t("Machine_Type") }}</label>
                                <div class="col-md-4">
                                    <v-select name="Machine_Type" label="Machine_Type" v-model="MOPChange.Machine_Type"
                                        :reduce="MOP => MOP.Machine_Type" :options="Machinelist">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!MOPChange.Machine_Type"
                                                v-bind="attributes" v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                            </div>
                            <!-- If MOP is CREDIT -->
                            <div class="form-group row" v-if="MOPChange.MopType == 'CREDIT'">
                                <label class="col-sm-3 col-form-label">{{ $t("Order_No") }}</label>
                                <div class="col-md-4">
                                    <input name="Order_No" type="text" class="form-control" maxlength="15"
                                        placeholder="Enter Order No.." v-model="MOPChange.Order_No" required />
                                </div>
                            </div>
                            <!-- If MOP is CREDIT -->
                            <div class="form-group row" v-if="MOPChange.MopType == 'CREDIT'">
                                <label class="col-sm-3 col-form-label">{{ $t("OTP") }}</label>
                                <div class="col-md-4">
                                    <input name="Order_OTP" type="text" class="form-control" maxlength="15"
                                        @keypress="isNumber($event)" placeholder="Enter Order OTP.."
                                        v-model="MOPChange.Order_OTP" required />
                                </div>
                            </div>

                        </div>
                        <div v-if="tableLoading" class="form-group row">
                            <div class="col-md-10 text-center">
                                <strong>
                                    {{ $t('Loading_data...') }}
                                </strong>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-success" @click="saveMopChange()">
                                Save
                            </button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal" @click="CloseEvent()">
                                {{ $t("Close") }}</button>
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
            User: User, //get user details from Session
            //For popup modal variable
            MOPChange: {
                RowId: null,
                Sid: null,
                Transaction_Id: null,
                MopType: null,
                Machine_Type: null,
                Order_No: null,
                Order_OTP: null,
            },
            options: {
                format: "YYYY-MM-DD HH:mm", // 24hours
                useCurrent: true
                // format: "YYYY-MM-DD hh:mm", // 12hours
            },

            page_head: {
                name: (User.Role_Id == 4 && User.User_Type == 3) ? this.$t("MOP_Wise_Report") : this.$t("MOP_Change")
            },
            headerprops: {
                headername: (User.Role_Id == 4 && User.User_Type == 3) ? this.$t("MOP_Wise_Report") : this.$t("MOP_Change"),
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
        if (!this.recordlist.data) this.recordlist.data = [];
        // this.fetchdevisiondata()
        this.fetchdevisiondata()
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
        ...mapGetters("MOPChangeIndex", [
            "loading",
            "formLoading",
            "tableLoading",
            "para",
            "site",
            "excel",
            "recordlist",
            "MOPlist",
            "Machinelist",
            "division",
        ])
    },
    methods: {
        ...mapActions("MOPChangeIndex", [
            "resetstate",
            "fetchdevisiondata",
            // "fetchsitedata",
            "FetchMOPData",
            "updateMopType",
            "setSiteId",
            "setSdate",
            "setEdate",
            "setDivisionId",
            "setMOP"
        ]),
        updateDivision(value) {
            this.setDivisionId(value);
        },
        updateSite(value) {
            this.setSiteId(value);
        },
        updateSdate(value) {
            this.setSdate(value);
        },
        updateEdate(value) {
            this.setEdate(value);
        },
        updateMOP(value) {
            this.setMOP(value);
        },
        submitForm(page) {
            if (typeof page === "undefined") {
                page = 1;
            }
            this.FetchMOPData(page);
        },
        MOPChangePopup(MopData) {
            this.MOPChange.MopType = MopData.MOP;
            this.MOPChange.RowId = MopData.id;
            this.MOPChange.Sid = MopData.Sid;
            this.MOPChange.Transaction_Id = MopData.Transaction_Id;
            //Set Already Entered Value Null
            this.MOPChange.Machine_Type = null;
            this.MOPChange.Order_No = null;
            this.MOPChange.Order_OTP = null;
            // Show the modal
            $('#viewmop').modal('show');
        },
        //update Mop function (on model update click)
        saveMopChange() {
            var isSave = false;
            const params = this.MOPChange;
            if (this.MOPChange.MopType != null) {
                if (this.MOPChange.MopType == 'CARD') {
                    if (this.MOPChange.Machine_Type != null) {
                        isSave = true;
                    } else {
                        this.$eventHub.$awn.warning("Machine Type is required"); // error
                    }
                } else if (this.MOPChange.MopType == 'CREDIT') {
                    if (this.MOPChange.Order_No != null && this.MOPChange.Order_OTP != null) {
                        isSave = true;
                    } else {
                        this.$eventHub.$awn.warning("Order No  and OTP  Both are required"); // error
                    }
                } else if (this.MOPChange.MopType == 'CASH' || this.MOPChange.MopType == 'ONLINE' || this.MOPChange.MopType == 'PUMPTEST') {
                    // if user select Cash or Online or PUMPTEST then no need to extra operation just update it in table
                    isSave = true;
                }

                if (isSave) {
                    //If All Requirement is fulfiled then save function execute
                    this.updateMopType(params)
                        .then((response) => {
                            let dataresponse = response;
                            if (dataresponse.status === 200) {
                                this.$eventHub.$awn.success(
                                    dataresponse.data.message
                                );
                                $(`#viewmop`).modal("hide");
                                this.MOPChange.RowId = null;
                                this.MOPChange.Sid = null;
                                this.MOPChange.Transaction_Id = null;
                                this.MOPChange.MopType = null;
                                this.MOPChange.Machine_Type = null;
                                this.MOPChange.Order_No = null;
                                this.MOPChange.Order_OTP = null;
                                //After complete mop change call submit function(default page 1)
                                this.submitForm(1);
                            }
                        })
                        .catch((error) => {
                            console.log(error);
                            this.$eventHub.$awn.warning(error); // error
                        });
                }
            } else {
                this.$eventHub.$awn.warning("MOP is required"); // error
            }
        },
        isNumber: function (evt) {
            evt = evt ? evt : window.event;
            var charCode = evt.which ? evt.which : evt.keyCode;
            if (
                charCode > 31 &&
                (charCode < 48 || charCode > 57) &&
                charCode !== 46
            ) {
                evt.preventDefault();
            } else {
                return true;
            }
        },
        CloseEvent() {
            $('#viewmop').modal('hide');
        }
    }
};
</script>