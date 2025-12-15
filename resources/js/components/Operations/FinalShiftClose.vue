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
                                <label class="col-sm-2 col-form-label">{{ $t("Plant_Code") }}</label> <!-- As Ro Code-->
                                <div class="col-md-3">
                                    <v-select name="Site_Id" label="Site_Name" @input="updateSite" :value="para.Site_Id"
                                        :reduce="Site_Id => Site_Id.Site_Id" :options="site"
                                        :disabled="IsShiftFlow === 1">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!para.Site_Id" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                                <label class="col-sm-1 col-form-label">{{ $t("Date") }}</label>
                                <div class="col-md-2">
                                    <date-picker id="Start_Date" :value="para.Start_Date" @input="updateSdate"
                                        :config="options" required autocomplete="off"
                                        :disabled="IsShiftFlow === 1"></date-picker>
                                </div>
                                <label class="col-sm-1 col-form-label">{{ $t("Shift") }}</label>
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
                            <div class="offset-md-11 ">
                                <vue-button-spinner class="btn btn-primary btn-block btn-sm" :isLoading="tableLoading"
                                    :disabled="tableLoading">
                                    <template v-if="!tableLoading">{{ $t("Go") }}</template>
                                    <template v-if="tableLoading">{{ $t("Wait...") }}</template>
                                </vue-button-spinner>
                            </div>
                        </div>
                    </div>
                </form>
                <div class="table-responsive">
                    <table class="table table-bordered datatable_fake_class table-striped table-hover table-sm"
                        style="color: #194894">
                        <thead>
                            <tr>
                                <th>{{ $t("Category") }}</th>
                                <th colspan="2">{{ $t("Status") }}</th>
                            </tr>
                        </thead>

                        <tbody>
                            <!-- Loading State -->
                            <tr v-if="tableLoading">
                                <td colspan="26" align="center"><strong> {{ $t("Loading_data...") }}</strong></td>
                            </tr>
                            <tr v-else-if="ShiftJsonArray.length == 0">
                                <td colspan="13" align="center" style="background-color: #efefef;">
                                    ({{ $t("No_Data") }}) </td>
                            </tr>
                            <template v-else v-for="(shift) in ShiftJsonArray">
                                <tr>
                                    <td>{{ $t("Pump") }}</td>
                                    <td :class="shift.Shift_Json.Pump_Status ? 'status-yes' : 'status-no'" colspan="2">
                                        {{ shift.Shift_Json.Pump_Status ? `Yes (Total
                                        ${shift.Shift_Json.PumpData_Count}
                                        Pump values updated)` : 'No' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>{{ $t("Tank") }}</td>
                                    <td :class="shift.Shift_Json.Tank_Status ? 'status-yes' : 'status-no'" colspan="2">
                                        {{ shift.Shift_Json.Tank_Status ? `Yes (Total
                                        ${shift.Shift_Json.TankData_Count}
                                        values updated)` : 'No' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>{{ $t("Credit_Sale_Count") }}</td>
                                    <td :class="shift.Shift_Json.CREDITSale_Count ? 'status-yes' : 'status-no'"
                                        colspan="2">
                                        {{ shift.Shift_Json.CREDITSale_Count ? `Yes (Total
                                        ${shift.Shift_Json.CREDITSale_Count} transactions)` : 'No' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>{{ $t("Card_Sale_Count") }}</td>
                                    <td :class="shift.Shift_Json.CARDSale_Count ? 'status-yes' : 'status-no'"
                                        colspan="2">
                                        {{ shift.Shift_Json.CARDSale_Count ? `Yes (Total
                                        ${shift.Shift_Json.CARDSale_Count} transactions)` : 'No' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>{{ $t("Offloading_Status") }}</td>
                                    <td :class="shift.Shift_Json.Offloading_Status ? 'status-yes' : 'status-no'"
                                        colspan="2">
                                        {{ shift.Shift_Json.Offloading_Status ? `Yes (Total
                                        ${shift.Shift_Json.Offloading_Count} offloading done)` : 'No' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>{{ $t("Cash_Sale_Amount") }}</td>
                                    <td class="status-yes" colspan="2">
                                        {{ shift.Shift_Json.CASHSale_Amount?.toLocaleString() ?
                                            shift.Shift_Json.CASHSale_Amount?.toLocaleString() : '0.00' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>{{ $t("Collected_Amount") }}</td>
                                    <td class="status-yes" colspan="2">
                                        {{ shift.Shift_Json.Collected_Amount?.toLocaleString() ?
                                            shift.Shift_Json.Collected_Amount?.toLocaleString() : '0.00'
                                        }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>{{ $t("Deposit_Amount") }}</td>
                                    <td class="status-yes" colspan="2">
                                        {{ shift.Shift_Json.DepositSale_Amount?.toLocaleString() ?
                                            shift.Shift_Json.DepositSale_Amount?.toLocaleString() : '0.00'
                                        }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>{{ $t("PettyCash_Amount") }}</td>
                                    <td class="status-yes" colspan="2">
                                        {{ shift.Shift_Json.PettyCashAmount?.toLocaleString() ?
                                            shift.Shift_Json.PettyCashAmount?.toLocaleString() : '0.00'
                                        }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>{{ $t("Deposit_Slips_Attached") }}</td>
                                    <td :class="shift.Shift_Json.DepositSlip_Attached ? 'status-yes' : 'status-no'"
                                        colspan="2">
                                        {{ shift.Shift_Json.DepositSlip_Attached ? `Yes (Total Deposit Slips:
                                        ${shift.Shift_Json.DepositSlip_Attached})` : 'No' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>{{ $t("Remittances") }}</td>
                                    <td style="color: #194894; border: 3px solid red;">
                                        <strong>{{ $t("Collected_Amount:") }}&nbsp;
                                            {{ shift.Shift_Json.Collected_Amount?.toLocaleString() ?
                                                shift.Shift_Json.Collected_Amount?.toLocaleString() : '0.00' }}
                                        </strong>
                                    </td>
                                    <td style=" color: #194894;border: 3px solid red;"
                                        title="DepositAmount + PettyCashAmount">
                                        <strong> {{ $t("Deposit_Amount:") }}&nbsp;
                                            <!-- {{ shift.Shift_Json.DepositSale_Amount?.toLocaleString()
                                                ? shift.Shift_Json.DepositSale_Amount?.toLocaleString() : '0.00'
                                            }} -->
                                            {{
                                                ((shift.Shift_Json.DepositSale_Amount ?? 0) +
                                                    (shift.Shift_Json.PettyCashAmount ?? 0)).toLocaleString()
                                            }}
                                        </strong>
                                    </td>
                                </tr>
                                <tr>
                                    <!-- <td colspan="3">
                                            <input :name="'check' + shift.id" type="checkbox" :checked="para.Chkverify"
                                                @input="updatechk" required
                                                :class="{ 'readonly-checkbox': ShiftJsonArray[0]?.ShiftStatus == 1 }" />
                                            <Strong>&nbsp;
                                                I have Checked all the above details and ending the
                                                shift.</Strong>
                                        </td> -->
                                </tr>
                            </template>
                        </tbody>

                    </table>
                </div>
                <div class="col-sm-4 ml-auto text-right" v-if="ShiftJsonArray.length > 0">
                    <button name="ProceedtoShiftEndnow" class="btn btn-primary btn-sm" @click="ProceedToShiftEnd()"
                        value="ProceedtoShiftEndnow"
                        :disabled="(ShiftJsonArray[0]?.ShiftStatus == 1 && ShiftJsonArray[0]?.Status == 1) || formLoading ? true : false">
                        {{ $t("Proceed_to_End_now") }}
                    </button>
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
            IsShiftFlow: 0,//it will be 1 when ShiftFLow start
            User: User,
            options: {
                format: "YYYY-MM-DD", // 24hours
                useCurrent: true
                // format: "YYYY-MM-DD hh:mm", // 12hours
            },

            page_head: {
                name: "Shift End" //Final Shift End CheckPoint
            },
            headerprops: {
                headername: "Shift End",//Final Shift End CheckPoint
                issummary: false
            },
            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: "Set"
            }
        };
    },
    watch: {
        'para.Start_Date'(newDate) {
            this.updateShiftOptions();
        },
    },
    created() {
        this.fetchsitedata()
            .then(() => {
            })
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
        ...mapGetters("FinalShiftEndIndex", [
            "loading",
            "formLoading",
            "tableLoading",
            "para",
            "site",
            "shiftlist",
            "ShiftJsonArray",
            "SiteCountry"
        ]),
    },
    methods: {
        ...mapActions("FinalShiftEndIndex", [
            "resetstate",
            "fetchsitedata",
            "proceedtoshiftend",
            "FetchManualShiftData",
            "updateShiftOptions",
            "setSiteId",
            "setSdate",
            "setShiftId",
            "SetSid",
            "setverify",
            "FetchShiftJsonData"
        ]),
        // ******************************************************************************************************
        //If User here by Shift End Flow Then show data of Perticular Shift and Disable all other options
        async fetchdatabyShift() {
            var params = {
                IsShiftFlow: this.$route.params.IsShiftFlow,
                Site_Id: this.$route.params.para.Site_Id,
                Shift_Date: this.$route.params.para.Start_Date,
                Shift_Id: this.$route.params.para.Shift_Id,
                Sid: this.$route.params.para.Sid
                // IsShiftFlow: 0,
                // Site_Id: 'KP07',
                // Shift_Date: '2025-02-08',
                // Shift_Id: { "Sid": 46, "Site_Id": "KZ01", "Open_Time": "2025-02-06 18:21:27", "Close_Time": "2025-02-07 07:42:55", "Shift_Id": 157, "Shift_No": 2, "Status": 1, "mod_shift_id": "Shift 2 - 18:21:27" },
                // Sid: 38,
                // IsShiftFlow: 1,
                // Site_Id: "KZ01",
                // Shift_Date: '2025-02-06',
                // Shift_Id: { "Sid": 46, "Site_Id": "KZ01", "Open_Time": "2025-02-06 18:21:27", "Close_Time": "2025-02-07 07:42:55", "Shift_Id": 157, "Shift_No": 2, "Status": 1, "mod_shift_id": "Shift 2 - 18:21:27" }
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
            this.FetchShiftJsonData();
        },
        // ******************************************************************************************************
        updateSite(value) {
            this.setSiteId(value);
        },
        updateSdate(value) {
            this.setSdate(value);
        },
        updateshift(value) {
            this.setShiftId(value);
        },
        updatechk(e) {
            let ischecked = 0;
            if (e.target.checked) {
                ischecked = 1;
            }
            this.setverify(ischecked);
        },
        submitForm() {
            //Fetch Table Data
            this.FetchShiftJsonData();
        },
        //save Final ShiftEnd
        ProceedToShiftEnd() {

            // (CASH Might be not found if fuel isn't sale ..... )(27022025)
            // Check if both values are 0 (not allowed) 
            // if (this.para.DepositeAmount == 0 && this.para.CollectedAmount == 0) {
            //     this.$awn.warning("Deposit Amount and Collected Amount cannot both be 0.");
            //     return;
            // }

            //  if CashSale Amount is not zero then validate this condition (if some value found in cashsale amount and )
            if (this.para.CashSaleAmount > 0 && this.para.DepositeAmount == 0 && this.para.CollectedAmount == 0) {
                this.$awn.warning("Maybe your attendant balancing is pending.");
                return;
            }
            if (this.para.isOffloadingComplete == false) {
                this.$awn.warning("Data does not match with Sales & Offloading, Please Verify First...");
                return;
            }


            // Calculate the absolute difference
            let difference = Math.abs(parseFloat(this.para.DepositeAmount) + parseFloat(this.para.PettyCashAmount) - parseFloat(this.para.CollectedAmount));
            // Check if the difference for diiferent site differant value (according to country)            
            if (this.SiteCountry === 7) {
                if (difference > 500) {
                    this.$awn.warning("Deposit Amount and Collected Amount must match, with a maximum difference of 500.");
                    return;
                }
            } else if (this.SiteCountry !== 7 && this.SiteCountry !== 0) {
                if (difference > 10) {
                    this.$awn.warning("Deposit Amount and Collected Amount must match, with a maximum difference of 10.");
                    return;
                }
            }
            //Ask Prompt before Move To Other Page
            this.$swal({
                title: 'Are you sure you want to End Shift..?',
                text: this.para.Site_Id,
                showCancelButton: true,
                confirmButtonText: 'Yes',
                confirmButtonColor: '#28a745',
                focusCancel: true,
                reverseButtons: true,
            }).then((result) => {
                if (result.value) {
                    //Accepting the condition by client                           
                    console.log('Redirect to Main Shift Page With Data');
                    //after shift close move to the main page of shift (Shift list)
                    this.proceedtoshiftend().then(response => {
                        this.$awn.success(response.message);
                        this.resetstate();
                        this.fetchsitedata()
                        if (this.IsShiftFlow === 1) {
                            this.$router.push({ name: "shift.change", params: { Site_Id: this.para.Site_Id } }); //Redirect to shift change page with SiteId
                        }
                    }).catch(error => {
                        this.$awn.warning(error);
                    });
                }
            });

        },

    }
};
</script>
<style scoped>
.status-yes {
    color: green;
}

.status-no {
    color: red;
}

.readonly-checkbox {
    pointer-events: none;
    opacity: 0.6;
}
</style>