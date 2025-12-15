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
                        <i class="fa fa-refresh mr-3" :class="{ 'fa-spin': formLoading }"></i>
                        <strong>{{ $t("Please_Wait...") }}</strong>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>Select Field For
                            Edit</label>
                        <div class="col-md-10">
                            <v-select name="edittype" label="value" @input="updateedittype" v-model="selectedEditType"
                                :reduce="edittype => edittype.value" :options="edittypelist"
                                :disabled="Trxdata.MOP == 'CASH'">
                                <template #search="{ attributes, events }">
                                    <input class="vs__search" :required="!Trxdata.Route_Id2" v-bind="attributes"
                                        v-on="events" />
                                </template>
                            </v-select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">{{ $t("Plant_Code") }}</label>
                        <div class="col-md-10">
                            <input name="trans_id" type="text" class="form-control" :value="Trxdata.Site_Id" disabled />
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Transaction Id</label>
                        <div class="col-md-10">
                            <input name="trans_id" type="text" class="form-control" :value="Trxdata.Transaction_Id"
                                disabled />
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Transaction Date</label>
                        <div class="col-md-10">
                            <input name="trans_date" type="text" class="form-control" :value="Trxdata.Transaction_Date"
                                disabled />
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Shift Id</label>
                        <div class="col-md-10">
                            <!-- <input name="trans_date" type="text" class="form-control" :value="Trxdata.Shift_Id"
                                :disabled="selectedEditType !== 'Shift'" /> -->

                            <v-select name="shift" label="Mod_Shift_Id" @input="updateshift" :value="Trxdata.Shift_Id"
                                :reduce="shift => shift.Shift_Id" :options="shiftlist"
                                :disabled="selectedEditType !== 'Shift'">
                                <template #search="{ attributes, events }">
                                    <input class="vs__search" :required="!Trxdata.Shift_Id" v-bind="attributes"
                                        v-on="events" />
                                </template>
                            </v-select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Product Name</label>
                        <div class="col-md-10">
                            <!-- <input name="proname" type="text" class="form-control" :value="Trxdata.Product_Name"
                                disabled /> -->
                            <v-select name="product" label="Product_Name" @input="updateproduct"
                                :value="Trxdata.Product_Name" :reduce="product => product" :options="productlist"
                                :disabled="selectedEditType !== 'Product'">
                                <template #search="{ attributes, events }">
                                    <input class="vs__search" :required="!Trxdata.Product_Name" v-bind="attributes"
                                        v-on="events" />
                                </template>
                            </v-select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Volume</label>
                        <div class="col-md-10">
                            <input name="trans_volume" type="text" class="form-control" @keypress="isNumber($event)"
                                @input="updatevolume" :value="Trxdata.Volume"
                                :disabled="selectedEditType !== 'Volume' && Trxdata.MOP !== 'CASH'" />
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Amount</label>
                        <div class="col-md-10">
                            <!-- <input name="trans_amt" type="text" class="form-control" :value="Trxdata.Amount" disabled /> -->
                            <input name="trans_amt" type="text" class="form-control"
                                :value="Number(Trxdata.Amount).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })"
                                disabled />
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">MOP</label>
                        <div class="col-md-10">
                            <input name="proname" type="text" class="form-control" :value="Trxdata.MOP" disabled />
                        </div>
                    </div>

                    <div class="form-group row" v-if="Trxdata.MOP == 'CARD'">
                        <!-- this is for only CARD MOP -->
                        <label class="col-sm-2 col-form-label">
                            Machine Type
                        </label>
                        <div class="col-sm-10">
                            <!-- Depo No is Card_Type -->
                            <v-select name="Depo_No" label="Card_Type" :value="Trxdata.Depo_No"
                                :reduce="Machine => Machine.Card_Type" placeholder="Select Machine Type"
                                :options="cardtypelist" @input="updatemachinetype"
                                :disabled="selectedEditType !== 'MachineType'">
                                <template #search="{ attributes, events }">
                                    <input class="vs__search" :required="!Trxdata.Depo_No" v-bind="attributes"
                                        v-on="events" />
                                </template>
                            </v-select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">DSM Name</label>
                        <div class="col-md-10">
                            <v-select name="Attendant" label="First_Name" @input="updateattendant"
                                :value="Trxdata.Route_Id2" :reduce="attendant => attendant" :options="attendantlist"
                                :disabled="selectedEditType !== 'Attendant'">
                                <template #search="{ attributes, events }">
                                    <input class="vs__search" :required="!Trxdata.Route_Id2" v-bind="attributes"
                                        v-on="events" />
                                </template>
                            </v-select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>Remark</label>
                        <div class="col-md-10">
                            <input name="remark" type="text" class="form-control" @input="updateremark"
                                :value="Trxdata.Remark" placeholder="Enter Remark Here" required />
                        </div>
                    </div>
                    <div v-if="tableLoading" class="form-group row">
                        <div class="col-md-10 text-center">
                            <strong>{{ $t("Loading_data...") }}</strong>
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
            selectedEditType: null,
            page_head: {
                name: "Modify - Transaction"
            },
            headerprops: {
                headername: "Modify - Transaction",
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
                    value: "Attendant"
                },
                {
                    id: 2,
                    value: "Product"
                },
                {
                    id: 3,
                    value: "Volume"
                },
                {
                    id: 4,
                    value: "Shift"
                },
                {
                    id: 5,
                    value: "MachineType"
                },
            ],

        };
    },
    watch: {
        tableLoading(newVal) {
            this.footerprops.disabled = newVal;
        }
    },
    created() {
        this.resetstate();
        if (this.$route.params.id) {
            this.fetcheditdata(this.DecodeValue(this.$route.params.id)).then((response) => {
                var Trxdata = this.Trxdata;
                if (Trxdata.MOP == "CASH") {
                    this.selectedEditType = "Volume";
                }
                if (Trxdata.MOP !== "CARD") {
                    // Remove id 5 if it exists
                    const index = this.edittypelist.findIndex(item => item.id === 5);
                    if (index !== -1) {
                        this.edittypelist.splice(index, 1);
                    }
                }
            });
        } else {
            this.$router.push({ name: "modification.page" });
        }
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("TransactionModification", [
            "loading",
            "formLoading",
            "tableLoading",
            "para",
            "attendantlist",
            "productlist",
            "shiftlist",
            "Trxdata",
            "cardtypelist"
        ])
    },
    methods: {
        ...mapActions("TransactionModification", [
            "resetstate",
            "fetcheditdata",
            "setvolume",
            "setremark",
            "updateTrxdata",
            "setattendant",
            "setproduct",
            "setshiftid",
            "setmachinetype"
        ]),
        updateedittype(value) {
            this.selectedEditType = value;
        },
        updatevolume(e) {
            this.setvolume(e.target.value);
        },
        updateremark(e) {
            this.setremark(e.target.value);
        },
        updateattendant(value) {
            this.setattendant(value);
        },
        updateproduct(value) {
            this.setproduct(value);
        },
        updatemachinetype(value) {
            this.setmachinetype(value);
        },
        updateshift(value) {
            this.setshiftid(value);
            var shiftlist = this.shiftlist;
            var selectedShift = shiftlist.find(shift => shift.Shift_Id === value);
            var Open_Time = selectedShift.Open_Time;
            this.Trxdata.Open_Time = Open_Time;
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

            this.Trxdata['Edittype'] = this.selectedEditType;
            this.updateTrxdata(this.Trxdata)
                .then(response => {
                    if (response.status == 200) {
                        this.$awn.success(response.message);
                    } else {
                        this.$awn.warning(response.message);
                    }
                    // this.$router.push({ name: "modification.page" });
                    this.$router.push({
                        name: "modification.page",
                        query: {
                            tab: "Tab1",
                            returndata: this.$route.params.data
                        }
                    });

                })
                .catch(error => {
                    this.$awn.warning(error);
                });
        },
        //Decode value
        DecodeValue(val) {
            //Decode the value
            return atob(val);
        },
    }
};
</script>
