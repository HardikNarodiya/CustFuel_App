<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <div class="card-body">

                <form @submit.prevent="submitForm" class="form-horizontal">
                    <div class="card-body">
                        <div class="position-relative">
                            <div v-if="formLoading"
                                class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                                style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                                <i class="fa fa-refresh mr-3" :class="{ 'fa-spin': formLoading }"></i>
                                <strong> {{ $t("Please_Wait...") }}</strong>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-1 col-form-label">{{ $t("Plant_Code") }}</label> <!-- Rocode-->
                                <div class="col-md-3">
                                    <v-select name="Site_Id" label="Site_Name" @input="updateSite" :value="para.Site_Id"
                                        :reduce="Site => Site" :options="site" :disabled="IsShiftFlow === 1">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!para.Site_Id" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                                <label class="col-sm-1 col-form-label">{{ $t("Date") }}</label>
                                <div class="col-md-3">
                                    <date-picker id="Start_Date" :value="para.Start_Date" @input="updateSdate"
                                        :config="options" required autocomplete="off"
                                        :disabled="IsShiftFlow === 1"></date-picker>
                                </div>
                                <label class="col-sm-1 col-form-label">{{ ("Shift") }}</label>
                                <div class="col-md-3">
                                    <v-select name="Shift_Id" label="mod_shift_id" :value="para.Shift_Id"
                                        @input="updateshift" :reduce="Shift_Id => Shift_Id" :options="shiftlist"
                                        :disabled="IsShiftFlow === 1">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!para.Shift_Id" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="offset-md-11 col-md-1">
                                    <vue-button-spinner class="btn btn-primary btn-block btn-sm"
                                        :isLoading="tableLoading || formLoading"
                                        :disabled="tableLoading || formLoading">
                                        <template v-if="!tableLoading">{{ $t("Go") }}</template>
                                        <template v-if="tableLoading">{{ $t("Wait...") }}</template>
                                    </vue-button-spinner>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

                <!-- Trx table -->
                <div class="table-responsive ">
                    <table class="table table-bordered datatable_fake_class table-striped table-hover table-sm"
                        style="color: #194894">
                        <thead>
                            <tr>
                                <th>{{ $t("Shift_Id") }}</th>
                                <th>{{ $t("DSM_Name") }}</th>
                                <th>{{ $t("Cash") }}</th>
                                <th>{{ $t("Credit") }}</th>
                                <th>{{ $t("MobilePay") }}</th>
                                <!-- <th>Online</th> -->
                                <th>{{ $t("Card") }}</th>
                                <th>{{ $t("Difference") }}</th>
                                <th>{{ $t("Cash_Collected") }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-if="FinalRecordlist.length == 0">
                                <td colspan="15" align="center" style="background-color: #efefef;">
                                    ({{ $t("No_Data") }}) </td>
                            </tr>
                            <tr v-for="(data, index) in FinalRecordlist" :key="data.id">
                                <td>{{ data.shift_id }}</td>
                                <td>{{ data.dsm_name }}</td>
                                <td>{{ Number(data.cash).toLocaleString() }}</td>
                                <td>{{ Number(data.credit).toLocaleString() }}</td>
                                <td>{{ Number(data.mobilepay).toLocaleString() }}</td>
                                <!-- <td>{{ data.online }}</td> -->
                                <td>{{ Number(data.card).toLocaleString() }}</td>
                                <!-- <td>{{ data.difference ? Number(data.difference).toFixed(2) : '0.00' }}</td> -->
                                <td>{{ data.difference ? Number(data.difference).toLocaleString(undefined, {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2
                                }) : '0.00' }}</td>
                                <td>
                                    <input type="text" :value="FinalRecordlist[index].cash_deposit" maxlength="12"
                                        @keypress="isNumber($event)" @input="updateCashDepovalue(index, $event)"
                                        placeholder="Enter Cash Amount" class="form-control"
                                        :disabled="index === FinalRecordlist.length - 1" Required />
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <br>
                <br>
                <!--MTM MOMO and Card Slip Photo-->
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">{{ $t("MobilePay_Amount") }}</label>
                    <div class="col-sm-3">
                        <input name="MobilePay_Amount" type="text" class="form-control" minlength="10" maxlength="12"
                            placeholder="MobilePay Amount(MTN MOMO).." @keypress="isNumber($event)"
                            :value="para.MobilePay_Amount" @input="updateMobilePayAmount" :disabled="depositeDisable" />
                    </div>
                    <label class="col-sm-2 col-form-label">{{ $t("Card_Slip_Photo") }}</label>
                    <div class="col-sm-3">
                        <!-- user can select Multiple images -->
                        <input name="CardSlip_File" type="file" @input="updateCardFile" class="form-control"
                            required="required" accept="image/*,application/pdf" multiple :disabled="depositeDisable" />
                    </div>
                    <div class="">
                        <!-- From (20022025) work as store all (deposite & collected cash data on single save button) -->

                        <!-- <button type="button" class="btn btn-primary" :disabled="loading || isDisable"
                            @click="SaveAttendentData" v-if="IsShiftFlow == 0">
                            SAVE </button>
                        <button type="button" class="btn btn-primary" :disabled="loading || isDisable"
                            @click="SaveAttendentData" v-else>
                            Save & ShiftEnd</button> -->
                    </div>
                </div>
                <!-- Deposite Amount and Deposite Slip Photo -->
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">{{ $t("Deposite_Amount") }}</label>
                    <div class="col-sm-3">
                        <input name="Deposite_Amount" type="text" class="form-control" minlength="10" maxlength="12"
                            placeholder="Deposite Amount.." @keypress="isNumber($event)" :value="para.Deposite_Amount"
                            @input="updatedepositeAmount" :disabled="depositeDisable" />
                    </div>
                    <label class="col-sm-2 col-form-label">{{ $t("DepositSlip_Photo") }}</label>
                    <div class="col-sm-3">
                        <input name="DepositSlip_File" type="file" @input="updateDepositFile" class="form-control"
                            required="required" accept="image/*,application/pdf" :disabled="depositeDisable" />
                    </div>
                    <div class="col-md-2">
                        <!-- <button type="button" class="btn btn-success" :disabled="loading || depositeSaveDisable"
                            @click="SaveAttendentDepositeData">SAVE</button> -->

                        <!-- From (20022025) work as store all (deposite & collected cash data on single save button) -->
                        <!-- <button type="button" class="btn btn-primary" :disabled="loading || isDisable"
                            @click="SaveAttendentData" v-if="IsShiftFlow == 0">
                            SAVE </button>
                        <button type="button" class="btn btn-primary" :disabled="loading || isDisable"
                            @click="SaveAttendentData" v-else>
                            Save & ShiftClose</button> -->
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">{{ $t("Petty_Cash") }}</label>
                    <div class="col-sm-3">
                        <input name="petty_cash" type="text" class="form-control" placeholder="Enter Petty Cash.."
                            @keypress="isNumber($event)" :value="para.Petty_Cash" @input="updatepettycash"
                            :disabled="PettyCashDisable" />
                    </div>
                    <label class="col-sm-2 col-form-label">{{ $t("Remark") }}</label>
                    <div class="col-sm-3">
                        <input name="Remark" type="text" class="form-control"
                            placeholder="Enter Reason Remark For Petty Cash.." :value="para.Remark"
                            @input="updateremark" maxlength="150" :disabled="RemarkDisable" />
                    </div>

                </div>
                <div class="form-group row">
                    <!-- <label class="col-sm-2 col-form-label">Authorized</label>
                    <div class="col-sm-3">
                        <v-select name="AuthType" label="AuthType" @input="updateAuthorized" :value="para.AuthType"
                            :reduce="authorize => authorize.AuthType" :options="authorizedlist"
                            :disabled="AuthorizedDisable">
                            <template #search="{ attributes, events }">
                                <input class="vs__search" :required="!para.AuthType" v-bind="attributes"
                                    v-on="events" />
                            </template>
                        </v-select>
                    </div> -->
                    <div class="col-sm-10"></div>
                    <div class="col-sm-2">
                        <!-- <button type="button" class="btn btn-success" :disabled="loading || depositeSaveDisable"
                            @click="SaveAttendentDepositeData">SAVE</button> -->

                        <!-- From (20022025) work as store all (deposite & collected cash data on single save button) -->
                        <button type="button" class="btn btn-primary"
                            :disabled="formLoading || tableLoading || depositeDisable" @click="SaveAttendentData"
                            v-if="IsShiftFlow == 0">
                            {{ $t("SAVE") }} </button>
                        <button type="button" class="btn btn-primary"
                            :disabled="formLoading || tableLoading || isDisable" @click="SaveAttendentData" v-else>
                            {{ $t("Save_&_ShiftClose") }}</button>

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
            IsShiftFlow: 0, //it will be 1 when ShiftFLow start
            options: {
                format: "YYYY-MM-DD", // 24hours
                useCurrent: true
                // format: "YYYY-MM-DD hh:mm", // 12hours
            },

            page_head: {
                name: this.$t("Attendant_Balancing_Data")
            },

            headerprops: {
                headername: this.$t("Attendant_Balancing_Data"),
                issummary: false
            },

            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: "Set"
            },
            PettyCashDisable: true,
            depositeDisable: true,
            depositeSaveDisable: true,
            AuthorizedDisable: true,
            RemarkDisable: true,
        };
    },
    watch: {
        'para.Start_Date'(newDate) {
            this.updateShiftOptions();
        },
    },
    created() {
        // // this.fetchdevisiondata()
        this.fetchsitedata()
            .then(() => { })
            .catch(error => {
                this.$awn.warning(error);
                this.$router.push({ name: "unauthorize" });
            });
        //this is for ShfitEnd Flow
        if (this.$route.params.IsShiftFlow != undefined) {
            this.fetchdatabyShift();
        }
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("AttendantBalancingIndex", [
            "loading",
            "formLoading",
            "tableLoading",
            "isDisable",
            "para",
            "site",
            "shiftlist",
            "recordlist",
            "authorizedlist",
        ]),
        //add total row in balancing table
        FinalRecordlist() {
            if (this.recordlist.length > 0) {
                const totalCash = this.recordlist.reduce((sum, item) => sum + parseFloat(item.cash), 0);
                const totalDeposit = this.recordlist.reduce((sum, item) => sum + parseFloat(item.cash_deposit), 0);
                const totalMobilepay = this.recordlist.reduce((sum, item) => sum + parseFloat(item.mobilepay), 0);
                const totalCard = this.recordlist.reduce((sum, item) => sum + parseFloat(item.card), 0);
                const totalCredit = this.recordlist.reduce((sum, item) => sum + parseFloat(item.credit), 0);

                const totalRow = {
                    shift_id: "Total",
                    cash: totalCash.toFixed(2),
                    credit: totalCredit.toFixed(2),
                    card: totalCard.toFixed(2),
                    online: "",
                    mobilepay: totalMobilepay.toFixed(2),
                    cash_deposit: totalDeposit.toFixed(2),
                    difference: "",
                    dsm_name: "",
                    temp_difference: ""
                };

                return [...this.recordlist, totalRow];
            } else {
                return [];
            }
        }
    },
    methods: {
        ...mapActions("AttendantBalancingIndex", [
            "resetstate",
            "fetchsitedata",
            "SaveBalancing",
            "updateShiftOptions",
            "FetchShiftData",
            "setSiteId",
            "setSdate",
            "setShiftId",
            "setCashDepovalue",
            "setCardimagefile",
            "setDepositimagefile",
            "setdepositeAmount",
            "setMobilePayAmount",
            "SaveDepositeBalancing",
            "SetSid",
            "setPettyCash",
            "setRemark",
            "setAuthorized"
        ]),
        //If User here by Shift End Flow Then show data of Perticular Shift and Disable all other options
        async fetchdatabyShift() {
            var params = {
                IsShiftFlow: this.$route.params.IsShiftFlow,
                Site_Id: this.$route.params.para.Site_Idtab2,
                Shift_Date: this.$route.params.para.Start_Datetab2,
                Shift_Id: this.$route.params.para.Shift_Idtab2,
                Sid: this.$route.params.para.Sidtab2,
                // Sid: 35,
                // IsShiftFlow: 1,
                // Site_Id: "KP03",
                // Shift_Id: 1,
                // Shift_Date: '2025-04-30',
                // Shift_Id: { "Sid": 35, "Site_Id": "KP03", "Open_Time": "2025-02-06 18:21:27", "Close_Time": "2025-02-07 07:42:55", "Shift_Id": 157, "Shift_No": 2, "Status": 1, "mod_shift_id": "Shift 2 - 18:21:27" }
            }
            console.log(params);
            await this.fetchsitedata()
                .then(() => {
                    this.IsShiftFlow = params.IsShiftFlow;
                    this.updateSite(params.Site_Id);
                    this.updateSdate(params.Shift_Date);
                    this.SetSid(params.Sid);
                })
                .catch(error => {
                    this.$awn.warning(error);
                    this.$router.push({ name: "unauthorize" });
                });
            await this.updateshift(params.Shift_Id);
            this.submitForm(); //execute this fuction after select all Required field(via ShiftEnd Flow)
        },
        updateSite(value) {
            this.setSiteId(value);
            if (value == null) {
                this.PettyCashDisable = true;
                this.depositeDisable = true;
                this.depositeSaveDisable = true;
                this.AuthorizedDisable = true;
                this.RemarkDisable = true;
            }
        },
        updateSdate(value) {
            this.setSdate(value);
        },
        updateshift(value) {
            this.setShiftId(value);
            this.setdepositeAmount(null);
            this.setMobilePayAmount(null);
            this.setPettyCash(null);
        },
        updateCashDepovalue(index, e) {
            // Ensure cash_deposite is a valid number, fallback to 0

            let value = parseFloat(e.target.value);
            var data = {
                index,
                value
            };
            this.setCashDepovalue(data);
        },
        updateCardFile(e) {
            //set multiple files            
            let file = e.target.files;
            this.setCardimagefile(file);
        },
        updateDepositFile(e) {
            let file = e.target.files;
            this.setDepositimagefile(file);
            this.depositeSaveDisable = false;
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
        updatedepositeAmount(e) {
            this.depositeSaveDisable = false;
            this.setdepositeAmount(e.target.value);
        },
        updateMobilePayAmount(e) {
            this.depositeSaveDisable = false;
            this.setMobilePayAmount(e.target.value);
        },
        updatepettycash(e) {
            let value = e.target.value;
            if (value != '' && value != null) {
                this.RemarkDisable = false;
            } else {
                this.RemarkDisable = true;
            }
            this.setPettyCash(e.target.value);
        },
        updateremark(e) {
            this.setRemark(e.target.value);
        },
        updateAuthorized(value) {
            this.setAuthorized(value);
        },
        submitForm() {
            this.depositeDisable = false;
            this.PettyCashDisable = false;
            this.AuthorizedDisable = false;

            this.FetchShiftData().then(response => {
                // this.$awn.success(response.message);
                // this.$router.push({ name: "shift.change" });
            }).catch(error => {
                this.$awn.warning(error);
            });
        },
        SaveAttendentData() {
            // Check if any record has a difference greater than 0.00
            if (this.para.Shift_Id == null) {
                return this.$awn.warning("Please select Shift First.");
            }
            const getdifference = this.recordlist.find(
                (data) => parseFloat(data.difference) > 0
            );

            if (getdifference) {
                this.$awn.warning("Please provide a lower value for the Cash Collected.");
                return;
            }
            if (parseFloat(this.para.SitePetty_Cash) < parseFloat(this.para.Petty_Cash)) {
                this.$awn.warning("Petty Cash cannot be Grater than provided,\n Please Enter Valid Petty Cash");
                return;
            }
            if ((this.para.Petty_Cash != null && this.para.Petty_Cash != '') && (this.para.Remark == null || this.para.Remark == '')) {
                this.$awn.warning("Please Enter Reason Remark For PettyCash");
                return;
            }
            //if Shift Flow is running
            if (this.IsShiftFlow === 1) {
                //Ask Prompt before Move To Other Page
                this.$swal({
                    title: 'Are you sure you want to move Shift End page..?',
                    text: this.para.Site_Idtab2,
                    showCancelButton: true,
                    confirmButtonText: 'Yes',
                    confirmButtonColor: '#24a0ed',
                    focusCancel: true,
                    reverseButtons: true,
                }).then((result) => {
                    if (result.value) {
                        //Accepting the condition by client 
                        this.SaveBalancing().then(response => {
                            this.$awn.success(response.message);
                            console.log('Move to Final ShiftEnd Page With Data');
                            // console.log('Move to Final ShiftEnd  Page')
                            //This Redirect Function will work when Shift Flow is in running Mode
                            this.$router.push({ name: "final.shiftend.checkpoint", params: { para: this.para, IsShiftFlow: this.IsShiftFlow } });//execute this fuction (via ShiftEnd Flow)
                        })
                            .catch(error => {
                                this.$awn.warning(error);
                            });

                    }
                });
            } else {
                //If Shift Flow is not working
                this.SaveBalancing().then(response => {
                    this.resetstate();
                    this.fetchsitedata();
                    this.PettyCashDisable = true;
                    this.depositeDisable = true;
                    this.depositeSaveDisable = true;
                    this.AuthorizedDisable = true;
                    this.RemarkDisable = true;
                    this.$awn.success(response.message);
                })
                    .catch(error => {
                        this.$awn.warning(error);
                    });
            }
        },
        //Not is use(02052025)
        SaveAttendentDepositeData() {
            this.SaveDepositeBalancing().then(response => {
                if (this.IsShiftFlow === 0) {
                    // this.resetstate();  //it should be disabled when shfit flow is on, because if it is on it stuck when shiftflow running 
                }
                this.fetchsitedata();
                this.$awn.success(response.message);
                // (this is fix that after deposite it will redirect to shfitend)(13022025)
                this.$router.push({ name: "final.shiftend.checkpoint", params: { para: this.para, IsShiftFlow: 1 } });//execute this fuction 
            })
                .catch(error => {
                    this.$awn.warning(error);
                });
        },
    }
};
</script>