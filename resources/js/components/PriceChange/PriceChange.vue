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
                    <div class="card-body position-relative">
                        <div v-if="formLoading"
                            class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                            style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                            <i class="fa fa-refresh mr-3" :class="{ 'fa-spin': formLoading }"></i>
                            <strong> {{ $t("Please_Wait...") }}</strong>
                        </div>
                        <div class="form-group row">
                            <!-- Division as country -->
                            <label class="col-sm-2 col-form-label">{{ $t("Country") }}</label>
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
                            <label class="col-sm-2 col-form-label">{{ $t("Plant_Code") }}</label>
                            <div class="col-md-3">
                                <v-select name="Site_Id" label="Site_Name" @input="updateSite" :value="para.Site_Id"
                                    :reduce="Site_Id => Site_Id.Site_Id" :options="site" multiple>
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!para.Site_Id" v-bind="attributes"
                                            v-on="events" />
                                    </template>
                                </v-select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">{{ $t("Schedule_Date") }}</label>
                            <div class="col-md-3">
                                <date-picker id="Schedule_Date" :value="para.SDate" @input="updateSdate"
                                    :config="options" required autocomplete="off"
                                    :disabled="para.IsScheduleApply === 0"></date-picker>
                            </div>
                            <label class="col-sm-2 col-form-label">{{ $t("Schedule_Apply") }}</label>
                            <div class="col-md-3">
                                <input type="checkbox" id="chk_schedule" :value="para.IsScheduleApply" class="pointer"
                                    @input="updateisScheduleApply($event)" :checked="para.IsScheduleApply">
                            </div>
                        </div>
                    </div>
                    <!-- Price with Product details -->
                    <div class="table-responsive ">
                        <table id="table1"
                            class="table table-bordered datatable_fake_class table-striped table-hover table-sm text-center"
                            style="color: #194894">
                            <thead>
                                <tr>
                                    <th>{{ $t("Product_No") }}</th>
                                    <th>{{ $t("Product") }}</th>
                                    <!-- this all div= 5 coditions only for zambia country -->
                                    <th v-if="this.para.Division_Id == 5">{{ $t("Current_Pump_Price") }}</th>
                                    <th v-else>{{ $t("Current_Price") }}</th>
                                    <th v-if="this.para.Division_Id == 5">{{ $t("Current_ERP_Price") }}</th>
                                    <th>{{ $t("Enable") }}</th>
                                    <th v-if="this.para.Division_Id == 5">{{ $t("New_Pump_Price") }}</th>
                                    <th v-else>{{ $t("New_Price") }}</th>
                                    <th v-if="this.para.Division_Id == 5">{{ $t("ERP_Price") }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!--   <tr v-if="pumplist.length == 0">
                                    <td colspan="10" align="center" style="background-color: #efefef;"> ({{
                                        $t("No_Data") }}) </td>
                                </tr>
                                <tr v-for="(pump, index) in pumplist" :key="pump.id"> -->

                                <!-- Loading State -->
                                <tr v-if="tableLoading">
                                    <td colspan="26"><strong>{{ $t("Loading_data...") }} </strong></td>
                                </tr>

                                <!-- No Data State -->
                                <tr v-else-if="pumplist.length == 0">
                                    <td colspan="25" style="background-color: #efefef;">({{ $t("No_Data") }})
                                    </td>
                                </tr>

                                <!-- Data Rows -->
                                <tr v-else v-for="(pump, index) in pumplist" :key="index">
                                    <td>
                                        <span>{{ pump.Product_No }}</span>
                                    </td>
                                    <td>{{ pump.Product_Name }}</td>
                                    <td>{{ pump.Price }}</td>
                                    <td v-if="para.Division_Id == 5">{{ pump.Erp_Price }}</td>
                                    <td>
                                        <input type="checkbox" @click="updatetextbox" />
                                    </td>
                                    <td>
                                        <input :id="'New_Price' + index" name="New_Price"
                                            @input="UpdateNewPrice(index, $event)"
                                            class="form-control col-md-8 mx-auto text-center"
                                            placeholder="Enter New Price...." maxlength="7" disabled required
                                            @keypress="isNumber($event)" />
                                    </td>
                                    <td v-if="para.Division_Id == 5">
                                        <!-- -->
                                        <!-- this all div= 5 coditions only for zambia Division(country) -->
                                        <input :id="'Erp_Price' + index" name="Erp_Price"
                                            @input="UpdateErpPrice(index, $event)"
                                            class="form-control col-md-8 mx-auto text-center"
                                            placeholder="Enter New ERP Price...." maxlength="7" disabled required
                                            @keypress="isNumber($event)" />
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div>
                        <cardfooter-component v-if="pumplist.length > 0"
                            :footerprops="footerprops"></cardfooter-component>
                    </div>
                </form>
                <!-- to test array mutation - -->
                <!-- <p>
                    {{ JSON.stringify(pumplist) }}
                </p> -->
            </div>
        </div>
        <div class="col-md-2" style="margin-top: 25px"></div>
        <!-- Latest Price Detials -->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-gradient-navy border-0">
                        <h4 class="card-title">
                            {{ $t("Price_Details") }}
                            <!-- refresh icon -->
                            <img v-if="pumplist.length > 0" src="/images/refresh-icon.jpg" class="pointer" alt="Relcon"
                                style="width: 2%; float: right" @click="ResetState" />
                        </h4>
                    </div>
                    <div class="card-body ">
                        <div class="row" v-if="loading">
                            <loadingtable-component v-if="loadingtbl"></loadingtable-component>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover table-bordered table-sm text-center"
                                style="color: #194894">
                                <thead>
                                    <th>{{ $t("RO_Code") }}</th>
                                    <th>{{ $t("Product") }}</th>
                                    <th>{{ $t("ScheduleDate") }}</th>
                                    <th>{{ $t("Mode") }}</th>
                                    <th v-if="this.para.Division_Id == 5">{{ $t("Old_Pump_Price") }}</th>
                                    <th v-else>{{ $t("Old_Price") }}</th>
                                    <th v-if="this.para.Division_Id == 5">{{ $t("New_Pump_Price") }}</th>
                                    <th v-else>{{ $t("New_Price") }}</th>
                                    <th v-if="this.para.Division_Id == 5">{{ $t("Current_ERP_Price") }}</th>
                                    <th>{{ $t("Price_Status") }}</th>
                                </thead>
                                <tbody>
                                    <!--<tr v-if="pricelist.length == 0">
                                        <td colspan="13" align="center" style="background-color: #efefef;"> ({{
                                            $t("No_Data")
                                            }})-->
                                    <!-- Loading State -->
                                    <tr v-if="tableLoading">
                                        <td colspan="26"><strong>{{ $t("Loading_data...") }} </strong></td>
                                    </tr>

                                    <!-- No Data State -->
                                    <tr v-else-if="pricelist.length == 0">
                                        <td colspan="25" style="background-color: #efefef;">
                                            ({{ $t("No_Data") }})
                                        </td>
                                    </tr>

                                    <!-- Data Rows -->
                                    <tr v-else v-for="(data, index) in pricelist" :key="index">
                                        <td>{{ data.Site_Id }}</td>
                                        <td>{{ data.Product_Name }}</td>
                                        <td>{{ formatDate(data.Date_Time) }}</td>
                                        <td>
                                            {{ (data.PriceType == 0 || data.PriceType == null) ? 'Instant' :
                                                'Schedule'
                                            }}
                                        </td>
                                        <td>{{ data.Old_Price }}</td>
                                        <td>{{ data.New_Price }}</td>
                                        <td v-if="para.Division_Id == 5">{{ data.Erp_Price }}</td>
                                        <td>
                                            <strong
                                                :class="data.Status == 0 ? 'text-danger' : (data.Status == 1) ?
                                                    'text-success' : (data.Status == 3) ? 'text-info' : 'text-warning'">
                                                {{ data.Status == 0 ? 'Pending' : (data.Status == 1) ? 'Applied'
                                                    : (data.Status == 3) ? 'Approved' : 'unkonwn'
                                                }}</strong>
                                            <!-- <strong :class="data.Status == 0 ? 'text-danger' : 'text-success'">
                                                {{ data.Status == 0 ? 'Pending' : 'Approved' }}</strong> -->
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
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
                useCurrent: true,
                minDate: this.getMinDate(),
                maxDate: this.getMaxDate(),
                // disabledDates: ['2025-01-01', '2025-01-02', '2025-01-03',]
                // format: "YYYY-MM-DD hh:mm", // 12hours
            },

            page_head: {
                name: this.$t("Price_Change")
            },
            headerprops: {
                headername: this.$t("Price_Change"),
                issummary: false
            },

            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: "Set",
                disabled: false
            }
        };
    },
    watch: {
        tableLoading(newVal) {
            this.footerprops.disabled = newVal;
        }
    },
    created() {
        this.fetchdevisiondata().then(() => { })
            .catch(error => {
                this.$awn.warning(error);
                this.$router.push({ name: "unauthorize" });
            });
        // this.fetchsitedata()

    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapState({
            message: state => state.obj.message
        }),
        ...mapGetters("PriceChange", [
            "loading",
            "loadingtbl",
            "formLoading",
            "tableLoading",
            "para",
            "site",
            "division",
            "pumplist",
            "pricelist"
        ])
    },
    methods: {
        ...mapActions("PriceChange", [
            "resetstate",
            "fetchdevisiondata",
            "fetchsitedata",
            "savedata",
            "setSiteId",
            "setDivisionId",
            "SetNewPrice",
            "SetErpPrice",
            "setisscheduleapply",
            "fetchPricelist",
            "setSdate",
        ]),
        //Get Today date for min day 
        getMinDate() {
            const currentDate = new Date().toLocaleString("en-US", {
                timeZone: "Africa/Lusaka",
            });
            // Create a new Date object to avoid mutating the original
            const startDate = new Date(currentDate);
            startDate.setHours(startDate.getHours());
            startDate.setMinutes(startDate.getMinutes());

            const StartminDay = `${startDate.getFullYear()}-${(
                "0" +
                (startDate.getMonth() + 1)
            ).slice(-2)}-${("0" + startDate.getDate()).slice(-2)} ${(
                "0" + startDate.getHours()
            ).slice(-2)}:${("0" + startDate.getMinutes()).slice(-2)}`;

            // Create a new Date object to avoid mutating the original
            return StartminDay;
        },
        // Get the maximum date (7 days from today)
        getMaxDate() {
            const currentDate = new Date().toLocaleString("en-US", {
                timeZone: "Africa/Lusaka",
            });
            const maxDate = new Date(currentDate);
            maxDate.setHours(maxDate.getHours());
            maxDate.setMinutes(maxDate.getMinutes());
            // Add 7 days
            maxDate.setDate(maxDate.getDate() + 7);
            const maxDay = `${maxDate.getFullYear()}-${(
                "0" + (maxDate.getMonth() + 1)
            ).slice(-2)}-${("0" + maxDate.getDate()).slice(-2)} ${(
                "0" + maxDate.getHours()
            ).slice(-2)}:${("0" + maxDate.getMinutes()).slice(-2)}`;
            return maxDay;
        },
        updateSite(value) {
            this.setSiteId(value);
        },
        updateDivision(value) {
            this.setDivisionId(value);
        },
        updateSdate(value) {
            this.setSdate(value);
        },
        UpdateNewPrice(index, e) {
            // this.checked= false;
            let value = e.target.value;
            var data = {
                index,
                value
            };
            this.SetNewPrice(data);
        },
        UpdateErpPrice(index, e) {
            // this.checked= false;
            let value = e.target.value;
            var data = {
                index,
                value
            };
            this.SetErpPrice(data);
        },
        updatedate(value) {
            this.setDate(value);
        },
        updateisScheduleApply(e) {
            let ischecked = 0;
            if (e.target.checked) {
                ischecked = 1;
            }
            var data = { ischecked };
            this.setisscheduleapply(data);
        },
        ResetState() {
            // this.resetstate();
            this.fetchPricelist()
                .then(() => { })
                .catch(error => {
                    this.$awn.warning(error);
                    this.$router.push({ name: "unauthorize" });
                });
        },
        submitForm() {
            var chk = true;
            var FinalPrice = [];
            var table1 = document.getElementById("table1");
            var table1_length = table1.rows.length;
            var isZambiacountry = (this.para.Division_Id === 5) ? true : false;
            //When it's zambia countrie's sites there is one column extra so indexs change
            if (isZambiacountry) {
                var j = 4;
                var k = 5;
            } else {
                var j = 3;
                var k = 4;
            }
            for (var i = 1; i < table1_length; i++) {

                var chk_enable = table1.rows[i].cells[j].getElementsByTagName("input")[0];
                if (chk_enable.checked == true) {
                    chk = false;
                    var price = table1.rows[i].cells[k].getElementsByTagName("input")[0].value;

                    //Date is not working from 14082024

                    // var date = document.getElementById('Date').value;
                    // var now = new Date();
                    // var current_datetime = now.toISOString().split('T')[0];
                    // // var time = now.getHours() + ":" + now.getMinutes();
                    // // var datetime = current_datetime+" "+time;
                    // if (date <= current_datetime) {
                    //     this.$awn.warning("You Can Not Select a Date Earlier Than Today");
                    //     break;
                    // }
                    // else
                    if (price <= 0 || price >= 3999.99) {
                        this.$awn.warning("Price Cannot Be 0 Or More Than 3999.99");
                        break;
                    }
                    else {
                        FinalPrice.push(price);
                        // this.$awn.success('Done!.......');

                        // this.savedata()
                        //     .then(response => {
                        //         this.fetchPricelist();
                        //         this.$awn.success(response);
                        //         // this.$router.push({ name: "dashboard.detail" });
                        //     })
                        //     .catch(error => {
                        //         this.$awn.warning(error);
                        //     });
                    }
                }
            }
            if (FinalPrice.length >= 1) {
                var tempSiteId = this.para.Site_Id;

                // console.log('TEMPSITEID'+ tempSiteId);
                // console.log('sum'+ (6+6));
                this.savedata()
                    .then(response => {
                        // this.fetchPricelist();
                        // console.log('TEMPSITEIDAfter_Save'+ tempSiteId);
                        this.setSiteId(this.para.Site_Id);
                        this.$awn.success(response);
                        // this.$router.push({ name: "dashboard.detail" });
                    })
                    .catch(error => {
                        this.$awn.warning(error);
                    });
            }

            if (chk) {
                this.$awn.warning("Please Select Price First....");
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
        updatetextbox() {
            var table1 = document.getElementById("table1");
            var table1_length = table1.rows.length;
            var isZambiacountry = (this.para.Division_Id === 5) ? true : false; //When it's zambia countrie's sites there is one column extra so indexs change
            for (var i = 1; i < table1_length; i++) {
                if (isZambiacountry) {
                    var chk_enable = table1.rows[i].cells[4].getElementsByTagName("input")[0];
                    if (chk_enable.checked == true) {
                        table1.rows[i].cells[5].getElementsByTagName("input")[0].removeAttribute("disabled"); //New Pump Price
                        table1.rows[i].cells[6].getElementsByTagName("input")[0].removeAttribute("disabled"); //Erp Price
                        table1.rows[i].cells[5].getElementsByTagName("input")[0].focus();
                    } else {
                        table1.rows[i].cells[5].getElementsByTagName("input")[0].disabled = true;//New Pump Price
                        table1.rows[i].cells[6].getElementsByTagName("input")[0].disabled = true;//Erp Price                   
                        table1.rows[i].cells[5].getElementsByTagName("input")[0].value = '';//New Pump Price
                        table1.rows[i].cells[6].getElementsByTagName("input")[0].value = '';//Erp Price                   
                    }
                } else {
                    var chk_enable = table1.rows[i].cells[3].getElementsByTagName("input")[0];
                    if (chk_enable.checked == true) {
                        table1.rows[i].cells[4].getElementsByTagName("input")[0].removeAttribute("disabled");
                        table1.rows[i].cells[4].getElementsByTagName("input")[0].focus();
                    } else {
                        table1.rows[i].cells[4].getElementsByTagName("input")[0].disabled = true;
                        table1.rows[i].cells[4].getElementsByTagName("input")[0].value = '';
                    }
                }
            }
        },
        //Formate schedule Date
        formatDate(dateTime) {
            return moment(dateTime).format('YYYY-MM-DD HH:mm'); // 'Y-m-d H:i' equivalent
        },
    }
};
</script>
