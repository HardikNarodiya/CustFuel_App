<template>
    <div class="container-fluid">
        <div class="row">
            <section class="col-lg-3 connectedSortable ui-sortable">
                <div class="info-box mb-2">
                    <div class="dashboard_1-container">
                        <div class="circular_1-dashboard">
                            <!-- Dropdown -->
                            <div class="dropdown_1-container">
                                <select v-model="selectedYear" class="year-select">
                                    <option v-for="year in years" :key="year" :value="year">{{ year }}</option>
                                </select>
                            </div>
                            <!-- Labels and Values Section -->
                            <div class="labels-and-values mt-3">
                                <div class="data-item petrol-label">
                                    <span class="data-name">Petrol Volume</span>
                                    <span class="data-value green">{{ petrolData.TotalVolume }} L</span>
                                </div>
                                <!-- <div class="data-item power-label">
                                    <span class="data-name">Petrol Amount</span>
                                    <span class="data-value blue">{{ petrolData.TotalAmount }} ₹</span>
                                </div> -->
                                <div class="data-item diesel-label">
                                    <span class="data-name">Diesel Volume</span>
                                    <span class="data-value red">{{ dieselData.TotalVolume }} L</span>
                                </div>
                                <!-- <div class="data-item gas-label">
                                    <span class="data-name">Diesel Amount</span>
                                    <span class="data-value purple">{{ dieselData.TotalAmount }} ₹</span>
                                </div> -->
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card info-box mb-2">
                    <div class="card-header">
                        <h6 class="m-0 font-weight-bold text-primary">
                            Today Transaction Data
                        </h6>
                    </div>
                    <div class="card-body div-background">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div>
                                    <PolarChart :labels="chartLabels" :dataValues="chartData" :colors="chartColors" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card info-box mb-2">
                    <div class="card-header">
                        <h6 class="m-0 font-weight-bold text-primary">
                            Order Data
                        </h6>
                    </div>
                    <div class="card-body div-background">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div>
                                    <canvas ref="gaugeCanvas" width="30%" height="27%"></canvas>
                                    <div ref="legendContainer" class="gauge-legend"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </section>
            <section class="col-lg-9 connectedSortable ui-sortable">
                <div class="row info-box mb-2">
                    <!-- First Card -->
                    <div class="col-4">
                        <div class="card border-left-info shadow py-4 div-background">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-md font-weight-bold text-info text-uppercase mb-1">
                                        Total Plant
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ para.totalsite }}
                                    </div>
                                </div>
                                <div>
                                    <i class="fas fa-gas-pump fa-3x text-info"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Second Card -->
                    <div class="col-4">
                        <div class="card border-left-success shadow py-4 div-background">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-md font-weight-bold text-uppercase mb-1"
                                        style="background: linear-gradient(to right, green, red); -webkit-background-clip: text; color: transparent;">
                                        Plant Status
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold">
                                        <span class="online-container text-success">
                                            {{ para.online }}
                                            <span class="status-text text-success">Total Online Plant</span>
                                        </span>
                                        /
                                        <span class="offline-container text-danger">
                                            {{ para.offline }}
                                            <span class="status-text text-danger">Total Offline Plant</span>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i :class="'fas fa-exclamation-circle fa-3x text-danger'"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-4">
                        <div class="card border-left-warning shadow py-4 div-background">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                        Total Consumption
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ para.totalsale }} Ltrs
                                    </div>
                                </div>
                                <div>
                                    <i class="fas fa-comments fa-3x text-blue"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- code for My favourites Box Start here -->
                <div>
                    <!-- Favourites Section -->
                    <div class="favourites-container mb-2 ">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <h5 class="m-0 font-weight-bold text-primary">My Favourites</h5>
                        </div>
                        <div class="row">
                            <!-- <h4>{{ Myfavpage }}</h4> -->
                            <!-- Render Favourites Cards Dynamically -->
                            <div v-for="(favourite, index) in Myfavpage.fav_page" :key="index"
                                class="col-lg-4 col-md-6 col-sm-12">
                                <div class="favourite-card" @click="navigateTo(favourite.category.Path_Name)">
                                    <div class="icon-container">
                                        <i class="fas fa-file-alt"></i>
                                    </div>
                                    <div class="card-content">
                                        <h5 class="title">{{ favourite.title }}</h5>
                                        <p>{{ favourite.description }}</p>
                                    </div>
                                    <!-- Delete Icon -->
                                    <div class="delete-icon" @click.stop="deleteFavourite(index)">
                                        <i class="fa fa-trash"></i>
                                    </div>
                                </div>
                            </div>

                            <!-- Add New Card -->
                            <div v-if="!Myfavpage.fav_page || (Myfavpage.fav_page && Myfavpage.fav_page.length < 3)"
                                class="col-lg-4 col-md-6 col-sm-12">
                                <div class="favourite-card add-card" @click="openModal">
                                    <div class="icon-container">
                                        <i class="fas fa-plus"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Popup -->
                    <div v-if="showModal" class="modal fade show d-block" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <!-- Modal Header -->
                                <div class="modal-header">
                                    <h5 class="modal-title">Add Favourites</h5>
                                    <button type="button" class="close" @click="closeModal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>

                                <!-- Modal Body -->
                                <div class="modal-body">
                                    <form @submit.prevent="submitForm">
                                        <div class="form-group">
                                            <label for="title">Title *</label>
                                            <input type="text" id="title" maxlength="14" class="form-control"
                                                v-model="title" required />
                                        </div>
                                        <div class="form-group">
                                            <label for="category">Category *</label>
                                            <v-select name="Path_Name" label="Menu_Name" @input="updatePathName"
                                                :value="para.Path_Name" :reduce="Path_Name => Path_Name"
                                                :options="pagelist" :selectable="pagelist => pagelist.disabled">

                                                <template #search="{ attributes, events }">
                                                    <input class="vs__search" :required="!para.Path_Name"
                                                        v-bind="attributes" v-on="events" />
                                                </template>
                                            </v-select>
                                        </div>
                                        <div class="form-group">
                                            <label for="description">Description *</label>
                                            <textarea id="description" maxlength="14" class="form-control"
                                                v-model="description" rows="3" required></textarea>
                                        </div>
                                    </form>
                                </div>

                                <!-- Modal Footer -->
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" @click="closeModal">Cancel</button>
                                    <button type="submit" class="btn btn-primary" @click="submitForm">Submit</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Modal Backdrop -->
                    <div v-if="showModal" class="modal-backdrop fade show"></div>
                </div>
                <!-- code for My favourites Box End here -->
                <div class="row">
                    <div class="col-8">
                        <div class="card-body p-0">
                            <div class="card shadow mb-2 div-background">
                                <!-- Card Header - Dropdown -->
                                <div class="card-header">
                                    <h6 class="m-0 font-weight-bold text-primary">
                                        Transaction Count Bucket
                                    </h6>
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">
                                    <doughnut-chart :chart-data="dataTxnBucket" ref="myChart_trn"
                                        :doughnut-center-text="dynamicDoughnutText_trn"
                                        :doughnut-center-text-color="dynamicTextColor_trn" />
                                </div>
                            </div>
                        </div>

                        <div class="info-box mb-2">
                            <div class="card monthly-selling-card shadow h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="text-xs font-weight-bold text-uppercase monthly-selling-title">
                                            Product Summary
                                        </div>
                                        <div class="col-md-4">
                                            <v-select name="Site_Id" label="Site_Id" @input="updateSite"
                                                placeholder="Select Plant" :value="para.Site_Id"
                                                :reduce="(Site_Id) => Site_Id.Site_Id" :options="site"
                                                class="custom-size ">
                                                <template #search="{ attributes, events }">
                                                    <input class="vs__search" :required="!para.Site_Id"
                                                        v-bind="attributes" v-on="events" />
                                                </template>
                                            </v-select>
                                        </div>
                                        <button class="expand-btn" @click="navigateToProductSummary">
                                            <i class="fas fa-expand"></i>
                                        </button>
                                    </div>

                                    <!-- Conditional Rendering -->
                                    <div class="monthly-selling-branches">
                                        <!-- If reportdata is available -->
                                        <div v-if="reportdata && reportdata.length > 0">
                                            <div v-for="(site, index) in reportdata" :key="index"
                                                class="monthly-branch-item">
                                                <div class="monthly-branch-info">
                                                    <div class="monthly-branch-image">{{ site.Data }}</div>
                                                    <div class="monthly-branch-name">{{ site.Petrol }}</div>
                                                    <div class="monthly-branch-address">{{ site.Diesel }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- If reportdata is not available -->
                                        <div v-else>
                                            <div v-for="(site, index) in accumsales" :key="site.Site_Id"
                                                class="monthly-branch-item">
                                                <div class="monthly-branch-info">
                                                    <div class="monthly-branch-image">{{ site.Site_Id }}</div>
                                                    <div class="monthly-branch-name">{{ site.accume_sale_petrol }}</div>
                                                    <div class="monthly-branch-address">{{ site.accume_sale_diesel }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-4">
                        <div class="card info-box mb-2">
                            <div class="card-header">
                                <h6 class="m-0 font-weight-bold text-primary">
                                    Notifications
                                </h6>
                            </div>
                            <div class="card-body p-0 div-background" style="height: 300px; overflow: hidden;">
                                <marquee direction="down" scrollamount="3" style="height: 100%; display: block;">
                                    <span v-for="(notification, index) in OrderNotifications"
                                        :key="notification.id || index">
                                        {{ notification.Message }}<br>
                                    </span>
                                </marquee>
                            </div>
                        </div>

                        <div class="info-box mb-2">
                            <div class="card top-selling-card shadow h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="text-xs font-weight-bold text-uppercase top-selling-title">
                                            Top Selling Plants
                                        </div>
                                        <!-- <button class="btn date-btn">Today</button> -->
                                    </div>
                                    <!-- Top Selling Branches -->
                                    <div class="top-selling-branches">
                                        <div v-for="(site, index) in topSites" :key="site.Site_Id" class="branch-item">
                                            <div class="rank-icon">
                                                <div class="rank-badge">{{ index + 1 }}</div> <!-- Rank -->
                                                <div class="branch-image">{{ site.site_id }}</div>
                                            </div>
                                            <div class="branch-info">
                                                <div class="branch-name">{{ site.name }}</div>
                                                <div class="branch-address">{{ site.total_volume }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
        <!-- Nozzle Tank -->
        <div class="row ">
            <div class="col-xl-6 col-lg-6">
                <div class="card shadow mb-4 div-background">
                    <!-- Card Header - Dropdown -->
                    <div class="card-header">
                        <h6 class="m-0 font-weight-bold text-primary">
                            Last Week Sales Record
                        </h6>
                    </div>
                    <!-- Card Body -->
                    <div class="card-body">
                        <bar-chart :chart-data="dataTransaction" style="height: 300px;" />
                    </div>
                </div>
            </div>

            <!-- Month Wise Sales Record Card -->
            <div class="col-xl-6 col-lg-6">
                <div class="card shadow mb-4 div-background">
                    <!-- Card Header - Dropdown -->
                    <div class="card-header">
                        <h6 class="m-0 font-weight-bold text-primary">
                            Month Wise Sales Record
                        </h6>
                    </div>
                    <!-- Card Body -->
                    <div class="card-body">
                        <bar-chart :chart-data="dataMonthSale" style="height: 300px;" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import { mapGetters, mapActions } from "vuex";
import GaugeChart from "../../charttype/GaugeChart.js";
import PolarChart from "../../charttype/PolarChart.js";
import PieChart from "../../charttype/PieChart.js";
import BarChart from "../../charttype/BarChart.js";
import DoughnutChart from "../../charttype/DoughnutChart.js";
import MountainChart from "../../charttype/MountainChart";
export default {
    components: {
        GaugeChart,
        PolarChart,
        PieChart,
        BarChart,
        DoughnutChart,
        MountainChart
    },
    data() {
        return {
            User: User, //this user details get from main blade page
            dataTransaction: {},
            dataStock: {},
            dataTanksNozzles: {},
            datatodaytrans: {},
            dataMaster: {},
            dataTxnBucket: {},
            dataMonthSale: {},
            dynamicDoughnutText_trn: "",
            dynamicTextColor_trn: "",
            tempfav: [],
            selectedYear: new Date().getFullYear(),
            years: [2024, 2025],
            showModal: false,
            title: '',
            category: '',
            description: '',
            favourites: [], // Array to store favourite items
            todaytrns: [],
            chartLabels: [],
            chartData: [],
            chartColors: [],
            selectedSite: null
        };
    },
    mounted() { },
    created() {
        this.fetchsitedata()
            .then(() => { })
            .catch((error) => {
                this.$awn.warning(error);
                this.$router.push({ name: "unauthorize" });
            });
        this.fatchData()
            .then(() => {
                this.updateSummary();
            })
            .catch(error => {
                console.log(error);
            });
    },
    computed: {
        ...mapGetters("DashboardIndex", ["loading", "para", "CustomerData", "TotalorderCount", "todaytransaction", "pagelist", "Myfavpage", "topSites", "OrderNotifications", "totalsell", "accumsales", "site", "reportdata"]),
        filteredData() {
            // Filter the data for the selected year
            return this.totalsell.filter((item) => item.Transactions_Year == this.selectedYear);
        },
        petrolData() {
            // Get petrol data
            const petrol = this.filteredData.find((item) => item.Product_Name === "Petrol");
            return petrol || { TotalAmount: "0.00", TotalVolume: "0.00" };
        },
        dieselData() {
            // Get diesel data
            const diesel = this.filteredData.find((item) => item.Product_Name === "Diesel");
            return diesel || { TotalAmount: "0.00", TotalVolume: "0.00" };
        },
    },
    destroyed() {
        this.resetState();
    },
    methods: {
        ...mapActions("DashboardIndex", [
            "fatchData",
            "resetState",
            "txnbargraph",
            "stockgraph",
            "nozzletankcountgraph",
            "depomastercountgraph",
            "transactionbucket",
            "monthwisesalebargraph",
            "setpagepath",
            "createdata",
            "deletefav",
            "Disableoption",
            "fetchsitedata",
            "setSiteId"
        ]),
        updateSite(value) {
            this.setSiteId(value);
        },
        navigateToProductSummary() {
            this.$router.push("/productsummary");
        },
        deleteFavourite(index) {
            let onOk = () => {
                //Accepting the condition by client
                const fev = this.Myfavpage.fav_page[index];
                var Data = {
                    'fev': fev,
                    'index': index
                }
                this.deletefav(Data)
                    .then((response) => {
                        this.$awn.success(response.message);
                    })
                    .catch((response) => {
                        this.$awn.warning(response);
                    });
            };
            let onCancel = () => { };
            this.$awn.confirm('Are you sure you want to delete this favourite?', onOk, onCancel, {
            });
        },
        openModal() {
            const temp = {
                page: this.pagelist,
                fav: this.Myfavpage.fav_page,
            };
            this.Disableoption(temp);
            this.showModal = true;
        },
        closeModal() {
            this.showModal = false;
            this.title = '';
            this.category = '';
            this.description = '';
        },
        updatePathName(value) {
            this.setpagepath(value);
        },
        submitForm() {
            if (this.title && this.para.Path_Name && this.description) {
                // Add new favourite to the favourites array
                this.tempfav.push({
                    title: this.title,
                    category: this.para.Path_Name,
                    description: this.description
                });
                this.createdata(
                    this.tempfav
                )
                    .then(response => {
                        this.tempfav = [];
                        this.$awn.success(response.message);
                        this.closeModal();
                    })
                    .catch(error => {
                        this.$awn.warning(error);
                    });
            } else {
                this.$awn.warning('Please fill in all required fields');
            }
        },
        navigateTo(path) {
            this.$router.push({ path });
        },
        selectYear(year) {
            this.selectedYear = year;
        },
        updateSummary() {
            this.txnbargraph().then(response => {
                this.dataTransaction = {
                    labels: response.interval,
                    datasets: [
                        {
                            label: "Volume",
                            backgroundColor: ["#57c4d8", "#001347", "#57c4d8", "#001347", "#57c4d8", "#001347", "#57c4d8", "#001347"],
                            data: response.data
                        }
                    ]
                };
            });
            this.stockgraph().then(response => {
                this.dataStock = {
                    labels: response.interval, // X-axis data
                    datasets: [
                        {
                            label: "Stock",
                            borderColor: "#FBBA18",
                            backgroundColor: "rgba(87, 196, 216, 0.5)", // Fill color for the mountain
                            data: response.data // Y-axis data
                        }
                    ]
                };
            });
            this.nozzletankcountgraph().then(response => {
                this.dataTanksNozzles = {
                    labels: response.interval,
                    datasets: [
                        {
                            label: " ",
                            backgroundColor: ["#57c4d8", "#001347"],
                            data: response.data
                        }
                    ]
                };
            });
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
            // Transaction Count Bucket
            this.transactionbucket().then((response) => {
                this.dynamicDoughnutText_trn =
                    response.interval[0] + ": " + response.data[0];
                this.dataTxnBucket = {
                    labels: response.interval,
                    datasets: [
                        {
                            label: " ",
                            backgroundColor: response.color,
                            data: response.data,
                        },
                    ],
                };
                this.$nextTick(() => {
                    this.$refs.myChart_trn.$data._chart.canvas.addEventListener(
                        "mousemove",
                        (event) => {
                            const chartInstance = this.$refs.myChart_trn.$data._chart;
                            const activeElements = chartInstance.getElementsAtEvent(event);
                            if (activeElements && activeElements.length > 0) {
                                const firstElement = activeElements[0];

                                const hbc = firstElement._options.backgroundColor;
                                const ArrayIndex = firstElement._index;
                                //    daynamic Array Index
                                this.dynamicDoughnutText_trn =
                                    response.interval[ArrayIndex] +
                                    ": " +
                                    response.data[ArrayIndex];
                                this.dynamicTextColor_trn = hbc;
                            }
                        }
                    );
                });
            });
            this.monthwisesalebargraph().then(response => {
                this.dataMonthSale = {
                    labels: response.interval,
                    datasets: [
                        {
                            label: "Volume",
                            backgroundColor: "#02164f",
                            data: response.data
                        }
                    ]
                };
            });

            this.renderGaugeChart();
            this.PolarGraph();
        },
        renderGaugeChart() {
            const ctx = this.$refs.gaugeCanvas.getContext("2d");
            const legendElement = this.$refs.legendContainer; // Get the legend container
            this.gaugeChart = new GaugeChart(ctx, this.TotalorderCount[0], legendElement);
        },
        PolarGraph() {
            const todaytrns = this.todaytransaction;
            this.chartColors = ["#2b4d9e", "#efbf05", "#21888b", "#814ab5"];
            todaytrns.forEach(item => {
                this.chartLabels.push(item.Product_Name);
                this.chartData.push(item.total_volume);
            });
        }
    },
    beforeDestroy() {
        if (this.gaugeChart) {
            this.gaugeChart.destroyChart();
        }
    },
};
</script>

<style scoped>
.dashboard-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: linear-gradient(145deg, #e3f1ff, #ffffff);
    border-radius: 20px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
}

.circular-dashboard {
    position: relative;
    width: 300px;
    height: 300px;
}

.total-volume {
    font-size: 0.2em;
    font-weight: bold;
    fill: #4f4f6f;
}

.label {
    font-size: 0.1em;
    fill: #4f4f6f;
}

.date-btn:hover {
    background-color: #797bd2;
}

.dashboard-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    margin-bottom: 20px;
}

.date-selector {
    text-align: center;
    margin-top: 20px;
}

.dashboard_1-container {
    background: linear-gradient(145deg, #e3f1ff, #ffffff);
    padding: 15px;
    border-radius: 20px;
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.dropdown_1-container {
    display: flex;
    justify-content: flex-end;
    margin-bottom: 15px;
}

.year-select {
    padding: 0px 15px;
    border: none;
    border-radius: 5px;
    background: #3498db;
    color: #fff;
    font-weight: bold;
    cursor: pointer;
    outline: none;
    transition: background 0.3s ease;
}

.year-select:hover {
    background: #2980b9;
}

.labels-and-values {
    margin-top: 20px;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.data-item {
    font-size: 15px;
    font-weight: 600;
    color: #333;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.data-name {
    font-weight: bold;
    color: #555;
    padding: 0px 5px;
    border-radius: 5px;
}

.data-value {
    background-color: #ecf0f1;
    padding: 5px 10px;
    border-radius: 5px;
    font-weight: bold;
    font-size: 16px;
}

.green {
    background-color: #27ae60;
    color: white;
    padding: 5px 15px;
    border-radius: 10px;
}

.red {
    background-color: #e74c3c;
    color: white;
    padding: 5px 15px;
    border-radius: 10px;
}

.blue {
    background-color: #3498db;
    color: white;
    padding: 5px 15px;
    border-radius: 10px;
}

.purple {
    background-color: #9b59b6;
    color: white;
    padding: 5px 15px;
    border-radius: 10px;
}


.top-selling-card {
    background: linear-gradient(135deg, #2a2a72, #009ffd);
    border-radius: 10px;
    padding: 0px;
    color: white;
}

.top-selling-title {
    font-size: 1.2em;
    color: white;
}

.date-btn {
    background-color: #9b59b6;
    color: white;
    border-radius: 12px;
    padding: 6px 12px;
    font-weight: bold;
}

.branch-item {
    display: flex;
    align-items: center;
    margin-bottom: 15px;
}

.rank-icon {
    display: flex;
    align-items: center;
    margin-right: 10px;
}

.rank-badge {
    background-color: #f39c12;
    color: white;
    border-radius: 50%;
    width: 35px;
    height: 35px;
    display: flex;
    justify-content: center;
    align-items: center;
    font-weight: bold;
}

.branch-image {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    object-fit: cover;
    margin-left: 10px;
}

.branch-info {
    font-size: 14px;
    color: white;
}

.branch-name {
    font-weight: bold;
}

.branch-address {
    font-size: 0.9em;
    color: #d1d1e9;
}

.total-amount {
    margin-top: 20px;
}

.branch-total {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 10px;
}

.amount-bar {
    width: 60%;
    height: 10px;
    background-color: rgba(255, 255, 255, 0.2);
    border-radius: 5px;
    margin: 0 10px;
    position: relative;
}

.amount-fill {
    background-color: #00ff7f;
    height: 100%;
    border-radius: 5px;
}

.total {
    font-weight: bold;
    color: #00ff7f;
}

.online-container,
.offline-container {
    position: relative;
    display: inline-block;
}

.status-text {
    display: none;
    font-size: 0.8rem;
    position: absolute;
    top: 100%;
    /* Position below the number */
    left: 50%;
    transform: translateX(-50%);
    white-space: nowrap;
    /* Ensure text is in a single line */
    margin-top: 5px;
    /* Add some space between number and text */
}

.online-container:hover .status-text,
.offline-container:hover .status-text {
    display: inline-block;
    /* Show the status text on hover */
}


/* My Favourite */
/* Favourites Card Styles */

.favourites-container {
    padding: 20px;
    background: linear-gradient(145deg, #e3f1ff, #ffffff);
    border-radius: 10px;
}

.favourite-card {
    background-color: white;
    border-radius: 10px;
    box-shadow: 0px 2px 8px rgba(0, 0, 0, 0.1);
    display: flex;
    align-items: center;
    padding: 20px;
    margin-bottom: 15px;
    cursor: pointer;
    transition: box-shadow 0.3s ease;
}

.favourite-card .delete-icon {
    position: absolute;
    bottom: 15px;
    right: 15px;
    background-color: white;
    /* Light red background for visibility */
    color: #ef3b3b;
    border-radius: 25%;
    padding: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.favourite-card .delete-icon:hover {
    background-color: rgb(245, 232, 232);
    /* Darker red on hover */
}

.favourite-card:hover {
    box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.2);
}

.icon-container {
    background-color: #eee9e9;
    border-radius: 50%;
    padding: 10px;
    margin-right: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.card-content .title {
    font-size: 1.2rem;
    font-weight: bold;
}

.add-card {
    display: flex;
    justify-content: center;
    align-items: center;
    background-color: white;
    color: #c1c1c1;
    font-size: 32px;
    border: 2px dashed #c1c1c1;
    transition: all 0.3s ease;
}

.add-card:hover {
    background-color: #e0e0f0;
    border-color: #b1b1b1;
}

/* Modal Styles */
.modal-header {
    background-color: #3b5998;
    color: white;
}

.modal-footer .btn-primary {
    background-color: #ff9900;
    border: none;
}

.btn-group .btn {
    margin-left: 2px;
}

.custom-btn-group .custom-btn {
    font-size: 10px;
    /* Reduce font size */
    padding: 2px 6px;
    /* Adjust padding for smaller buttons */
    border-radius: 4px;
    /* Make the buttons slightly rounded */
}

.gauge-legend {
    margin-top: 5px;
    font-size: 10px;
}

.gauge-legend div {
    display: inline-block;
    margin-right: 15px;
    vertical-align: top;
}

.gauge-legend span {
    display: inline-block;
    width: 10px;
    height: 10px;
    margin-right: 5px;
    border-radius: 50%;
}

.div-background {
    background: linear-gradient(145deg, #e3f1ff, #ffffff);
}

.monthly-selling-card-new {
    background: linear-gradient(150deg, #194748, #d1cdc3);
    border-radius: 10px;
    padding: 0px;
    color: white;
}

.monthly-selling-card {
    /* background: linear-gradient(150deg, #21888B, #FCBA18); */
    background: linear-gradient(150deg, #065254, #d1cdc3);
    /* background: linear-gradient(150deg, #194748, #d1cdc3); */
    border-radius: 10px;
    padding: 0px;
    color: white;
}

.monthly-selling-title {
    font-size: 1.0em;
    color: white;
}

.monthly-date-btn {
    background-color: #9b59b6;
    color: white;
    border-radius: 12px;
    padding: 6px 12px;
    font-weight: bold;
}

.monthly-branch-item {
    display: inline-flex;
    align-items: center;
    margin-bottom: 15px;
}

.monthly-rank-icon {
    display: inline-flex;
    align-items: center;
    margin-right: 10px;
}

.monthly-rank-badge {
    background-color: #21888B;
    color: white;
    border-radius: 50%;
    width: 35px;
    height: 35px;
    display: inline-flex;
    justify-content: center;
    align-items: center;
    font-weight: bold;
}

.monthly-branch-image {
    width: 90px;
    height: 20px;
    border-radius: 50%;
    object-fit: cover;
    margin-left: 6px;
    font-weight: bold;
}

.monthly-branch-info {
    font-size: 14px;
    color: white;
}

.monthly-branch-name {
    font-size: 0.9em;
    color: #FFFFE0;
}

.monthly-branch-address {
    font-size: 0.9em;
    color: #FFFFE0;
}

.monthly-total-amount {
    margin-top: 20px;
}

.monthly-branch-total {
    display: inline-flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 10px;
}


.expand-btn {
    background: transparent;
    border: none;
    color: white;
    font-size: 1.2rem;
    cursor: pointer;
}

.expand-btn:hover {
    color: #21888B;
}

.fas.fa-expand {
    font-size: 1.0em;
}

.row {
    display: flex;
    /* Arrange children in a horizontal row */
    margin-bottom: 10px;
    /* Add some spacing between rows */
}

.cell {
    flex: 1;
    /* Make all cells take equal width */
    padding: 5px;
    /* Add some padding for better readability */
    text-align: center;
    /* Center-align text in cells */
    border: 1px solid #ddd;
    /* Add borders for better visualization */
}

.custom-size {
    background-color: white;
    border-radius: 10px;
}

.custom-size .vs__search::placeholder {
    color: black;
}
</style>
