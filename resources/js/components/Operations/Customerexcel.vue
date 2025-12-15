<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <!-- <cardheader-component :headerprops="headerprops"></cardheader-component> -->

            <div class="card-header bg-gradient-navy border-0 d-flex justify-content-between align-items-center">
                <h5 class="card-title m-0 text-Blue"><strong>{{ headerprops.headername }}</strong></h5>
                <!-- Icons aligned right -->
                <div class="d-flex align-items-center">
                    <button v-for="(icon, index) in headerprops.extra_icons" :key="'extra-' + index" class="btn mx-1"
                        @click="downloadFile(icon.downloadPath)" :title="icon.tooltip">
                        <i :class="icon.icon" style="color: green;"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Customer Upload Section -->
                <div class="form-group row" v-if="User.Role_Id === 1">
                    <label class="col-sm-4 col-form-label">
                        <h5>{{ $t("Upload_Customer_File") }}</h5>
                    </label>
                    <div class="col-md-3">
                        <input type="file" class="form-control" @change="onCustomerFileChange" accept=".csv,.xlsx,.ods" />
                    </div>
                    <div class="col-md-3">
                        <input name="Upload_Customers" type="button" class="btn btn-primary" value="Upload Customers"
                            :disabled="!customerFile" @click="uploadCustomerFile" />
                        <strong class="text-danger" v-if="Custloading">{{ Custloading }}</strong>
                        <strong class="text-danger" v-if="customerMessage">{{ customerMessage }}</strong>
                    </div>
                </div>
                <!-- Vehicle Upload Section -->
                <div class="form-group row" v-if="User.Role_Id === 1">
                    <label class="col-sm-4 col-form-label">
                        <h5>{{ $t("Upload_Vehicle_File") }}</h5>
                    </label>
                    <div class="col-md-3">
                        <input type="file" class="form-control" @change="onVehicleFileChange" accept=".csv,.xlsx,.ods" />
                    </div>
                    <div class="col-md-3">
                        <input name="Upload_Vehicles" type="button" class="btn btn-primary" value="Upload Vehicles"
                            @click="uploadVehicleFile" :disabled="!vehicleFile" />
                        <strong class="text-danger" v-if="vehicleMessage">{{ vehicleMessage }}</strong>
                        <strong class="text-danger" v-if="vehicleloading">{{ vehicleloading }}</strong>
                    </div>
                </div>
                <!-- Customer Update Section -->
                <!-- allow only Relcon & Admin user, Karan User, hiren.vyash@karan.ae(Hiren) User -->
                <div class="form-group row" v-if="User.id === 3 || User.id === 4 || User.id === 823 || User.Role_Id === 1">
                    <label class="col-sm-4 col-form-label">
                        <h5>{{ $t("Update_Customer_Discount") }}</h5>
                    </label>
                    <div class="col-md-3">
                        <input type="file" class="form-control" @change="onCustomerFileupdate" accept=".csv,.xlsx,.ods" />
                    </div>
                    <div class="col-md-3">
                        <input name="Update_Customers" type="button" class="btn btn-primary" value="Update Customers"
                            :disabled="!updatecustomerFile" @click="updateCustomerFile" />
                        <strong class="text-danger" v-if="customerupdateMessage">{{ customerupdateMessage }}</strong>
                        <strong class="text-danger" v-if="customerupdloading">{{ customerupdloading }}</strong>
                    </div>
                    <h5 v-if="customerProgress != 'Processing:0'" >{{ customerProgress }}%</h5>
                </div>

                <!-- Authorized Person Save/Update Section -->
                <div class="form-group row" v-if="User.Role_Id === 1">
                    <label class="col-sm-4 col-form-label">
                        <h5>{{ $t("Upload_Authorized_File") }}</h5>
                    </label>
                    <div class="col-md-3">
                        <input type="file" class="form-control" @change="onAuthorizedFileupdate" accept=".csv,.xlsx,.ods" />
                    </div>
                    <div class="col-md-3">
                        <input name="Update_Authorized" type="button" class="btn btn-primary" value="Update Authorized"
                            :disabled="!updateAuthorizedFile" @click="updateAuthorized" />
                        <strong class="text-danger" v-if="authorizedfileMessage">{{ authorizedfileMessage }}</strong>
                        <strong class="text-danger" v-if="loading">{{ loading }}</strong>
                    </div>
                </div>

                <!-- Customer Money Update -->
                <div class="form-group row" v-if="User.Role_Id === 1">
                    <label class="col-sm-4 col-form-label">
                        <h5>{{ $t("Customer_Money_Update") }}</h5>
                    </label>
                    <div class="col-md-3">
                        <input type="file" class="form-control" @change="onCustomerMoneyupdate" accept=".csv,.xlsx,.ods" />
                    </div>
                    <div class="col-md-3">
                        <input name="Update_CustomerMoney" type="button" class="btn btn-primary"
                            value="Update Customer Money" :disabled="!updateCustomerMoneyFile"
                            @click="updateCustomerMoney" />
                        <strong class="text-danger" v-if="CustomerMoneyfileMessage">
                            {{ CustomerMoneyfileMessage }}
                        </strong>
                        <strong class="text-danger" v-if="customermoneyloading">{{ customermoneyloading }}</strong>
                    </div>
                </div>

            </div>
        </div>
    </div>
</template>

<script>
import axios from 'axios';
import * as XLSX from 'xlsx';

export default {
    data() {
        return {
            User: User,
            loading: '',
            Custloading: '',
            vehicleloading: '',
            customerupdloading: '',
            customermoneyloading: '',
            customerFile: null,
            vehicleFile: null,
            updatecustomerFile: null,
            updateAuthorizedFile: null,
            updateCustomerMoneyFile: null,
            customerData: [],
            vehicleData: [],
            customerupdateData: [],
            authorizedpersonData: [],
            customermoneyData: [],
            customerMessage: '',
            vehicleMessage: '',
            customerupdateMessage: '',
            authorizedfileMessage: '',
            CustomerMoneyfileMessage: '',
            customerProgress: 'Processing:0',
            progressInterval: null,

            page_head: {
                name: "Upload Excel"
            },
            // headerprops: {
            //     headername: "Upload - Excel",
            //     issummary: false
            // },
            headerprops: {
                headername: "Upload - Excel",
                issummary: false,
                extra_icons: [
                    {
                        // icon: "fa fa-id-card",
                        // icon: "fas fa-file-excel fa-2x text-700",
                        icon: "fas fa-file-excel fa-2x",
                        downloadPath: "/Excel/DiscountUpload_Excel.xls",
                        tooltip: "Download Customer Upload Excel",
                    }
                ]
            },
        };
    },
    created() {
        this.startProgressPolling();
    },
    methods: {
        beforeDestroy() {
            if (this.progressInterval) {
                clearInterval(this.progressInterval);
            }
        },

        // Handle Customer File Selection
        onCustomerFileChange(event) {
            const file = event.target.files[0];
            if (file) {
                this.customerFile = file;
                this.parseFile(file, "customer");
            }
        },

        // Handle Vehicle File Selection
        onVehicleFileChange(event) {
            const file = event.target.files[0];
            if (file) {
                this.vehicleFile = file;
                this.parseFile(file, "vehicle");
            }
        },

        // Handle Customer File Update Selection
        onCustomerFileupdate(event) {
            const file = event.target.files[0];
            if (file) {
                this.updatecustomerFile = file;
                this.parseFile(file, "updatecustomer");
            }
        },

        // Handle authorized File Save/Update Selection
        onAuthorizedFileupdate(event) {
            const file = event.target.files[0];
            if (file) {
                this.updateAuthorizedFile = file;
                this.parseFile(file, "uploadauthorized");
            }
        },

        // Handle Customer Money Update Selection
        onCustomerMoneyupdate(event) {
            const file = event.target.files[0];
            if (file) {
                this.updateCustomerMoneyFile = file;
                this.parseFile(file, "uploadcustomermoney");
            }
        },

        startProgressPolling() {
            this.progressInterval = setInterval(async () => {
                try {
                    const res = await axios.get('/customer/summary/update/data');
                    this.customerProgress = res.data.status; // response is { progress:45 }

                    if (this.customerProgress == 'Processing:100') {
                        clearInterval(this.progressInterval);
                        this.progressInterval = null;
                        this.customerupdateMessage = "Customer update completed..";
                    }
                } catch (e) {
                    clearInterval(this.progressInterval);
                }
            }, 1000);
        },

        // Parse Excel File
        parseFile(file, type) {
            const reader = new FileReader();
            reader.onload = (event) => {
                const data = new Uint8Array(event.target.result);
                const workbook = XLSX.read(data, { type: "array" });

                const sheetName = workbook.SheetNames[0];
                const sheet = workbook.Sheets[sheetName];

                // Convert sheet to JSON
                const jsonData = XLSX.utils.sheet_to_json(sheet);

                if (type === "customer") {
                    this.customerData = jsonData;
                } else if (type === "vehicle") {
                    this.vehicleData = jsonData;
                } else if (type === "updatecustomer") {
                    this.customerupdateData = jsonData;
                } else if (type === "uploadauthorized") {
                    this.authorizedpersonData = jsonData;
                } else if (type === "uploadcustomermoney") {
                    this.customermoneyData = jsonData;
                }
                console.log(`${type} Parsed Data:`, jsonData);
            };
            reader.readAsArrayBuffer(file);
        },

        // Upload Customer Data
        async uploadCustomerFile() {
            this.customerMessage = '';
            this.Custloading = 'Uploading....';
            if (!this.customerFile) {
                this.Custloading = '';
                this.customerMessage = "Please select a file first.";
                return;
            }
            try {
                const response = await axios.post('/customer/summary/create/upload', this.customerData, {
                    headers: { 'Content-Type': 'application/json' }
                });
                this.Custloading = '';
                this.customerMessage = response.status === 200 ? "Customers uploaded successfully!" : "Something went wrong.";
            } catch (error) {
                this.Custloading = '';
                this.customerMessage = error.response?.data?.message || "Customer file upload failed.";
            }
        },
        async uploadAuthpersonFile() {
            if (!this.AuthFile) {
                this.customerMessage = "Please select a file first.";
                return;
            }
            try {
                const response = await axios.post('/auth/summary/create/upload', this.customerData, {
                    headers: { 'Content-Type': 'application/json' }
                });

                this.customerMessage = response.status === 200 ? "Customers uploaded successfully!" : "Something went wrong.";
            } catch (error) {
                this.customerMessage = error.response?.data?.message || "Customer file upload failed.";
            }
        },

        // Upload Vehicle Data
        async uploadVehicleFile() {
            this.vehicleMessage = '';
            this.vehicleloading = 'Uploading....';
            if (!this.vehicleFile) {
                this.vehicleloading = '';
                this.vehicleMessage = "Please select a file first.";
                return;
            }

            try {
                const response = await axios.post('/vehicle/summary/create/excel', this.vehicleData, {
                    headers: { 'Content-Type': 'application/json' }
                });
                this.vehicleloading = '';
                this.vehicleMessage = response.status === 200 ? "Vehicles uploaded successfully!" : "Something went wrong.";
            } catch (error) {
                this.vehicleloading = '';
                this.vehicleMessage = error.response?.data?.message || "Vehicle file upload failed.";
            }
        },

        // Update Customer Data
        async updateCustomerFile() {
            this.customerupdateMessage = '';
            this.customerupdloading = 'Uploading...';
            this.customerProgress = 0;

            if (!this.updatecustomerFile) {
                this.customerupdloading = '';
                this.customerupdateMessage = "Please select a file first.";
                return;
            }

            try {
                const response = await axios.post('/customer/summary/create/update/job', this.customerupdateData, {
                    headers: { 'Content-Type': 'application/json' }
                });

                this.customerupdloading = '';
                this.customerupdateMessage = response.status === 200
                    ? "Processing..."
                    : "Something went wrong.";

                if (response.status === 200) {
                    this.startProgressPolling();
                }
            } catch (error) {
                this.customerupdloading = '';
                this.customerupdateMessage = error.response?.data?.message || "Customer file update failed.";
            }
        },

        //upload Authorized person file
        async updateAuthorized() {
            this.authorizedfileMessage = '';
            this.loading = 'Uploading....';
            if (!this.updateAuthorizedFile) {
                this.authorizedfileMessage = "Please select a file first.";
                return;
            }
            try {
                const response = await axios.post('/authorized/summaryfile/create/update', this.authorizedpersonData, {
                    headers: { 'Content-Type': 'application/json' }
                });
                this.loading = '';
                this.authorizedfileMessage = response.status === 200 ? "Authorized Person update successfully!" : "Something went wrong.";
            } catch (error) {
                this.loading = '';
                this.authorizedfileMessage = error.response?.data?.message || "Authorized Person file update failed.";
            }
        },

        //update Customer Money by Excel
        async updateCustomerMoney() {
            this.CustomerMoneyfileMessage = '';
            this.customermoneyloading = 'Uploading....';
            if (!this.updateCustomerMoneyFile) {
                this.CustomerMoneyfileMessage = "Please select a file first.";
                return;
            }
            try {
                const response = await axios.post('/customer/Money/update', this.customermoneyData, {
                    headers: { 'Content-Type': 'application/json' }
                });
                this.customermoneyloading = '';
                this.CustomerMoneyfileMessage = response.status === 200 ? "Customer Money update successfully!" : "Something went wrong.";
            } catch (error) {
                this.customermoneyloading = '';
                this.CustomerMoneyfileMessage = error.response?.data?.message || "Customer Money file update failed.";
            }
        },

        downloadFile(filePath) {
            const link = document.createElement('a');
            link.href = filePath;
            link.download = filePath.split('/').pop();
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }
    }
};
</script>
