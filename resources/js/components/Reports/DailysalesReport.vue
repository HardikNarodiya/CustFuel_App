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
                        <div class="form-group row">
                            <label class="col-sm-1 col-form-label">{{ $t("Start_Date") }}</label>
                            <div class="col-md-3">
                                <date-picker id="Start_Date" :value="para.Start_Date" @input="updateSdate"
                                    :config="options" required autocomplete="off"></date-picker>
                            </div>
                            <!-- <div class="col-md-1"></div> -->
                            <label class="col-sm-1 col-form-label">{{ $t("End_Date") }}</label>
                            <div class="col-md-3">
                                <date-picker id="End_Date" :value="para.End_Date" @input="updateEdate" :config="options"
                                    required autocomplete="off"></date-picker>
                            </div>
                            <div class="offset-md-3 col-md-1">
                                <vue-button-spinner class="btn btn-primary btn-block btn-sm" :isLoading="loading"
                                    :disabled="loading">
                                    <template v-if="!loading">Go</template>
                                    <template v-if="loading">Wait...</template>
                                </vue-button-spinner>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="card-footer">
                        <div class="row">
                            <div class="col-md-10">
                                <bootstrap-alert />
                            </div>
                        </div>
                    </div> -->
                </form>
                <!-- daily sales list summary here -->
                <!-- <datatable v-if="!loading" v-bind="$data" /> -->
                <div class="table-responsive">
                    <datatable v-if="!loading" v-bind="$data" :data="dailysaleslist" />
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import { mapGetters, mapActions } from "vuex";
// import orderBy from "lodash/orderBy";
// const purify = o => JSON.parse(JSON.stringify(o)); // purify data
export default {
    data() {
        return {
            page_head: {
                name: "Daily Sales Report"
            },
            options: {
                // format: "YYYY-MM-DD hh:mm",
                format: "YYYY-MM-DD HH:mm", // 24hours
                useCurrent: true
            },
            tblClass: "table-bordered",
            tblStyle: "color:#194894",
            columns: [
                { title: "Site Id", field: "Site_Id" },
                { title: "Day Id", field: "Day_Id" },
                { title: "Date & Time", field: "Date" },
                { title: "Product", field: "Product" },
                { title: "Pump No", field: "Pump_No" },
                { title: "Nozzle No", field: "Nozzle_No" },
                { title: "Start Tot", field: "Start_Tot" },
                { title: "End Tot", field: "End_Tot" },
                { title: "Total Sale", field: "Total_Sale" },
                { title: "Cum. Total Sale", field: "Cum_Total_Sale" }
            ],
            total: 0,
            query: {},
            Pagination: false,
            HeaderSettings: false,
            headerprops: {
                headername: "Daily Sales Report",
                issummary: true,
                isadd_icon: false,
                isrestore_icon: false
            }
        };
    },
    created() {
        this.fetchsitedata()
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
        ...mapGetters("DailySalesIndex", [
            "loading",
            "para",
            "site",
            "division",
            "subdivision",
            "dailysaleslist"
        ])
    },
    methods: {
        ...mapActions("DailySalesIndex", [
            "resetstate",
            "fetchsitedata",
            "fetchdata",
            "setSdate",
            "setEdate",
            "setSiteId",
            "setDivisionId",
            "setSubdivId"
        ]),
        updateSdate(value) {
            this.setSdate(value);
        },
        updateEdate(value) {
            this.setEdate(value);
        },
        updateSite(value) {
            this.setSiteId(value);
        },
        submitForm() {
            this.fetchdata();
        },
        updateDivision(value) {
            this.setDivisionId(value);
        },
        updateSubdivision(value) {
            this.setSubdivId(value);
        }
    }
};
</script>
