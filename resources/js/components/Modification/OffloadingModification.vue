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
                                :reduce="edittype => edittype.value" :options="edittypelist">
                                <template #search="{ attributes, events }">
                                    <input class="vs__search" :required="!selectedEditType" v-bind="attributes"
                                        v-on="events" />
                                </template>
                            </v-select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">{{ $t("Plant_Code") }}</label>
                        <div class="col-md-10">
                            <input name="trans_id" type="text" class="form-control" v-model="siteid" disabled />
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">DNote No</label>
                        <div class="col-md-10">
                            <input name="trans_id" type="text" class="form-control" v-model="dnoteno" disabled />
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Dnote Qty</label>
                        <div class="col-md-10">
                            <input name="trans_id" type="text" class="form-control" v-model="dnoteqty" required
                                maxlength="15" @keypress="isNumber($event)" disabled />
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Offloading Qty</label>
                        <div class="col-md-10">
                            <input name="trans_id" type="text" class="form-control" v-model="offloadingqty" required
                                maxlength="15" @keypress="isNumber($event)"
                                :disabled="selectedEditType !== 'Offloading Qty'" />
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Received Qty</label>
                        <div class="col-md-10">
                            <input name="trans_id" type="text" class="form-control" v-model="receivedqty" maxlength="15"
                                required @keypress="isNumber($event)" :disabled="selectedEditType !== 'Received Qty'" />
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Generate Date</label>
                        <div class="col-md-10">
                            <date-picker id="Start_Date" v-model="generatedate" :config="options" required
                                autocomplete="off" style="position: relative;"
                                :disabled="selectedEditType !== 'Generate Date'"></date-picker>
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
                </div>
                <cardfooter-component :footerprops="footerprops"></cardfooter-component>
            </form>
        </div>
    </div>
</template>
<script>
import { mapGetters, mapActions } from "vuex";
export default {
    data() {
        return {
            page_head: {
                name: "Modify - Offloafing"
            },
            options: {
                // format: "YYYY-MM-DD", // 24hours
                useCurrent: true,
                format: "YYYY-MM-DD HH:mm:ss", // 12hours
            },
            selectedEditType: "Generate Date",
            headerprops: {
                headername: "Modify - Offloading",
                issummary: false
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
                    value: "Generate Date"
                },
                {
                    id: 2,
                    value: "Offloading Qty"
                },
                {
                    id: 3,
                    value: "Received Qty"
                }
            ],
            id: "",
            siteid: "",
            sid: "",
            proname: "",
            receivedqty: "",
            offloadingqty: "",
            generatedate: "",
            dnoteno: "",
            iselcselected: "",
            olddate: "",
            oldoffloadingqty: "",
            oldreceivedqty: "",
            remark: "",
            dnoteqty: "",
            invoice_id: ""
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
            this.id = params.id;
            this.siteid = params.Site_Id;
            this.sid = params.Sid;
            this.proname = params.Product_Name;
            this.receivedqty = params.Received_Qty;
            this.offloadingqty = params.Offloading_Qty;
            this.generatedate = params.Generate_Date;
            this.olddate = params.Generate_Date;
            this.oldoffloadingqty = params.Offloading_Qty;
            this.oldreceivedqty = params.Received_Qty;
            this.dnoteno = params.Dnote_No;
            this.iselcselected = params.isELCSelected;
            this.dnoteqty = params.Dnote_Qty;
            this.invoice_id = params.invoice_id;

        } else {
            this.$router.push({ name: "modification.page" });
        }

    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("OffloadingModification", [
            "loading",
            "formLoading",
            "tableLoading",
            "para"
        ])
    },
    methods: {
        ...mapActions("OffloadingModification", [
            "resetstate",
            "UpdateOffloadingDate"
        ]),
        updateedittype(value) {
            this.selectedEditType = value;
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

            var newoffloadingdata = {
                sid: this.sid,
                siteid: this.siteid,
                offloadingid: this.id,
                newgeneratedate: this.generatedate,
                receivedqty: this.receivedqty,
                offloadingqty: this.offloadingqty,
                olddate: this.olddate,
                oldoffloadingqty: this.oldoffloadingqty,
                oldreceivedqty: this.oldreceivedqty,
                selectedtype: selectedtype,
                remark: this.remark,
                dnoteno: this.dnoteno,
                dnoteqty: this.dnoteqty,
                invoice_id: this.invoice_id
            }

            this.UpdateOffloadingDate(newoffloadingdata).then(response => {
                if (response.status == 200) {
                    this.$awn.success(response.message);
                    this.id = "";
                    this.siteid = "";
                    this.proname = "";
                    this.receivedqty = "";
                    this.offloadingqty = "";
                    this.generatedate = "";
                    this.dnoteno = "";
                    this.iselcselected = "";
                    this.olddate = "";
                    this.oldoffloadingqty = "";
                    this.oldreceivedqty = "";
                    this.remark = "";
                }
                // this.$router.push({ name: "modification.page" });
                this.$router.push({
                    name: "modification.page",
                    query: {
                        tab: "Tab4",
                        Offloadingreturndata: this.$route.params.data
                    }
                });


            }).catch(error => {
                this.$awn.warning(error);
                this.id = "";
                this.siteid = "";
                this.proname = "";
                this.receivedqty = "";
                this.offloadingqty = "";
                this.generatedate = "";
                this.dnoteno = "";
                this.iselcselected = "";
                this.olddate = "";
                this.oldoffloadingqty = "";
                this.oldreceivedqty = "";
                this.remark = "";
                // this.$router.push({ name: "modification.page" });
                this.$router.push({
                    name: "modification.page",
                    query: {
                        tab: "Tab4",
                        Offloadingreturndata: this.$route.params.data
                    }
                });

            });
        }
    }
};
</script>
