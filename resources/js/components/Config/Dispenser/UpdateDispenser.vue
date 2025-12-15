<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <form @submit.prevent="submitform" class="form-horizontal">
                <div class="card-body">

                    <div class="position-relative">
                        <div v-if="formLoading"
                            class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                            style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                            <i class="fa fa-refresh mr-3" :class="{ 'fa-spin': formLoading }"></i>
                            <strong> {{ $t("Please_Wait...") }}</strong>
                        </div>
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">
                                {{ $t("DU_Details") }}
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>{{
                                    $t("Plant_Code")
                                    }}</label>
                                <div class="col-sm-3">
                                    <input name="Site_Id" type="text" class="form-control" :value="para.Site_Id"
                                        @input="updatesiteid" required="required" disabled />
                                </div>
                                <div class="col-sm-1"></div>
                                <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>{{ $t("DU_No")
                                    }}</label>
                                <div class="col-sm-3">
                                    <input name="DU_No" type="text" class="form-control" :value="para.DU_No"
                                        @input="updateduno" required="required" />
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                    {{ $t("DU_Make") }}</label>
                                <div class="col-sm-3">
                                    <v-select id="make" name="Make" label="Dispenser_Type" @input="updatedumake"
                                        :value="para.DU_Make" :reduce="Make => Make.Dispenser_Id" :options="dutypelist">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!para.DU_Make" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                                <div class="col-sm-1"></div>
                                <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                    {{ $t("Serial_No") }}</label>
                                <div class="col-sm-3">
                                    <input name="DU_Serial_No" type="text" class="form-control"
                                        :value="para.DU_Serial_No" @input="updateduserialno" required="required" />
                                </div>
                            </div>
                        </div>
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">
                                {{ $t("Fuelling_Point") }}
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                    {{ $t("Fuelling_Type") }}</label>
                                <div class="col-sm-3">
                                    <v-select name="PumpType" label="Pump_Type" @input="updatefuellingtype"
                                        :value="para.Pump_Type" :reduce="PumpType => PumpType.Pump_Id"
                                        :options="pumptypelist">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!para.Pump_Type" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                                <div class="col-sm-1"></div>
                                <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                    {{ $t("Fuelling_No") }}</label>
                                <div class="col-sm-3">
                                    <input name="Pump_No" type="text" class="form-control" :value="para.Pump_No"
                                        @input="updatepumpno" required="required" />
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                    {{ $t("Physical_Address") }}</label>
                                <div class="col-sm-3">
                                    <input name="Phy_Add" type="text" class="form-control" :value="para.Phy_Add"
                                        @input="updatephyadd" required="required" />
                                </div>
                                <div class="col-sm-1"></div>
                                <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                    {{ $t("Loop_Id") }}</label>
                                <div class="col-sm-3">
                                    <input name="Loop_Id" type="text" class="form-control" :value="para.Loop_Id"
                                        @input="updateloopid" required="required" />
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">{{ $t("Physical_OPT_Address") }}</label>
                                <div class="col-sm-3">
                                    <input name="Phy_Opt_Add" type="text" class="form-control" :value="para.Phy_Opt_Add"
                                        @input="updatephyoptadd" />
                                </div>
                                <div class="col-sm-1"></div>
                                <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                    {{ $t("Wireless_Module_Address") }}</label>
                                <div class="col-sm-3">
                                    <input name="Module_Address" type="text" class="form-control"
                                        :value="para.Module_Address" @input="updatemoduleadd" required="required"
                                        maxlength="16" />
                                </div>
                            </div>
                        </div>
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">
                                {{ $t("Nozzle_Point") }}
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label text-danger">{{ $t("Enable") }}</label>
                                <label class="col-sm-3 col-form-label text-danger">{{ $t("Physical_Id") }}</label>
                                <!-- <div class="col-sm-1"></div> -->
                                <label class="col-sm-3 col-form-label text-danger">{{ $t("Product") }}</label>
                                <label class="col-sm-3 col-form-label text-danger">{{ $t("Tank") }}</label>
                            </div>
                            <div class="form-group row">
                                <div class="col-sm-2">
                                    <input type="checkbox" name="NozzCheck1" :value="para.NozzCheck1"
                                        @input="updatenozzcheck1"
                                        :checked="para.NozzCheck1 == 1" /><label>&nbsp;&nbsp;{{
                                            $t("Nozzle_1") }}</label>
                                </div>
                                <div class="col-sm-3">
                                    <input name="PhyId1" type="text" class="form-control" :value="para.PhyId1"
                                        @input="updatephyid1" />
                                </div>
                                <div class="col-md-3">
                                    <v-select name="Product1" label="Product_Name" @input="updateproduct1"
                                        :value="para.Product1" :reduce="Product1 => Product1.Product_No"
                                        :options="productlist">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" v-bind="attributes" v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                                <div class="col-md-3">
                                    <v-select name="Tank1" label="Tank_No_Label" @input="updatetank1"
                                        :value="para.Tank1" :reduce="Tank1 => Tank1.Tank_No" :options="tanklist">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" v-bind="attributes" v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-sm-2">
                                    <input type="checkbox" name="NozzCheck2" :value="para.NozzCheck2"
                                        @input="updatenozzcheck2"
                                        :checked="para.NozzCheck2 == 1" /><label>&nbsp;&nbsp;{{
                                            $t("Nozzle_2") }}</label>
                                </div>
                                <div class="col-sm-3">
                                    <input name="PhyId2" type="text" class="form-control" :value="para.PhyId2"
                                        @input="updatephyid2" />
                                </div>
                                <div class="col-md-3">
                                    <v-select name="Product2" label="Product_Name" @input="updateproduct2"
                                        :value="para.Product2" :reduce="Product2 => Product2.Product_No"
                                        :options="productlist">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" v-bind="attributes" v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                                <div class="col-md-3">
                                    <v-select name="Tank2" label="Tank_No_Label" @input="updatetank2"
                                        :value="para.Tank2" :reduce="Tank2 => Tank2.Tank_No" :options="tanklist">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" v-bind="attributes" v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-sm-2">
                                    <input type="checkbox" name="NozzCheck3" :value="para.NozzCheck3"
                                        @input="updatenozzcheck3"
                                        :checked="para.NozzCheck3 == 1" /><label>&nbsp;&nbsp;{{
                                            $t("Nozzle_3") }}</label>
                                </div>
                                <div class="col-sm-3">
                                    <input name="PhyId3" type="text" class="form-control" :value="para.PhyId3"
                                        @input="updatephyid3" />
                                </div>
                                <div class="col-md-3">
                                    <v-select name="Product3" label="Product_Name" @input="updateproduct3"
                                        :value="para.Product3" :reduce="Product3 => Product3.Product_No"
                                        :options="productlist">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" v-bind="attributes" v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                                <div class="col-md-3">
                                    <v-select name="Tank3" label="Tank_No_Label" @input="updatetank3"
                                        :value="para.Tank3" :reduce="Tank3 => Tank3.Tank_No" :options="tanklist">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" v-bind="attributes" v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-sm-2">
                                    <input type="checkbox" name="NozzCheck4" :value="para.NozzCheck4"
                                        @input="updatenozzcheck4"
                                        :checked="para.NozzCheck4 == 1" /><label>&nbsp;&nbsp;{{
                                            $t("Nozzle_4") }}</label>
                                </div>
                                <div class="col-sm-3">
                                    <input name="PhyId4" type="text" class="form-control" :value="para.PhyId4"
                                        @input="updatephyid4" />
                                </div>
                                <div class="col-md-3">
                                    <v-select name="Product4" label="Product_Name" @input="updateproduct4"
                                        :value="para.Product4" :reduce="Product4 => Product4.Product_No"
                                        :options="productlist">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" v-bind="attributes" v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                                <div class="col-md-3">
                                    <v-select name="Tank4" label="Tank_No_Label" @input="updatetank4"
                                        :value="para.Tank4" :reduce="Tank4 => Tank4.Tank_No" :options="tanklist">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" v-bind="attributes" v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-sm-2">
                                    <input type="checkbox" name="NozzCheck5" :value="para.NozzCheck5"
                                        @input="updatenozzcheck5"
                                        :checked="para.NozzCheck5 == 1" /><label>&nbsp;&nbsp;{{
                                            $t("Nozzle_5") }}</label>
                                </div>
                                <div class="col-sm-3">
                                    <input name="PhyId5" type="text" class="form-control" :value="para.PhyId5"
                                        @input="updatephyid5" />
                                </div>
                                <div class="col-md-3">
                                    <v-select name="Product5" label="Product_Name" @input="updateproduct5"
                                        :value="para.Product5" :reduce="Product5 => Product5.Product_No"
                                        :options="productlist">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" v-bind="attributes" v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                                <div class="col-md-3">
                                    <v-select name="Tank5" label="Tank_No_Label" @input="updatetank5"
                                        :value="para.Tank5" :reduce="Tank5 => Tank5.Tank_No" :options="tanklist">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" v-bind="attributes" v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-sm-2">
                                    <input type="checkbox" name="NozzCheck6" :value="para.NozzCheck6"
                                        @input="updatenozzcheck6"
                                        :checked="para.NozzCheck6 == 1" /><label>&nbsp;&nbsp;{{
                                            $t("Nozzle_6") }}</label>
                                </div>
                                <div class="col-sm-3">
                                    <input name="PhyId6" type="text" class="form-control" :value="para.PhyId6"
                                        @input="updatephyid6" />
                                </div>
                                <div class="col-md-3">
                                    <v-select name="Product6" label="Product_Name" @input="updateproduct6"
                                        :value="para.Product6" :reduce="Product6 => Product6.Product_No"
                                        :options="productlist">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" v-bind="attributes" v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                                <div class="col-md-3">
                                    <v-select name="Tank6" label="Tank_No_Label" @input="updatetank6"
                                        :value="para.Tank6" :reduce="Tank6 => Tank6.Tank_No" :options="tanklist">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" v-bind="attributes" v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                            </div>
                        </div>
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">
                                {{ $t("Decimal_Places") }}
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                    {{ $t("VDP") }}</label>
                                <div class="col-sm-3">
                                    <input name="Volume_Devider" type="text" class="form-control"
                                        :value="para.Volume_Devider" @input="updatevdp" required="required" />
                                </div>
                                <div class="col-sm-1"></div>
                                <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                    {{ $t("ADP") }}</label>
                                <div class="col-sm-3">
                                    <input name="Amount_Devider" type="text" class="form-control"
                                        :value="para.Amount_Devider" @input="updateadp" required="required" />
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                    {{ $t("PDP") }}</label>
                                <div class="col-sm-3">
                                    <input name="Price_Devider" type="text" class="form-control"
                                        :value="para.Price_Devider" @input="updatepdp" required="required" />
                                </div>
                                <div class="col-sm-1"></div>
                                <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                    {{ $t("MDP") }}</label>
                                <div class="col-sm-3">
                                    <input name="Meter_Devider" type="text" class="form-control"
                                        :value="para.Meter_Devider" @input="updatemdp" required="required" />
                                </div>
                            </div>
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
                name: this.$t("Update_DU")
            },
            headerprops: {
                headername: this.$t("Dispenser_-_Update"),
                issummary: false
            },
            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: this.$t("Update"),
                disabled: false
            }
        };
    },
    watch: {
        formLoading(newVal) {
            this.footerprops.disabled = newVal;
        }
    },
    created() {
        // this.fetchproduct();
        // this.resetstate();
        this.fetchdutype();
        this.fetchpumptype();
        this.fetchtank();
        let DU_No = this.$route.params.DU_No;
        let Pump_No = this.$route.params.Pump_No;
        let Sid = this.$route.params.Sid;
        var data = {
            DU_No,
            Pump_No,
            Sid
        };
        this.fetcheditdata(data);
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("DUIndex", [
            "loading",
            "formLoading",
            "para",
            "dutypelist",
            "pumptypelist",
            "productlist",
            "tanklist"
        ])
    },
    methods: {
        ...mapActions("DUIndex", [
            "resetstate",
            "fetcheditdata",
            "setsiteid",
            "setduno",
            "setdumake",
            "setduserialno",
            "setfuellingtype",
            "setpumpno",
            "setphyadd",
            "setloopid",
            "setphyoptadd",
            "setmoduleaddress",
            "setnozzcheck1",
            "setnozzcheck2",
            "setnozzcheck3",
            "setnozzcheck4",
            "setnozzcheck5",
            "setnozzcheck6",
            "setphyid1",
            "setphyid2",
            "setphyid3",
            "setphyid4",
            "setphyid5",
            "setphyid6",
            "setproduct1",
            "setproduct2",
            "setproduct3",
            "setproduct4",
            "setproduct5",
            "setproduct6",
            "settank1",
            "settank2",
            "settank3",
            "settank4",
            "settank5",
            "settank6",
            "setvdp",
            "setadp",
            "setpdp",
            "setmdp",
            "createdata",
            "fetchdutype",
            "fetchpumptype",
            "fetchtank"
        ]),
        updatesiteid(e) {
            this.setsiteid(e.target.value);
        },
        updateduno(e) {
            this.setduno(e.target.value);
        },
        updatedumake(value) {
            var values = this.dutypelist.map(function (o) {
                return o.Dispenser_Id;
            });
            var index = values.indexOf(value);
            var text = this.dutypelist[index].Dispenser_Type;
            var data = {
                value,
                text
            };
            this.setdumake(data);
        },
        updateduserialno(e) {
            this.setduserialno(e.target.value);
        },
        updatefuellingtype(value) {
            var values = this.pumptypelist.map(function (o) {
                return o.Pump_Id;
            });
            var index = values.indexOf(value);
            var text = this.pumptypelist[index].Pump_Type;
            var data = {
                value,
                text
            };
            this.setfuellingtype(data);
        },
        updatepumpno(e) {
            this.setpumpno(e.target.value);
        },
        updatephyadd(e) {
            this.setphyadd(e.target.value);
        },
        updateloopid(e) {
            this.setloopid(e.target.value);
        },
        updatephyoptadd(e) {
            this.setphyoptadd(e.target.value);
        },
        updatemoduleadd(e) {
            this.setmoduleaddress(e.target.value);
        },
        updatenozzcheck1(e) {
            let value = 1;
            if (!e.target.checked) value = 0;
            this.setnozzcheck1(value);
        },
        updatenozzcheck2(e) {
            let value = 1;
            if (!e.target.checked) value = 0;
            this.setnozzcheck2(value);
        },
        updatenozzcheck3(e) {
            let value = 1;
            if (!e.target.checked) value = 0;
            this.setnozzcheck3(value);
        },
        updatenozzcheck4(e) {
            let value = 1;
            if (!e.target.checked) value = 0;
            this.setnozzcheck4(value);
        },
        updatenozzcheck5(e) {
            let value = 1;
            if (!e.target.checked) value = 0;
            this.setnozzcheck5(value);
        },
        updatenozzcheck6(e) {
            let value = 1;
            if (!e.target.checked) value = 0;
            this.setnozzcheck6(value);
        },
        updatephyid1(e) {
            this.setphyid1(e.target.value);
        },
        updatephyid2(e) {
            this.setphyid2(e.target.value);
        },
        updatephyid3(e) {
            this.setphyid3(e.target.value);
        },
        updatephyid4(e) {
            this.setphyid4(e.target.value);
        },
        updatephyid5(e) {
            this.setphyid5(e.target.value);
        },
        updatephyid6(e) {
            this.setphyid6(e.target.value);
        },
        updateproduct1(value) {
            this.setproduct1(value);
        },
        updateproduct2(value) {
            this.setproduct2(value);
        },
        updateproduct3(value) {
            this.setproduct3(value);
        },
        updateproduct4(value) {
            this.setproduct4(value);
        },
        updateproduct5(value) {
            this.setproduct5(value);
        },
        updateproduct6(value) {
            this.setproduct6(value);
        },
        updatetank1(value) {
            this.settank1(value);
        },
        updatetank2(value) {
            this.settank2(value);
        },
        updatetank3(value) {
            this.settank3(value);
        },
        updatetank4(value) {
            this.settank4(value);
        },
        updatetank5(value) {
            this.settank5(value);
        },
        updatetank6(value) {
            this.settank6(value);
        },
        updatevdp(e) {
            this.setvdp(e.target.value);
        },
        updateadp(e) {
            this.setadp(e.target.value);
        },
        updatepdp(e) {
            this.setpdp(e.target.value);
        },
        updatemdp(e) {
            this.setmdp(e.target.value);
        },
        submitform() {
            this.createdata()
                .then(response => {
                    this.$awn.success(response);
                    // this.$router.push({ name: "config.summary" });
                    this.$router.go(-1);
                })
                .catch(error => {
                    this.$awn.warning(error);
                });
        }
    }
};
</script>

<style></style>
