<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <form @submit.prevent="submitform" class="form-horizontal">
                <div class="card-body">
                    <!-- Full screen loader -->
                    <!-- <loadingoverlay-component v-if="loading"></loadingoverlay-component> -->
                    <div v-if="formLoading"
                        class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                        style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                        <i class="fa fa-refresh mr-3" :class="{ 'fa-spin': formLoading }"></i>
                        <strong>{{ $t("Please_Wait...") }}</strong>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>Select Field For
                            Edit</label>
                        <div class="col-md-10">
                            <v-select name="edittype" label="value" @input="updateedittype" v-model="selectedEditType"
                                :reduce="edittype => edittype.value" :options="edittypelist" disabled>
                                <template #search="{ attributes, events }">
                                    <input class="vs__search" :required="!shifteditdata.id" v-bind="attributes"
                                        v-on="events" />
                                </template>
                            </v-select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">{{ $t("Plant_Code") }}</label>
                        <div class="col-md-10">
                            <input name="trans_id" type="text" class="form-control" :value="shifteditdata.Site_Id"
                                disabled />
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Shift Id</label>
                        <div class="col-md-10">
                            <input name="shift_id" type="text" class="form-control" :value="shifteditdata.Shift_Id"
                                disabled />
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Shift No</label>
                        <div class="col-md-10">
                            <input name="shift_id" type="text" class="form-control" :value="shifteditdata.Shift_No"
                                disabled />
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Open Time</label>
                        <div class="col-md-10">
                            <input name="shift_id" type="text" class="form-control" :value="shifteditdata.Open_Time"
                                disabled />
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Close Time</label>
                        <div class="col-md-10">
                            <date-picker id="Close_time" :value="shifteditdata.Close_Time" @input="updateclosetime"
                                :config="options" required autocomplete="off"></date-picker>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>Remark</label>
                        <div class="col-md-10">
                            <input name="remark" type="text" class="form-control" @input="updateremark"
                                :value="shifteditdata.Remark" placeholder="Enter Remark Here" required />
                        </div>
                    </div>
                    <div v-if="tableLoading" class="form-group row">
                        <div class="col-md-10 text-center">
                            <strong> {{ $t("Loading_data...") }}</strong>
                        </div>
                    </div>
                    <cardfooter-component :footerprops="footerprops"></cardfooter-component>
                </div>
            </form>
        </div>
    </div>
</template>
<script>
import { mapGetters, mapActions } from "vuex";
export default {
    data() {
        return {
            selectedEditType: "Close Time",
            page_head: {
                name: "Modify - Shift"
            },
            headerprops: {
                headername: "Modify - Shift",
                issummary: false
            },
            options: {
                // format: "YYYY-MM-DD", // 24hours
                useCurrent: true,
                format: "YYYY-MM-DD HH:mm:ss", // 12hours
            },
            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: "Update",
                disabled: false
            },
            edittypelist: [
                {
                    id: 1,
                    value: "Close Time"
                }
            ],

        };
    },
    watch: {
        tableLoading(newVal) {
            this.footerprops.disabled = newVal;
        }
    },
    created() {
        this.resetstate();
        if (this.$route.params.id) {
            this.fetcheditdata(this.DecodeValue(this.$route.params.id)).then((response) => {
            });
        } else {
            this.$router.push({ name: "modification.page" });
        }
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("ShiftModification", [
            "loading",
            "formLoading",
            "tableLoading",
            "para",
            "productlist",
            "shiftlist",
            // "Trxdata",
            "shifteditdata"
        ])
    },
    methods: {
        ...mapActions("ShiftModification", [
            "resetstate",
            "fetcheditdata",
            "updateTrxdata",
            "setclosetime",
            "updateShiftdata",
            "setremark"
        ]),
        updateedittype(value) {
            this.selectedEditType = value;
        },
        updateremark(e) {
            this.setremark(e.target.value);
        },
        updateclosetime(value) {
            this.setclosetime(value);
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
        submitform() {
            var opentime = new Date(this.shifteditdata.Open_Time);
            var closetime = new Date(this.shifteditdata.Close_Time);
            var isearlyclose = false;

            if (opentime >= closetime) {
                this.$awn.warning("Close date cannot be earlier than Open date.");
                return
            } else {
                var timeDifference = closetime.getTime() - opentime.getTime();
                var differenceInHours = timeDifference / (1000 * 60 * 60);

                if (differenceInHours <= 1) {
                    // isearlyclose = true;
                    this.$awn.warning("Shift Cannot Be Close Before 1 Hour.");
                    return
                }
            }
            this.shifteditdata['Edittype'] = this.selectedEditType;

            this.updateShiftdata(this.shifteditdata)
                .then(response => {
                    if (response.status == 200) {
                        this.$awn.success(response.message);
                    } else {
                        this.$awn.warning(response.message);
                    }
                    // this.$router.push({ name: "modification.page" });
                    this.$router.push({
                        name: "modification.page",
                        query: { tab: "Tab2", siteId: this.shifteditdata.Site_Id }
                    });

                })
                .catch(error => {
                    this.$awn.warning(error);
                });


        },
        //Decode value
        DecodeValue(val) {
            //Decode the value
            return atob(val);
        },
    }
};
</script>
