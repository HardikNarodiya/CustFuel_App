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
        <!-- <code>query: {{ query }}</code> -->
        <form @submit.prevent="submitForm" class="form-horizontal">
          <div class="card-body">
            <div class="form-group row position-relative">
              <!-- 🔄 Spinner Overlay -->
              <div v-if="formLoading"
                class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                <i class="fa fa-refresh mr-3" :class="{ 'fa-spin': formLoading }"></i>
                <strong>{{ $t("Please_Wait...") }}</strong>
              </div>

              <div class="form-group row w-100">
                <label class="col-sm-1 col-form-label">{{ $t("Plant_Code") }}</label>
                <div class="col-md-3">
                  <v-select name="Site_Id" label="Site_Name" @input="updateSite" :value="para.Site_Id"
                    :reduce="(Site_Id) => Site_Id.Site_Id" :options="site">
                    <template #search="{ attributes, events }">
                      <input class="vs__search" :required="!para.Site_Id" v-bind="attributes" v-on="events" />
                    </template>
                  </v-select>
                </div>
                <label class="col-sm-1 col-form-label">{{ $t("Date") }}</label>
                <div class="col-md-3">
                  <date-picker id="Start_Date" :value="para.Start_Date" @input="updateSdate" :config="options" required
                    autocomplete="off"></date-picker>
                </div>
                <label class="col-sm-1 col-form-label">{{ $t("Shift") }}</label>
                <div class="col-md-3">
                  <v-select name="Shift_Id" label="mod_shift_id" @input="updateShift" :value="para.Shift_Id"
                    :reduce="(shiftlist) => shiftlist" :options="shiftlist">
                    <template #search="{ attributes, events }">
                      <input class="vs__search" :required="!para.Shift_Id" v-bind="attributes" v-on="events" />
                    </template>
                  </v-select>
                </div>
              </div>

              <div class="form-group row w-100">
                <label class="col-sm-1 col-form-label">{{ $t("MOP") }}</label>
                <div class="col-md-3">
                  <v-select name="MOP" label="MOP" @input="updateMOP" :value="para.MOP"
                    :reduce="(moplist) => moplist.MOP" :options="moplist">
                    <template #search="{ attributes, events }">
                      <input class="vs__search" v-bind="attributes" v-on="events" />
                    </template>
                  </v-select>
                </div>
                <div class="offset-md-7 col-md-1">
                  <vue-button-spinner class="btn btn-primary btn-block btn-sm" :isLoading="tableLoading"
                    :disabled="tableLoading">
                    <template v-if="!tableLoading">{{ $t("Go") }}</template>
                    <template v-if="tableLoading">{{ $t("Wait...") }}</template>
                  </vue-button-spinner>
                </div>
              </div>

              <div class="form-group row w-100">
                <label class="col-sm-1 col-form-label">{{ $t("Order_No") }}</label>
                <div class="col-md-3">
                  <input name="proname" type="text" class="form-control" minlength="4" maxlength="11"
                    v-model="ordernoinput" />
                </div>
                <div class="col-md-1">
                  <input type="button" value="Search" class="btn btn-primary btn-block btn-sm" @click="SearchOrder">
                </div>
                <div class="offset-md-6 col-md-1">
                  <download-excel :data="excel" name="TransactionReport.xls">
                    <input type="button" class="btn btn-block btn-sm btn-success" value="XLS"
                      :disabled="transactions.data == 0" />
                  </download-excel>
                </div>
              </div>
            </div>
          </div>

          <div class="form-group row">
            <pagination v-if="!tableLoading" :data="Object.assign({}, transactions)"
              @pagination-change-page="submitForm" :limit="2">
            </pagination>
            <div class="table-responsive"
              :style="(transactions.data.length > 0) ? { maxHeight: '650px', overflowY: 'auto' } : {}">
              <table id="table1"
                class="table table-bordered datatable_fake_class table-striped table-hover table-sm text-center"
                style="color: #194894">
                <thead>
                  <tr>
                    <th>{{ $t("Plant_Code") }}</th>
                    <th>{{ $t("Trx_Id") }}</th>
                    <th>{{ $t("Trx_Date") }}</th>
                    <th>{{ $t("Pump_No") }}</th>
                    <th>{{ $t("Nozzle_No") }}</th>
                    <th>{{ $t("Product_Name") }}</th>
                    <th>{{ $t("Volume") }}</th>
                    <th>{{ $t("Amount") }}</th>
                    <th>{{ $t("Price") }}</th>
                    <th>{{ $t("Start_Tot.") }}</th>
                    <th>{{ $t("End_Tot.") }}</th>
                    <th>{{ $t("MOP") }}</th>
                    <th>{{ $t("Mobile_No") }}</th>
                    <th>{{ $t("Vehicle_No") }}</th>
                    <th>{{ $t("Tag_Id") }}</th>
                    <th>{{ $t("Order_No") }}</th>
                    <th>{{ $t("Order_Qty") }}</th>
                    <th>{{ $t("Driver_Name") }}</th>
                    <th>{{ $t("Cust._No") }}</th>
                    <th>{{ $t("Cust._Name") }}</th>
                    <th>{{ $t("DSM_Name") }}</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-if="tableLoading">
                    <td colspan="25"><strong>{{ $t("Loading_data...") }} </strong></td>
                  </tr>
                  <tr v-else-if="transactions.data.length == 0">
                    <td colspan="25" align="center" style="background-color: #efefef;">({{ $t("No_Data") }})
                    </td>
                  </tr>
                  <tr v-else v-for="(data, index) in transactions.data">
                    <td>{{ data.Site_Id }}</td>
                    <td class="text-nowrap">{{ data.Transaction_Id }}</td>
                    <td class="text-nowrap">{{ data.Transaction_Date }}</td>
                    <td>{{ data.Pump_No }}</td>
                    <td>{{ data.Nozzle_No }}</td>
                    <td>{{ data.Product_Name }}</td>
                    <!-- <td>{{ data.Volume }}</td> -->
                    <td>{{ isNaN(parseFloat(data.Volume)) ? '' :
                      parseFloat(data.Volume).toLocaleString('en-US', {
                        minimumFractionDigits: 2, maximumFractionDigits: 2
                      }) }}</td>
                    <td>{{ Number(data.Amount).toLocaleString() }}</td>
                    <td>{{ data.Unit_Price }}</td>
                    <td>{{ data.Start_Totalizer }}</td>
                    <td>{{ data.End_Totalizer }}</td>
                    <td>{{ data.MOP }}</td>
                    <td>{{ data.Mobile_No }}</td>
                    <td>{{ data.Vehicle_No }}</td>
                    <td>{{ data.Tag_Id }}</td>
                    <td class="text-nowrap">{{ data.Depo_No }}</td>
                    <!-- <td>{{ data.Odometer }}</td> -->
                    <td>{{ isNaN(parseFloat(data.Odometer)) ? '' :
                      parseFloat(data.Odometer).toLocaleString('en-US', {
                        minimumFractionDigits: 2, maximumFractionDigits: 2
                      }) }}</td>
                    <td>{{ data.Driver_Id }}</td>
                    <td>{{ data.Route_Id }}</td>
                    <td>{{ data.Route_Id3 }}</td>
                    <td class="text-nowrap">{{ data.Route_Id2 }}</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </form>
        <!-- transactions Summary Here -->
        <!-- <datatable v-if="!loading" v-bind="$data" /> -->
        <!-- laravel pagination -->

        <!-- <div v-if="!loading" class="table-responsive" style=" height: 500px; overflow: auto;">
          <datatable v-if="!loading" v-bind="$data" :data="transactions.data" />
        </div> -->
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
      ordernoinput: null,
      page_head: {
        name: "Transaction Report",
      },
      options: {
        format: "YYYY-MM-DD", // 24hours
        useCurrent: true,
        // format: "YYYY-MM-DD hh:mm", // 12hours
      },
      tblClass: "table-bordered table-striped table-hover table-sm",
      tblStyle: "color:#194894",
      // pageSizeOptions: [5, 10, 15, 20],
      columns: [
        { title: "PlantCode", field: "Site_Id" },
        { title: "Trx Id", field: "Transaction_Id" },
        { title: "Trx Date", field: "Transaction_Date" },
        { title: "Pump No", field: "Pump_No" },
        { title: "Nozzle No", field: "Nozzle_No" },
        { title: "Product Name", field: "Product_Name" },
        { title: "Volume", field: "Volume" },
        { title: "Amount", field: "Amount" },
        { title: "Price", field: "Unit_Price" },
        { title: "Start Tot.", field: "Start_Totalizer" },
        { title: "End Tot.", field: "End_Totalizer" },
        { title: "MOP", field: "MOP" },
        { title: "Mobile No", field: "Mobile_No" },
        { title: "Vehicle No", field: "Vehicle_No" },
        // { title: "HOS Rcv Date", field: "ReceivedDate" },
        { title: "Tag Id", field: "Tag_Id" },
        { title: "Order No", field: "Depo_No" },
        { title: "Order Qty", field: "Odometer" },
        { title: "Driver Name", field: "Driver_Id" },
        { title: "Cust. No", field: "Route_Id" },
        { title: "Cust. Name", field: "Route_Id3" },
        { title: "DSM Name", field: "Route_Id2" }
      ],
      data: [],
      total: 0,
      query: {},
      Pagination: false,
      HeaderSettings: false,
      page: 1,
      headerprops: {
        headername: "Transactions Report",
        issummary: true,
        isadd_icon: false,
        isrestore_icon: false,
      },
    };
  },
  // watch: {
  //     query: {
  //         handler(query) {
  //             this.handleQueryChange(query).then(({ rows, total }) => {
  //                 this.data = rows;
  //                 this.total = total;
  //             });
  //         },
  //         deep: true
  //     }
  // },
  created() {
    if (!this.transactions.data) this.transactions.data = [];
    this.fetchsitedata()
      .then(() => { })
      .catch((error) => {
        this.$awn.warning(error);
        this.$router.push({ name: "unauthorize" });
      });
  },
  destroyed() {
    this.resetstate();
  },
  computed: {
    ...mapGetters("TransactionsIndex", [
      "formLoading",
      "tableLoading",
      "para",
      "site",
      "shiftlist",
      "moplist",
      "transactions",
      "excel"
    ]),
  },
  methods: {
    ...mapActions("TransactionsIndex", [
      "resetstate",
      "fetchsitedata",
      "fetchdata",
      "setSdate",
      "setEdate",
      "setSiteId",
      "setShiftId",
      "setMOP",
      "SearchTransactionByOrder"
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
    updateShift(value) {
      this.setShiftId(value);
    },
    updateMOP(value) {
      this.setMOP(value);
    },
    submitForm(page) {
      if (typeof page === "undefined") {
        page = 1;
      }
      this.fetchdata(page);
    },
    SearchOrder() {
      var orderno = this.ordernoinput;
      if (orderno == null) {
        return this.$awn.warning('Please Enter OrderNo First');
      }
      this.SearchTransactionByOrder(orderno);
    }
    // handleQueryChange(query) {
    //     let rows = this.transactions;
    //     query = purify(query);
    //     const { limit = 10, offset = 0, sort = "", order = "" } = query;
    //     if (sort) {
    //         rows = orderBy(rows, sort, order);
    //     }
    //     const res = {
    //         rows: rows.slice(offset, offset + limit),
    //         total: rows.length
    //     };
    //     return Promise.resolve(purify(res));
    // }
  },
};
</script>
