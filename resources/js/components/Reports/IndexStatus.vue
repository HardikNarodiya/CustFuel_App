<template>
  <div class="container-fluid">
    <main-header :page_header="page_head.name" />
    <div class="card">
      <!-- <loadingoverlay-component v-if="loadingstatus"></loadingoverlay-component> -->
      <!-- Header of the page Apply cardprops details -->
      <cardheader-component :headerprops="headerprops"></cardheader-component>
      <div class="card-body">
        <!-- Full screen loader -->
        <!-- <loadingoverlay-component v-if="loading"></loadingoverlay-component> -->
        <!-- Simple loader -->
        <!-- <loadingtable-component v-if="loading"></loadingtable-component> -->
        <!-- Status Summary Here -->

        <!-- <datatable
                    v-if="!loading"
                    v-bind="$data"
                    :data="dupumpstatus"
                /> -->
        <h6>{{ $t("Plant_Code") }}- <span class="text-danger"> <strong>{{ siteid }}</strong></span></h6>

        <div class="table-responsive">
          <table id="table1" class="table table-striped table-hover table-bordered table-sm" style="color: #194894">
            <thead>
              <tr>
                <th>{{ $t("Device_Type") }}</th>
                <th>{{ $t("Status") }}</th>
                <th>{{ $t("Description") }}</th>
              </tr>
            </thead>
            <tbody>
              <tr v-if="loadingstatus">
                <td colspan="14" align="center"><strong> {{ $t("Loading_data...") }}</strong></td>
              </tr>
              <tr v-else-if="devicestatus.length == 0">
                <td colspan="14" align="center" style="background-color: #efefef;">({{ $t("No_Data") }})
                </td>
              </tr>
              <tr v-else v-for="data in devicestatus" :key="data.id">
                <td>{{ data.Device_Type }}</td>
                <td :class="data.Status_Class">
                  <strong>{{ data.Status }}</strong>
                </td>
                <td>{{ data.Description }}</td>
              </tr>
            </tbody>
          </table>
        </div>

        <table id="table1" class="table table-bordered table-sm" style="color: #194894">
          <thead>
            <tr>
              <th colspan="2">#</th>
              <th>{{ $t("Tank") }}</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="tankstatus.length == 0">
              <td colspan="5" align="center" style="background-color: #efefef;"> ({{ $t("No_Data") }}) </td>
            </tr>
            <tr v-for="data in tankstatus" :key="data.Tank_No">
              <td>
                <span> {{ $t("Tank_No") }} :</span>
                <b>{{ data.Tank_No }}</b> &nbsp; <br />
                <span>{{ $t("Date") }} &nbsp; &nbsp; &nbsp; :</span> {{ data.Inventory_Date
                }}<br />
                <samp>{{ $t("Volume") }} :</samp> {{ data.Volume }} Ltr <br />
                <span>{{ $t("Height") }} &nbsp; &nbsp;:</span> {{ data.Height }} mm <br />
                <span>{{ $t("Product") }} &nbsp; &nbsp;:</span> {{ data.Product }} <br />
              </td>
              <td>
                <span>{{ $t("Temperature") }} &nbsp;: </span> {{ data.Temperature }} &#8451;
                <br />
                <span>{{ $t("Capacity") }} &nbsp; &nbsp; &nbsp; &nbsp;: </span>{{ data.Capacity }} <br />
                <span> {{ $t("Ullage") }} &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;: </span>
                {{ data.Ullage }} Ltr<br />
                <span>{{ $t("Water") }} &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;: </span>
                {{ data.Water }} mm <br />
              </td>
              <!-- <td class="text-success">
                {{ data.Volume }}
              </td>
              <td>
                {{ data.Capacity }}
              </td>
              <td>{{ data.Tank_No }}</td> -->
              <td style="width: 30%">
                <div class="row">
                  <div class="container" style="padding-left: 44.5px; margin-top: 10px">
                    <div class="progress progress-bar-vertical">
                      <!-- <progress max="100" value="95">95%</progress> -->
                      <div class="progress-bar" role="progressbar" :aria-valuenow="data.Percent1" aria-valuemin="0"
                        aria-valuemax="100" :style="data.Percent"></div>
                    </div>
                  </div>
                  <img src="/images/tankstatus.gif" style="margin-left: 42px; margin-top: -106px" />
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script>
import { mapGetters, mapActions } from "vuex";
// import TankStatus from "../Extra/Table/TankstatusComponent.vue";

export default {
  data() {
    return {
      page_head: {
        name: this.$t("Device_Status"),
      },
      item: 20,
      tblClass: "table-bordered",
      tblStyle: "color:#194894",
      columns: [
        { title: "Device Type111", field: "Device_Type" },
        { title: "Status", field: "Status" },
        { title: "Description", field: "Description" },
      ],
      total: 0,
      summary: {},
      query: {},
      Pagination: false,
      HeaderSettings: false,
      headerprops: {
        headername: this.$t("Device_Status"),
        issummary: false,
        isadd_icon: false,
        add_icon: "fa fa-plus",
        add_route: "user.create",
        add_title: "Add User",
        isrestore_icon: false,
      },
    };
  },
  created() {
    this.fetchstatusdata(this.DecodeValue(this.$route.params.id));
  },
  destroyed() {
    this.resetstate();
  },
  computed: {
    ...mapGetters("SiteStatusIndex", [
      "loadingstatus",
      "devicestatus",
      "siteid",
      "tankstatus",
      "tableLoading",
    ]),
  },
  methods: {
    ...mapActions("SiteStatusIndex", ["resetstate", "fetchstatusdata"]),
    getVariantType: function (item) {
      if (item > 50) {
        return "success";
      } else if (item > 30) {
        return "warning";
      } else if (item > 10) {
        return "danger";
      }
      return "";
    },
    //Decode the vlaue
    DecodeValue(val) {
      //Decode the value
      return atob(val);
    },
  },
};
</script>
<style scoped>
.container {
  margin-top: 10px;
}

.progress-bar-vertical {
  /* top: 17px; */
  width: 221px;
  min-height: 91px;
  display: flex;
  align-items: flex-end;
  margin-right: 20px;
  float: left;
  margin-top: 4px;
  /* position:absolute; */
}

.progress-bar-vertical .progress-bar {
  width: 100%;
  height: 0;
  -webkit-transition: height 0.6s ease;
  -o-transition: height 0.6s ease;
  transition: height 0.6s ease;
  /* position: absolute; */
}
</style>
