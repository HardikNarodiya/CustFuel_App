<template>
  <div class="container-fluid">
    <main-header :page_header="page_head.name" />
    <div class="card">
      <!-- Header of the page Apply cardprops details -->
      <cardheader-component :headerprops="headerprops"></cardheader-component>
      <!-- <form @submit.prevent="submitform" class="form-horizontal"> -->
      <div class="card-body">
        <!-- Full screen loader -->
        <!-- <loadingoverlay-component v-if="loading"></loadingoverlay-component> -->

        <!-- Simple loader -->
        <!-- <loadingtable-component v-if="loading"></loadingtable-component> -->
        <!-- Simple type text input form -->
        <inputtext-component :inputprops="inputTransporter" :value="para.Transporter"
          :action="updatetransporter"></inputtext-component>
        <inputtext-component :inputprops="inputDriver" :value="para.Driver"
          :action="updatedriver"></inputtext-component>
        <inputtext-component :inputprops="inputTruckNumber" :value="para.TruckNumber"
          :action="updatetrucknumber"></inputtext-component>
        <!-- <inputtext-component :inputprops="inputLoadedPort" :value="para.LoadedPort"
          :action="updateloadedport"></inputtext-component> -->
        <div class="form-group row">
          <label class="col-sm-2 col-form-label">{{ $t("Loaded_Port") }}</label>
          <div class="col-sm-2">
            <v-select name="loadedport" label="Para_Value" :value="para.LoadedPort"
              :reduce="loadedport => loadedport.Para_Value" :options="loadedportlist" @input="updateloadedport">
              <template #search="{ attributes, events }">
                <input class="vs__search" :required="!para.LoadedPort" v-bind="attributes" v-on="events" />
              </template>
            </v-select>
          </div>
        </div>

        <div class="box border p-4 position-relative">
          <div v-if="formLoading" class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
            style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
            <i class="fa fa-refresh mr-3 mr-3" :class="{ 'fa-spin': formLoading }"></i>
            <strong>{{ $t("Please_Wait...") }}</strong>
          </div>
          <div class="form-group row">
            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
              {{ $t("Plant_Code") }}</label><!--Rocode-->
            <div class="col-sm-2">
              <!-- dropdownn here for sitelist-->
              <v-select name="site" label="Site_Name" :value="para.Site_Id"
                :reduce="(site) => ({ Sid: site.id, Site_Id: site.Site_Id, Site_Name: site.Site_Nm })"
                :options="sitelist" @input="updateSite">
                <template #search="{ attributes, events }">
                  <input class="vs__search" :required="!para.Site_Id" v-bind="attributes" v-on="events" />
                </template>
              </v-select>
            </div>
            <div class="col">
              <inputtext-component :inputprops="inputDnote" :value="para.Dnote" :action="updatednote"
                class='col-sm-10'></inputtext-component>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>{{ $t("Product") }}</label>
            <div class="col-sm-2">
              <v-select name="Product" label="Product" :value="selectedProduct" :options="productlist"
                @input="updateProduct"></v-select>
            </div>
            <div class="col-sm-5">
              <input type="text" placeholder="Enter Quantity..." class="form-control" v-model="quantity"
                @keypress="isNumber($event)" />
            </div>
            <div class="col-sm-2" style="text-align: center;">
              <button type="button" class="btn btn-primary " @click="addTempData">{{ $t("Add") }}</button>
            </div>
          </div>
        </div>
        <div>&nbsp;</div>
        <div class=" col">
          <button type="button" class="btn btn-primary  float-right col-md-" @click="SaveData"
            :disabled="tableLoading">{{
              $t("SAVE") }}</button>
        </div>
      </div>


      <!-- <cardfooter-component :footerprops="footerprops"></cardfooter-component> -->
      <!-- </form> -->

      <!-- <div class="table-responsive">
        <datatable v-if="!loading" v-bind="$data" :data="goodsreceipt" />
      </div> -->
    </div>
    <!-- Display Temporary Data -->
    <div class="table-responsive mt-3">
      <table class="table table-bordered table-striped table-hover table-sm text-center" style="color: #194894">
        <thead>
          <tr>
            <th>{{ $t("Plant_Code") }}</th>
            <th>{{ $t("Plant_Name") }}</th>
            <th>{{ $t("Dnote_No.") }}</th>
            <th>{{ $t("Product") }}</th>
            <th>{{ $t("Quantity") }}</th>
            <th>{{ $t("Transporter") }}</th>
            <th>{{ $t("Driver") }}</th>
            <th>{{ $t("TruckNumber") }}</th>

          </tr>
        </thead>
        <tbody>
          <!-- <tr v-if="tempData.length == 0">
            <td colspan="15" align="center" style="background-color: #efefef;"> ({{ $t("No_Data") }}) </td>
          </tr>
          <tr v-for="(item, index) in tempData" :key="index"> -->

          <tr v-if="tableLoading">
            <td colspan="25"><strong>{{ $t("Loading_data...") }} </strong></td>
          </tr>
          <tr v-else-if="tempData.length == 0">
            <td colspan="25" align="center" style="background-color: #efefef;">({{ $t("No_Data") }})
            </td>
          </tr>
          <tr v-else v-for="(item, index) in tempData">
            <td>{{ item.Site_Id }}</td>
            <td>{{ item.Site_Name }}</td>
            <td>{{ item.Dnote }}</td>
            <td>{{ item.Product }}</td>
            <td>{{ item.Quantity }}</td>
            <td>{{ item.Transporter }}</td>
            <td>{{ item.Driver }}</td>
            <td>{{ item.TruckNumber }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>
<script>
import { mapGetters, mapActions } from "vuex";
export default {
  data() {
    return {
      quantity: "",
      petrolqty: "",
      dieselqty: "",
      selectedProduct: null, // To store the selected product
      tempData: [], // Array to hold temporary data
      page_head: {
        name: this.$t("Create_GoodsReceipt"),
      },
      headerprops: {
        headername: this.$t("GoodsReceipt_-_Create"),
        issummary: false,
      },
      footerprops: {
        isfooter: true,
        submitclass: "btn btn-success btn-block",
        submitname: "Save",
      },
      inputDnote: {
        label: this.$t("Dnote_No."),
        propertyname: "Dnoteno",
        placeholder: this.$t("Enter_Dnote_No_..."),
        required: "required"
      },
      inputTransporter: {
        label: this.$t("Transporter_Name"),
        propertyname: "Transporter",
        placeholder: this.$t("Enter_Transporter_Name"),
      },
      inputDriver: {
        label: this.$t("Driver_Name"),
        propertyname: "Driver",
        placeholder: this.$t("Enter_Driver_Name"),
      },
      inputTruckNumber: {
        label: this.$t("TruckNumber"),
        propertyname: "TruckNumber",
        placeholder: this.$t("Enter_TruckNumber"),
      },
      tblClass: "table-bordered",
      tblStyle: "color:#194894",
      data: [],
      total: 0,
      query: {},
      HeaderSettings: false,
      Pagination: false,
    };
  },
  created() {
    this.fetchsite();
    this.fetchloadingport();
    this.fetchdata();
  },
  destroyed() {
    this.resetstate();
  },
  computed: {
    ...mapGetters("GoodsReceiptIndex", [
      "loading",
      "formLoading",
      "tableLoading",
      "para",
      "sitelist",
      "loadedportlist",
      "goodsreceipt",
      "IsExistDenote",
      "productlist"
    ]),
  },
  methods: {
    ...mapActions("GoodsReceiptIndex", [
      "resetstate",
      "setdnote",
      "setdieselqty",
      "setpetrolqty",
      "settransporter",
      "setdriver",
      "settrucknumber",
      "setsite",
      "createdata",
      "fetchsite",
      "fetchdata",
      "resetdata",
      "setloadedport",
      "fetchloadingport",
      "findDonteNo"

    ]),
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
    updatednote(e) {
      this.setdnote(e.target.value);
    },
    updateSite(value) {
      this.selectedProduct = null;
      this.setsite(value);
    },
    updatetransporter(e) {
      this.settransporter(e.target.value);
    },
    updatedriver(e) {
      this.setdriver(e.target.value);
    },
    updatetrucknumber(e) {
      this.settrucknumber(e.target.value);
    },
    updateloadedport(value) {
      this.setloadedport(value);
    },
    updateProduct(value) {
      if (value != null) {
        this.selectedProduct = value.Product;
      } else {
        this.selectedProduct = null;
      }
    },
    async addTempData() {
      // Add the selected data to the temporary array
      if (this.para.Site_Id != null && this.para.Dnote != null && this.selectedProduct != null && this.quantity != null && this.para.Transporter != null && this.para.Driver != null && this.para.TruckNumber != null) {
        //Check Denoteno Exist or not        
        await this.findDonteNo(this.para.Dnote).then((response) => {
          if (!this.IsExistDenote) {
            //If Same DenoteNo not Found Than No add in temp array
            var data = {
              Site_Id: this.para.Site_Id,
              Site_Name: this.para.Site_Name,
              Dnote: this.para.Dnote,
              Product: this.selectedProduct,
              Quantity: this.quantity,
              Transporter: this.para.Transporter,
              Driver: this.para.Driver,
              TruckNumber: this.para.TruckNumber,
              LoadedPort: this.para.LoadedPort,
              Sid: this.para.Sid
            };
            this.tempData.push(data);
          } else {
            this.$awn.warning('Denote No is already Exist, Please try another one');
          }
        })
          .catch((error) => {
            this.$awn.warning(error);
          });

      } else {
        this.$awn.warning("Please add at least one item.");
      }
      this.resetdata();
      // Reset fields after adding
      this.selectedProduct = null;
      this.quantity = "";
      // this.para.Site_Id = null;
      // this.para.Dnote = null;


    },

    SaveData() {
      if (this.tempData.length === 0) {
        this.$awn.warning("Please add at least one item.");
        // alert("Please add at least one item.");
        return;
      }

      // Proceed with saving data if validation passes
      this.createdata({ tempData: this.tempData })
        .then((response) => {
          this.$awn.success(response.message);
          this.resetstate();
          this.tempData = []; // Clear temporary data
          this.fetchdata();
          this.fetchloadingport();
          this.fetchsite();
        })
        .catch((error) => {
          this.$awn.warning(error);
        });
    },

  },
};
</script>

<!-- <style>
.checkbox {
  /* height: 15px;
  width: 15px; */
}
</style> -->