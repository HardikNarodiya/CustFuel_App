<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component
                :headerprops="headerprops"
            ></cardheader-component>
            <div class="card-body">
                <!-- Full screen loader -->
                <loadingoverlay-component
                    v-if="loading"
                ></loadingoverlay-component>
                <!-- Simple loader -->
                <!-- <loadingtable-component v-if="loading"></loadingtable-component> -->
                <form class="form-horizontal">
                    <div class="card-body">
                        <div class="form-group row">
                            <label class="col-sm-1 col-form-label"
                                >State</label
                            >
                            <div class="col-md-3">
                                <v-select
                                    name="Division"
                                    label="Division_Name"
                                    @input="updateDivision"
                                    :value="para.Division_Id"
                                    :reduce="Division => Division.id"
                                    :options="division"
                                >
                                    <template #search="{ attributes, events }">
                                        <input
                                            class="vs__search"
                                            :required="!para.Division_Id"
                                            v-bind="attributes"
                                            v-on="events"
                                        />
                                    </template>
                                </v-select>
                            </div>
                            <div class="col-md-1"></div>
                            <label class="col-sm-1 col-form-label"
                                >District</label
                            >
                            <div class="col-md-3">
                                <v-select
                                    name="Subdivision"
                                    label="District_Name"
                                    @input="updateSubdivision"
                                    :value="para.District_Id"
                                    :reduce="Subdivision => Subdivision.id"
                                    :options="subdivision"
                                >
                                    <template #search="{ attributes, events }">
                                        <input
                                            class="vs__search"
                                            :required="!para.District_Id"
                                            v-bind="attributes"
                                            v-on="events"
                                        />
                                    </template>
                                </v-select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-1 col-form-label">RO Code</label>
                            <div class="col-md-3">
                                <v-select
                                    name="Site_Id"
                                    label="Site_Name"
                                    @input="updateSite"
                                    :value="para.Site_Id"
                                    :reduce="Site_Id => Site_Id.id"
                                    :options="site"
                                >
                                    <template #search="{ attributes, events }">
                                        <input
                                            class="vs__search"
                                            :required="!para.Site_Id"
                                            v-bind="attributes"
                                            v-on="events"
                                        />
                                    </template>
                                </v-select>
                            </div>
                            <!-- <div class="offset-md-4 col-md-1">
                                <vue-button-spinner
                                    class="btn btn-primary btn-block btn-sm"
                                    :isLoading="loading"
                                    :disabled="loading"
                                >
                                    <template v-if="!loading">Go</template>
                                    <template v-if="loading">Wait...</template>
                                </vue-button-spinner>
                            </div> -->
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
                <!--  list summary here -->
                <!-- <datatable v-if="!loading" v-bind="$data" /> -->
                <!-- <datatable v-if="!loading" v-bind="$data" :data="datalist" /> -->

                <table class="table table-bordered" v-if="datalist.length > 0">
                    <thead>
                        <tr>
                            <th>DU No</th>
                            <th>MPD Type</th>
                            <th>Last Stamping Date</th>
                            <th>Due Date of Present Stamping</th>
                            <th>Stamping Amount</th>
                            <th>Is Advance Sent To Account</th>
                            <th>Is Registered @ROMMS</th>
                            <th>
                                Letter Number Of Communication To Legal
                                Metrology Department
                            </th>
                            <th>
                                Date Of Communication To Legal Metrology
                                Department
                            </th>
                            <th>Annual Stamping Or Restamping</th>
                            <th>PESo Licence Expiry Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="du in datalist" :key="du.id">
                            <td>{{ du.DU_No }}</td>
                            <td>{{ du.Dispenser_Type }}</td>
                            <td>{{ du.Last_Stamping_Date }}</td>
                            <td>{{ du.Stamping_Due_Date }}</td>
                            <td>{{ du.Stamping_Amount }}</td>
                            <td v-if="du.IsAdvanceSent == 1">Yes</td>
                            <td v-else>No</td>
                            <td v-if="du.IsROMMSRegistered == 1">Yes</td>
                            <td v-else>No</td>
                            <td>{{ du.Comm_LetterNo_Metrolory }}</td>
                            <td>{{ du.Comm_DateTo_Metrology }}</td>
                            <td v-if="du.AnnualStampingOrRestamping == 1">Restamping</td>
                            <td v-else>Annual Stamping</td>
                            <td>{{ du.PESO_Expiry_Date }}</td>
                        </tr>
                    </tbody>
                </table>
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
                name: "Stamping Report"
            },
            tblClass: "table-bordered",
            tblStyle: "color:#194894",
            columns: [
                { title: "DU No", field: "DU_No" },
                { title: "MPD Type", field: "v" },
                { title: "Last Stamping Date", field: "Last_Stamping_Date" },
                {
                    title: "Due Date of Present Stamping",
                    field: "Stamping_Due_Date"
                },
                { title: "Stamping Amount", field: "Stamping_Amount" },
                { title: "Is Advance Sent To Account", field: "IsAdvanceSent" },
                { title: "Is Registered @ROMMS", field: "IsROMMSRegistered" },
                {
                    title:
                        "Letter Number Of Communication To Legal Metrology Department",
                    field: "Comm_LetterNo_Metrolory"
                },
                {
                    title:
                        "Date Of Communication To Legal Metrology Department",
                    field: "Comm_DateTo_Metrology"
                },
                {
                    title: "Annual Stamping Or Restamping",
                    field: "AnnualStampingOrRestamping"
                },
                { title: "PESo Licence Expiry Date", field: "PESO_Expiry_Date" }
            ],
            total: 0,
            query: {},
            Pagination: false,
            HeaderSettings: false,
            headerprops: {
                headername: "Stamping Report",
                issummary: true,
                isadd_icon: false,
                isrestore_icon: false
            }
        };
    },
    created() {
        this.fetchsitedata()
            .then(() => {})
            .catch(error => {
                this.$awn.warning(error);
                this.$router.push({ name: "unauthorize" });
            });
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("StampingReportIndex", [
            "loading",
            "para",
            "site",
            "division",
            "subdivision",
            "datalist"
        ])
    },
    methods: {
        ...mapActions("StampingReportIndex", [
            "resetstate",
            "fetchsitedata",
            "setSiteId",
            "setDivisionId",
            "setSubdivId"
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
        // submitForm() {
        //     this.fetchdata();
        // }
    }
};
</script>
