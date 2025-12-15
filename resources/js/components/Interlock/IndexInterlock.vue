<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <div class="card-body">
                <!-- Full screen loader -->
                <loadingoverlay-component v-if="loading"></loadingoverlay-component>
                <!-- Simple loader -->
                <!-- <loadingtable-component v-if="loading"></loadingtable-component> -->
                <form @submit.prevent="submitForm" class="form-horizontal">
                    <div class="card-body">
                        <div class="form-group row">
                            <label class="col-sm-1 col-form-label">State</label>
                            <div class="col-md-3">
                                <v-select name="Division" label="Division_Name" @input="updateDivision"
                                    :value="para.Division_Id" :reduce="Division => Division.id" :options="division">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!para.Division_Id" v-bind="attributes"
                                            v-on="events" />
                                    </template>
                                </v-select>
                            </div>
                            <!-- <div class="col-md-1"></div> -->
                            <label class="col-sm-1 col-form-label">District</label>

                            <div class="col-md-3">
                                <v-select name="Subdivision" label="District_Name" @input="updateSubdivision"
                                    :value="para.District_Id" :reduce="Subdivision => Subdivision.id"
                                    :options="subdivision">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!para.District_Id" v-bind="attributes"
                                            v-on="events" />
                                    </template>
                                </v-select>
                            </div>
                            <!-- <div class="col-md-1"></div> -->
                            <label class="col-sm-1 col-form-label">RO Code</label>
                            <div class="col-md-3">
                                <v-select name="Site_Id" label="Site_Name" @input="updateSite" :value="para.Site_Id"
                                    :reduce="Site_Id => Site_Id.Site_Id" :options="site">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!para.Site_Id" v-bind="attributes"
                                            v-on="events" />
                                    </template>
                                </v-select>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover table-bordered table-sm" style="color: #194894">
                            <!-- <table
                        class="table table-bordered"
                        v-if="pumplist.length > 0"
                    > -->
                            <thead>
                                <tr>
                                    <th>Pump No</th>
                                    <th>Pump Test Volume</th>
                                    <th>Pump Test Time</th>
                                    <th>No Entry Of TT Receipt</th>
                                    <th>No ATG No Fueling</th>
                                    <th>Tank Low Product</th>
                                    <th>Tank High Water</th>
                                    <th>Product Decantation</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="pumplist.length == 0">
                                    <td colspan=" 10" align="center" style="background-color: #efefef;"> ({{ $t("No_Data") }}) </td>
                                </tr>
                                <tr v-for="(pump, index) in pumplist" :key="pump.id">
                                    <td>{{ pump.Pump_No }}</td>
                                    <td>
                                        <div class="form-group row">
                                            <div class="col-md-2">
                                                <input name="Pump_Test_Flag" type="checkbox" :value="pumplist[index]
                                                    .Pump_Test_Flag
                                                    " @input="
                                                        updatepumptestenable(
                                                            index,
                                                            $event
                                                        )
                                                        " :checked="pumplist[index]
                                                        .Pump_Test_Flag == 1
                                                        " />
                                            </div>
                                            <div class="col-md-8">
                                                <input name="Pump_Test_Value" type="text" class="form-control" :value="pumplist[index]
                                                    .Pump_Test_Value
                                                    " @input="
                                                        updatepumptestvalue(
                                                            index,
                                                            $event
                                                        )
                                                        " />
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="form-group row">
                                            <div class="col-md-2">
                                                <input name="Pump_Test_Time_Flag" type="checkbox" :value="pumplist[index]
                                                    .Pump_Test_Time_Flag
                                                    " @input="
                                                        updatepumptesttimeenable(
                                                            index,
                                                            $event
                                                        )
                                                        " :checked="pumplist[index]
                                                        .Pump_Test_Time_Flag ==
                                                        1
                                                        " />
                                            </div>
                                            <div class="col-md-9">
                                                <input name="Pump_Test_Time" type="time" class="form-control" :value="pumplist[index]
                                                    .Pump_Test_Time
                                                    " @input="
                                                        updatepumptesttime(
                                                            index,
                                                            $event
                                                        )
                                                        " />
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="form-group row">
                                            <div class="col-md-2">
                                                <input name="TT_Receipt_Lock_Flag" type="checkbox" :value="pumplist[index]
                                                    .TT_Receipt_Lock_Flag
                                                    " @input="
                                                        updatettreceiptenable(
                                                            index,
                                                            $event
                                                        )
                                                        " :checked="pumplist[index]
                                                        .TT_Receipt_Lock_Flag ==
                                                        1
                                                        " />
                                            </div>
                                            <div class="col-md-9">
                                                <input name="TT_Receipt_Lock_Tm" type="time" class="form-control"
                                                    :value="pumplist[index]
                                                        .TT_Receipt_Lock_Tm
                                                        " @input="
                                                            updatettreceipttime(
                                                                index,
                                                                $event
                                                            )
                                                            " />
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <input name="NANF_Flag" type="checkbox" :value="pumplist[index].NANF_Flag"
                                            @input="
                                                updatenoatgenable(index, $event)
                                                " :checked="pumplist[index].NANF_Flag == 1
                                                    " />
                                    </td>
                                    <td>
                                        <input name="Product_Low_Flag" type="checkbox" :value="pumplist[index].Product_Low_Flag
                                            " @input="updatelowproduct(index, $event)" :checked="pumplist[index].Product_Low_Flag ==
                                                1
                                                " />
                                    </td>
                                    <td>
                                        <input name="Water_High_Flag" type="checkbox"
                                            :value="pumplist[index].Water_High_Flag"
                                            @input="updatehighwater(index, $event)" :checked="pumplist[index].Water_High_Flag == 1
                                                " />
                                    </td>
                                    <td>
                                        <input name="In_Delivery_Flag" type="checkbox" :value="pumplist[index].In_Delivery_Flag
                                            " @input="
                                                updateproductdecantation(
                                                    index,
                                                    $event
                                                )
                                                " :checked="pumplist[index].In_Delivery_Flag ==
                                                1
                                                " />
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <cardfooter-component :footerprops="footerprops"></cardfooter-component>
                </form>
                <!-- to test array mutation - -->
                <!-- <p>
                    {{ JSON.stringify(pumplist) }}
                </p> -->
            </div>
        </div>
    </div>
</template>
<script>
import { mapGetters, mapActions, mapState } from "vuex";
export default {
    data() {
        return {
            page_head: {
                name: "Interlocking"
            },
            headerprops: {
                headername: "Interlock",
                issummary: false
            },
            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: "Save"
            }
        };
    },
    created() {
        this.fetchdevisiondata()
            .then(() => { })
            .catch(error => {
                this.$awn.warning(error);
                this.$router.push({ name: "unauthorize" });
            });
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapState({
            message: state => state.obj.message
        }),
        ...mapGetters("InterlockIndex", [
            "loading",
            "para",
            "site",
            "division",
            "subdivision",
            "pumplist"
        ])
    },
    methods: {
        ...mapActions("InterlockIndex", [
            "resetstate",
            "fetchdevisiondata",
            "savedata",
            "setSiteId",
            "setDivisionId",
            "setSubdivId",
            "setpumptestenable",
            "setpumptestvalue",
            "setpumptesttimeenable",
            "setpumptesttime",
            "setttreceiptenable",
            "setttreceipttime",
            "setnoatgnofuel",
            "setlowproduct",
            "sethighwater",
            "setproductdecantation"
        ]),
        updateSite(value) {
            this.setSiteId(value);
        },
        updateDivision(value) {
            this.setDivisionId(value);
        },
        updateSubdivision(value) {
            this.setSubdivId(value);
        },
        updatepumptestenable(index, e) {
            // pump test lock checkbox
            let ischecked = 0;
            if (e.target.checked) {
                ischecked = 1;
            }
            var data = {
                index,
                ischecked
            };
            this.setpumptestenable(data);
        },
        updatepumptestvalue(index, e) {
            // pump test value
            let value = e.target.value;
            var data = {
                index,
                value
            };
            this.setpumptestvalue(data);
        },
        updatepumptesttimeenable(index, e) {
            // pump test time lock checkbox
            let ischecked = 0;
            if (e.target.checked) {
                ischecked = 1;
            }
            var data = {
                index,
                ischecked
            };
            this.setpumptesttimeenable(data);
        },
        updatepumptesttime(index, e) {
            // pump test time
            let value = e.target.value;
            var data = {
                index,
                value
            };
            this.setpumptesttime(data);
        },
        updatettreceiptenable(index, e) {
            // tt receipt lock checkbox
            let ischecked = 0;
            if (e.target.checked) {
                ischecked = 1;
            }
            var data = {
                index,
                ischecked
            };
            this.setttreceiptenable(data);
        },
        updatettreceipttime(index, e) {
            // tt receipt time
            let value = e.target.value;
            var data = {
                index,
                value
            };
            this.setttreceipttime(data);
        },
        updatenoatgenable(index, e) {
            // tt receipt lock checkbox
            let ischecked = 0;
            if (e.target.checked) {
                ischecked = 1;
            }
            var data = {
                index,
                ischecked
            };
            this.setnoatgnofuel(data);
        },
        updatelowproduct(index, e) {
            // low product lock checkbox
            let ischecked = 0;
            if (e.target.checked) {
                ischecked = 1;
            }
            var data = {
                index,
                ischecked
            };
            this.setlowproduct(data);
        },
        updatehighwater(index, e) {
            // high water lock checkbox
            let ischecked = 0;
            if (e.target.checked) {
                ischecked = 1;
            }
            var data = {
                index,
                ischecked
            };
            this.sethighwater(data);
        },
        updateproductdecantation(index, e) {
            // product decantation (in delivery) lock checkbox
            let ischecked = 0;
            if (e.target.checked) {
                ischecked = 1;
            }
            var data = {
                index,
                ischecked
            };
            this.setproductdecantation(data);
        },
        submitForm() {
            this.savedata()
                .then(response => {
                    this.$awn.success(response);
                })
                .catch(error => {
                    this.$awn.warning(error);
                });
        }
    }
};
</script>
