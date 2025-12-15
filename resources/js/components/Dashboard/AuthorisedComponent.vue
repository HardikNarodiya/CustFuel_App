<template>
    <div class="container-fluid">
        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800"><strong>Dashboard</strong></h1>
        </div>

        <!-- Fist Content Row -->
        <!-- Total Order -->
        <div class="row">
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
                                            {{ AuthorisedData.Total_Order }}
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
                                    {{ AuthorisedData.CustAvaBal }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-check-circle fa-2x text-success"></i>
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
                                    {{ AuthorisedData.Complete_Amount }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-ban fa-2x text-primary"></i>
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
                                    {{ AuthorisedData.Pending_Amount }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-comments fa-2x text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">


            <div class="col-md-3">
                <div class="card info-box mb-2 h-100 d-flex flex-column">
                    <!-- Card Header - Dropdown -->
                    <div class="card-header">
                        <h6 class="m-0 font-weight-bold text-primary">
                            Month By Order
                        </h6>
                    </div>
                    <!-- Card Body -->
                    <div class="card-body div-background flex-grow-1">
                        <bar-chart :chart-data="dataMonthByOrder" />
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
            <div class="col-md-3">
                <div class="card info-box mb-2 h-100 d-flex flex-column">
                    <div class="card-header">
                        <h6 class="m-0 font-weight-bold text-primary">
                            Vehicle By Order
                        </h6>
                    </div>
                    <div class="card-body div-background flex-grow-1">
                        <bar-chart :chart-data="dataVehiclebyorder" />
                    </div>
                </div>
            </div>

        </div>

        <div class="row">

            <!-- <div class="col-5">
                <div class="card info-box mb-2"> -->
            <!-- Card Header - Dropdown -->
            <!-- <div class="card-header">
                        <h6 class="m-0 font-weight-bold text-primary">
                            Month By Order
                        </h6>
                    </div> -->
            <!-- Card Body -->
            <!-- <div class="card-body div-background">
                        <bar-chart :chart-data="dataMonthByOrder" />
                    </div>
                </div>
            </div> -->

            <!-- doughnut chart bucket txn count -->
            <!-- <div class="col-xl-7 col-lg-6">
                <div class="card shadow mb-4"> -->
            <!-- Card Header - Dropdown -->
            <!-- <div class="card-header">
                        <h6 class="m-0 font-weight-bold text-primary">
                            Transaction Count Bucket
                        </h6>
                    </div> -->
            <!-- Card Body -->
            <!-- <div class="card-body div-background">
                        <doughnut-chart :chart-data="dataTxnBucket" />
                    </div>
                </div>
            </div> -->
        </div>
    </div>
</template>

<script>
import { mapGetters, mapActions } from "vuex";
import PieChart from "../../charttype/PieChart.js";
import BarChart from "../../charttype/BarChart";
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
            // dataTxnBucket: {},
            dataMonthSale: {},
            dataVehiclebyorder: {},
            dataMonthByOrder: {}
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
        ...mapGetters("DashboardIndex", ["loading", "para", "AuthorisedData", "TotalorderCount", "OrderNotifications"])
    },
    destroyed() {
        this.resetState();
    },
    methods: {
        ...mapActions("DashboardIndex", [
            "fatchData",
            "resetState",
            "depomastercountgraph",
            // "transactionbucket",
            "monthwisesalebargraph",
            "Vehiclebyordergraph",
            "Monthbyordergraph"
        ]),
        updateSummary() {
            this.depomastercountgraph().then(response => {
                this.dataMaster = {
                    labels: response.interval,
                    datasets: [
                        {
                            label: " ",
                            backgroundColor: response.color,
                            data: response.data
                        }
                    ]
                };
            });
            // this.transactionbucket().then(response => {
            //     this.dataTxnBucket = {
            //         labels: response.interval,
            //         datasets: [
            //             {
            //                 label: " ",
            //                 backgroundColor: response.color,
            //                 data: response.data
            //             }
            //         ]
            //     };
            // });
            this.monthwisesalebargraph().then(response => {
                this.dataMonthSale = {
                    labels: response.interval,
                    datasets: [
                        {
                            label: "Volume",
                            backgroundColor: "#21888b",
                            data: response.data
                        }
                    ]
                };
            });
            this.Vehiclebyordergraph().then(response => {
                this.dataVehiclebyorder = {
                    labels: response.labels, // Use response.labels for x-axis labels (Vehicle_No)
                    datasets: [
                        {
                            label: "Diesel Volume",
                            backgroundColor: "#21888b", // Color for Diesel bars
                            data: response.datasets[0].data // Data for Diesel
                        },
                        {
                            label: "Petrol Volume",
                            backgroundColor: "#efbf05", // Color for Petrol bars
                            data: response.datasets[1].data // Data for Petrol
                        }
                    ]
                };
            });
            this.Monthbyordergraph().then(response => {
                this.dataMonthByOrder = {
                    labels: response.labels, // X-axis labels (MonthYear)
                    datasets: response.datasets, // Dataset for Diesel and Petrol
                };
            }).catch(error => {
                console.error("Error generating Month By Order graph:", error);
            });

            this.renderGaugeChart();

        },
        renderGaugeChart() {
            const ctx = this.$refs.gaugeCanvas.getContext("2d");
            const legendElement = this.$refs.legendContainer; // Get the legend container
            this.gaugeChart = new GaugeChart(ctx, this.TotalorderCount[0], legendElement);
        }
    }
};
</script>

<style scoped>
.div-background {
    background: linear-gradient(145deg, #e3f1ff, #ffffff);
}
</style>
