<template>
    <div>
        <div class="form-group row position-relative">
            <div v-if="formLoading"
                class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                <i class="fa fa-refresh mr-3 mr-3" :class="{ 'fa-spin': formLoading }"></i>
                <strong>{{ $t("Please_Wait...") }}</strong>
            </div>
            <label class="col-sm-1 col-form-label">{{ $t("Plant_Code") }}</label>
            <div class="col-md-3">
                <v-select name="Site_Id" id="rocodes" label="Site_Name" @input="updateSite" :value="para.Site_Id"
                    :reduce="site => ({ Site_Id: site.Site_Id, Sid: site.Sid, isTankchartAvl: site.isTankchartAvl })"
                    :options="sitelist">
                    <template #search="{ attributes, events }">
                        <input class="vs__search" :required="!para.Site_Id" v-bind="attributes" v-on="events" />
                    </template>
                </v-select>
            </div>
            <label class="col-sm-1 col-form-label">{{ $t("Date") }}</label>
            <div class="col-md-3">
                <date-picker id="Start_Date" :value="para.Start_Date" @input="updateSdate" :config="options" required
                    autocomplete="off"></date-picker>
            </div>
            <label class="col-sm-1 col-form-label">{{ $t("Shift") }}</label>
            <div class="col-md-3">
                <v-select name="Shift_Id" label="mod_shift_id" @input="updateShift" :value="para.Shift_Id"
                    :reduce="(shiftlist) => shiftlist" :options="shiftlist">
                    <template #search="{ attributes, events }">
                        <input class="vs__search" :required="!para.Shift_Id" v-bind="attributes" v-on="events" />
                    </template>
                </v-select>
            </div>
        </div>
        <div class="form-group row position-relative justify-content-end">
            <div class="col-md-1 align-items-center">
                <button class="btn btn-sm bg-primary col" style="color: white;" @click="FindPumpData()"
                    :disabled="!para.Shift_Id || tableLoading">
                    {{ $t("Go") }}
                </button>
            </div>
        </div>
        <!-- Pump Reading -->
        <h5 style="color: #0000FF;">{{ $t("Pump_Reading") }}</h5>
        <div class="table-responsive ">
            <table id="table1"
                class="table table-bordered datatable_fake_class table-striped table-hover table-sm text-center"
                style="color: #194894">
                <thead>
                    <tr>
                        <th class="text-center">{{ $t("Action") }}</th>
                        <!-- <th>{{ $t("Mode") }}</th> -->
                        <!-- <th>{{ $t("Status") }}</th> -->
                        <th>{{ $t("DU_No") }}</th>
                        <th>{{ $t("Pump_No") }}</th>
                        <th>{{ $t("Nozzle_No") }}</th>
                        <th>{{ $t("Product") }}</th>
                        <!-- <th>{{ $t("Attendant") }}</th> -->
                        <th>{{ $t("Start_Totalizer") }}</th>
                        <th>{{ $t("End_Totalizer") }}</th>
                        <th>{{ $t("Tot._Sales") }}</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Loading State -->
                    <tr v-if="tableLoading">
                        <td colspan="26"><strong>{{ $t("Loading_data...") }}</strong></td>
                    </tr>

                    <!-- No Data State -->
                    <tr v-else-if="pumpdetails.length == 0">
                        <td colspan="25" style="background-color: #efefef;">
                            ({{ $t("No_Data") }})
                        </td>
                    </tr>
                    <!-- Data Rows -->
                    <tr v-else v-for="(data, index) in pumpdetails" :key="index"
                        :style="{ fontWeight: index === pumpdetails.length ? 'bold' : 'normal' }">
                        <td class="text-center">
                            <router-link :to="{
                                name: 'autopump.modification',
                                params: {
                                    id: EncodeValue(data.id), Pump_No: data.Pump_No, Nozzle_No: data.Nozzle_No, DU_No: data.DU_No,
                                    Product_Name: data.Product_Name, Open_Time: data.Open_Time,
                                    Start_Totalizer: data.Start_Totalizer,
                                    End_Totalizer: data.End_Totalizer, Rocode: para.Site_Id, Shift_Id: para.Shift_Id.Shift_Id,
                                    Tot_Sale: data.Difference, datapush: para

                                }
                            }" class="btn btn-success btn-sm">
                                {{ $t("Edit") }}
                            </router-link>
                        </td>
                        <!-- <td><strong>{{ data.Mode }}</strong></td> -->
                        <!-- <td :class="(data.Status == 'Active') ? 'text-success' : 'text-danger'">
                            <strong> {{ data.Status }}</strong>
                        </td> -->
                        <td>{{ data.DU_No }}</td>
                        <td> {{ data.Pump_No }}</td>
                        <td> {{ data.Nozzle_No }}</td>
                        <td> {{ data.Product_Name }}</td>
                        <!-- <td> {{ data.Attendant_Name }}</td> -->
                        <td> {{ data.Start_Totalizer }}</td>
                        <td> {{ data.End_Totalizer }}</td>
                        <td> {{ data.Difference }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!-- Tank Reading -->
        <h5 style="color: #0000FF;">{{ $t("Tank_Reading") }}</h5>

        <div class="table-responsive ">
            <table id="table1"
                class="table table-bordered datatable_fake_class table-striped table-hover table-sm text-center"
                style="color: #194894">
                <thead>
                    <tr>
                        <th class="text-center">{{ $t("Action") }}</th>
                        <th>{{ $t("Tank_No") }}</th>
                        <th>{{ $t("Product") }}</th>
                        <th>{{ $t("Start_Volume") }}</th>
                        <th>{{ $t("End_Volume") }}</th>
                        <!-- <th>Tank Sale</th> -->
                    </tr>
                </thead>
                <tbody>
                    <!-- <tr v-if="tankdetails.length == 0">
                <td colspan="15" align="center" style="background-color: #efefef;">
                    (No Data)</td>
            </tr> -->

                    <!-- Loading State -->
                    <tr v-if="tableLoading">
                        <td colspan="26"><strong>{{ $t("Loading_data...") }}</strong></td>
                    </tr>

                    <!-- No Data State -->
                    <tr v-else-if="tankdetails.length == 0">
                        <td colspan="25" style="background-color: #efefef;">
                            ({{ $t("No_Data") }})
                        </td>
                    </tr>
                    <!-- Data Rows -->
                    <tr v-else v-for="(data, index) in tankdetails" :key="index">
                        <td class="text-center">
                            <router-link v-if="index !== tankdetails.length" :to="{
                                name: 'autotank.modification',
                                params: {
                                    Tank_No: data.Tank_No, Product_Name: data.Product_Name, Start_Vol: data.Ini_Volume, Open_Time: data.Open_Time,
                                    Close_Time: data.Close_Time, End_Vol: data.Final_Volume, Rocode: para.Site_Id, Shift_Id: para.Shift_Id.Shift_Id,
                                    Sid: para.Sid, isTankchartAvl: para.isTankchartAvl, datapush: para
                                }
                            }" class="btn btn-success btn-sm">
                                {{ $t("Edit") }}
                            </router-link>
                        </td>
                        <td>{{ data.Tank_No }}</td>
                        <td>{{ data.Product_Name }}</td>
                        <td>{{ data.Ini_Volume }}</td>
                        <td>{{ data.Final_Volume }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>
</template>

<script>
import { mapGetters, mapActions } from "vuex";

export default {
    data() {
        return {
            User: User,
            rocode: null,
            activeTab: 'Tab1',
            options: {
                format: "YYYY-MM-DD", // 24hours
                useCurrent: true
                // format: "YYYY-MM-DD hh:mm", // 12hours
            },
            page_head: {
                name: this.$t("Modification")
            },
            headerprops: {
                headername: this.$t("Modification"),
                issummary: false
            },

            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: "Set"
            },
        };
    },
    // created() {
    //     this.fetchsitedata()
    //         .then(() => { })
    //         .catch(error => {
    //             this.$awn.warning(error);
    //             this.$router.push({ name: "unauthorize" });
    //         });

    // },

    async created() {
        try {
            await this.fetchsitedata();

            if (this.$route.query.tab) {
                this.activeTab = this.$route.query.tab;
                // Tab2 - Transaction
                if (this.activeTab === 'Tab6' && this.$route.query.returndata) {
                    try {
                        const returndata = this.$route.query.returndata;
                        console.log(returndata);
                        if (returndata.Sid) {
                            await this.updateSite({
                                Site_Id: returndata.Site_Id,
                                Sid: returndata.Sid || null,
                            });

                            await this.updateSdate(returndata.Start_Date);
                            await this.updateShift(returndata.Shift_Id);

                            this.$nextTick(() => {
                                this.FindPumpData();
                            });
                        }

                    } catch (e) {
                        console.error("Error parsing returndata or during async operations:", e);
                        this.$awn.warning("Invalid transaction data or failed to process shift.");
                        this.$router.push({ name: "unauthorize" });
                    }
                }


                // Optional 
                else {
                    //default logic
                }
            }

        } catch (error) {
            this.$awn.warning(error);
            this.$router.push({ name: "unauthorize" });
        }
    },

    watch: {
        '$route.query.tab'(newTab) {
            if (newTab) {
                this.activeTab = newTab;
            }
        },
        'para1.Start_Datetab2'(newDate) {
            this.updateShiftOptions();
        }
    },

    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("AutoSiteModification", [
            "formLoading",
            "tableLoading",
            "para",
            "sitelist",
            "shiftlist",
            "tankdetails",
            "pumpdetails"
        ])
    },
    methods: {
        ...mapActions("AutoSiteModification", [
            "resetstate",
            "fetchsitedata",
            "setSiteId",
            "setSdate",
            "setShiftId",
            "FetchPumpTankData"
        ]),
        updateSite(value) {
            this.setSiteId(value);
        },
        updateSdate(value) {
            this.setSdate(value);
        },
        updateShift(value) {
            this.setShiftId(value);
        },
        FindPumpData() {
            this.FetchPumpTankData();
        },
        EncodeValue(val) {
            return btoa(val);
        }
    }
}
</script>