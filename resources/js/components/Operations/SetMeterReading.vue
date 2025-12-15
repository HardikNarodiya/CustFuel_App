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
            <div class="form-group row">
              <label class="col-sm-1 col-form-label">RO Code</label>
              <div class="col-md-3">
                <v-select
                  name="Site_Id"
                  label="Site_Name"
                  @input="updateSite"
                  :value="para.Site_Id"
                  :reduce="(Site_Id) => Site_Id.Site_Id"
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
              <label class="col-sm-1 col-form-label">Date</label>
              <div class="col-md-3">
                <date-picker
                  id="Start_Date"
                  :value="para.Start_Date"
                  @input="updateSdate"
                  :config="options"
                  required
                  autocomplete="off"
                ></date-picker>
              </div>
              <label class="col-sm-1 col-form-label">Shift</label>
              <div class="col-md-3">
                <v-select
                  name="Shift_Id"
                  label="mod_shift_id"
                  :value="para.Shift_Id"
                  @input="updateshift"
                  :reduce="(Shift_Id) => Shift_Id"
                  :options="shiftlist"
                >
                  <template #search="{ attributes, events }">
                    <input
                      class="vs__search"
                      :required="!para.Shift_Id"
                      v-bind="attributes"
                      v-on="events"
                    />
                  </template>
                </v-select>
              </div>
            </div>
            <div class="form-group row">
              <div class="col-md-1">
                <!-- <download-excel :data="excel" name="ShiftDataReport.xls">
                                    <input type="button" class="btn btn-block btn-sm btn-success" value="XLS"
                                        :disabled="recordlist.length == 0" />
                                </download-excel> -->
              </div>
              <div class="offset-md-10 col-md-1">
                <vue-button-spinner
                  class="btn btn-primary btn-block btn-sm"
                  :isLoading="loading"
                  :disabled="loading"
                >
                  <template v-if="!loading">Go</template>
                  <template v-if="loading">Wait...</template>
                </vue-button-spinner>
              </div>
            </div>
          </div>

          <div class="form-group row">
        <div class="col-md-6">
          <label for="Pump_Reading" class="text-danger"
            ><strong>Pump Reading</strong></label
          >
          <div class="table-responsive">
            <table
              class="table table-bordered datatable_fake_class table-striped table-hover table-sm"
              style="color: #194894"
            >
              <thead>
                <tr>
                  <th>Pump No</th>
                  <th>Nozzle No</th>
                  <th>Open Reading</th>
                  <th>Close Reading</th>
                </tr>
              </thead>
              <tbody>
                <tr v-if="PumpReading.length == 0">
                  <td
                    colspan="12"
                    align="center"
                    style="background-color: #efefef"
                  >
                    (No Data)
                  </td>
                </tr>

                <tr v-for="(row, index) in PumpReading" :key="index">
                  <td>{{ row.Pump_No }}</td>
                  <td>{{ row.Nozzle_No }}</td>
                  <td>{{ row.Start_Totalizer }}</td>
                  <td>
                    <!-- style="background-color: #d78f8c8a;"  -->
                    <input
                      type="text"
                      :value="PumpReading[index].End_Totalizer"
                      maxlength="12"
                      @keypress="isNumber($event)"
                      @input="updatepumpEndTotvalue(index, $event)"
                      placeholder="Enter End Totalizer"
                      class="form-control"
                      Required
                      :readonly="row.isReadonly"
                    />
                  </td>
                  <!-- <td>{{ row.End_Totalizer }}</td> -->
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <div class="col-md-6">
          <label for="Tank_Reading" class="text-danger"
            ><strong>Tank Reading</strong></label
          >
          <div class="table-responsive">
            <table
              class="table table-bordered datatable_fake_class table-striped table-hover table-sm"
              style="color: #194894"
            >
              <thead>
                <tr>
                  <th>Tank No</th>
                  <th>Start Volume</th>
                  <th>End Volume</th>
                </tr>
              </thead>
              <tbody>
                <tr v-if="TankReading.length == 0">
                  <td
                    colspan="12"
                    align="center"
                    style="background-color: #efefef"
                  >
                    (No Data)
                  </td>
                </tr>
                <tr v-for="(row, index) in TankReading" :key="index">
                  <td>{{ row.tankNo }}</td>
                  <td>{{ row.StartVolume }}</td>
                  <!-- <td>{{ row.EndVolume }}</td> -->
                  <td>
                    <input
                      type="text"
                      :value="TankReading[index].EndVolume"
                      maxlength="12"
                      @keypress="isNumber($event)"
                      @input="updateTankEndVolvalue(index, $event)"
                      placeholder="Enter End Volume"
                      class="form-control"
                      Required
                      :readonly="row.isReadonly"
                    />
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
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
        name: "Shift Data Report",
      },
      headerprops: {
        headername: "Shift Data Report",
        issummary: false,
      },

      footerprops: {
        isfooter: true,
        submitclass: "btn btn-success btn-block",
        submitname: "Set",
      },
    };
  },
  watch: {
    "para.Start_Date"(newDate) {
      this.updateShiftOptions();
    },
  },
  created() {
    // this.fetchdevisiondata()
    this.fetchsitedata()
      .then(() => {})
      .catch((error) => {
        this.$awn.warning(error);
        this.$router.push({ name: "unauthorize" });
      });
  },
  destroyed() {
    this.resetstate();
  },
  computed: {
    ...mapGetters("SetMeterReadingIndex", [
      "loading",
      "para",
      "site",
      "excel",
      "shiftlist",
      "recordlist",
      "PumpReading",
      "TankReading",
    ]),
  },
  methods: {
    ...mapActions("SetMeterReadingIndex", [
      "resetstate",
      "fetchsitedata",
      "updateShiftOptions",
      "FetchShiftData",
      "setSiteId",
      "setSdate",
      "setShiftId",
      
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
    submitForm() {
      this.FetchShiftData().then(() => {});
    },
    ViewImagePopup() {
      // Show the modal
      $("#viewimage").modal("show");
    },
    handleImageError(event) {
      event.target.src = "/images/No_Image.jpg";
    },
    
  },
};
</script>
<style>
.imagesize {
  margin: 0 12px 12px 0;
  float: left;
  height: 150px;
  width: 200px;
}
</style>