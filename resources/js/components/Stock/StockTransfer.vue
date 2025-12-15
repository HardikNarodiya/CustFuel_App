<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <div class="card-body">
                <!-- <loadingoverlay-component v-if="loading"></loadingoverlay-component> -->

                <div class="card-body position-relative">
                    <div v-if="formLoading"
                        class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                        style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                        <i class="fa fa-refresh mr-3" :class="{ 'fa-spin': formLoading }"></i>
                        <strong> {{ $t("Please_Wait...") }}</strong>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                            {{ $t("From_Plant_Code") }}</label>
                        <div class="col-sm-3">
                            <v-select name="site" label="Site_Name" :value="para.Site_Id_From"
                                :reduce="(site) => ({ Sid: site.id, Site_Id: site.Site_Id, Site_Name: site.Site_Name })"
                                :options="sitelist" @input="updateSite">
                                <template #search="{ attributes, events }">
                                    <input class="vs__search" :required="!para.Site_Id" v-bind="attributes"
                                        v-on="events" />
                                </template>
                            </v-select>
                        </div>
                        <div class="col-sm-1"></div>
                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                            {{ $t("Date") }}</label>
                        <div class="col-md-3">
                            <date-picker id="Start_Date" :value="para.Start_Date" @input="updateSdate" :config="options"
                                required autocomplete="off"></date-picker>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                            {{ $t("Shift") }}</label>
                        <div class="col-md-3">
                            <v-select name="Shift_Id" label="mod_shift_id" @input="updateShift" :value="para.Shift_Id"
                                :reduce="(shiftlist) => shiftlist" :options="shiftlist">
                                <template #search="{ attributes, events }">
                                    <input class="vs__search" :required="!para.Shift_Id" v-bind="attributes"
                                        v-on="events" />
                                </template>
                            </v-select>
                        </div>
                        <div class="col-sm-1"></div>
                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                            {{ $t("To_Plant_Code") }}</label>
                        <div class="col-sm-3">
                            <v-select name="site" label="Site_Name" :value="para.Site_Id_To"
                                :reduce="(site) => ({ Sid: site.id, Site_Id: site.Site_Id, Site_Name: site.Site_Name })"
                                :options="sitelist" @input="updateSiteTo">
                                <template #search="{ attributes, events }">
                                    <input class="vs__search" :required="!para.Site_Id_To" v-bind="attributes"
                                        v-on="events" />
                                </template>
                            </v-select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                            {{ $t("Pump_No") }}</label>
                        <div class="col-sm-3">
                            <v-select name="Pump_No" label="Pump_No" :value="para.selectedPumpNo" :options="PumpNoList"
                                @input="updatePumpNo"></v-select>
                        </div>
                        <div class="col-sm-1"></div>
                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>{{ $t("Product")
                        }}</label>
                        <div class="col-sm-3">
                            <v-select name="Product" label="Product" :value="para.selectedProduct"
                                :options="productlist" @input="updateProduct"></v-select>
                        </div>
                    </div>
                </div>

                <fieldset class="box border p-4" style="border: 2px solid #0000FF; padding: 10px; position: relative;">

                    <inputtext-component :inputprops="inputStartReading" :value="para.StartReading"
                        :action="updateStartReading" />
                    <inputtext-component :inputprops="inputEndReading" :value="para.EndReading"
                        :action="updateEndReading" />

                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                            {{ $t("Reading_Difference") }}</label>
                        <div class="col-md-10">
                            <input name="ReadingDiff" type="text" class="form-control" :value="para.ReadingDiff"
                                @input="updateReadingDiff" placeholder="Reading Difference" required readonly />
                        </div>
                    </div>

                    <inputtext-component :inputprops="inputReceipt" :value="para.Receipt" :action="updateReceipt" />
                    <inputtext-component :inputprops="inputTransporter" :value="para.Transporter"
                        :action="updatetransporter" />
                    <inputtext-component :inputprops="inputDriver" :value="para.Driver" :action="updatedriver" />
                    <inputtext-component :inputprops="inputTruckNumber" :value="para.TruckNumber"
                        :action="updatetrucknumber" />
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                            {{ $t("Attendant") }}</label>
                        <div class="col-sm-3">
                            <v-select name="First_Name" label="First_Name" :value="para.selectedAttendant"
                                :options="attendantlist" @input="updateattendant"></v-select>
                        </div>
                    </div>
                </fieldset>
                <div>&nbsp;</div>
                <div v-if="tableLoading" class="form-group row">
                    <div class="col-md-10 text-center">
                        <strong>{{ $t("Loading_data...") }}</strong>
                    </div>
                </div>
                <div>&nbsp;</div>
                <div class="col">
                    <button type="button" class="btn btn-primary float-right" @click="SaveData"
                        :disabled="tableLoading || IsSaveDisable">
                        {{ $t("SAVE") }}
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
            IsSaveDisable: false,
            page_head: {
                name: this.$t("Stock_Transfer"),
            },
            options: {
                format: "YYYY-MM-DD", // 24hours
                useCurrent: true,
            },
            headerprops: {
                headername: this.$t("Stock_Transfer"),
                issummary: false,
            },
            inputReceipt: {
                label: this.$t("Receipt_No."),
                propertyname: "Receiptno",
                placeholder: this.$t("Enter_Receipt_No_..."),
                required: true,
                maxlength: 10
            },
            inputTransporter: {
                label: this.$t("Transporter_Name"),
                propertyname: "Transporter",
                placeholder: this.$t("Enter_Transporter_Name"),
                required: true
            },
            inputStartReading: {
                label: this.$t("Start_Reading"),
                propertyname: "StartReading",
                placeholder: this.$t("Enter_Start_Reading"),
                required: true
            },
            inputEndReading: {
                label: this.$t("End_Reading"),
                propertyname: "EndReading",
                placeholder: this.$t("Enter_End_Reading"),
                required: true
            },
            inputDriver: {
                label: this.$t("Driver_Name"),
                propertyname: "Driver",
                placeholder: this.$t("Enter_Driver_Name"),
                required: true
            },
            inputTruckNumber: {
                label: this.$t("Truck_Number"),
                propertyname: "TruckNumber",
                placeholder: this.$t("Enter_Truck_Number"),
                required: true
            },
        };
    },
    created() {
        this.fetchsite();
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("StockTransfer", [
            "loading",
            "para",
            "sitelist",
            "productlist",
            "PumpNoList",
            "IsExistDenote",
            "shiftlist",
            "attendantlist",
            "formLoading",
            "tableLoading"
        ]),
    },
    methods: {
        ...mapActions("StockTransfer", [
            "resetstate",
            "setReceipt",
            "settransporter",
            "setdriver",
            "settrucknumber",
            "setsite",
            "setsiteTo",
            "createdata",
            "fetchsite",
            "findDonteNo",
            "setStartReading",
            "setEndReading",
            "setReadingDiff",
            "setProduct",
            "setPumpNo",
            "setSdate",
            "setShiftId",
            "setattendant"
        ]),
        updateSdate(value) {
            this.setSdate(value);
        },
        updateShift(value) {
            this.setShiftId(value);
        },
        updateReceipt(e) {
            this.setReceipt(e.target.value);
        },
        updatetransporter(e) {
            this.settransporter(e.target.value);
        },
        updatedriver(e) {
            this.setdriver(e.target.value);
        },
        updatetrucknumber(e) {
            this.settrucknumber(e.target.value);
        },
        updateSite(value) {
            this.selectedProduct = null;
            this.selectedPumpNo = null;
            this.setsite(value);
        },
        updateSiteTo(value) {
            if (value?.Sid == this.para.Sid_From) {
                this.$awn.warning("From and To Plant Code cannot be the same.");
                return;
            }
            this.setsiteTo(value);
        },
        updateattendant(value) {
            this.setattendant(value);
        },
        updateProduct(value) {
            this.setProduct(value);
        },
        updatePumpNo(value) {
            this.setPumpNo(value);
        },
        updateStartReading(e) {
            this.setStartReading(e.target.value);
        },
        updateEndReading(e) {
            this.setEndReading(e.target.value);
        },
        updateReadingDiff(e) {
            this.setReadingDiff(e.target.value);
        },
        // async SaveData() {
        //     try {
        //         // Save data directly without using tempData
        //         await this.createdata({ para: this.para });
        //         this.$awn.success("Data saved successfully.");
        //         this.resetstate();
        //         this.fetchsite();
        //     } catch (error) {
        //         this.$awn.warning(error);
        //     }
        // },
        async SaveData() {
            this.IsSaveDisable = true;
            // Destructure para for easier access
            const {
                Site_Id_From,
                Site_Id_To,
                selectedPumpNo,
                selectedProduct,
                StartReading,
                EndReading,
                ReadingDiff,
                Receipt,
                Transporter,
                Driver,
                TruckNumber,
                Start_Date,
                Shift_Id,
                selectedAttendant,
            } = this.para;
            // Check if From and To Plant Codes are the same
            if (Site_Id_From === Site_Id_To) {
                this.IsSaveDisable = false;
                this.$awn.warning("From and To Plant Code cannot be the same.");
                return;
            }
            // Perform required field validation
            if (
                !Site_Id_From ||
                !Site_Id_To ||
                !selectedPumpNo ||
                !selectedProduct ||
                !StartReading ||
                !EndReading ||
                !ReadingDiff ||
                !Receipt ||
                !Transporter ||
                !Driver ||
                !TruckNumber ||
                !Start_Date ||
                !Shift_Id ||
                !selectedAttendant
            ) {
                this.IsSaveDisable = false;
                this.$awn.warning("Please fill all required fields before saving.");
                return;
            }

            try {
                // Check for Denote No duplication
                await this.findDonteNo(Receipt);

                if (!this.IsExistDenote) {
                    this.IsSaveDisable = false;
                    await this.createdata({ para: this.para });
                    this.$awn.success("Data saved successfully.");
                    this.resetstate();
                    this.fetchsite();
                } else {
                    this.IsSaveDisable = false;
                    this.$awn.warning("Receipt No is already exist, please try another one.");
                }
            } catch (error) {
                this.IsSaveDisable = false;
                this.$awn.warning("Error saving data: " + error.message);
            }
        }

    },
};
</script>