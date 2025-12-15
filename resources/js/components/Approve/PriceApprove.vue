<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    {{ $t("Price_List") }}
                    <!-- <button
                    type="button"
                    class="btn btn-primary btn-sm"
                    @click="ResetState"
                    style="float: right"
                > -->
                    <img src="/images/refresh-icon.jpg" class="pointer" alt="Relcon" style="width: 2%; float: right"
                        @click="ResetState" />
                    <!-- </button> -->
                </h5>
            </div>
            <!-- Header of the page Apply cardprops details -->
            <!-- <cardheader-component :headerprops="headerprops"></cardheader-component> -->

            <div class="card-body">
                <!-- Full screen loader -->
                <loadingoverlay-component v-if="loading"></loadingoverlay-component>
                <!-- Simple loader -->
                <!-- <loadingtable-component v-if="loading"></loadingtable-component> -->
                <!-- <form @submit.prevent="submitForm" class="form-horizontal"> -->
                <div class="card-body">
                    <div class="table-responsive"
                        :style="(pricelist.length > 0) ? { maxHeight: '650px', overflowY: 'auto' } : {}">
                        <table class="table table-striped table-hover table-bordered table-sm" style="color: #194894">
                            <thead>
                                <th>{{ $t("Sr.No") }}</th>
                                <th>{{ $t("Plant_Code") }}</th>
                                <th>{{ $t("Product") }}</th>
                                <th>{{ $t("ScheduleDate") }}</th>
                                <th>{{ $t("Mode") }}</th>
                                <th>{{ $t("Old_Price") }}</th>
                                <th>{{ $t("New_Price") }}</th>
                                <th>{{ $t("ERP_Price") }}</th>
                                <th>{{ $t("Price_Status") }}</th>
                                <th>{{ $t("Action") }}</th>
                            </thead>
                            <tbody>
                                <!-- Loading State -->
                                <tr v-if="tableLoading">
                                    <td colspan="26" align="center"><strong> {{ $t("Loading_data...") }}</strong></td>
                                </tr>

                                <!-- No Data State -->
                                <tr v-else-if="pricelist.length == 0">
                                    <td colspan="25" align="center" style="background-color: #efefef;">
                                        ({{ $t("No_Data") }})
                                    </td>
                                </tr>

                                <!-- Data Rows -->
                                <tr v-else v-for="(data, index) in pricelist" :key="data.id">
                                    <td>{{ index + 1 }}</td>
                                    <td> <strong>{{ data.Site_Id }}</strong></td>
                                    <td>{{ data.Product_Name }}</td>
                                    <td>{{ formatDate(data.Date_Time) }}</td>
                                    <td>{{ (data.PriceType == 0 || data.PriceType == null) ? 'Instant' : 'Schedule' }}
                                    </td>
                                    <td>{{ data.Old_Price }}</td>
                                    <td>{{ data.New_Price }}</td>
                                    <td>{{ data.Erp_Price }}</td>
                                    <td>
                                        <strong
                                            :class="data.Status == 0 ? 'text-danger' : (data.Status == 1) ? 'text-success' : (data.Status == 3) ? 'text-info' : 'text-warning'">
                                            {{ data.Status == 0 ? 'Pending' : (data.Status == 1) ? 'Applied'
                                                : (data.Status == 3) ? 'Approved' : 'unkonwn'
                                            }}</strong>
                                    </td>
                                    <td v-if="data.Status == 0">
                                        <button class="btn btn-sm bg-success text-white"
                                            @click="ApprovePriceId(index, data.id)">
                                            {{ $t("Approve") }}</button>
                                    </td>
                                    <td class="text-danger " v-else>
                                        <button class="btn btn-sm bg-danger text-white" disabled>
                                            {{ $t("Closed") }}</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- </form> -->
            </div>
        </div>
    </div>
</template>
<script>
import { mapGetters, mapActions, mapState } from "vuex";

export default {
    data() {
        return {
            options: {
                format: "YYYY-MM-DD HH:mm", // 24hours
                useCurrent: true
                // format: "YYYY-MM-DD hh:mm", // 12hours
            },

            page_head: {
                name: this.$t("Price_Approve"),
            },
            headerprops: {
                headername: this.$t("Price_Approve"),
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

        this.fetchPricelist()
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
        ...mapGetters("PriceApproveIndex", [
            "loading",
            "tableLoading",
            "para",
            "pricelist"
        ])
    },
    methods: {
        ...mapActions("PriceApproveIndex", [
            "resetstate",
            // "fetchsitedata",
            "fetchPricelist",
            "approveprice"
        ]),
        //Approve Price
        ApprovePriceId(index, rowId) {
            var temp = this.pricelist[index];
            this.$swal({
                title: this.$t("Are_you_sure?"),
                text: this.$t("Do_You_Want_to_Approve_Price"),
                type: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes",
                confirmButtonColor: "#008000",
                focusCancel: true,
                reverseButtons: true,
            }).then((result) => {
                if (result.value) {
                    //Accepting the condition by User
                    this.approveprice(rowId)
                        .then((response) => {
                            //this is for temparory set 3 for butoon state change to text                            
                            if (response.data.status == 200) {
                                temp.Status = 3;
                                this.fetchPricelist();
                                this.$awn.success(response.data.message);
                                // $(`#viewengtraining`).modal("hide");                              

                            } else {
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
        ResetState() {
            this.resetstate();
            this.fetchPricelist()
                .then(() => { })
                .catch(error => {
                    this.$awn.warning(error);
                    this.$router.push({ name: "unauthorize" });
                });
        },
        //Formate schedule Date
        formatDate(dateTime) {
            return moment(dateTime).format('YYYY-MM-DD HH:mm'); // 'Y-m-d H:i' equivalent
        },
    }
};
</script>
