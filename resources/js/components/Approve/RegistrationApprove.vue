<template>
  <div class="container-fluid">
    <main-header :page_header="page_head.name" />
    <div class="card">
      <cardheader-component :headerprops="headerprops"></cardheader-component>
      <div class="card-body">
        <loadingoverlay-component v-if="loading" />

        <div class="table-responsive" :style="recordlist.length > 0 ? { maxHeight: '650px', overflowY: 'auto' } : {}">
          <table class="table table-bordered table-striped table-hover table-sm text-center" style="color: #194894">
            <thead>
              <tr style="position: sticky; top: 0; background: white;">
                <th>{{ $t("Actions") }}</th>
                <th>{{ $t("Photo_View") }}</th>
                <th>{{ $t("Name") }}</th>
                <th>{{ $t("Email") }}</th>
                <th>{{ $t("phone") }}</th>
                <th>{{ $t("address") }}</th>
                <th>{{ $t("division_code") }}</th>
                <th>{{ $t("currency_type") }}</th>
                <th>{{ $t("company_registration_no") }}</th>
                <th>{{ $t("Type") }}</th>
                <th>{{ $t("Created_Date") }}</th>
                <th>{{ $t("Status") }}</th>
                <th>{{ $t("Reject") }}</th>
              </tr>
            </thead>
            <tbody>
              <tr v-if="tableLoading">
                <td colspan="13"><strong>{{ $t("Loading_data...") }}</strong></td>
              </tr>
              <tr v-else-if="recordlist.length === 0">
                <td colspan="13" style="background-color: #efefef;">({{ $t("No_Data") }})</td>
              </tr>
              <tr v-else v-for="(row, index) in recordlist" :key="index">
                <!-- <td>
                  <button class="btn btn-sm btn-success mr-1" @click="ApproveFinance(row)">
                    {{ $t("Approve") }}
                  </button>
                  <button class="btn btn-sm btn-danger" @click="RejectFinance(row)">
                    {{ $t("Reject") }}
                  </button>
                </td> -->
                <td> <button class="btn btn-sm btn-success mr-1" @click="ApproveFinance(row)">
                    {{ $t("Approve") }}
                  </button></td>
                <td>
                  <!-- <button class="btn btn-sm btn-primary" @click="viewImages(row)">
                    {{ $t("View") }}
                  </button> -->
                  <button class="btn btn-sm btn-primary" @click="openModal(row)">
                    {{ $t("View") }}
                  </button>
                </td>
                <td>{{ row.UserName }}</td>
                <td>{{ row.UserEmail }}</td>
                <td>{{ row.Userphone }}</td>
                <td>{{ row.Useraddress }}</td>
                <td>{{ row.Usercountry }}</td>
                <td>{{ row.Usercurrency }}</td>
                <td>{{ row.Usercompany_registration_no }}</td>
                <td>{{ row.Cust_Type }}</td>
                <td>{{ row.Create_Date }}</td>
                <td :class="row.Isapprove == 0 ? 'text-danger' : row.Isapprove == 1 ? 'text-primary' : 'text-success'">
                  {{ row.Isapprove == 0 ? 'Pending' : row.Isapprove == 1 && row.Cust_Type == 'WEB' ? 'DocumentUploaded'
                    : row.Isapprove == 1 && row.Cust_Type == 'APP' ? 'RegistrationDone' : 'Approved' }}
                </td>
                <td> <i class="fas fa-fw fa-times text-danger" @click="RejectFinance(row)"
                    style="cursor: pointer; font-size: 1.2rem;" data-bs-toggle="tooltip" data-bs-placement="top"
                    title="Tap to Reject Registration"></i></td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Documents Modal -->
        <div class="modal fade" id="docPreviewModal" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Uploaded Documents</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" @click="CloseEvent()">
                  <span aria-hidden="true">&times;</span>
                </button>

              </div>

              <div class="modal-body">
                <!-- Show image preview -->
                <div class="form-group row">
                  <div v-for="(item, index) in modalData" :key="index" class="col-md-4 text-center mb-3">
                    <a :href="item.url" target="_blank">
                      <img :src="item.url" class="img-fluid" :alt="item.category" />
                    </a>
                    <small style="text-transform: uppercase;"><strong>{{ item.category }}</strong></small>
                  </div>
                </div>


              </div>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { mapGetters, mapActions } from "vuex";

export default {
  data() {
    return {
      modalData: '',
      page_head: {
        name: this.$t("Registration_Approve"),
      },
      headerprops: {
        headername: this.$t("Registration_Approve"),
        issummary: true,
        isadd_icon: false,
        isrestore_icon: false,
      },
      tableLoading: false,
    };
  },
  created() {
    this.fetchdata().catch(error => {
      this.$awn.warning(error);
      this.$router.push({ name: "unauthorize" });
    });
  },
  beforeDestroy() {
    this.resetstate();
  },
  computed: {
    ...mapGetters("RegistrationApprove", ["loading", "newregistration"]),
    recordlist() {
      return this.newregistration || [];
    },
  },
  methods: {
    ...mapActions("RegistrationApprove", ["resetstate", "fetchdata", "ApproveRegistration", "RejectRegistration"]),

    ApproveFinance(row) {
      this.$swal({
        title: this.$t("Are_you_sure_?"),
        html: `${this.$t("Do_You_Want_to_Approve_New_Registration?")}<br><strong>${row.UserName}</strong><br><strong>${row.Userphone}</strong>`,
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: this.$t("Yes_Approve"),
        cancelButtonText: this.$t("Cancel"),
        reverseButtons: true,
      }).then((result) => {
        if (result.value == true) {
          this.ApproveRegistration(row)
            .then((response) => {
              if (response.status == 200) {
                this.$awn.success(response.data.message);
                // this.$router.push({ name: "customer.edit", params:{id: response.savecustomer.id}  });

                this.$router.push({
                  name: "customer.edit",
                  params: { id: this.EncodeValue(response.data.savecustomer.id) }
                });

                this.fetchdata();
              } else {
                this.$awn.warning(response.message);
              }
            })
            .catch((error) => {
              console.error(error);
              this.$awn.warning("Failed to Approve Registration.");
            });
        }
      });
    },

    RejectFinance(row) {
      this.$swal({
        title: this.$t("Are_you_sure_?"),
        html: `${this.$t("Do_You_Want_to_Reject_New_Registration?")}<br><strong>${row.UserName}</strong><br><strong>${row.Userphone}</strong>`,
        icon: "error",
        showCancelButton: true,
        confirmButtonText: this.$t("Yes_Reject"),
        // cancelButtonText: this.$t("Cancel"),
        reverseButtons: true,
      }).then((result) => {
        if (result.value == true) {
          this.RejectRegistration(row)
            .then((response) => {
              if (response.status == 200) {
                this.$awn.success(response.message);
                this.fetchdata();
              } else {
                this.$awn.warning(response.message);
              }
            })
            .catch((error) => {
              console.error(error);
              this.$awn.warning("Failed to Approve Registration.");
            });
        }
      });
    },

    //Temp not in use(alternative is in use)(21082025)
    viewImages(row) {
      try {

        const extraData = JSON.parse(row.Cust_Json2);
        const allImages = [];

        // Define the keys that hold image arrays
        const imageKeys = [
          'Bankimage',
          'Addressimage',
          'Activitiesimage',
          'Incorporationimage',
          'Identificationimage'
        ];

        if (extraData == null) return this.$awn.info(this.$t("No Images Found"));
        // Collect image paths with their category and name
        imageKeys.forEach((key) => {
          if (extraData[key] && Array.isArray(extraData[key])) {
            extraData[key].forEach((imgPath) => {
              allImages.push({
                category: key,
                name: imgPath.split('/').pop(),
                url: `/${imgPath}`,
              });
            });
          }
        });

        if (allImages.length > 0) {
          // Build HTML for SweetAlert2
          let htmlContent = allImages
            .map(
              (img) => `
            <div style="margin-bottom: 20px; text-align: center;">
              <h5 style="margin-bottom: 5px;">${img.category}</h5>
              <img src="${img.url}" alt="${img.name}" style="max-width: 100%; max-height: 300px; border-radius: 6px; border: 1px solid #ccc;" />
              <p style="margin-top: 5px; font-size: 14px; color: #333;">${img.name}</p>
            </div>
          `
            )
            .join("");

          // Show in SweetAlert2
          this.$swal.fire({
            title: this.$t("Uploaded_Images"),
            html: `<div style="max-height: 70vh; overflow-y: auto;">${htmlContent}</div>`,
            width: '70%',
            confirmButtonText: this.$t("Close"),
          });
        } else {
          this.$awn.info(this.$t("No Images Found"));
        }
      } catch (error) {
        console.error("Error parsing Extra JSON or displaying images", error);
        this.$awn.warning(this.$t("Invalid Image Data"));
      }
    },
    //Encode the value
    EncodeValue(val) {
      return btoa(val);
    },
    //in use (21082025)
    openModal(row) {
      try {
        const allImages = [];
        const extraData = JSON.parse(row.Cust_Json2);
        // Define the keys that hold image arrays
        const imageKeys = [
          'Bankimage',
          'Addressimage',
          'Activitiesimage',
          'Incorporationimage',
          'Identificationimage'
        ];

        if (extraData == null) return this.$awn.info(this.$t("No Images Found"));
        // Collect image paths with their category and name
        imageKeys.forEach((key) => {
          if (extraData[key] && Array.isArray(extraData[key])) {
            extraData[key].forEach((imgPath) => {
              allImages.push({
                category: key,
                name: imgPath.split('/').pop(),
                url: `/${imgPath}`,
              });
            });
          }
        });
        this.modalData = allImages;
      } catch (e) {
        console.error("Invalid JSON", e);
        this.modalData = {};
      }
      $('#docPreviewModal').modal('show');
    },
    CloseEvent() {
      $('#docPreviewModal').modal('hide');
    }

  }
};

</script>

<style scoped>
.table td,
.table th {
  vertical-align: middle;
}
</style>
