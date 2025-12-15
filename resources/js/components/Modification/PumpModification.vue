<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <form @submit.prevent="submitform" class="form-horizontal">
                <div class="card-body">
                    <!-- Full screen loader -->
                    <loadingoverlay-component v-if="loading"></loadingoverlay-component>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>Select Field For
                            Edit</label>
                        <div class="col-md-10">
                            <v-select name="edittype" label="value" @input="updateedittype" v-model="selectedEditType"
                                :reduce="edittype => edittype.id" :options="edittypelist">
                                <template #search="{ attributes, events }">
                                    <input class="vs__search" :required="!selectedEditType" v-bind="attributes"
                                        v-on="events" />
                                </template>
                            </v-select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Mode</label>
                        <div class="col-md-10">
                            <input type="text" class="form-control" v-model="mode" disabled />
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Status</label>
                        <div class="col-md-10">
                            <input type="text" class="form-control" v-model="status" disabled />
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">{{ $t("Plant_Code") }}</label>
                        <div class="col-md-10">
                            <input type="text" class="form-control" v-model="siteid" disabled />
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">DU No</label>
                        <div class="col-md-10">
                            <input type="text" class="form-control" v-model="duno" disabled />
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Pump No</label>
                        <div class="col-md-10">
                            <input type="text" class="form-control" v-model="pumpno" disabled />
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Nozzle No</label>
                        <div class="col-md-10">
                            <input type="text" class="form-control" v-model="nozzleno" disabled />
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Product Name</label>
                        <div class="col-md-10">
                            <input type="text" class="form-control" v-model="productname" disabled />
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Attendant</label>
                        <div class="col-md-10">
                            <input type="text" class="form-control" v-model="attendant" disabled />
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Start Tot.</label>
                        <div class="col-md-10">
                            <input type="text" class="form-control" v-model="starttot" disabled />
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">End Tot.</label>
                        <div class="col-md-10">
                            <input type="text" class="form-control" @input="updatetotsale" v-model="endtot"
                                :disabled="selectedEditType == 1" @keypress="isNumber($event)" required />
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Tot. Sale</label>
                        <div class="col-md-10">
                            <input type="text" class="form-control" v-model="totsale" disabled />
                        </div>
                    </div>
                    <div v-if="selectedEditType == 1" class="form-group row">
                        <label class="col-sm-2 col-form-label">Volume</label>
                        <div class="col-md-10">
                            <input type="text" class="form-control" v-model="pumptestvol" @keypress="isNumber($event)"
                                required />
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>Remark</label>
                        <div class="col-md-10">
                            <input name="remark" type="text" class="form-control" v-model="remark"
                                placeholder="Enter Remark Here" required />
                        </div>
                    </div>
                    <div v-if="tableLoading" class="form-group row">
                        <div class="col-md-10 text-center">
                            <strong> {{ $t("Loading_data...") }}</strong>
                        </div>
                    </div>
                    <cardfooter-component :footerprops="footerprops"></cardfooter-component>
                </div>
            </form>
        </div>
    </div>
</template>
<script>
import { mapGetters, mapActions } from "vuex";
export default {
    data() {
        return {
            selectedEditType: 1,
            page_head: {
                name: "Modify - PumpTest&EndTot"
            },
            headerprops: {
                headername: "Modify - PumpTest & EndTotalizer",
                issummary: false
            },
            options: {
                // format: "YYYY-MM-DD", // 24hours
                useCurrent: true,
                format: "YYYY-MM-DD HH:mm:ss", // 12hours
            },
            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: "Update",
                disabled: false
            },
            edittypelist: [
                {
                    id: 1,
                    value: "Pump Test"
                },
                {
                    id: 2,
                    value: "End Totalizer"
                }
            ],
            siteid: "",
            pumpno: "",
            nozzleno: "",
            productname: "",
            starttot: "",
            endtot: "",
            attendant: "",
            dsmno: "",
            pumptestvol: "",
            shiftopentime: "",
            totsale: "",
            shiftid: "",
            remark: "",
            oldendtot: "",
            duno: "",
            mode: "",
            status: "",
            iselcselected: ""
        };
    },
    watch: {
        tableLoading(newVal) {
            this.footerprops.disabled = newVal;
        }
    },
    created() {
        this.resetstate();
        var params = this.$route.params;
        if (this.$route.params.id) {
            var shiftrowid = this.DecodeValue(params.id);
            this.nozzleno = params.Nozzle_No;
            this.pumpno = params.Pump_No;
            this.duno = params.DU_No;
            this.productname = params.Product_Name;
            this.attendant = params.Attendant_Name;
            this.starttot = params.Start_Totalizer;
            this.endtot = params.End_Totalizer;
            this.oldendtot = params.End_Totalizer;
            this.siteid = params.Rocode;
            this.dsmno = params.DSM_No;
            this.shiftopentime = params.Open_Time;
            this.totsale = params.Tot_Sale;
            this.shiftid = params.Shift_Id;
            this.mode = params.Mode;
            this.status = params.Status;
            this.iselcselected = params.isELCSelected;

        } else {
            this.$router.push({ name: "modification.page" });
        }
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("PumpModificationIndex", [
            "loading",
            "formLoading",
            "tableLoading",
            "para",
            "shifteditdata"
        ])
    },
    methods: {
        ...mapActions("PumpModificationIndex", [
            "resetstate",
            "updateTrxdata",
            // "setclosetime",
            "updateShiftdata",
            "CreatePumptestTrx"
        ]),
        updateedittype(value) {
            this.selectedEditType = value;
        },
        updatetotsale(e) {
            var endtot = parseFloat(e.target.value);
            var starttot = parseFloat(this.starttot)
            this.totsale = (endtot - starttot).toFixed(2);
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
        submitform() {
            var selectedtype = this.selectedEditType;
            var iserror = false;
            if (selectedtype == 1) {
                var totsale = parseFloat(this.totsale);
                var Volume = parseFloat(this.pumptestvol);
                if (Volume > totsale) {
                    iserror = true;
                    this.$awn.warning("Pump Test Volume Cannot Be Greater Than Tot. Sale");
                    return;
                }
            } else if (selectedtype == 2) {
                var starttot = parseFloat(this.starttot);
                var endtot = parseFloat(this.endtot);
                if (endtot < starttot) {
                    iserror = true;
                    this.$awn.warning("End Totalizer Cannot Be Less Than Start Totalizer");
                    return;
                }
            }

            if (iserror == false) {
                var transdata = {
                    Site_Id: this.siteid,
                    Nozzle_No: this.nozzleno,
                    Pump_No: this.pumpno,
                    DU_No: this.duno,
                    Product_Name: this.productname,
                    Route_Id2: this.attendant, // Attendant Name in Trx table
                    Start_Totalizer: this.starttot,
                    End_Totalizer: this.endtot,
                    Shift_Opentime: this.Open_Time,
                    Volume: this.pumptestvol,
                    Shift_Id: this.Shift_Id,
                    DSM_No: this.dsmno,
                    Open_Time: this.shiftopentime,
                    Shift_Id: this.shiftid,
                    Remark: this.remark,
                    selectedEditType: this.selectedEditType,
                    Difference_Tot: this.totsale,
                    OldEndTot: this.oldendtot,
                    isELCSelected: this.iselcselected,
                    Mode: this.mode
                }
                this.CreatePumptestTrx(transdata).then(response => {
                    if (response.status == 200) {
                        this.$awn.success(response.message);
                        this.siteid = "";
                        this.pumpno = "";
                        this.nozzleno = "";
                        this.productname = "";
                        this.starttot = "";
                        this.endtot = "";
                        this.attendant = "";
                        this.dsmno = "";
                        this.pumptestvol = "";
                        this.shiftopentime = "";
                        this.totsale = "";
                        this.shiftid = "";
                        this.remark = "";
                        this.resetstate();
                    } else {
                        this.$awn.warning(response.message);
                    }
                    // this.$router.push({ name: "modification.page" });
                    this.$router.push({
                        name: "modification.page",
                        query: {
                            tab: "Tab3",
                            pumptankreturndata: this.$route.params.pushdata
                        }
                    });

                })
                    .catch(error => {
                        this.$awn.warning(error);
                    });
            }
        },
        //Decode value
        DecodeValue(val) {
            //Decode the value
            return atob(val);
        },
    }
};
</script>
