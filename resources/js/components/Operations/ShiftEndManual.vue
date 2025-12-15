<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <div class="card-body">
                <!-- Full screen loader -->
                <!-- <loadingoverlay-component v-if="loading"></loadingoverlay-component> -->
                <!-- Simple loader -->
                <!-- <loadingtable-component v-if="loading"></loadingtable-component> -->
                <form @submit.prevent="submitForm" class="form-horizontal">
                    <!-- <div class="card-body"> -->
                    <div class="form-group row">
                        <div class="col-md-2">
                            <strong>{{ $t("Plant_Code") }}</strong>&nbsp; :-&nbsp;
                            <label for="Rocode" class="text-danger">{{ para.Site_Id }}</label>
                        </div>
                        <div class="col-md-7"></div>
                        <div class="col-md-3" v-if="PumpReading.length <= 0 && TankReading.length <= 0">
                            <strong class="text-danger">
                                {{ this.$t("Note_:-_Please_Check_Pump_Or_Tank_Configuration") }}</strong>
                        </div>
                    </div>
                    <!-- </div> -->
                    <!-- Shift Row -->
                    <div class="table-responsive" style="margin-bottom: 30px;">
                        <table class="table table-bordered datatable_fake_class table-striped table-hover table-sm"
                            style="color: #194894">
                            <thead>
                                <tr>
                                    <th>{{ this.$t("Shift_Id") }}</th>
                                    <th>{{ this.$t("Shift_No") }}</th>
                                    <th>{{ this.$t("Open_Time") }}</th>
                                    <th>{{ this.$t("Close_Time") }}</th>
                                    <th>{{ this.$t("Status") }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="tableLoading">
                                    <td colspan="26" align="center"><strong> ({{ $t("Loading_data...") }})</strong>
                                    </td>
                                </tr>
                                <!-- No Data State -->
                                <tr v-else-if="CurentShift.length == 0">
                                    <td colspan="25" style="background-color: #efefef;" class="text-center">
                                        ({{ $t("No_Data") }})
                                    </td>
                                </tr>
                                <!-- Data Rows -->
                                <tr v-else v-for="(row, index) in CurentShift" :key="index">
                                    <td>{{ row.Shift_Id }}</td>
                                    <td>{{ row.Shift_No_Letter }}</td>
                                    <!-- <td>{{ row.Open_Time }}</td> -->
                                    <td>{{ row.Open_Time }} </td>
                                    <td>
                                        <date-picker id="Start_Date" :value="para.Start_Date" @input="updateDate"
                                            :config="options" required autocomplete="off"
                                            style="position: relative;"></date-picker>
                                    </td>
                                    <td :class="row.ShiftStatus == 0 ? 'text-success' : 'text-danger'">
                                        <!-- status replace with shiftstatus(1202025) -->
                                        <strong> {{ (row.ShiftStatus == 0) ? 'Open' : 'Closed' }}</strong>
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                    </div>

                    <!-- <div class="form-group row"> -->
                    <!-- Tank Reading -->
                    <!-- <div class="col-md-4"> -->
                    <div class="form-group row">
                        <label for="Tank_Reading" class="text-danger"><strong>{{ $t("Tank_Reading") }}</strong></label>
                        <div class="table-responsive">
                            <!-- If Tankchart Is Available Then Find Volume By Dip -->
                            <table v-if="isTankchartAvl == 1"
                                class="table table-bordered datatable_fake_class table-hover table-sm"
                                style="color: #194894">
                                <thead>
                                    <tr>
                                        <th v-if="(User.Role_Id === 1 || User.Role_Id === 2) && isNewShift == false">#
                                        </th>
                                        <th>{{ $t("Tank_No") }}</th><!-- style="width:6%;" -->
                                        <th>{{ $t("Product") }}</th><!-- style="width:6%;" -->
                                        <th>{{ $t("Open_Dip") }}</th> <!-- Start Vol-->
                                        <th v-if="(User.Role_Id === 1 || User.Role_Id === 2)">
                                            {{ $t("Open_Stock(Ltrs.)") }}
                                        </th>
                                        <!-- style="width:17%;" -->
                                        <th>{{ $t("Close_Dip") }}</th> <!-- Close Vol-->
                                        <th v-if="(User.Role_Id === 1 || User.Role_Id === 2)">
                                            {{ $t("Close_Stock(Ltrs.)") }}
                                        </th>
                                        <!-- style="width:17%;" -->
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-if="tableLoading">
                                        <td colspan="26" align="center"><strong> ({{ $t("Loading_data...") }})</strong>
                                        </td>
                                    </tr>
                                    <!-- No Data State -->
                                    <tr v-else-if="TankReading.length == 0">
                                        <td colspan="25" style="background-color: #efefef;" class="text-center">
                                            ({{ $t("No_Data") }})
                                        </td>
                                    </tr>
                                    <!-- Data Rows -->
                                    <tr v-else v-for="(row, index) in TankReading" :key="index">
                                        <td v-if="(User.Role_Id === 1 || User.Role_Id === 2) && isNewShift == false">
                                            <i class="fa fa-edit text-primary" @click="editTankRow(index)"
                                                style="cursor: pointer;"></i>
                                        </td>
                                        <td>{{ row.Tank_No }}</td>
                                        <td>{{ row.Product_Name }}</td>
                                        <td v-if="isNewShift == true">
                                            <!-- <input type="text" :value="TankReading[index].Open_Dip" maxlength="5"
                                                @keypress="isOnlyNumber($event)"
                                                @input="updateTankOpenDipvalue(index, $event)" placeholder="Enter Open Dip"
                                                class="form-control" Required /> -->
                                            <v-select name="Dip" label="dip_value" :id="'editTank' + index"
                                                @input="updateTankOpenDipvalue(index, $event)"
                                                :value="TankReading[index].Open_Dip" :reduce="Dip => Dip"
                                                @keypress="isNumber($event)" :options="TankReading[index].dip_values">
                                                <template #search="{ attributes, events }">
                                                    <input class="vs__search" :required="!TankReading[index].Open_Dip"
                                                        v-bind="attributes" v-on="events" />
                                                </template>
                                            </v-select>
                                        </td>
                                        <!-- this td will show when Old shift End  -->
                                        <td v-else>
                                            <!-- Open Reading input field, editable only if the row is in edit mode -->
                                            <!-- <input type="text" :value="TankReading[index].Open_Dip" maxlength="5"
                                                @keypress="isOnlyNumber($event)"
                                                @input="updateTankOpenDipvalue(index, $event)" :id="'editTank' + index"
                                                placeholder="Enter Open Dip" class="form-control" required
                                                :readonly="editableTankRowIndex !== index" /> -->
                                            <v-select name="Dip" label="dip_value" :id="'editTank' + index"
                                                @input="updateTankOpenDipvalue(index, $event)"
                                                :value="TankReading[index].Open_Dip" :reduce="Dip => Dip"
                                                @keypress="isNumber($event)" :options="TankReading[index].dip_values"
                                                :disabled="editableTankRowIndex !== index">
                                                <template #search="{ attributes, events }">
                                                    <input class="vs__search" :required="!TankReading[index].Open_Dip"
                                                        v-bind="attributes" v-on="events" />
                                                </template>
                                            </v-select>
                                        </td>
                                        <td v-if="(User.Role_Id === 1 || User.Role_Id === 2)">{{ row.Start_Volume }}
                                        </td>
                                        <td v-if="isNewShift == true">
                                            <v-select name="Dip" label="dip_value" :id="'editTank' + index"
                                                @input="updateTankEndDipvalue(index, $event)"
                                                :value="TankReading[index].Close_Dip" :reduce="Dip => Dip"
                                                @keypress="isNumber($event)" :options="TankReading[index].dip_values"
                                                disabled>
                                                <template #search="{ attributes, events }">
                                                    <input class="vs__search" :required="!TankReading[index].Close_Dip"
                                                        v-bind="attributes" v-on="events" />
                                                </template>
                                            </v-select>
                                        </td>
                                        <td v-else>
                                            <!-- <input type="text" :value="TankReading[index].Close_Dip" maxlength="4"
                                                @keypress="isOnlyNumber($event)"
                                                @input="updateTankEndDipvalue(index, $event)" placeholder="Enter End Dip"
                                                class="form-control" Required :readonly="row.isEndReadonly" /> -->

                                            <v-select name="Dip" label="dip_value" :id="'editTank' + index"
                                                @input="updateTankEndDipvalue(index, $event)"
                                                :value="TankReading[index].Close_Dip" :reduce="Dip => Dip"
                                                @keypress="isNumber($event)" :options="TankReading[index].dip_values">
                                                <template #search="{ attributes, events }">
                                                    <input class="vs__search" :required="!TankReading[index].Close_Dip"
                                                        v-bind="attributes" v-on="events" />
                                                </template>
                                            </v-select>

                                        </td>
                                        <td v-if="(User.Role_Id === 1 || User.Role_Id === 2)">{{ row.End_Volume }}</td>
                                        <!-- <td>
                                            <input type="text" :value="TankReading[index].End_Volume" maxlength="12"
                                                @keypress="isNumber($event)" @input="updateTankEndVolvalue(index, $event)"
                                                placeholder="Enter End Volume" class="form-control" Required
                                                :readonly="row.isEndReadonly" />
                                        </td> -->
                                    </tr>
                                </tbody>
                            </table>
                            <!-- If Tankchart Is Not Available Then Directly Add Volume -->
                            <table v-else class="table table-bordered datatable_fake_class table-hover table-sm"
                                style="color: #194894">
                                <thead>
                                    <tr>
                                        <th v-if="(User.Role_Id === 1 || User.Role_Id === 2) && isNewShift == false">#
                                        </th>
                                        <!-- style="width:6%;" -->
                                        <th>Tank No</th><!-- style="width:6%;" -->
                                        <th>Product</th><!-- style="width:6%;" -->
                                        <th>Open Stock(Ltrs.)</th> <!-- style="width:17%;" -->
                                        <th>Close Stock(Ltrs.)</th> <!-- style="width:17%;" -->
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-if="tableLoading">
                                        <td colspan="26" align="center"><strong> ({{ $t("Loading_data...") }})</strong>
                                        </td>
                                    </tr>
                                    <!-- No Data State -->
                                    <tr v-else-if="TankReading.length == 0">
                                        <td colspan="25" style="background-color: #efefef;" class="text-center">
                                            ({{ $t("No_Data") }})
                                        </td>
                                    </tr>
                                    <!-- Data Rows -->
                                    <tr v-else v-for="(row, index) in TankReading" :key="index">
                                        <td v-if="(User.Role_Id === 1 || User.Role_Id === 2) && isNewShift == false">
                                            <i class="fa fa-edit text-primary" @click="editTankRow(index)"
                                                style="cursor: pointer;"></i>
                                        </td>
                                        <td>{{ row.Tank_No }}</td>
                                        <td>{{ row.Product_Name }}</td>
                                        <!-- this td will show when new shift start  -->
                                        <!-- Old Logic without dip values direct volume entries -->
                                        <td v-if="isNewShift == true">
                                            <input type="text" :value="TankReading[index].Start_Volume" maxlength="10"
                                                @keypress="isNumber($event)"
                                                @input="updateTankStartVolvalue(index, $event)"
                                                placeholder="Enter Start Volume" class="form-control" Required />
                                        </td>
                                        <!-- this td will show when Old shift End  -->
                                        <td v-else>
                                            <!-- Open Reading input field, editable only if the row is in edit mode -->
                                            <input type="text" :value="TankReading[index].Start_Volume" maxlength="10"
                                                @keypress="isNumber($event)"
                                                @input="updateTankStartVolvalue(index, $event)" :id="'editTank' + index"
                                                placeholder="Enter Start Volume" class="form-control" required
                                                :readonly="editableTankRowIndex !== index" />
                                        </td>
                                        <td>
                                            <input type="text" :value="TankReading[index].End_Volume" maxlength="10"
                                                @keypress="isNumber($event)"
                                                @input="updateTankEndVolvalue(index, $event)"
                                                placeholder="Enter End Volume" class="form-control" Required
                                                :readonly="row.isEndReadonly" />
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- Pump Reading -->
                    <!-- <div class="col-md-8"> -->
                    <div class="form-group row">
                        <label for="Pump_Reading" class="text-danger"><strong>{{ $t("Pump_Reading") }}</strong></label>
                        <div class="table-responsive">
                            <table class="table table-bordered datatable_fake_class table-hover table-sm"
                                style="color: #194894">
                                <thead>
                                    <tr>
                                        <th v-if="(User.Role_Id === 1 || User.Role_Id === 2) && !isNewShift">#</th>
                                        <!-- style="width:6%;" -->
                                        <th>{{ $t("Mode") }}</th><!-- style="width:6%;" -->
                                        <th class="text-center">{{ $t("Status") }}</th><!-- style="width:6%;" -->
                                        <th>{{ $t("Pump_No") }}</th><!-- style="width:6%;" -->
                                        <th>{{ $t("Nozzle_No") }}</th><!-- style="width:6%;" -->
                                        <th>{{ $t("Product") }}</th><!-- style="width:6%;" -->
                                        <th>{{ $t("Open_Reading") }}</th><!-- style="width:17%;" -->
                                        <th>{{ $t("Close_Reading") }}</th><!-- style="width:17%;" -->
                                        <th v-if="pumptest == true">{{ $t("Pump_Test") }}</th>
                                        <!-- style="width:17%;" -->
                                        <th>{{ $t("Sale") }}</th><!-- style="width:10%;" -->
                                        <th style="width:20%;">{{ $t("Attendant") }}</th><!-- style="width:20%;" -->
                                    </tr>
                                </thead>
                                <tbody>

                                    <tr v-if="tableLoading">
                                        <td colspan="26" align="center"><strong> ({{ $t("Loading_data...") }})</strong>
                                        </td>
                                    </tr>
                                    <!-- No Data State -->
                                    <tr v-else-if="PumpReading.length == 0">
                                        <td colspan="25" style="background-color: #efefef;" class="text-center">
                                            ({{ $t("No_Data") }})
                                        </td>
                                    </tr>
                                    <!-- Data Rows -->
                                    <tr v-else v-for="(row, index) in PumpReading" :key="index">
                                        <td v-if="(User.Role_Id === 1 || User.Role_Id === 2) && !isNewShift">
                                            <i class="fa fa-edit text-primary" @click="editPumpRow(index)"
                                                style="cursor: pointer;"></i>
                                        </td>
                                        <td><strong>{{ row.Mode }}</strong></td>
                                        <!-- <td class="text-center"><input type="checkbox" id="chk_status" @input="updateStstatus(row)"></td> -->
                                        <!-- Status chekcbox only show for Admin side  -->
                                        <td v-if="(User.Role_Id === 1 || User.Role_Id === 2)" class=" text-center">
                                            <input type="checkbox"
                                                :id="`checkbox-${row.DU_No}-${row.Pump_No}-${row.Nozzle_No}-${index}`"
                                                :checked="row.isELCSelected" @change="handleCheckboxToggle(index)" />
                                        </td>
                                        <!-- Status Active/InActive show for User side  -->
                                        <td class="text-center" v-else><strong class="text-success">
                                                {{ row.isELCSelected == true ? 'Active' : '' }}</strong></td>
                                        <td>{{ row.Pump_No }} </td>
                                        <td>{{ row.Nozzle_No }}</td>
                                        <td>{{ row.Product_Name }}</td>
                                        <!-- this td will show when new shift start  -->
                                        <td v-if="isNewShift == true">
                                            <input type="text" :value="PumpReading[index].Start_Totalizer"
                                                maxlength="12" @keypress="isNumber($event)"
                                                @input="updatepumpStartTotvalue(index, $event)"
                                                placeholder="Enter Start Totalizer" class="form-control" Required />
                                        </td>
                                        <!-- this td will show when Old shift End  -->
                                        <td v-else>
                                            <!-- Open Reading input field, editable only if the row is in edit mode -->
                                            <input type="text" :value="PumpReading[index].Start_Totalizer"
                                                :id="'editpump' + index" maxlength="12" @keypress="isNumber($event)"
                                                @input="updatepumpStartTotvalue(index, $event)"
                                                placeholder="Enter Start Totalizer" class="form-control" required
                                                :readonly="editablePumpRowIndex !== index" />
                                        </td>
                                        <td>
                                            <!-- style="background-color: #d78f8c8a;"  -->
                                            <input type="text" :value="PumpReading[index].End_Totalizer" maxlength="12"
                                                @keypress="isNumber($event)"
                                                @input="updatepumpEndTotvalue(index, $event)"
                                                placeholder="Enter End Totalizer" class="form-control" Required
                                                :readonly="row.isEndReadonly" />
                                        </td>
                                        <td v-if="pumptest == true">
                                            <input type="text" :value="PumpReading[index].PumpTest_Value" maxlength="12"
                                                @keypress="isNumber($event)" @input="updatePumpTestvalue(index, $event)"
                                                placeholder="Enter Pump Test" class="form-control" />
                                        </td>
                                        <!-- set td value of Sale (close - open) Reading -->
                                        <td
                                            :class="Sale(PumpReading[index].Start_Totalizer,
                                                PumpReading[index].End_Totalizer, PumpReading[index].PumpTest_Value) <= 0 ? 'text-danger' : 'text-success'">
                                            <strong>{{
                                                Sale(PumpReading[index].Start_Totalizer,
                                                    PumpReading[index].End_Totalizer, PumpReading[index].PumpTest_Value)
                                            }}</strong>
                                        </td>

                                        <!-- <td
                                                :class="Sale(PumpReading[index].Start_Totalizer,
                                                    PumpReading[index].End_Totalizer, PumpReading[index].PumpTest_Value) <= 0 ? 'text-danger' : 'text-success'">
                                                <strong>{{
                                                    Sale(PumpReading[index].Start_Totalizer,
                                                        PumpReading[index].End_Totalizer, PumpReading[index].PumpTest_Value)
                                                }}</strong>
                                                <input type="hidden"
                                                    :value="Sale(PumpReading[index].Start_Totalizer, PumpReading[index].End_Totalizer, PumpReading[index].PumpTest_Value)" />
                                            </td> -->

                                        <td>
                                            <v-select name="Attendant" label="First_Name"
                                                :value="PumpReading[index].Attendant_Name"
                                                :reduce="attendant => attendant" placeholder="Select Attendant"
                                                :options="attendantlist" @input="updatepumpAttendant(index, $event)">
                                                <template #search="{ attributes, events }">
                                                    <input class="vs__search" :required="!PumpReading[index].Attendant"
                                                        v-bind="attributes" v-on="events" />
                                                </template>
                                            </v-select>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Sale Calculation by product -->
                    <div class="form-group row">
                        <label for="Pump_Reading" class="text-danger"><strong>{{ $t("Product_Wise_Sale")
                        }}</strong></label>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-sm"
                                style="color: #194894; max-width: 40%;">
                                <tr v-for="(total, product) in productWiseDifferenceSum" :key="product">
                                    <th>{{ product.charAt(0).toUpperCase() + product.slice(1) }}</th>
                                    <td><strong>{{ total.toFixed(2) }}</strong></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <!-- </div> -->
                    <div class="offset-md-10 col-md-2">
                        <vue-button-spinner class="btn btn-primary btn-block btn-sm" :isLoading="tableLoading"
                            :disabled="formLoading || PumpReading.length <= 0 && TankReading.length <= 0">
                            <template v-if="!tableLoading && !isNewShift">{{ $t("Move_To_ManualSale") }}</template>
                            <template v-if="!tableLoading && isNewShift">{{ $t("Shift_Start") }}</template>
                            <template v-if="tableLoading">{{ $t("Wait...") }}</template>
                        </vue-button-spinner>
                    </div>
                </form>
                <div v-if="formLoading" class="form-group row">
                    <div class="col-md-10 text-center">
                        <strong>{{ $t("Loading_data...") }}</strong>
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
            User: User,
            options: {
                // format: "YYYY-MM-DD", // 24hours
                // useCurrent: true
                // format: "YYYY-MM-DD hh:mm", // 12hours

                format: "YYYY-MM-DD HH:mm:ss", // 24hours
                useCurrent: true,
            },

            page_head: {
                name: this.$t("Manual_Reading") //Manual Shift End
            },
            headerprops: {
                headername: this.$t("Manual_Pump_&_Tank_Readings"),//Manual Shift End
                issummary: false
            },
            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: "Set"
            },
            editablePumpRowIndex: null,
            editableTankRowIndex: null
        };
    },
    created() {
        if (this.$route.params.id != undefined && this.$route.params.Site_Id != undefined)
            this.fetchdatabyId();
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("ShiftEndIndex", [
            "loading",
            "formLoading",
            "tableLoading",
            "isNewShift",
            "para",
            "CurentShift",
            "PumpReading",
            "TankReading",
            "attendantlist",
            "pumptest",  //display column pumptest if isPumptest = 1 in Site_List
            "isTankchartAvl",
            "Diplistalltank"
        ]),

        //Product wise total count

        productWiseDifferenceSum() {
            return this.PumpReading
                .filter(row => row.isELCSelected)
                .reduce((acc, row) => {
                    const key = row.Product_Name.toLowerCase();
                    const diff = parseFloat(row.Difference_Tot) || 0;
                    acc[key] = (acc[key] || 0) + diff;
                    return acc;
                }, {});
        }
    },
    methods: {
        ...mapActions("ShiftEndIndex", [
            "resetstate",
            "fetchShiftDataById",
            "SaveShiftData",  //it is working as two way (start ,end)
            "setpumpStartTotvalue",
            "setpumpEndTotvalue",
            "settankStartVolvalue",
            "settankEndVolvalue",
            "setPumpattendant",
            "setPumpTestvalue",
            "setSale",
            "updatePumpReading",
            "settankOpenDipvalue",
            "settankCloseDipvalue",
            "setCloseTime",
            "setTankStartVol",
            "setTankEndVol"
        ]),
        async fetchdatabyId() {
            var params = {
                Row_Id: this.DecodeValue(this.$route.params.id),
                Site_Id: this.DecodeValue(this.$route.params.Site_Id)
            }
            await this.fetchShiftDataById(params);
        },
        editPumpRow(index) {
            var Status = document.getElementById('editpump' + index);
            if (Status.readOnly == true) {
                document.getElementById('editpump' + index).readOnly = false;
            } else {
                document.getElementById('editpump' + index).readOnly = true;
            }
            // this.editablePumpRowIndex = index; // Set the row index to make it editable
        },
        editTankRow(index) {
            // var Status = document.getElementById('editTank' + index);
            // if (Status.readOnly == true) {
            //     document.getElementById('editTank' + index).readOnly = false;
            // } else {
            //     document.getElementById('editTank' + index).readOnly = true;
            // }
            // //this.editableTankRowIndex = index; // Set the row index to make it editable

            if (this.editableTankRowIndex === index) {
                this.editableTankRowIndex = null; // Disable edit mode
            } else {
                this.editableTankRowIndex = index; // Enable edit mode for selected row
            }
        },
        updatepumpAttendant(index, id) {
            // pump Attendant 
            let value = id;
            var data = {
                index,
                value
            };
            this.setPumpattendant(data);

        },
        updatepumpStartTotvalue(index, e) {
            // pump End Totalizer value
            // Get the value and remove commas
            let value = e.target.value.replace(/,/g, '');
            // Convert to a floating-point number
            let numericValue = parseFloat(value);
            // Check if numericValue is a valid number
            if (!isNaN(numericValue)) {
                var data = {
                    index,
                    value: numericValue // Store the clean number
                };
                this.setpumpStartTotvalue(data);
                this.setSale(index);
            }
        },
        updatepumpEndTotvalue(index, e) {
            // pump End Totalizer value
            // Get the value and remove commas
            let value = e.target.value.replace(/,/g, '');
            // Convert to a floating-point number
            let numericValue = parseFloat(value);
            // Check if numericValue is a valid number
            if (!isNaN(numericValue)) {
                let value = numericValue;
                var data = {
                    index,
                    value
                };
                this.setpumpEndTotvalue(data);
                this.setSale(index)
            }
        },
        // updatepumpEndTotvalue(index, e) {
        //     let pumpstart = this.PumpReading[index].Start_Totalizer;
        //     // pump End Totalizer value
        //     let value = e.target.value;

        //     if (value >= pumpstart) {
        //         var data = {
        //             index,
        //             value
        //         };
        //         this.setpumpEndTotvalue(data);
        //         this.setSale(index)
        //     }

        //     else {
        //         this.$awn.warning("EndReading Cannot Be Less Then StartReading");
        //     }
        // },
        updatePumpTestvalue(index, e) {
            // pump test value
            let value = e.target.value;
            var data = {
                index,
                value
            };
            this.setPumpTestvalue(data);
            this.setSale(index)
        },
        updateTankStartVolvalue(index, e) {
            // tank Start vol value
            let value = e.target.value;
            var data = {
                index,
                value
            };
            this.settankStartVolvalue(data);
        },
        updateTankEndVolvalue(index, e) {
            // tank end vol value
            let value = e.target.value;
            var data = {
                index,
                value
            };
            this.settankEndVolvalue(data);
        },
        updateTankOpenDipvalue(index, value1) {
            // tank open dip value
            let value = value1;
            var data = {
                index,
                value
            };
            this.settankOpenDipvalue(data);
        },
        updateTankEndDipvalue(index, value1) {
            // tank close dip value
            var value = value1;
            var data = {
                index,
                value
            };
            this.settankCloseDipvalue(data);
        },
        //Get Africa/Lusaka Current DateTime
        GetCurrentDateTime() {
            const currentDate = new Date().toLocaleString("en-US", {
                timeZone: "Africa/Lusaka",
            });
            const startDate = new Date(currentDate);
            const currentDateTime = `${startDate.getFullYear()}-${(
                "0" +
                (startDate.getMonth() + 1)
            ).slice(-2)}-${("0" + startDate.getDate()).slice(-2)} ${(
                "0" + startDate.getHours()
            ).slice(-2)}:${("0" + startDate.getMinutes()).slice(-2)}:${(
                "0" + startDate.getSeconds()
            ).slice(-2)}`;

            return currentDateTime;
        },
        submitForm() {
            //it is working as two way (start ,end)
            var isshiftend = this.isNewShift; //Shift Close
            if (isshiftend == false) { // validating negativ value in sale (start totalizer > end totalizer)
                var array_pumpreading = this.PumpReading;
                var array_tankreading = this.TankReading;
                var issalenegative = false;
                var isearlyclose = false;
                var isendvolnull = false;
                var isstartvolnull = false;
                for (let i = 0; i < array_pumpreading.length; i++) { //check for negative value in sale
                    if (parseFloat(array_pumpreading[i].Start_Totalizer) > parseFloat(array_pumpreading[i].End_Totalizer)) {
                        issalenegative = true;
                    }
                }

                for (let a = 0; a < array_tankreading.length; a++) { // check for null value in close stock
                    if (array_tankreading[a].End_Volume == null) {
                        isendvolnull = true;
                    }
                    if (array_tankreading[a].Start_Volume == null) {
                        isstartvolnull = true;
                    }
                }
                // check difference between open time and close time should be greater than one hour
                if (Array.isArray(this.CurentShift)) {
                    var open_time = new Date(this.CurentShift[0]['Open_Time']);
                    var close_time = new Date(this.para.Start_Date);

                    if (close_time < open_time) {
                        this.$awn.warning("Close date cannot be earlier than Open date.");
                        return
                    } else {
                        var timeDifference = close_time.getTime() - open_time.getTime();
                        var differenceInHours = timeDifference / (1000 * 60 * 60);

                        if (differenceInHours <= 1) {
                            isearlyclose = true;
                        }
                    }
                }
                if (issalenegative == true) {
                    this.$awn.warning("EndReading Cannot Be Less Then StartReading");
                    return;
                }
                else if (isearlyclose == true) {
                    this.$awn.warning("Shift Cannot Be Close Before 1 Hour.");
                    return;
                }
                else if (isstartvolnull == true) {
                    this.$awn.warning("Open Stock Cannot Be Null");
                    return;
                }
                else if (isendvolnull == true) {
                    this.$awn.warning("Close Stock Cannot Be Null");
                    return;
                }
                else {
                    //Ask Prompt before Save Readings ask user
                    this.$swal({
                        title: this.$t('Are_you_sure_you_want_to_save_readings_?'),
                        text: this.para.Site_Id,
                        showCancelButton: true,
                        confirmButtonText: 'Yes',
                        confirmButtonColor: '#24a0ed',
                        focusCancel: true,
                        reverseButtons: true,
                    }).then((result) => {
                        if (result.value) {
                            //Accepting the condition by client                           
                            this.SaveShiftData()
                                .then(response => {
                                    this.$awn.success(response.message);
                                    // this.$router.push({ name: "shift.change", params: { Site_Id: this.para.Site_Id } }); //Redirect to shift change page with SiteId(07022025)

                                    //Redirect to Shift readings => Manual Sale => Offfloading => Attendant Balancing => shiftend report(with report end shift)(07022025)
                                    // IsShiftFlow  will be 1 when ShiftFLow start (08022025)                            
                                    this.$router.push({ name: "ro.manual.sale", params: { para: this.para, IsShiftFlow: 1 } }); //Redirect to manual sale page with Site and ShiftDetails(07022025) (New Logic Developed)
                                })
                                .catch(error => {
                                    this.$awn.warning(error);
                                });
                        }
                    });
                }
            } else {
                //When New Shift Start(just redirect to Shfit page)
                var array_tankreading = this.TankReading;
                var isstartvolnull = false;
                for (let a = 0; a < array_tankreading.length; a++) { // check for null value in close stock
                    if (array_tankreading[a].Start_Volume == null) {
                        isstartvolnull = true;
                    }
                }
                if (isstartvolnull == true) {
                    this.$awn.warning("Open Stock Cannot Be Null");
                    return;
                } else {
                    this.SaveShiftData()
                        .then(response => {
                            this.$awn.success(response.message);
                            this.$router.push({ name: "shift.change", params: { Site_Id: this.para.Site_Id } }); //Redirect to shift change page with SiteId
                        })
                        .catch(error => {
                            this.$awn.warning(error);
                        });
                }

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
        },
        Sale(StartReading, EndReading, PumpTest) {
            var Sale = 0.00;
            if (PumpTest == undefined) { // no column of Pump Test
                PumpTest = 0.00;
            }
            if (EndReading != 0 && EndReading != null) {
                var Sale = EndReading - StartReading - PumpTest;
            }
            return Sale.toFixed(2);
        },
        //Decode value
        DecodeValue(val) {
            //Decode the value
            return atob(val);
        },
        handleCheckboxToggle(selectedIndex) {
            const pumpReadingCopy = [...this.PumpReading]; // Create a shallow copy
            const selectedRow = { ...pumpReadingCopy[selectedIndex] }; // Copy the selected row to avoid mutation

            // Check if the user is trying to unselect the current row
            if (selectedRow.isELCSelected) {
                // Find other rows in the group
                const groupRows = pumpReadingCopy.filter(
                    (row, index) =>
                        row.DU_No === selectedRow.DU_No &&
                        row.Pump_No === selectedRow.Pump_No &&
                        row.Nozzle_No === selectedRow.Nozzle_No &&
                        index !== selectedIndex
                );

                if (groupRows.length > 0) {
                    // Update the copy of the selected row
                    selectedRow.isELCSelected = false;
                    // Update the copy of the other row in the group
                    const otherRowIndex = pumpReadingCopy.findIndex(row => row === groupRows[0]);
                    pumpReadingCopy[otherRowIndex] = { ...groupRows[0], isELCSelected: true };
                }
            } else {
                // If selecting the row, ensure it is the only one selected in the group
                selectedRow.isELCSelected = true;
                const groupRows = pumpReadingCopy.filter(
                    (row, index) =>
                        row.DU_No === selectedRow.DU_No &&
                        row.Pump_No === selectedRow.Pump_No &&
                        row.Nozzle_No === selectedRow.Nozzle_No &&
                        index !== selectedIndex
                );
                groupRows.forEach(row => {
                    const rowIndex = pumpReadingCopy.findIndex(item => item === row);
                    pumpReadingCopy[rowIndex] = { ...row, isELCSelected: false };
                });
            }
            // Replace the updated row back into the copied array
            pumpReadingCopy[selectedIndex] = selectedRow;

            // Commit the updated array
            this.updatePumpReading(pumpReadingCopy);
        },
        isOnlyNumber: function (evt) { // checks for only integer values for dip values
            evt = evt || window.event;
            var charCode = evt.which || evt.keyCode;

            // Allow only numbers (0-9)
            if (charCode < 48 || charCode > 57) {
                evt.preventDefault();
            }
        },
        updateDate(value) {
            const currentDate = new Date().toLocaleString("en-US", {
                timeZone: "Africa/Lusaka",
            });
            const current = new Date(currentDate);
            var newdate = new Date(value);
            if (newdate < current) {
                this.setCloseTime(value);
            } else {
                const formattedCurrentDate = current.getFullYear() + "-" +
                    String(current.getMonth() + 1).padStart(2, '0') + "-" +
                    String(current.getDate()).padStart(2, '0') + " " +
                    String(current.getHours()).padStart(2, '0') + ":" +
                    String(current.getMinutes()).padStart(2, '0') + ":" +
                    String(current.getSeconds()).padStart(2, '0');
                this.setCloseTime(formattedCurrentDate);
                return this.$awn.warning("Close Date Cannot Be Greater Than Or Equal The Current Date!");
            }
        }
    }
};
</script>


<style>
.custom-datetime {
    width: 100%;
    padding: 5px;
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 14px;
    color: #194894;
    background-color: #ffffff;
    outline: none;
}

.custom-datetime:focus {
    border-color: #194894;
    box-shadow: 0 0 5px rgba(25, 72, 148, 0.5);
}

/* Make sure input fits well inside the table */
td .custom-datetime {
    max-width: 200px;
}
</style>