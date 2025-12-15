<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <div class="card-body">
                <div class="position-relative">
                    <div v-if="formLoading"
                        class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                        style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                        <i class="fa fa-refresh mr-3" :class="{ 'fa-spin': formLoading }"></i>
                        <strong> {{ $t("Please_Wait...") }}</strong>
                    </div>

                    <!-- Tally update by date is not in use from (18022025) -->
                    <!-- Tally Data Update  -->
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">{{ $t("Tally_Data_Rese_After_Date") }}</label>
                        <!-- <div class="col-md-3">
                        <v-select name="Site_Id" label="Site_Name" @input="updatetallySite" :value="para.TallySiteId"
                            :reduce="Site_Id => Site_Id.Site_Id" :options="site" placeholder="Select Plant">
                            <template #search="{ attributes, events }">
                                <input class="vs__search" :required="!para.TallySiteId" v-bind="attributes"
                                    v-on="events" />
                            </template>
</v-select>
</div> -->
                        <div class="col-md-3">
                            <date-picker id="Start_Date" :value="para.Tally_Date" @input="updatetallydate"
                                :config="options" autocomplete="off"></date-picker>
                        </div>
                        <div class="col-sm-1"></div>
                        <div class="col-sm-4">
                            <input name="Update_Tally" type="button" class="btn btn-primary" value="Update"
                                :disable="formLoading" @click="updatetally()" />
                        </div>
                    </div>

                    <!-- Save Supply point -->
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">{{ $t("Loaded_Port") }}</label>
                        <div class="col-md-3">
                            <input name="loadedport" type="text" class="form-control" :value="para.LoadedPort"
                                placeholder="Enter Loaded Port Here.." @input="updateloadedport" maxlength="30" />
                        </div>
                        <div class="col-sm-1"></div>
                        <div class="col-sm-4 ">
                            <input name="addloadedport" type="button" class="btn btn-primary" value="Save"
                                :disable="formLoading" @click="saveLoadedPort()" />
                        </div>
                    </div>

                    <!-- Save Supply point -->
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">{{ $t("Pump_Test") }}</label>
                        <div class="col-md-3">
                            <v-select name="Site_Id" label="Site_Name" @input="updateSite" :value="para.Site_Id"
                                :reduce="Site_Id => Site_Id.Site_Id" :options="site" placeholder="Select Plant">
                                <template #search="{ attributes, events }">
                                    <input class="vs__search" :required="!para.Site_Id" v-bind="attributes"
                                        v-on="events" />
                                </template>
                            </v-select>

                        </div>
                        <div class="col-sm-1 d-flex justify-content-center align-items-center">
                            <input type="checkbox" id="checkpumptest" v-model="para.Pump_Test"
                                style="height: 23px;width: 23px;">
                        </div>
                        <!-- <div class="col-sm-1"></div> -->
                        <div class="col-sm-4">
                            <input name="update_pumptest" type="button" class="btn btn-primary" value="Update"
                                :disable="formLoading" @click="updatepumptest()" />
                        </div>
                    </div>

                    <!-- Save PettyCash value by Site -->
                    <!-- Start -->
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">{{ $t("Plant_Petty_Cash") }}</label>
                        <div class="col-md-3">
                            <v-select name="Site_Id" label="Site_Name" @input="updatePettyCashSite"
                                :value="para.PettyCashSiteId" :reduce="Site_Id => Site_Id" :options="site"
                                placeholder="Select Plant">
                                <template #search="{ attributes, events }">
                                    <input class="vs__search" :required="!para.PettyCashSiteId" v-bind="attributes"
                                        v-on="events" />
                                </template>
                            </v-select>
                        </div>
                        <div class="col-md-1">
                            <input type="text" class="form-control" name="sitepettycash" :value="para.SitePetty_Cash"
                                title="Enter Petty Cash Here" @input="updatesitepettycash"
                                placeholder="Enter Petty Cash" maxlength="8" @keypress="isNumber($event)" />
                        </div>
                        <div class="col-sm-4 ">
                            <input name="update_sitepettycash" type="button" class="btn btn-primary" value="Update"
                                :disable="formLoading" @click="updatepettycash()" />

                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">{{ $t("Money_Exchange") }}</label>
                        <div class="col-md-3">
                            <v-select name="Currencytype" label="Currencytype" @input="updatecurrency"
                                :value="para.Currencyid" :reduce="currency => currency" :options="currency"
                                placeholder="Select Currency">
                                <template #search="{ attributes, events }">
                                    <input class="vs__search" :required="!para.Currencyid" v-bind="attributes"
                                        v-on="events" />
                                </template>
                            </v-select>
                        </div>
                        <div class="col-md-1">
                            <input type="text" class="form-control" name="Currencyvalue" :value="para.Currencyvalue"
                                title="Enter Exchange Rate" @input="updatecurrencyvalue"
                                placeholder="Enter Exchange Rate" maxlength="8" @keypress="isNumber($event)" />
                        </div>
                        <div class="col-sm-4 ">
                            <input name="update_exchangerate" type="button" class="btn btn-primary" value="Update"
                                :disable="formLoading" @click="updateexchnagerate()" />
                        </div>
                    </div>
                    <!-- End -->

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
            User: User,
            options: {
                format: "YYYY-MM-DD", // 24hours
                useCurrent: true
                // format: "YYYY-MM-DD hh:mm", // 12hours
            },
            page_head: {
                name: this.$t("Maintenance_Mode")
            },
            headerprops: {
                headername: this.$t("Maintenance_Mode"),
                issummary: false
            },
            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: this.$t("Save")
            }
        };
    },
    created() {
        this.fetchsitedata();
        this.fetchcurrency();
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("MaintenancePageIndex", [
            "loading",
            "formLoading",
            "para",
            "site",
            "currency"
        ])
    },
    methods: {
        ...mapActions("MaintenancePageIndex", [
            "resetstate",
            "updateTallyData",
            "settallysite",
            "settallydate",
            "setloadedport",
            "saveloadedport",
            "fetchsitedata",
            "setSiteId",
            "savepumptest",
            "getpumptest",
            "setPettyCashSiteId",
            "setcurrencytype",
            "setsitepettycash",
            "savesitepettycash",
            "saveexchangerate",
            "fetchcurrency",
            "setcurrencyvalue"
        ]),
        updatetallySite(value) {
            this.settallysite(value);
        },
        updatetallydate(value) {
            this.settallydate(value);
        },
        updateloadedport(e) {
            this.setloadedport(e.target.value);
        },
        updateSite(value) {
            this.setSiteId(value);
            if (value != null)
                this.getpumptest(value); //retrive value of ispumptest sitewise
        },
        updatePettyCashSite(value) {
            this.setPettyCashSiteId(value);
        },
        updatecurrency(value) {
            this.setcurrencytype(value);
        },
        updatesitepettycash(e) {
            this.setsitepettycash(e.target.value);
        },
        updatecurrencyvalue(e) {
            this.setcurrencyvalue(e.target.value);
        },

        //Update tally data
        updatetally() {
            // if (this.para.TallySiteId == '' || this.para.TallySiteId == null) {
            //     return this.$awn.warning('Please Select Plant First..');
            // }
            this.$swal({
                title: this.$t("Are_you_sure?"),
                text: this.$t("Do_You_Want_to_Update_TallyData"),
                type: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes",
                confirmButtonColor: "#008000",
                focusCancel: true,
                reverseButtons: true,
            }).then((result) => {
                if (result.value) {
                    //Accepting the condition by User
                    this.updateTallyData()
                        .then((response) => {
                            if (response.data.status == 200) {
                                this.resetstate();
                                this.fetchsitedata();
                                this.$awn.success(response.data.message);
                            } else {
                                this.fetchsitedata();
                                this.$awn.warning(response.data.message);
                            }
                        })
                        .catch(error => {
                            this.$awn.warning(error);
                            // console.log(error);
                        });
                }
            });
        },
        //Save Loaded Port
        saveLoadedPort() {
            if (this.para.LoadedPort != '' && this.para.LoadedPort != null) {
                this.saveloadedport().then((response) => {
                    if (response.data.status == 200) {
                        this.$awn.success(response.data.message);
                        this.setloadedport(null);
                    } else {
                        this.$awn.warning(response.data.message);
                    }
                }).catch(error => {
                    // this.resetstate();
                    this.$awn.warning(error);
                });
            } else {
                this.$awn.warning('Please Fill Loaded Port First..');
            }
        },
        //update pump set sitewise
        updatepumptest() {
            if (this.para.Site_Id != null) {
                var pumptest = document.getElementById("checkpumptest").checked;
                if (pumptest == true) {
                    pumptest = 1;
                } else {
                    pumptest = 0;
                }
                this.savepumptest(pumptest).then((response) => {
                    if (response.status == 200) {
                        this.$awn.success(response.message);
                    } else {
                        this.$awn.warning(response.message);
                    }
                    this.resetstate();
                    this.fetchsitedata();
                    document.getElementById("checkpumptest").checked = false
                });

            } else {
                this.$awn.warning('Please Select Plant First..');
            }
        },
        updatepettycash() {
            if (this.para.PettyCashSiteId != null && (this.para.SitePetty_Cash != null && this.para.SitePetty_Cash != '')) {
                if (this.para.SitePetty_Cash > 0) {
                    this.savesitepettycash().then((response) => {
                        if (response.status == 200) {
                            this.$awn.success(response.message);
                        } else {
                            this.$awn.warning(response.message);
                        }
                        this.resetstate();
                        this.fetchsitedata();
                    });
                } else {
                    this.$awn.warning('PettyCash value cannot be less than zero(0) Or zero(0)..');
                }
            } else {
                this.$awn.warning('Plant Code & PettyCash Value are required..');
            }
        },
        updateexchnagerate() {
            if (this.para.Currencyid != null && (this.para.Currencyvalue != null && this.para.Currencyvalue != '')) {
                if (this.para.Currencyvalue > 0) {
                    this.saveexchangerate().then((response) => {
                        if (response.status == 200) {
                            this.$awn.success(response.message);
                        } else {
                            this.$awn.warning(response.message);
                        }
                        this.resetstate();
                        this.fetchsitedata();
                        this.fetchcurrency();
                    });
                } else {
                    this.$awn.warning('Exchange Rate value cannot be less than zero(0) Or zero(0)..');
                }
            } else {
                this.$awn.warning('Currancy Type & Exchange Rate Value are required..');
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
        }
    }
};
</script>
<style></style>
