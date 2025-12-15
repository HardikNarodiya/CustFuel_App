<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <form @submit.prevent="submitform" class="form-horizontal">
                <div class="card-body">
                    <!-- Full screen loader -->
                    <!-- <loadingoverlay-component v-if="loading"></loadingoverlay-component> -->
                    <div v-if="formLoading"
                        class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                        style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                        <i class="fa fa-refresh mr-3 mr-3" :class="{ 'fa-spin': formLoading }"></i>
                        <strong>{{ $t("Please_Wait...") }}</strong>
                    </div>
                    <!-- <div class="form-group row">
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
</div> -->
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">{{ $t("Plant_Code") }}</label>
                        <div class="col-md-10">
                            <input type="text" class="form-control" v-model="siteid" disabled />
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Shift Id</label>
                        <div class="col-md-10">
                            <input type="text" class="form-control" v-model="shiftid" disabled />
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Tank No</label>
                        <div class="col-md-10">
                            <input type="text" class="form-control" v-model="tankno" disabled />
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Product Name</label>
                        <div class="col-md-10">
                            <input type="text" class="form-control" v-model="productname" disabled />
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Open Stock</label>
                        <div class="col-md-10">
                            <input type="text" class="form-control" v-model="startvol" disabled />
                        </div>
                    </div>

                    <div class="form-group row" v-if="this.isTankchartAvl == 1">
                        <label class="col-sm-2 col-form-label">Close Dip</label>
                        <div class="col-md-10">
                            <v-select name="Dip" label="dip_value" @input="updateclosedip" :value="para.Closedip"
                                :reduce="Dip => Dip.dip_value" @keypress="isNumber($event)" :options="diplist">
                                <template #search="{ attributes, events }">
                                    <input class="vs__search" :required="!para.Closedip" v-bind="attributes"
                                        v-on="events" />
                                </template>
                            </v-select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Close Stock</label>
                        <div class="col-md-10">
                            <input type="text" class="form-control" v-model="endvol" @keypress="isNumber($event)"
                                :disabled="isTankchartAvl == 1" />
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
                            <strong>{{ $t("Loading_data...") }} </strong>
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
            page_head: {
                name: "Modify - Tank Reading"
            },
            headerprops: {
                headername: "Modify - Tank Reading",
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
            // edittypelist: [
            //     {
            //         id: 1,
            //         value: "Pump Test"
            //     },
            //     {
            //         id: 2,
            //         value: "End Totalizer"
            //     }
            // ],
            sid: "",
            siteid: "",
            shiftid: "",
            tankno: "",
            productname: "",
            startvol: "",
            endvol: "",
            oldendvol: "",
            remark: "",
            isTankchartAvl: ""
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
        if (this.$route.params.Sid) {
            this.siteid = params.Rocode;
            this.sid = params.Sid;
            this.shiftid = params.Shift_Id;
            this.tankno = params.Tank_No;
            this.productname = params.Product_Name;
            this.startvol = params.Start_Vol;
            this.endvol = params.End_Vol;
            this.oldendvol = params.End_Vol;
            this.isTankchartAvl = params.isTankchartAvl;
            var data = {
                Tank_No: this.tankno,
                Sid: this.sid
            };
            this.GetTankDipList(data);
        } else {
            this.$router.push({ name: "modification.page" });
        }
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("TankModificationIndex", [
            "loading",
            "formLoading",
            "tableLoading",
            "para",
            "shifteditdata",
            "diplist"
        ])
    },
    methods: {
        ...mapActions("TankModificationIndex", [
            "resetstate",
            "updateTrxdata",
            // "setclosetime",
            "updateShiftdata",
            // "CreatePumptestTrx",
            "GetTankDipList",
            "setClosedip",
            "SaveTankdata"
        ]),
        // updateedittype(value) {
        //     this.selectedEditType = value;
        // },
        // updatetotsale(e) {
        //     var endtot = parseFloat(e.target.value);
        //     var starttot = parseFloat(this.starttot)
        //     this.totsale = (endtot - starttot).toFixed(2);
        // },
        updateclosedip(value) {
            var tankdata = {
                tankno: this.tankno,
                sid: this.sid,
                closedip: value
            }
            this.setClosedip(tankdata).then(response => {
                this.endvol = this.para.closestock;
            });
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
            var tankdata = {
                Site_Id: this.siteid,
                Shift_Id: this.shiftid,
                Tank_No: this.tankno,
                Product_Name: this.productname,
                Start_Vol: this.startvol,
                End_Vol: this.endvol,
                closedip: this.para.Closedip,
                OldEndVol: this.oldendvol,
                Remark: this.remark,
                isTankchartAvl: this.isTankchartAvl
            }
            this.SaveTankdata(tankdata).then(response => {
                if (response.status == 200) {
                    this.$awn.success(response.message);
                    this.siteid = "";
                    this.shiftid = "";
                    this.tankno = "";
                    this.productname = "";
                    this.startvol = "";
                    this.endvol = "";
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
    }
};
</script>
