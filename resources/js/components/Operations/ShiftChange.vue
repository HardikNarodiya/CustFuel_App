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
                    <div class="card-body position-relative">
                        <div v-if="formLoading"
                            class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                            style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                            <i class="fa fa-refresh mr-3" :class="{ 'fa-spin': formLoading }"></i>
                            <strong>{{ $t("Please_Wait...") }}</strong>
                        </div>
                        <div class="card-body">
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">{{ $t("Plant_Code") }}</label> <!-- Rocode-->
                                <div class="col-md-4">
                                    <v-select name="Site_Id" label="Site_Name" @input="updateSite" :value="para.Site_Id"
                                        :reduce="Site_Id => Site_Id.Site_Id" :options="site">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!para.Site_Id" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                                <!-- this div button for Manual shift start  -->
                                <div class="offset-md-1 col-md-2"
                                    v-if="CurentShift.length <= 0 && para.isManualSite === 1 && ShiftList.length <= 0 && para.Site_Id != null">
                                    <button type="button" class="btn btn-primary btn-sm" @click="NewManualShiftStart"
                                        :disabled="formLoading">
                                        {{ $t("Shift_Start") }}
                                    </button>

                                    <!-- <vue-button-spinner class="btn btn-primary btn-block btn-sm" :isLoading="loading"
                                    @Click="NewManualShiftStart()" :disabled="loading">
                                    <template v-if="!loading">Shift Start</template>
                                    <template v-if="loading">Wait...</template>
                                </vue-button-spinner> -->
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="table-responsive " style="margin-bottom: 30px;">
                        <table class="table table-bordered datatable_fake_class table-striped table-hover table-sm"
                            style="color: #194894">
                            <thead>
                                <tr>
                                    <th>{{ $t("Shift_Id") }}</th>
                                    <th>{{ $t("Shift_No") }}</th>
                                    <th>{{ $t("Open_Time") }}</th>
                                    <th>{{ $t("Close_Time") }}</th>
                                    <th>{{ $t("Status") }}</th>
                                    <th class="text-center">{{ $t("Action") }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="tableLoading">
                                    <td colspan="26" align="center"><strong> {{ $t("Loading_data...") }} </strong></td>
                                </tr>

                                <!-- No Data State -->
                                <tr v-else-if="CurentShift.length == 0">
                                    <td colspan="25" style="background-color: #efefef;" class="text-center">
                                        ({{ $t("No_Data") }})
                                    </td>
                                </tr>

                                <!-- Data Rows -->
                                <tr v-else v-for="(row, index) in CurentShift" :key="row.id">

                                    <td>{{ row.Shift_Id }}</td>
                                    <td>{{ row.Shift_No_Letter }}</td>
                                    <td>{{ row.Open_Time }}</td>
                                    <td>{{ row.Close_Time }}</td>
                                    <td :class="row.Status == 0 ? 'text-success' : 'text-danger'">
                                        <strong> {{ (row.Status == 0) ? 'Open' : 'Closed' }}</strong>
                                    </td>

                                    <td class="text-center" v-if="para.isManualSite === 1">
                                        <!-- this is for manual site shift end -->
                                        <router-link :to="{
                                            name: 'manual.shift.end',
                                            params: { id: EncodeValue(row.id), Site_Id: EncodeValue(row.Site_Id) }
                                        }" class="btn btn-primary btn-sm">
                                            {{ $t("Close_Shift") }}
                                        </router-link>
                                    </td>
                                    <td class="text-center" v-else>
                                        <!-- this is for auto(Redis) site shift end -->
                                        <button type="button" class="btn btn-primary btn-sm" v-if="!loading"
                                            @click="SiteShiftEndRedis">Close Shift</button>
                                        <!-- <vue-button-spinner class="btn btn-primary btn-sm" :isLoading="loading"
                                            @click="SiteShiftEndRedis" :disabled="loading">
                                            <template v-if="!loading">Close Shift</template>
                                            <template v-if="loading">Wait...</template>
                                        </vue-button-spinner> -->
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                    </div>

                    <label for="Finished_Shift" class="text-danger"><Strong>* {{ $t("Closed_Shift_List") }}</Strong>
                    </label>
                    <div class="table-responsive "
                        :style="(ShiftList.length > 0) ? { maxHeight: '550px', overflowY: 'auto' } : {}">
                        <table class="table table-bordered datatable_fake_class table-striped table-hover table-sm"
                            style="color: #194894">
                            <thead>
                                <tr>
                                    <th>{{ $t("Shift_Id") }}</th>
                                    <th>{{ $t("Shift_No") }}</th>
                                    <th>{{ $t("Open_Time") }}</th>
                                    <th>{{ $t("Close_Time") }}</th>
                                    <th>{{ $t("Status") }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="tableLoading">
                                    <td colspan="26" align="center"><strong> {{ $t("Loading_data...") }}</strong> </td>
                                </tr>
                                <!-- No Data State -->
                                <tr v-else-if="ShiftList.length == 0">
                                    <td colspan="25" style="background-color: #efefef;" class="text-center">
                                        ({{ $t("No_Data") }})
                                    </td>
                                </tr>

                                <!-- Data Rows -->
                                <tr v-else v-for="(row, index) in ShiftList" :key="index">
                                    <td>{{ row.Shift_Id }}</td>
                                    <!-- <td>{{ row.Shift_No }}</td> -->
                                    <td>{{ row.Shift_No_Letter }}</td>
                                    <td>{{ row.Open_Time }}</td>
                                    <td>{{ row.Close_Time }}</td>
                                    <td :class="row.Status == 0 ? 'text-success' : 'text-danger'">
                                        <strong> {{ (row.Status == 0) ? 'Open' : 'Closed' }}</strong>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </form>
            </div>
        </div>
    </div>
</template>
<script>
import { mapGetters, mapActions } from "vuex";

export default {
  data() {
    return {
      options: {
        format: "YYYY-MM-DD", // 24hours
        useCurrent: true,
        // format: "YYYY-MM-DD hh:mm", // 12hours
      },

            page_head: {
                name: this.$t("Pump_&_Tank_Reading")
            },
            headerprops: {
                headername: this.$t("Pump_&_Tank_Reading"),
                issummary: false
            },

            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: "Set"
            }
        };
    },
    created() {
        // this.fetchdevisiondata()        
        this.fetchsitedata()
            .then(response => {
                //This is work when manual site's shift end event fired
                if (this.$route.params.Site_Id != undefined) {
                    this.updateSite(this.$route.params.Site_Id);
                }
            })
            .catch(error => {
                this.$awn.warning(error);
                this.$router.push({ name: "unauthorize" });
            });
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("ShiftchangeIndex", [
            "loading",
            "formLoading",
            "tableLoading",
            "para",
            "site",
            "excel",
            "CurentShift",
            "ShiftList",
        ]),
    },
    methods: {
        ...mapActions("ShiftchangeIndex", [
            "resetstate",
            "fetchsitedata",
            "setSiteId",
            "setSdate",
            "setEdate",
            "FetchSiteShiftData",
            // "SaveNewManualShiftStart",
            "RedisShiftEndCommand"
        ]),
        updateSite(value) {
            this.setSiteId(value);
            if (value != null) {
                this.FetchSiteShiftData().then(response => {
                    if (response.message != '')
                        this.$awn.warning(response.message);
                })
                    .catch(error => {
                        this.$awn.warning(error);
                    });
            }
        },
        updateSdate(value) {
            this.setSdate(value);
        },
        updateEdate(value) {
            this.setEdate(value);

        },
        //First Shift Start
        NewManualShiftStart() {
            //push to manual shift end fuction with 0 id.
            this.$router.push({ name: 'manual.shift.end', params: { id: this.EncodeValue(0), Site_Id: this.EncodeValue(this.para.Site_Id) } });
        },
        //Auto (Redis) shift Close (New Working From (12112024))
        SiteShiftEndRedis() {
            this.$swal({
                title: "Are you sure?",
                text: "Do You Want to Close Shift",
                type: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes",
                confirmButtonColor: "danger",
                focusCancel: true,
                reverseButtons: true,
            }).then((result) => {
                if (result.value) {
                    //Accepting the condition by User
                    this.RedisShiftEndCommand()
                        .then(response => {
                            this.resetstate();
                            this.fetchsitedata();
                            this.$awn.success(response.message);
                            // this.setSiteId(this.para.Site_Id);
                        })
                        .catch(error => {
                            this.$awn.warning(error);
                        });
                }
            });
        },
        //Encode the value
        EncodeValue(val) {
            return btoa(val);
        },
        //Not working Function  from (12112024)
        // //Auto (Redis) shift Close
        // SiteShiftEndRedis() {
        //     this.RedisShiftEndCommand()
        //         .then(response => {
        //             this.resetstate();
        //             this.$awn.success(response.message);
        //             // this.setSiteId(this.para.Site_Id);
        //         })
        //         .catch(error => {
        //             this.$awn.warning(error);
        //         });
        // },
        submitForm() {
        },
    }
};
</script>