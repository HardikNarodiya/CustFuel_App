<template>
    <div class="container-fluid">
        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800"><strong>Dashboard</strong></h1>
        </div>

        <!-- Fist Content Row -->
        <div class="row">
            <!-- Total Order -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-info shadow h-100 py-2 div-background">
                    <div class="card-body ">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                    Total Orders
                                </div>
                                <div class="row no-gutters align-items-center">
                                    <div class="col-auto">
                                        <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">
                                            {{ CustomerData.Total_Order }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <i class="fas fa-gas-pump fa-2x text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--Available Balance -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2 div-background">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Available Balance
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    {{ CustomerData.CustAvaBal }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-wallet fa-2x text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Complete Amount -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2 div-background">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Complete Order
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    {{ CustomerData.Complete_Amount }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-receipt fa-2x text-primary"></i>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Processing Amount(Pending) -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-info shadow h-100 py-2 div-background">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                    Processing Order
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    {{ CustomerData.Pending_Amount }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-hourglass-half fa-2x text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- <h5>{{ User }}</h5> -->
        <!-- Document Upload Section -->
        <template v-if="User.fav_page != null">
            <form @submit.prevent="submitform" class="form-horizontal">
                <div class="col-12">
                    <div class="card shadow mb-4 div-background">
                        <div class="card-header py-3">
                            <h5 class="m-0 font-weight-bold text-primary">
                                Document Upload for Registration
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-success" role="alert">
                                <strong>Note:</strong>
                                Registration successful. You can log in using your Email as the username and your Phone
                                number as the password.
                            </div>
                            <div class="alert alert-danger" role="alert">
                                <strong>Note:</strong> To order fuel, please wait for approval. When your account is
                                activated, you will receive an email.
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </template>

        <template v-else>
            <form @submit.prevent="submitform" class="form-horizontal">
                <div class="col-12">
                    <div class="card shadow mb-4 div-background">
                        <div class="card-header py-3">
                            <h5 class="m-0 font-weight-bold text-primary">
                                Document Upload for Registration
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-success" role="alert">
                                <strong>Note:</strong>
                                Registration successful. You can log in using your Email as the username and your Phone
                                number as the password.
                            </div>
                            <div class="alert alert-danger" role="alert">
                                <strong>Note:</strong> To order fuel, you must complete the registration by uploading
                                all required documents.
                            </div>

                            <div class="row">
                                <!-- Certificate of Incorporation -->
                                <div class="col-md-6 form-group">
                                    <label><span class="text-danger">*</span>
                                        {{ $t("Certificate_of_Incorporation") }}</label>
                                    <input name="Certificate_of_Incorporation" type="file"
                                        @input="updateIncorporationphoto" class="form-control"
                                        accept="image/*,application/pdf" ref="fileInput1" multiple required />
                                </div>

                                <!-- Tax Identification Certificate -->
                                <div class="col-md-6 form-group">
                                    <label><span class="text-danger">*</span>
                                        {{ $t("Tax_Identification_Certificate") }}</label>
                                    <input name="Tax_Identification_Certificate" type="file"
                                        @input="updateIdentificationphoto" class="form-control"
                                        accept="image/*,application/pdf" ref="fileInput2" multiple required />
                                </div>

                                <!-- Registered Address Proof -->
                                <div class="col-md-6 form-group">
                                    <label><span class="text-danger">*</span>
                                        {{ $t("Registered_Address_Proof") }}</label>
                                    <input name="Registered_Address_Proof" type="file" @input="updateAddressphoto"
                                        class="form-control" accept="image/*,application/pdf" ref="fileInput3" multiple
                                        required />
                                </div>

                                <!-- Business Activities Category -->
                                <div class="col-md-6 form-group">
                                    <label><span class="text-danger">*</span>
                                        {{ $t("Business_Activities_Category") }}</label>
                                    <input name="Business_Activities_Category" type="file"
                                        @input="updateActivitiesphoto" class="form-control"
                                        accept="image/*,application/pdf" ref="fileInput4" multiple required />
                                </div>

                                <!-- Bank Details -->
                                <div class="col-md-6 form-group">
                                    <label><span class="text-danger">*</span>
                                        {{ $t("Bank_Details") }}</label>
                                    <input name="Bank_Details" type="file" @input="updateBankphoto" class="form-control"
                                        accept="image/*,application/pdf" ref="fileInput5" multiple required />
                                </div>

                                <!-- Submit Button -->
                                <div class="col-md-3 form-group d-flex align-items-end">
                                    <button class="btn btn-primary w-100">Submit Documents</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </template>

        <div class="row">
            <div class="col-xl-6 col-lg-6">
                <div class="card shadow mb-4 div-background">
                    <div class="card-header">
                        <h6 class="m-0 font-weight-bold text-primary">
                            Last Week Order Record
                        </h6>
                    </div>
                    <div class="card-body">
                        <bar-chart :chart-data="datalastweekorder" style="height: 80%;" />
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card info-box mb-2 h-100 d-flex flex-column">
                    <div class="card-header">
                        <h6 class="m-0 font-weight-bold text-primary">
                            Order Data
                        </h6>
                    </div>
                    <div class="card-body div-background flex-grow-1">
                        <div class="row no-gutters align-items-center">
                            <div class="col text-center">
                                <canvas ref="gaugeCanvas" width="80%" height="80%"></canvas>
                                <div ref="legendContainer" class="gauge-legend"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card info-box mb-2 h-100 d-flex flex-column">
                    <div class="card-header">
                        <h6 class="m-0 font-weight-bold text-primary">
                            Notifications
                        </h6>
                    </div>
                    <div class="card-body p-0 div-background flex-grow-1" style="overflow: hidden; min-height: 350px;">
                        <marquee direction="down" scrollamount="5" style="height: 100%; display: block;">
                            <span v-for="(notification, index) in OrderNotifications" :key="notification.id || index">
                                {{ notification.Message }}<br>
                            </span>
                        </marquee>
                    </div>
                </div>
            </div>
        </div>

    </div>
</template>

<script>
import { mapGetters, mapActions } from "vuex";
import PieChart from "../../charttype/PieChart.js";
import BarChart from "../../charttype/BarChartforCust";
import GaugeChart from "../../charttype/GaugeChart.js";
import DoughnutChart from "../../charttype/DoughnutChart";

export default {
    components: {
        GaugeChart,
        PieChart,
        BarChart,
        DoughnutChart
    },
    data() {

        return {
            User: User, //this user details get from main blade page
            dataMaster: {},
            dataMonthSale: {},
            dataMonthByOrder: {},
            datalastweekorder: {}
        };
    },
    mounted() {
        // this.fillData();
    },
    created() {
        this.fatchData()
            .then(() => {
                this.updateSummary();
            })
            .catch(error => {
                console.log(error);
            });
    },
    computed: {
        ...mapGetters("DashboardIndex", ["loading", "para", "CustomerData", "TotalorderCount", "OrderNotifications"])
    },
    destroyed() {
        this.resetState();
    },
    methods: {
        ...mapActions("DashboardIndex", [
            "fatchData",
            "resetState",
            "depomastercountgraph",
            "monthwisesalebargraph",
            "Vehiclebyordergraph",
            "Monthbyordergraph",
            "orderbargraph",
            "setIncorporationimage",
            "setIdentificationimage",
            "setAddressimage",
            "setActivitiesimage",
            "setBankimage",
            "uploaddocument"
        ]),
        updateSummary() {
            this.orderbargraph().then(response => {
                this.datalastweekorder = {
                    labels: response.labels,
                    datasets: [
                        {
                            label: "Diesel",
                            backgroundColor: "#21888b",
                            data: response.diesel.map(item => item.volume),
                            amountData: response.diesel.map(item => item.amount) // Custom property
                        },
                        {
                            label: "Petrol",
                            backgroundColor: "#efbf05",
                            data: response.petrol.map(item => item.volume),
                            amountData: response.petrol.map(item => item.amount) // Custom property
                        }
                    ]
                };
            });
            this.renderGaugeChart();

        },
        renderGaugeChart() {
            const ctx = this.$refs.gaugeCanvas.getContext("2d");
            const legendElement = this.$refs.legendContainer; // Get the legend container
            this.gaugeChart = new GaugeChart(ctx, this.TotalorderCount[0], legendElement);
        }, updateIncorporationphoto(e) {
            let file = e.target.files;
            this.setIncorporationimage(file);
        }, updateIdentificationphoto(e) {
            let file = e.target.files;
            this.setIdentificationimage(file);
        }, updateAddressphoto(e) {
            let file = e.target.files;
            this.setAddressimage(file);
        }, updateActivitiesphoto(e) {
            let file = e.target.files;
            this.setActivitiesimage(file);
        }, updateBankphoto(e) {
            let file = e.target.files;
            this.setBankimage(file);
        },
        submitform() {
            if (
                this.para.Incorporationimage &&
                this.para.Identificationimage &&
                this.para.Addressimage &&
                this.para.Activitiesimage &&
                this.para.Bankimage
            ) {
                this.uploaddocument()
                    .then((response) => {
                        this.resetState();
                        this.$refs.fileInput1.value = '';
                        this.$refs.fileInput2.value = '';
                        this.$refs.fileInput3.value = '';
                        this.$refs.fileInput4.value = '';
                        this.$refs.fileInput5.value = '';
                        this.$awn.success(response.message);
                        // this.fatchData();
                        window.location.reload();
                    })
                    .catch((error) => {
                        this.$awn.warning(error);
                    });
            } else {
                this.$awn.warning("Please choose all required documents before uploading.");
            }
        }
    }
};
</script>

<style scoped>
.div-background {
    background: linear-gradient(145deg, #e3f1ff, #ffffff);
}

.alert {
    font-size: 0.95rem;
    padding: 12px 16px;
    border-radius: 0.35rem;
}

.card-header h5 {
    font-size: 1.1rem;
    color: #1b4b91;
}
</style>
