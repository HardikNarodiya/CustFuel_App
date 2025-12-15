<template>
    <div class="container-fluid px-4">
        <main-header :page_header="page_head.name" />
        
        <!-- Order Form Card -->
        <div class="card shadow-sm border-0 mt-4">
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <form @submit.prevent="submitform" class="form-horizontal">
                <div class="card-body p-4">
                    <!-- Loading Overlay -->
                    <div v-if="formLoading"
                        class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                        style="background: rgba(255, 255, 255, 0.85); z-index: 10; top: 0; left: 0; border-radius: 0.25rem;">
                        <div class="text-center">
                            <i class="fa fa-refresh fa-spin mb-2" style="font-size: 1.5rem; color: #0056b3;"></i>
                            <strong class="d-block mt-2"> {{ $t("Please_Wait...") }}</strong>
                        </div>
                    </div>

                    <!-- Section 1: Basic Information -->
                    <div class="order-form-section mb-4">
                        <h5 class="section-title mb-3 pb-2 border-bottom">
                            <i class="fas fa-info-circle mr-2 text-primary"></i>{{ $t("Basic_Information") }}
                        </h5>

                        <!-- Customer Selection (Admin/Manager Only) -->
                        <div class="form-group row" v-if="UserRole.Role_Id == 1 || UserRole.Role_Id == 2">
                            <label class="col-sm-3 col-form-label font-weight-bold">
                                <span class="text-danger">*</span>{{ $t("Customer") }}
                            </label>
                            <div class="col-sm-9 col-md-6">
                                <v-select name="Cust_Id" label="Customer_Name" @input="updatecustomer" 
                                    :value="para.cus"
                                    :reduce="cus => cus" :options="customer" 
                                    :disabled="UserRole.Role_Id == 5 || UserRole.Role_Id == 7"
                                    class="form-control-custom">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!para.cus" v-bind="attributes"
                                            v-on="events" />
                                    </template>
                                </v-select>
                            </div>
                        </div>

                        <!-- Plant Code -->
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label font-weight-bold">
                                <span class="text-danger">*</span>{{ $t("Plant_Code") }}
                            </label>
                            <div class="col-sm-9 col-md-6">
                                <v-select name="Site_Id" label="Site_Name" @input="updatesite" 
                                    :value="para.Site_Id"
                                    :reduce="(Site_Id) => Site_Id.Site_Id" :options="sitelist"
                                    class="form-control-custom">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!para.Site_Id" v-bind="attributes"
                                            v-on="events" />
                                    </template>
                                </v-select>
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Product Information -->
                    <div class="order-form-section mb-4">
                        <h5 class="section-title mb-3 pb-2 border-bottom">
                            <i class="fas fa-box mr-2 text-primary"></i>{{ $t("Product_Information") }}
                        </h5>

                        <!-- Product Selection -->
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label font-weight-bold">
                                <span class="text-danger">*</span>{{ $t("Product") }}
                            </label>
                            <div class="col-sm-9 col-md-6">
                                <div class="product-selection">
                                    <div class="form-check" v-for="product in productlist" :key="product.Product_No">
                                        <input type="radio" class="form-check-input" :id="'product-' + product.Product_No"
                                            :value="product.Product_No" v-model="selectedProductNo"
                                            @change="updateproduct(product)" />
                                        <label class="form-check-label cursor-pointer" :for="'product-' + product.Product_No">
                                            {{ product.Product }}
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Quantity -->
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label font-weight-bold">
                                <span class="text-danger">*</span>{{ $t("Quantity") }}
                            </label>
                            <div class="col-sm-9 col-md-6">
                                <input name="Qty" type="text" class="form-control" :value="para.Qty" 
                                    @input="updateqty" placeholder="Enter Quantity" maxlength="10" 
                                    @keypress="isNumber($event)" required />
                            </div>
                        </div>

                        <!-- Customer Price Info -->
                        <div class="row">
                            <div class="col-sm-3"></div>
                            <div class="col-sm-9 col-md-6">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold small">{{ $t("Customer_Price") }}</label>
                                            <input name="custprice" type="text" class="form-control form-control-sm bg-light" 
                                                :value="para.Exchangecustprice"
                                                placeholder="Customer Price" disabled />
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold small">{{ $t("Customer_Amount") }}</label>
                                            <input name="custamt" type="text" class="form-control form-control-sm bg-light"
                                                :value="Number(para.Exchangecustamt).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })"
                                                placeholder="Customer Amount" disabled />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Additional Information -->
                    <div class="order-form-section mb-4">
                        <h5 class="section-title mb-3 pb-2 border-bottom">
                            <i class="fas fa-file-alt mr-2 text-primary"></i>{{ $t("Additional_Information") }}
                        </h5>

                        <!-- Reference No -->
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">{{ $t("Reference_No") }}</label>
                            <div class="col-sm-9 col-md-6">
                                <input name="Reference_No" type="text" class="form-control"
                                    placeholder="Enter Reference No" @input="updaterefno" maxlength="50"
                                    :value="para.Reference_No" />
                            </div>
                        </div>
                    </div>

                    <!-- Section 4: Vehicle & Driver Information -->
                    <div class="order-form-section mb-4">
                        <h5 class="section-title mb-3 pb-2 border-bottom">
                            <i class="fas fa-truck mr-2 text-primary"></i>{{ $t("Vehicle_Driver_Information") }}
                        </h5>

                        <!-- Vehicle Details Form -->
                        <div class="vehicle-form p-3 bg-light rounded mb-3">
                            <div class="row">
                                <!-- Vehicle Selection -->
                                <div class="col-md-4 mb-3">
                                    <label class="font-weight-bold">
                                        <span class="text-danger">*</span>{{ $t("Vehicle") }}
                                    </label>
                                    <v-select id="Vehicle_No" name="Vehicle_No" label="Vehicle_No"
                                        @input="updatevehicle" :value="para.Vehicle_No"
                                        :reduce="(Vehicle_No) => Vehicle_No" :options="vehicle"
                                        class="form-control-custom">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" v-bind="attributes" v-on="events" />
                                        </template>
                                    </v-select>
                                </div>

                                <!-- Driver Name Selection -->
                                <div class="col-md-4 mb-3">
                                    <label class="font-weight-bold">{{ $t("Driver_Name") }}</label>
                                    <v-select id="Driver_Name" name="Driver_Name" label="Driver_Name"
                                        @input="updatedriver" :value="para.Driver_Name" :reduce="(driver) => driver"
                                        :options="driver"
                                        class="form-control-custom">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" v-bind="attributes" v-on="events" />
                                        </template>
                                    </v-select>
                                </div>

                                <!-- Driver Number (Read-only) -->
                                <div class="col-md-4 mb-3">
                                    <label class="font-weight-bold">{{ $t("Driver_No") }}</label>
                                    <input id="Driver_No" name="Driver_No" type="text" class="form-control"
                                        placeholder="Driver No" @keypress="isNumber($event)" :value="para.Driver_No"
                                        maxlength="15" disabled />
                                </div>
                            </div>

                            <!-- Add Button -->
                            <div class="text-right">
                                <button type="button" class="btn btn-primary" @click="addTempData">
                                    <i class="fas fa-plus mr-2"></i>{{ $t("Add_Vehicle") }}
                                </button>
                            </div>
                        </div>

                        <!-- Added Vehicles Table -->
                        <div id="table_vehicle" class="table-responsive mt-3" v-if="tempData.length >= 1">
                            <table class="table table-hover table-sm table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-center" style="width: 50px;">{{ $t("Action") }}</th>
                                        <th>{{ $t("Vehicle_No") }}</th>
                                        <th>{{ $t("Driver_Name") }}</th>
                                        <th>{{ $t("Driver_No") }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(item, index) in tempData" :key="index" class="align-middle">
                                        <td class="text-center">
                                            <button type="button" class="btn btn-sm btn-danger"
                                                @click="RemoveVehicle(index)"
                                                data-bs-toggle="tooltip"
                                                data-bs-placement="top" 
                                                title="Remove vehicle">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                        <td>{{ item.Vehicle_No }}</td>
                                        <td>{{ item.Driver_Name }}</td>
                                        <td>{{ item.Driver_No }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="form-actions mt-5 d-flex gap-2 justify-content-end">
                        <button type="submit" class="btn btn-success btn-lg" :disabled="formLoading">
                            <i class="fas fa-check mr-2"></i>{{ $t("Create_Order") }}
                        </button>
                    </div>

                </div>
            </form>
        </div>

        <!-- Multiple Orders Upload Card -->
        <div class="card shadow-sm border-0 mt-4" v-if="UserRole.Role_Id == 1 || UserRole.Role_Id == 2 || UserRole.Role_Id == 5">
            <div class="card-header bg-gradient-primary border-0">
                <h5 class="card-title m-0 text-white mb-0">
                    <i class="fas fa-file-upload mr-2"></i>{{ headerprops2.headername }}
                </h5>
            </div>

            <div class="card-body p-4">
                <!-- Loading Overlay -->
                <div v-if="tableLoading"
                    class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                    style="background: rgba(255, 255, 255, 0.85); z-index: 10; top: 0; left: 0; border-radius: 0.25rem;">
                    <div class="text-center">
                        <i class="fa fa-refresh fa-spin mb-2" style="font-size: 1.5rem; color: #0056b3;"></i>
                        <strong class="d-block mt-2"> {{ $t("Please_Wait...") }}</strong>
                    </div>
                </div>

                <div class="row align-items-end">
                    <div class="col-md-4">
                        <label class="font-weight-bold mb-2">{{ $t("Upload_Order_File") }}</label>
                        <input type="file" class="form-control" @change="onOrderFileChange" accept=".csv,.xlsx,.ods,.xls"
                            ref="orderFileInput" />
                        <small class="form-text text-muted d-block mt-1">
                            {{ $t("Supported_Formats") }}: CSV, XLS, XLSX, ODS
                        </small>
                    </div>
                    <div class="col-md-4">
                        <button type="button" class="btn btn-primary w-100" :disabled="!orderFile" @click="uploadOrderFile">
                            <i class="fas fa-upload mr-2"></i>{{ $t("Upload_OrderFile") }}
                        </button>
                    </div>
                    <div class="col-md-4 text-right">
                        <a href="/Excel/Order_Excel.xls" class="btn btn-outline-success" download>
                            <i class="fas fa-download mr-2"></i>{{ $t("Download_Template") }}
                        </a>
                    </div>
                </div>

                <hr class="my-4">

                <div class="alert alert-info" role="alert">
                    <i class="fas fa-lightbulb mr-2"></i>
                    <strong>Tip:</strong> Use the template download to ensure your file has the correct format and headers.
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import { mapGetters, mapActions } from "vuex";
// import Status from "../Extra/Comp/TdOrderStatus.vue";
import Deletebutton from "../Extra/Table/DeletebuttonComponent.vue";
import * as XLSX from 'xlsx';

export default {
    data() {
        return {
            selectedProductNo: null,
            tempData: [], // Array to hold temporary data
            errors: "Please Pay First.",
            amount: "Your Final Amount is:",
            page_head: {
                name: this.$t("Create_Order"),
            },
            tblClass: "table-bordered",
            tblStyle: "color:#194894",
            columns: [
                {
                    title: this.$t("Action"),
                    tdComp: Deletebutton,
                    visible: true,
                    thClass: "text-center",
                    tdClass: "text-center",

                },
                { title: this.$t("Customer_Name"), field: "Customer_Name" },
                { title: this.$t("Order_Number"), field: "Order_No" },
                { title: this.$t("Product"), field: "Product_Name" },
                { title: this.$t("Quantity"), field: "Volume" },
                { title: this.$t("Vehicle_No"), field: "Vehicle_No" },
                { title: this.$t("Driver_Name"), field: "Driver_Name" },
                { title: this.$t("Driver_No"), field: "Driver_No" },
                { title: this.$t("Generate_Date"), field: "Create_Date" }
            ],
            total: 0,
            query: {},
            Pagination: false,
            HeaderSettings: false,
            headerprops: {
                headername: this.$t("Create_Order"),
                issummary: false
            },
            headerprops2: {
                headername: this.$t("Create_Multiple_Orders"),
                extra_icons: [
                    {
                        // icon: "fa fa-id-card",
                        // icon: "fas fa-file-excel fa-2x text-700",
                        icon: "fas fa-file-excel fa-2x",
                        downloadPath: "/Excel/Order_Excel.xls",
                        tooltip: this.$t("Download_Order_Excel"),
                    }
                ]
            },
            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: this.$t("Create_Order"),
                disabled: false
            },
            orderFile: null,
            orderfiledata: []
        };
    },
    watch: {
        formLoading(newVal) {
            this.footerprops.disabled = newVal;
        }
    },
    created() {
        this.resetstate();
        // this.fetchdata();
        this.fetchdata().then(() => {
            if (this.UserRole.Role_Id == 5 || this.UserRole.Role_Id == 7) {
                this.fetchvehicleBasedOnUser();
            }
        });
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("OrderIndex", [
            "loading",
            "formLoading",
            "tableLoading",
            // "Price",
            "para",
            "customer",
            "sitelist",
            "ordlist",
            "vehicle",
            "productlist",
            "driver",
            "UserRole"
        ]),
    },
    methods: {
        ...mapActions("OrderIndex", [
            "resetstate",
            "fetchdata",
            "fetchorddata",
            "setSiteId",
            "setcustomer",
            "setvehicle",
            "setdriver",
            "setordcust",
            "createorder",
            // "setname",
            // "setmobileno",
            "setproduct",
            "setrefno",
            "setproqty",
            "fetchvehicleBasedOnUser",
            "resetParaFields",
            // "fetchcustprice",
            "UploadOrderFile"
        ]),

        downloadFile(filePath) {
            const link = document.createElement('a');
            link.href = filePath;
            link.download = filePath.split('/').pop();
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        },
        updatesite(value) {
            this.setSiteId(value);
            this.selectedProductNo = null;
        },
        updatecustomer(value) {
            this.setcustomer(value);
            this.selectedProductNo = null;
            this.tempData = [];
        },
        updatevehicle(value) {
            this.setvehicle(value);
        },
        updatedriver(value) {
            this.setdriver(value);
        },
        updateproduct(value) {
            this.setproduct(value);
        },
        updateqty(e) {
            this.setproqty(e.target.value);
            // if (this.para.Site_Id != null && this.para.cus != null && this.para.Product != null && this.para.Qty != null) {
            //     var data = {
            //         Site_Id: this.para.Site_Id,
            //         Cust_Id: this.para.cus['Cust_Id'],
            //         Product: this.para.Product,
            //         Qty: this.para.Qty
            //     }
            //     this.fetchcustprice(data).then((response) => {
            //         if (response != "") {
            //             this.$awn.warning(response);
            //         }

            //     });
            // }

      },
      updaterefno(e) {
          this.setrefno(e.target.value);
      },
      fetchvehicleBasedOnUser() {
          if (this.UserRole.Role_Id == 5 || this.UserRole.Role_Id == 7) {
              let cus = this.customer[0];
              this.setcustomer(cus);
          }
      },
      addTempData() {
          // Add the selected data to the temporary array
          if (this.para.Site_Id != null && this.para.cus != null && this.para.Product != null && this.para.Qty != null && this.para.Vehicle_No != null) {

                const isDuplicate = this.tempData.some(
                    (item) => item.Vehicle_No === this.para.Vehicle_No
                );
                if (isDuplicate) {
                    this.$awn.warning("This vehicle is already added.");
                    return;
                }
                var data = {
                    Site_Id: this.para.Site_Id,
                    Site_Name: this.para.RoName,
                    cus: this.para.cus,
                    Product: this.para.Product,
                    Product_No: this.para.Product_No,
                    Qty: this.para.Qty,
                    Reference_No: this.para.Reference_No,
                    Vehicle_No: this.para.Vehicle_No,
                    Driver_Name: this.para.Driver_Name,
                    Driver_No: this.para.Driver_No,
                    Orderlimit: this.para.orderlimit
                };
                this.tempData.push(data);
            } else {
                this.$awn.warning("Please add at least one item.");

            }
            // this.resetstate();
            // Reset fields after adding
            this.resetParaFields(null);
        },
        RemoveVehicle(index) {
            this.tempData.splice(index, 1); // remove vehicle from temp array

        },
        submitform() {
            if (this.tempData.length === 0) {
                if (this.para.Site_Id != null && this.para.cus != null && this.para.Product != null && this.para.Qty != null && this.para.Vehicle_No != null) {
                    if (this.para.Qty >= 1) {//Order qty must be above zero(0);
                        var data = {
                            Site_Id: this.para.Site_Id,
                            Site_Name: this.para.RoName,
                            cus: this.para.cus,
                            Product: this.para.Product,
                            Product_No: this.para.Product_No,
                            Qty: this.para.Qty,
                            Reference_No: this.para.Reference_No,
                            Vehicle_No: this.para.Vehicle_No,
                            Driver_Name: this.para.Driver_Name,
                            Driver_No: this.para.Driver_No,
                            Orderlimit: this.para.orderlimit
                        };

                        this.tempData.push(data);
                    } else {
                        this.$awn.warning("Order Quantity Must Be Greater Than Zero");
                        return;
                    }
                } else {
                    this.$awn.warning("Please add at least one item.");
                    return;
                }
            } else {
                //Order qty must be above zero(0);
                if (this.para.Qty >= 1) {
                    //update values im temparray except vehicle details as it cannot change
                    for (let i = 0; i < this.tempData.length; i++) {
                        this.tempData[i]['Site_Id'] = this.para.Site_Id;
                        this.tempData[i]['Site_Name'] = this.para.RoName;
                        this.tempData[i]['cus'] = this.para.cus;
                        this.tempData[i]['Product'] = this.para.Product;
                        this.tempData[i]['Product_No'] = this.para.Product_No;
                        this.tempData[i]['Qty'] = this.para.Qty;
                        this.tempData[i]['Reference_No'] = this.para.Reference_No;
                        this.tempData[i]['Orderlimit'] = this.para.orderlimit;
                    }
                }
                else {
                    this.$awn.warning("Order Quantity Must Be Greater Than Zero");
                    return;
                }
            }
            this.createorder({ tempData: this.tempData })
                .then((response) => {
                    this.resetstate();
                    this.fetchdata().then(() => {
                        if (this.UserRole.Role_Id == 5) {
                            this.fetchvehicleBasedOnUser();
                        }
                    });
                    this.tempData = []; // Clear temporary data
                    this.$awn.success(response.message);
                    this.selectedProductNo = null;
                    // this.$router.push({ name: "order.processing" });

              })
              .catch((error) => {
                  this.$awn.warning(error);
                  // this.errors = "Your limit has reached";
              });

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
        ResetState() {
            this.fetchorddata()
                .then(() => { })
                .catch((error) => {
                    this.$awn.warning(error);
                    this.$router.push({ name: "unauthorize" });
                });
        },
        //Multiple order create part
        onOrderFileChange(event) {
            const file = event.target.files[0];
            const allowedExtensions = ['csv', 'xlsx', 'ods', 'xls'];
            const fileExtension = file.name.split('.').pop().toLowerCase();
            if (!allowedExtensions.includes(fileExtension)) {
                this.$awn.warning("Only CSV,XLS, XLSX, and ODS Files Are Allowed!");
                event.target.value = ''; // Clear the input
                return;
            } else {
                this.orderFile = file;
                this.parseFile(file);
            }
        },
        // Parse Excel File
        parseFile(file) {
            const reader = new FileReader();
            reader.onload = (event) => {
                const data = new Uint8Array(event.target.result);
                const workbook = XLSX.read(data, { type: "array" });
                const sheetName = workbook.SheetNames[0];
                const sheet = workbook.Sheets[sheetName];

                // Convert sheet to JSON
                // const jsonData = XLSX.utils.sheet_to_json(sheet);
                const jsonData = XLSX.utils.sheet_to_json(sheet, { defval: null });
                // Check if data exists
                if (jsonData.length === 0) {
                    this.$awn.warning("Excel file is empty ");
                    this.orderFile = '';
                    this.$refs.orderFileInput.value = '';
                    return;
                }

                // Define required headers
                const requiredHeaders = ["Customer_No", "Plant_Code", "Product", "Quantity", "Vehicle", "Driver_Name",
                    "Driver_No", "Reference_No"];

                // Get actual headers from the first row
                const actualHeaders = Object.keys(jsonData[0]);

                // Check if all required headers are present
                const allHeadersPresent = requiredHeaders.every(header =>
                    actualHeaders.includes(header)
                );

                if (!allHeadersPresent) {
                    // console.warn("Excel file does not contain the required headers.");
                    this.$awn.warning("Excel File Does Not Contain The Required Headers.");
                    this.orderFile = '';
                    this.$refs.orderFileInput.value = '';
                    return;
                }
                this.orderfiledata = jsonData;
            };
            reader.readAsArrayBuffer(file);
        },
        uploadOrderFile() {
            if (!this.orderFile) {
                this.customerMessage = "Please select a file first.";
                return;
            }
            this.UploadOrderFile(this.orderfiledata).then((response) => {
                this.resetstate();
                this.fetchdata().then(() => {
                    if (this.UserRole.Role_Id == 5) {
                        this.fetchvehicleBasedOnUser();
                    }
                });
                this.tempData = []; // Clear temporary data
                this.$awn.success(response.message);
                this.selectedProductNo = null;
                //  Clear the file input
                this.orderFile = null;
                this.orderfiledata = null;
                this.$refs.orderFileInput.value = '';
            })
                .catch((error) => {
                    this.$awn.warning(error);
                    // this.errors = "Your limit has reached";
                });;
        },

    },
};
</script>

<style scoped>
/* Overall Layout */
.container-fluid {
  background-color: #f8f9fa;
  padding: 20px 0;
}

/* Card Styling */
.card {
  border-radius: 0.5rem;
  border: none;
  transition: box-shadow 0.3s ease;
}

.card:hover {
  box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}

.card-header {
  background: linear-gradient(135deg, #0056b3 0%, #003d82 100%) !important;
  color: white;
  border-radius: 0.5rem 0.5rem 0 0;
}

/* Section Titles */
.section-title {
  font-size: 1.1rem;
  font-weight: 600;
  color: #2c3e50;
  letter-spacing: 0.5px;
}

.section-title i {
  color: #0056b3;
}

/* Form Groups */
.form-group {
  margin-bottom: 1.5rem;
}

.form-group label {
  color: #2c3e50;
  font-size: 0.95rem;
}

/* Form Control Styling */
.form-control,
.form-control-custom {
  border-radius: 0.35rem;
  border: 1px solid #e0e0e0;
  transition: all 0.3s ease;
  padding: 0.5rem 0.75rem;
}

.form-control:focus,
.form-control-custom:focus {
  border-color: #0056b3;
  box-shadow: 0 0 0 0.2rem rgba(0, 86, 179, 0.15);
  background-color: #f8f9fa;
}

.form-control:disabled,
.form-control.bg-light {
  background-color: #f5f5f5 !important;
  color: #6c757d;
  cursor: not-allowed;
}

/* Product Selection */
.product-selection {
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
}

.product-selection .form-check {
  padding-left: 1.5rem;
}

.product-selection .form-check-label {
  cursor: pointer;
  user-select: none;
  margin-bottom: 0;
}

.product-selection .form-check-input {
  margin-top: 0.3rem;
  cursor: pointer;
}

/* Vehicle Form */
.vehicle-form {
  background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
  border-left: 4px solid #0056b3;
}

.vehicle-form .form-control,
.vehicle-form .form-control-custom {
  background-color: white;
}

/* Tables */
.table {
  margin-bottom: 0;
  font-size: 0.9rem;
}

.table-light thead {
  background-color: #f8f9fa;
}

.table thead th {
  border-top: none;
  border-bottom: 2px solid #dee2e6;
  font-weight: 600;
  color: #2c3e50;
  padding: 0.75rem;
}

.table tbody tr {
  transition: background-color 0.2s ease;
}

.table tbody tr:hover {
  background-color: #f8f9fa;
}

.table tbody td {
  padding: 0.75rem;
  vertical-align: middle;
}

#table-scroll {
  height: 200px;
  overflow: auto;
  margin-top: 20px;
}

th {
  top: 0;
  position: sticky;
  background: #ffffff;
  color: black;
  z-index: 1;
}

/* Buttons */
.btn {
  border-radius: 0.35rem;
  font-weight: 500;
  transition: all 0.3s ease;
  padding: 0.5rem 1.25rem;
}

.btn-primary {
  background-color: #0056b3;
  border-color: #0056b3;
}

.btn-primary:hover {
  background-color: #003d82;
  border-color: #003d82;
  transform: translateY(-1px);
  box-shadow: 0 0.25rem 0.5rem rgba(0, 86, 179, 0.25);
}

.btn-success {
  background-color: #28a745;
  border-color: #28a745;
}

.btn-success:hover {
  background-color: #218838;
  border-color: #218838;
}

.btn-danger {
  background-color: #dc3545;
  border-color: #dc3545;
}

.btn-danger:hover {
  background-color: #c82333;
  border-color: #c82333;
}

.btn:disabled {
  opacity: 0.65;
  cursor: not-allowed;
}

.btn-outline-success {
  color: #28a745;
  border: 1px solid #28a745;
}

.btn-outline-success:hover {
  background-color: #28a745;
  color: white;
}

/* Form Actions */
.form-actions {
  padding-top: 2rem;
  border-top: 1px solid #e0e0e0;
}

.gap-2 > * + * {
  margin-left: 0.5rem;
}

/* Alerts */
.alert {
  border-radius: 0.35rem;
  border: none;
}

.alert-info {
  background-color: #d1ecf1;
  color: #0c5460;
  border-left: 4px solid #0056b3;
}

/* Text Utilities */
.text-danger {
  color: #dc3545 !important;
}

.cursor-pointer {
  cursor: pointer;
}

/* Loading Overlay */
.position-relative {
  position: relative;
}

/* Responsive Adjustments */
@media (max-width: 768px) {
  .container-fluid {
    padding: 10px 0;
  }

  .section-title {
    font-size: 1rem;
  }

  .vehicle-form .row {
    margin: 0;
  }

  .vehicle-form [class*="col-"] {
    padding-right: 0.5rem;
    padding-left: 0.5rem;
  }

  .btn {
    padding: 0.45rem 0.75rem;
    font-size: 0.9rem;
  }

  .btn-lg {
    padding: 0.5rem 1rem;
    font-size: 0.95rem;
  }

  .card-body {
    padding: 1.5rem !important;
  }
}

/* Gradient Utilities */
.bg-gradient-primary {
  background: linear-gradient(135deg, #0056b3 0%, #003d82 100%) !important;
}

.text-white {
  color: white !important;
}

.text-Blue {
  color: #0056b3;
}

/* Icons */
i.fa-spin {
  animation: fa-spin 2s infinite linear;
}

@keyframes fa-spin {
  0% {
    transform: rotate(0deg);
  }
  100% {
    transform: rotate(360deg);
  }
}

/* Form Hover Effects */
.form-control:hover:not(:disabled) {
  border-color: #b3d9ff;
}

/* Select Component Custom Styling */
.form-control-custom >>> .vs__dropdown-toggle {
  border-radius: 0.35rem;
  border: 1px solid #e0e0e0;
  padding: 0.5rem 0.75rem;
}

.form-control-custom >>> .vs__dropdown-toggle:focus {
  border-color: #0056b3;
  box-shadow: 0 0 0 0.2rem rgba(0, 86, 179, 0.15);
}

/* Spacing Utilities */
.mb-3 {
  margin-bottom: 1rem !important;
}

.mt-4 {
  margin-top: 1.5rem !important;
}

.mt-5 {
  margin-top: 3rem !important;
}

.p-3 {
  padding: 1rem !important;
}

.p-4 {
  padding: 1.5rem !important;
}

.px-4 {
  padding-left: 1.5rem !important;
  padding-right: 1.5rem !important;
}

/* Text Alignment */
.text-right {
  text-align: right;
}

.text-center {
  text-align: center;
}

/* Border Utilities */
.border-bottom {
  border-bottom: 1px solid #e0e0e0 !important;
}

.border-0 {
  border: none !important;
}

/* Rounded Utilities */
.rounded {
  border-radius: 0.35rem;
}

/* Display Utilities */
.d-flex {
  display: flex;
}

.align-items-center {
  align-items: center;
}

.justify-content-end {
  justify-content: flex-end;
}

.align-middle {
  vertical-align: middle;
}
</style>
