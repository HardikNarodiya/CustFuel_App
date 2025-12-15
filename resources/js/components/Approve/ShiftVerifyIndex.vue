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
                        <div class="position-relative">
                            <div v-if="formLoading"
                                class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                                style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                                <i class="fa fa-refresh mr-3" :class="{ 'fa-spin': formLoading }"></i>
                                <strong> {{ $t("Please_Wait...") }}</strong>
                            </div>
                            <div class="form-group row">
                                <!-- RoCode -->
                                <label class="col-sm-1 col-form-label">{{ $t("Plant_Code") }}</label>
                                <div class="col-md-3">
                                    <v-select name="Site_Id" label="Site_Name" @input="updateSite" :value="para.Site_Id"
                                        :reduce="Site_Id => Site_Id.Site_Id" :options="site">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!para.Site_Id" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                                <!-- Date -->

                                <label class="col-sm-2 col-form-label">{{ $t("Start_Date") }}</label>
                                <div class="col-md-2">
                                    <date-picker id="Start_Date" :value="para.Start_Date" @input="updateSdate"
                                        :config="options" required autocomplete="off"></date-picker>
                                </div>
                                <!-- <div class="col-md-1"></div> -->
                                <label class="col-sm-2 col-form-label">{{ $t("End_Date") }}</label>
                                <div class="col-md-2">
                                    <date-picker id="End_Date" :value="para.End_Date" @input="updateEdate"
                                        :config="options" required autocomplete="off"></date-picker>
                                </div>
                            </div>
                            <div class="form-group row">
                                <!-- EXCEL(XLS) -->
                                <!-- <div class="col-md-1">
                                <input type="button" class="btn btn-block btn-sm btn-success" value="XLS"
                                    @click="downloadExcel" :disabled="pumpdetails.length === 0" />
                            </div> -->
                                <!-- Go -->
                                <div class="offset-md-11 col-md-1">
                                    <vue-button-spinner class="btn btn-primary btn-block btn-sm"
                                        :disabled="formLoading || tableLoading">
                                        <template v-if="!formLoading">Go</template>
                                        <template v-if="formLoading">Wait...</template>
                                    </vue-button-spinner>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                <div class="table-responsive"
                    :style="(shiftdatalist.length > 0) ? { maxHeight: '650px', overflowY: 'auto' } : {}">
                    <table class="table table-bordered datatable_fake_class table-striped table-hover table-sm"
                        style="color: #194894">
                        <thead>
                            <tr>
                                <th>{{ $t("Shift_Id") }}</th>
                                <th>{{ $t("Shift_No") }}</th>
                                <th>{{ $t("Open_Time") }}</th>
                                <th>{{ $t("Close_Time") }}</th>
                                <th>{{ $t("Status") }}</th>
                                <th>{{ $t("Verify") }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Loading State -->
                            <tr v-if="tableLoading">
                                <td colspan="26" align="center"><strong> {{ $t("Loading_data...") }}</strong></td>
                            </tr>

                            <!-- No Data State -->
                            <tr v-else-if="shiftdatalist.length == 0">
                                <td colspan="25" align="center" style="background-color: #efefef;">({{ $t("No_Data") }})
                                </td>
                            </tr>

                            <!-- Data Rows -->
                            <tr v-else v-for="(row, index) in shiftdatalist" :key="index">
                                <td>{{ row.Shift_Id }}</td>
                                <td>{{ row.Shift_No_Letter }}</td>
                                <td>{{ row.Open_Time }}</td>
                                <td>{{ row.Close_Time }}</td>
                                <td>
                                    <!-- {{ (row.ShiftStatus == 0) ? 'OPEN' : 'REOPEN' }} -->
                                    <input type="button"
                                        :class="(row.ShiftStatus == 0 && row.isShiftVerified == 0) ? 'btn btn-primary btn-sm' :
                                            (row.ShiftStatus == 1 && (row.isShiftVerified == 1 || row.isShiftVerified == 2)) ? 'btn btn-danger btn-sm' : 'btn btn-info btn-sm'"
                                        :value="(row.ShiftStatus == 0 && row.isShiftVerified == 0) ? 'OPEN' : (row.ShiftStatus == 1 && row.isShiftVerified == 0) ? 'REOPEN' : 'CLOSED'"
                                        :disabled="row.ShiftStatus == 0 || (row.isShiftVerified == 1 || row.isShiftVerified == 2)"
                                        @click="ReopenShift(row)">
                                </td>
                                <td>
                                    <!-- <strong> {{ (row.isShiftVerified == 0) ? 'Verify' : 'Verified' }}</strong> -->
                                    <!-- <input type="button"
                                        :class="(row.isShiftVerified == 0) ? 'btn btn-success btn-sm' : 'btn btn-danger btn-sm'"
                                        :value="(row.isShiftVerified == 0) ? 'Verify' : 'Verified'"
                                        :disabled="row.isShiftVerified == 1"> -->
                                    <router-link
                                        :to="row.isShiftVerified == 0 ? { name: 'approve.shiftdata', params: { row, para } } : ''"
                                        :class="['btn btn-sm', (row.isShiftVerified == 0 && row.ShiftStatus != 0) ? 'btn-success' : 'btn-danger disabled']"
                                        @click.prevent="row.isShiftVerified == 1"
                                        :aria-disabled="row.isShiftVerified == 1">
                                        {{ (row.isShiftVerified == 0 && row.ShiftStatus == 1) ? 'Verify' :
                                            (row.isShiftVerified == 0 && row.ShiftStatus == 0) ? 'Pending' : 'Verified' }}
                                    </router-link>

                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</template>
<script>
// import XLSX from "xlsx"; // Import the XLSX library
import { mapGetters, mapActions } from "vuex";

export default {
    data() {
        return {
            User: User, //this user details get from main blade page
            options: {
                format: "YYYY-MM-DD", // 24hours
                useCurrent: true
                // format: "YYYY-MM-DD hh:mm", // 12hours
            },

            page_head: {
                name: "Shift Verify"
            },
            headerprops: {
                headername: "Shift Verify",
                issummary: false
            },
            showTables: false,

            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: "Set"
            }
        };
    },
    created() {
        // this.fetchdevisiondata()
        this.fetchsitedata().then(() => {
            if (this.User.Role_Id == 4) {
                this.fetchsiteOnUser();
            }
        }).catch(error => {
            this.$awn.warning(error);
            this.$router.push({ name: "unauthorize" });
        });
        //it will work when user redirect from shiftapprove page        
        if (this.$route.params?.Site_Id != undefined) {
            if (this.$route.params && this.$route.params.Site_Id != null) {
                this.setSiteId(this.$route.params.Site_Id);
                this.setSdate(this.$route.params.Start_Date);
                this.setEdate(this.$route.params.End_Date);
                this.submitForm();
            }
        }
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("ShiftverifyIndex", [
            "loading",
            "formLoading",
            "tableLoading",
            "para",
            "shiftdatalist",
            "site",
        ]),
    },
    methods: {
        ...mapActions("ShiftverifyIndex", [
            "resetstate",
            "fetchsitedata",
            "setSiteId",
            "setSdate",
            "setEdate",
            "FindShiftData",
            "CloseShiftReopen"
        ]),
        updateSite(value) {
            this.setSiteId(value);
        },
        updateshift(value) {
            this.setShiftId(value);
        },
        updateSdate(value) {
            this.setSdate(value);
        },
        updateEdate(value) {
            this.setEdate(value);
        },
        submitForm() {
            this.FindShiftData().then(() => {
                // this.showTables = true;
            }).catch(error => {
                this.$awn.warning(error);
            });
        },
        //for reopen shift
        ReopenShift(row) {
            this.$swal({
                title: "Are you sure?",
                html: "Do You Want to Reopen Shift?<br><strong>ShiftId:</strong> " + row.Shift_Id + ", <strong>ShiftNo:</strong> " + row.Shift_No,
                type: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes",
                confirmButtonColor: "danger",
                focusCancel: true,
                reverseButtons: true,
            }).then((result) => {
                if (result.value) {
                    //Accepting the condition by User
                    this.CloseShiftReopen(row.id)
                        .then(response => {
                            this.$awn.success(response.message);
                            this.FindShiftData()
                            // this.setSiteId(this.para.Site_Id);
                        })
                        .catch(error => {
                            this.$awn.warning(error);
                        });
                }
            });
        }
    }
};
</script>