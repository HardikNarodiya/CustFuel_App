<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component
                :headerprops="headerprops"
            ></cardheader-component>
            <form @submit.prevent="submitform" class="form-horizontal">
                <div class="card-body">
                    <!-- Full screen loader -->
                    <loadingoverlay-component
                        v-if="loading"
                    ></loadingoverlay-component>
                    <!-- Simple loader -->
                    <!-- <loadingtable-component v-if="loading"></loadingtable-component> -->
                    <!-- Simple type text input form -->
                    <div class="form-group row">
                        <label class="col-sm-1 col-form-label"
                            ><span class="text-danger">*</span
                            >State</label
                        >
                        <div class="col-md-2">
                            <v-select
                                name="Division_Id"
                                label="Division_Name"
                                @input="updatedivision"
                                :value="para.Division_Id"
                                :reduce="Division_Id => Division_Id.id"
                                :options="divisionlist"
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
                        <label class="offset-md-1 col-sm-1 col-form-label"
                            ><span class="text-danger">*</span>District</label
                        >
                        <div class="col-md-2">
                            <v-select
                                name="District_Id"
                                label="District_Name"
                                @input="updatedistrict"
                                :value="para.District_Id"
                                :reduce="District_Id => District_Id.id"
                                :options="districtlist"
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
                        <label class="offset-md-1 col-sm-1 col-form-label"
                            ><span class="text-danger">*</span>RO</label
                        >
                        <div class="col-md-3">
                            <v-select
                                name="Site_Id"
                                label="Site_Name"
                                @input="updatesid"
                                :value="para.Sid"
                                :reduce="Site_Id => Site_Id.id"
                                :options="sitelist"
                            >
                                <template #search="{ attributes, events }">
                                    <input
                                        class="vs__search"
                                        :required="!para.Sid"
                                        v-bind="attributes"
                                        v-on="events"
                                    />
                                </template>
                            </v-select>
                        </div>
                    </div>
                    <!-- <div class="form-group row">
                        <label class="col-sm-2 col-form-label"
                            ><span class="text-danger">*</span>MPD Type</label
                        >
                        <div class="col-md-10">
                            <v-select
                                name="DU_Make"
                                label="Dispenser_Type"
                                @input="updatedumake"
                                :value="para.DU_Make"
                                :reduce="DU_Make => DU_Make.DU_Make"
                                :options="dutype"
                            >
                                <template #search="{ attributes, events }">
                                    <input
                                        class="vs__search"
                                        :required="!para.DU_Make"
                                        v-bind="attributes"
                                        v-on="events"
                                    />
                                </template>
                            </v-select>
                        </div>
                    </div> -->
                    <!-- <div class="form-group row">
                        <label class="col-sm-2 col-form-label"
                            ><span class="text-danger">*</span>Last Stamping Date</label
                        >
                        <div class="col-md-10">
                                <date-picker
                                    id="Last_Stamping_Date"
                                    :value="para.Last_Stamping_Date"
                                    @input="updateLastStampdate"
                                    :config="options"
                                    required
                                    autocomplete="off"
                                ></date-picker>
                            </div>
                    </div> -->
                    <table
                        class="table table-bordered mt-5"
                        v-if="stampingdulist.length > 0"
                    >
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
                            <tr
                                v-for="(du, index) in stampingdulist"
                                :key="du.id"
                            >
                                <td>{{ du.DU_No }}</td>
                                <td>{{ du.Dispenser_Type }}</td>
                                <td>
                                    <div class="form-group row">
                                        <div class="col-md-12">
                                            <date-picker
                                                id="Last_Stamping_Date"
                                                class="form-control"
                                                :value="
                                                    stampingdulist[index]
                                                        .Last_Stamping_Date
                                                "
                                                @input="
                                                    updateLastStampdate(
                                                        index,
                                                        $event
                                                    )
                                                "
                                                :config="options"
                                                required
                                                autocomplete="off"
                                                style="width: 165px;"
                                            ></date-picker>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="form-group row">
                                        <div class="col-md-12">
                                            <date-picker
                                                id="Stamping_Due_Date"
                                                class="form-control"
                                                :value="
                                                    stampingdulist[index]
                                                        .Stamping_Due_Date
                                                "
                                                @input="
                                                    updateStampDuedate(
                                                        index,
                                                        $event
                                                    )
                                                "
                                                :config="options"
                                                required
                                                autocomplete="off"
                                                style="width: 165px;"
                                            ></date-picker>
                                        </div>
                                    </div>
                                    <!-- <input
                                        type="date"
                                        name="Stamping_Due_Date"
                                        class="form-control"
                                        :value="
                                            stampingdulist[index]
                                                .Stamping_Due_Date
                                        "
                                        @input="
                                            updateStampDuedate(index, $event)
                                        "
                                        :config="options"
                                        required
                                        autocomplete="off"
                                    /> -->
                                </td>
                                <td>
                                    <input
                                        name="Stamping_Amount"
                                        type="text"
                                        class="form-control"
                                        :value="
                                            stampingdulist[index]
                                                .Stamping_Amount
                                        "
                                        @input="
                                            updateStampAmount(index, $event)
                                        "
                                    />
                                </td>
                                <td>
                                    <input
                                        name="IsAdvanceSent"
                                        type="checkbox"
                                        :value="
                                            stampingdulist[index].IsAdvanceSent
                                        "
                                        @input="
                                            updateIsAdvanceSent(index, $event)
                                        "
                                        :checked="
                                            stampingdulist[index]
                                                .IsAdvanceSent == 1
                                        "
                                    />
                                </td>
                                <td>
                                    <input
                                        name="IsROMMSRegistered"
                                        type="checkbox"
                                        :value="
                                            stampingdulist[index]
                                                .IsROMMSRegistered
                                        "
                                        @input="updateIsROMMS(index, $event)"
                                        :checked="
                                            stampingdulist[index]
                                                .IsROMMSRegistered == 1
                                        "
                                    />
                                </td>
                                <td>
                                    <input
                                        name="Comm_LetterNo_Metrolory"
                                        type="text"
                                        class="form-control"
                                        :value="
                                            stampingdulist[index]
                                                .Comm_LetterNo_Metrolory
                                        "
                                        @input="
                                            updateLetterNoMetro(index, $event)
                                        "
                                    />
                                </td>
                                <td>
                                    <div class="form-group row">
                                        <div class="col-md-12">
                                            <date-picker
                                                id="Comm_DateTo_Metrology"
                                                class="form-control"
                                                :value="
                                                    stampingdulist[index]
                                                        .Comm_DateTo_Metrology
                                                "
                                                @input="
                                                    updateDateMetrology(
                                                        index,
                                                        $event
                                                    )
                                                "
                                                :config="options"
                                                required
                                                autocomplete="off"
                                                style="width: 180px;"
                                            ></date-picker>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <!-- <input
                                        name="AnnualStampingOrRestamping"
                                        type="text"
                                        class="form-control"
                                        :value="
                                            stampingdulist[index]
                                                .AnnualStampingOrRestamping
                                        "
                                        @input="
                                            updateAnnualOrRestamp(index, $event)
                                        "
                                    /> -->
                                    <div class="form-group row">
                                        <div class="col-md-12">
                                            <v-select
                                                name="AnnualStampingOrRestamping"
                                                label="text"
                                                style="width: 205px;"
                                                @input="
                                                    updateAnnualOrRestamp(
                                                        index,
                                                        $event
                                                    )
                                                "
                                                :value="
                                                    stampingdulist[index]
                                                        .AnnualStampingOrRestamping
                                                "
                                                :reduce="
                                                    AnnualStampingOrRestamping =>
                                                        AnnualStampingOrRestamping.value
                                                "
                                                :options="annualorrestamping"
                                            >
                                                <template
                                                    #search="{ attributes, events }"
                                                >
                                                    <input
                                                        class="vs__search"
                                                        v-bind="attributes"
                                                        v-on="events"
                                                    />
                                                </template>
                                            </v-select>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="form-group row">
                                        <div class="col-md-12">
                                            <date-picker
                                                id="PESO_Expiry_Date"
                                                class="form-control"
                                                :value="
                                                    stampingdulist[index]
                                                        .PESO_Expiry_Date
                                                "
                                                @input="
                                                    updatePesoExpiredate(
                                                        index,
                                                        $event
                                                    )
                                                "
                                                :config="options"
                                                required
                                                autocomplete="off"
                                                style="width: 165px;"
                                            ></date-picker>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <cardfooter-component
                    :footerprops="footerprops"
                ></cardfooter-component>
            </form>
            <!-- to test array mutation - -->
            <!-- <p>
                    {{ JSON.stringify(stampingdulist) }}
                </p> -->
        </div>
    </div>
</template>
<script>
import { mapGetters, mapActions } from "vuex";
export default {
    data() {
        return {
            page_head: {
                name: "Stamping"
            },
            options: {
                format: "YYYY-MM-DD hh:mm",
                useCurrent: true
            },
            headerprops: {
                headername: "Stamping",
                issummary: false
            },
            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: "Save"
            },
            inputSid: {
                label: "Site Id",
                propertyname: "Site_Id",
                placeholder: "enter site id..",
                required: "required"
            },
            inputName: {
                label: "Site Name",
                propertyname: "Site_Name",
                placeholder: "enter site name..",
                required: "required"
            }
        };
    },
    created() {
        this.fetchdivision()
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
        ...mapGetters("StampingIndex", [
            "loading",
            "para",
            "divisionlist",
            "districtlist",
            "sitelist",
            "stampingdulist",
            "annualorrestamping"
        ])
    },
    methods: {
        ...mapActions("StampingIndex", [
            "resetstate",
            "setdivision",
            "setdistrict",
            "setsid",
            "setlaststampdate",
            "setstampduedate",
            "setstampamount",
            "setisadvancesent",
            "setisromms",
            "setletternometro",
            "setdatemetro",
            "setannualorrestamp",
            "setpesoexpiredate",
            "savedata",
            "fetchdivision"
        ]),
        updatedivision(value) {
            this.setdivision(value);
        },
        updatedistrict(value) {
            this.setdistrict(value);
        },
        updatesid(value) {
            this.setsid(value);
        },
        updateLastStampdate(index, e) {
            //date
            // let value = e.target.value;
            let value = e;
            var data = {
                index,
                value
            };
            this.setlaststampdate(data);
        },
        updateStampDuedate(index, e) {
            //date
            // let value = e.target.value;
            let value = e;
            var data = {
                index,
                value
            };
            this.setstampduedate(data);
        },
        updateStampAmount(index, e) {
            let value = e.target.value;
            var data = {
                index,
                value
            };
            this.setstampamount(data);
        },
        updateIsAdvanceSent(index, e) {
            let ischecked = 0;
            if (e.target.checked) {
                ischecked = 1;
            }
            var data = {
                index,
                ischecked
            };
            this.setisadvancesent(data);
        },
        updateIsROMMS(index, e) {
            let ischecked = 0;
            if (e.target.checked) {
                ischecked = 1;
            }
            var data = {
                index,
                ischecked
            };
            this.setisromms(data);
        },
        updateLetterNoMetro(index, e) {
            let value = e.target.value;
            var data = {
                index,
                value
            };
            this.setletternometro(data);
        },
        updateDateMetrology(index, e) {
            //date
            // let value = e.target.value;
            let value = e;
            var data = {
                index,
                value
            };
            this.setdatemetro(data);
        },
        updateAnnualOrRestamp(index, value) {
            var data = {
                index,
                value
            };
            this.setannualorrestamp(data);
        },
        updatePesoExpiredate(index, e) {
            //date
            // let value = e.target.value;
            let value = e;
            var data = {
                index,
                value
            };
            this.setpesoexpiredate(data);
        },
        submitform() {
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

<style></style>
