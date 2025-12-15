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
                    <div class="card-body">
                        <div class="form-group row position-relative">
                            <div v-if="formLoading"
                                class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                                style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                                <i class="fa fa-refresh mr-3" :class="{ 'fa-spin': formLoading }"></i>
                                <strong>{{ $t("Please_Wait...") }}</strong>
                            </div>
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
                                <date-picker id="End_Date" :value="para.End_Date" @input="updateEdate" :config="options"
                                    required autocomplete="off"></date-picker>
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
                                <vue-button-spinner class="btn btn-primary btn-block btn-sm" :isLoading="loading"
                                    :disabled="loading">
                                    <template v-if="!loading">{{ $t("Go") }}</template>
                                    <template v-if="loading">{{ $t("Wait...") }}</template>
                                </vue-button-spinner>
                            </div>
                        </div>
                    </div>
                </form>
                <div class="table-responsive"
                    :style="(recordlist.length > 0) ? { maxHeight: '650px', overflowY: 'auto' } : {}">
                    <table
                        class="table table-bordered datatable_fake_class table-striped table-hover table-sm text-center"
                        style="color: #194894">
                        <thead>
                            <tr style="position: sticky; top: 0; background: white; z-index: 2;">
                                <th rowspan="2">{{ $t("Shift_Id") }}</th>
                                <th rowspan="2">{{ $t("Shift_No") }}</th>
                                <th rowspan="2">{{ $t("Open_Time") }}</th>
                                <th rowspan="2">{{ $t("Close_Time") }}</th>
                                <th rowspan="2">{{ $t("Cash") }}</th>
                                <th rowspan="2">{{ $t("Deposit_Sale") }} </th>
                                <th colspan="4">{{ $t("Card") }}</th>
                                <th rowspan="2">{{ $t("Status") }}</th>
                            </tr>
                            <tr style="position: sticky; top: 34px; background: white; z-index: 1;">
                                <th>BOK</th>
                                <th>FCB</th>
                                <th>FNB</th>
                                <th>TINGG</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- <tr v-if="recordlist.length == 0">
                                <td colspan="12" align="center" style="background-color: #efefef;"> ({{ $t("No_Data") }}) </td>
                            </tr> -->

                            <!-- Loading State -->
                            <tr v-if="tableLoading">
                                <td colspan="25"><strong>{{ $t("Loading_data...") }} </strong></td>
                            </tr>

                            <!-- No Data State -->
                            <tr v-else-if="recordlist.length === 0">
                                <td colspan="25" style="background-color: #efefef;">({{ $t("No_Data") }})
                                </td>
                            </tr>

                            <!-- Data Rows -->
                            <tr v-else v-for="(row, index) in recordlist" :key="index">
                                <!-- <tr v-for="(row, index) in recordlist" :key="index"> -->
                                <td>{{ row.Shift_Id }}</td>
                                <td>{{ row.shift_no_letter }}</td>
                                <td>{{ row.Open_Time }}</td>
                                <td>{{ row.Close_Time }}</td>
                                <td>{{ Number(row.cash_total).toLocaleString() }}</td>
                                <td>{{ Number(row.deposit_sale_amount).toLocaleString() }}</td>
                                <td>{{ Number(row.card_bok_total).toLocaleString() }}</td>
                                <td>{{ Number(row.card_fcb_total).toLocaleString() }}</td>
                                <td>{{ Number(row.card_fnb_total).toLocaleString() }}</td>
                                <td>{{ Number(row.card_tingg_total).toLocaleString() }}</td>
                                <td v-if="row.isShiftVerified == 1">
                                    <input type="button" class="btn btn-sm btn-success" value="Approve"
                                        @click="ApproveFinance(row)">
                                </td>
                                <td v-if="row.isShiftVerified == 2">
                                    <input type="button" class="btn btn-sm btn-danger" value="Approved" disabled>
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
                name: this.$t("Finance_Aprrove")
            },
            headerprops: {
                headername: this.$t("Finance_Approve"),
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
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("FinanceApproveIndex", [
            "loading",
            "formLoading",
            "tableLoading",
            "para",
            "recordlist",
            "site",
        ]),
    },
    methods: {
        ...mapActions("FinanceApproveIndex", [
            "resetstate",
            "fetchsitedata",
            "setSiteId",
            "setSdate",
            "setEdate",
            "FindFinanceApproveData",
            "ApproveFinancedata"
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
            this.FindFinanceApproveData().then(() => {
                // this.showTables = true;
            }).catch(error => {
                this.$awn.warning(error);
            });
        },
        ApproveFinance(params) {
            this.$swal({
                title: "Are you sure ?",
                html: "Do You Want to Approve Finance ?<br><strong>ShiftId:</strong> " + params.Shift_Id + ", <strong>ShiftNo:</strong> " + params.Shift_No,
                input: 'text',
                inputPlaceholder: 'Enter Remark...',
                inputValidator: (value) => {
                    if (!value || value == "" || value == null) {
                        return 'You need to write something!';
                    }
                },
                type: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes",
                confirmButtonColor: "danger",
                focusCancel: true,
                reverseButtons: true,
            }).then((result) => {
                if (result.value) {
                    //Accepting the condition by User
                    var Remark = result.value;
                    params.Remark = Remark;
                    this.ApproveFinancedata(params).then((response) => {
                        if (response.status == 200) {
                            this.$awn.success(response.message);
                            this.FindFinanceApproveData();
                        } else {
                            this.$awn.warning(response.message);
                        }
                    });
                }
            });

        }
    }
};
</script>