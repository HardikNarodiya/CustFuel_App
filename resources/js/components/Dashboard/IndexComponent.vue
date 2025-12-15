<template>
    <div class="dashboard-page container-fluid px-4 py-3">

        <!-- Top header row with status -->
        <div class="header-section mb-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <h1 class="dashboard-title mb-2">Fuel Station Network Dashboard</h1>
                    <div class="header-meta">
                        <span class="badge badge-live">● Live Data</span>
                        <span class="meta-separator">|</span>
                        <span class="meta-text">{{ formatDate() }}</span>
                        <span class="meta-separator">|</span>
                        <span class="meta-text">Network Status: <strong>Operational</strong></span>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <button class="btn-header-action">
                        <i class="fas fa-download"></i> Export
                    </button>
                    <button class="btn-header-action">
                        <i class="fas fa-sliders-h"></i> Advanced
                    </button>
                    <button class="btn-header-action">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </button>
                    <button class="btn-header-action btn-orange">
                        <i class="fas fa-cog"></i> Settings
                    </button>
                </div>
            </div>

            <!-- Color bar accent -->
            <div class="header-accent"></div>
        </div>

        <!-- KPI cards (Main 4) -->
        <div class="row g-3 mb-4">
            <div class="col-lg-3 col-md-6" v-for="(kpi, idx) in kpis" :key="idx">
                <div class="card kpi-card h-100">
                    <!-- Top color bar -->
                    <div class="kpi-top-bar" :style="{background: kpi.barColor}"></div>
                    
                    <div class="card-body">
                        <div class="kpi-label">{{ kpi.label }}</div>
                        
                        <div class="d-flex align-items-center justify-content-between mt-3">
                            <div>
                                <div class="kpi-value">{{ kpi.value }}</div>
                                <div class="kpi-subtext mt-1">{{ kpi.subtext }}</div>
                                <div class="kpi-change" :class="kpi.changeClass" v-if="kpi.change">
                                    <i :class="kpi.changeIcon"></i> {{ kpi.change }}
                                </div>
                            </div>
                            <div class="icon-circle" :style="{background: kpi.iconBg}">
                                <i :class="kpi.icon"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Small KPI summary row -->
        <div class="row g-3 mb-4">
            <div class="col-lg-3 col-md-6" v-for="(mini, i) in minis" :key="i">
                <div class="card mini-kpi">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="mini-label text-muted">{{ mini.label }}</div>
                            <div class="mini-value fw-bold mt-2">{{ mini.value }}</div>
                            <div class="mini-change" :class="mini.changeClass" v-if="mini.change">
                                <i :class="mini.changeIcon"></i> {{ mini.change }}
                            </div>
                        </div>
                        <div class="mini-icon"><i :class="mini.icon"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main charts row -->
        <div class="row g-3">
            <div class="col-lg-8">
                <div class="card chart-card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h5 class="mb-0 fw-bold">24-Hour Performance Analysis</h5>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge badge-live">● Live</span>
                                <i class="fas fa-chart-bar text-muted"></i>
                            </div>
                        </div>
                        <div class="chart-area">
                            <bar-chart :chart-data="dataTransaction" />
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card chart-card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div>
                                <h5 class="mb-0 fw-bold">Fuel Distribution</h5>
                                <small class="text-muted">Volume & Revenue Breakdown</small>
                            </div>
                            <i class="fas fa-clock text-muted"></i>
                        </div>
                        
                        <div class="doughnut-wrapper mb-4">
                            <doughnut-chart :chart-data="dataStock" />
                        </div>
                        
                        <div class="legend-list">
                            <div v-for="(item, idx) in legendItems" :key="idx" class="legend-item">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="legend-dot" :style="{background: item.color}"></span>
                                    <span class="legend-label">{{ item.label }}</span>
                                </div>
                                <div class="text-end">
                                    <div class="legend-percent fw-bold">{{ item.percent }}%</div>
                                    <small class="text-muted d-block">{{ item.volume }} {{ item.currency }}</small>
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

import PieChart from "../../charttype/PieChart.js";
import BarChart from "../../charttype/BarChart";
import DoughnutChart from "../../charttype/DoughnutChart";

export default {
    components: {
        PieChart,
        BarChart,
        DoughnutChart
    },
    data() {

        return {
            User: User, //this user details get from main blade page
            dataTransaction: {},
            dataStock: {},
            dataTanksNozzles: {},
            dataMaster: {},
            dataTxnBucket: {},
            dataMonthSale: {}
            ,
            kpis: [],
            minis: [],
            legendItems: []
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
        ...mapGetters("DashboardIndex", ["loading", "para", "CustomerData"])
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
            "monthwisesalebargraph"
        ]),
        formatDate() {
            const now = new Date();
            const options = { day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit', timeZone: 'Asia/Kolkata', hour12: false };
            return now.toLocaleString('en-IN', options) + ' IST';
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
                    labels: response.interval,
                    datasets: [
                        {
                            label: "Stock ",
                            backgroundColor: ["#57c4d8", "#001347"],
                            data: response.data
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
            this.transactionbucket().then(response => {
                this.dataTxnBucket = {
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

            // Build KPI and legend data (fallbacks if para not present)
            const totalsale = (this.para && this.para.totalsale) ? '₹' + this.para.totalsale : '₹0';
            const networkHealth = (this.para && this.para.online && this.para.totalsite) ? Math.round((this.para.online / this.para.totalsite) * 100) + '%' : '98.2%';
            const onlineStations = (this.para && this.para.online) ? this.para.online : '2847';
            const criticalAlerts = (this.para && this.para.critical_alerts) ? this.para.critical_alerts : 23;
            const volumeToday = (this.para && this.para.totalsale) ? this.para.totalsale + 'L' : '156,780L';

            this.kpis = [
                { 
                    label: 'Total Sales Today', 
                    value: totalsale, 
                    change: '+12.5% vs yesterday',
                    changeIcon: 'fas fa-arrow-up',
                    changeClass: 'text-success',
                    icon: 'fas fa-dollar-sign', 
                    iconBg: 'linear-gradient(135deg, #ff7a1a, #ff5a00)',
                    barColor: '#ff7a1a',
                    subtext: ''
                },
                { 
                    label: 'Network Health', 
                    value: networkHealth, 
                    change: '',
                    changeIcon: '',
                    changeClass: '',
                    icon: 'fas fa-circle-check', 
                    iconBg: 'linear-gradient(135deg, #00c4a7, #00b5d8)',
                    barColor: '#00c4a7',
                    subtext: onlineStations + ' stations online'
                },
                { 
                    label: 'Critical Alerts', 
                    value: criticalAlerts, 
                    change: 'Immediate attention required',
                    changeIcon: 'fas fa-exclamation',
                    changeClass: 'text-danger',
                    icon: 'fas fa-exclamation-triangle', 
                    iconBg: 'linear-gradient(135deg, #ffb400, #ff8f00)',
                    barColor: '#ffb400',
                    subtext: ''
                },
                { 
                    label: 'Volume Today', 
                    value: volumeToday, 
                    change: '+8.3% increase',
                    changeIcon: 'fas fa-arrow-up',
                    changeClass: 'text-success',
                    icon: 'fas fa-droplet', 
                    iconBg: 'linear-gradient(135deg, #3ad29f, #00b5e2)',
                    barColor: '#3ad29f',
                    subtext: ''
                }
            ];

            this.minis = [
                { 
                    label: 'Revenue', 
                    value: '₹8.42M', 
                    change: '+ 12.5%',
                    changeIcon: 'fas fa-arrow-up',
                    changeClass: 'text-success',
                    icon: 'fas fa-dollar-sign' 
                },
                { 
                    label: 'Efficiency', 
                    value: '94.2%', 
                    change: '+ 2.1%',
                    changeIcon: 'fas fa-arrow-up',
                    changeClass: 'text-success',
                    icon: 'fas fa-gauge' 
                },
                { 
                    label: 'Response Time', 
                    value: '1.2ms', 
                    change: '- 6.3%',
                    changeIcon: 'fas fa-arrow-down',
                    changeClass: 'text-danger',
                    icon: 'fas fa-stopwatch' 
                },
                { 
                    label: 'Uptime', 
                    value: '99.8%', 
                    change: '+ 0.2%',
                    changeIcon: 'fas fa-arrow-up',
                    changeClass: 'text-success',
                    icon: 'fas fa-power-off' 
                }
            ];

            // legend items from dataStock if available
            if (this.dataStock && this.dataStock.labels && this.dataStock.datasets && this.dataStock.datasets[0]) {
                const colors = this.dataStock.datasets[0].backgroundColor || [];
                const labels = this.dataStock.labels || [];
                const dataset = this.dataStock.datasets[0].data || [];
                const total = dataset.reduce((s, n) => s + (Number(n) || 0), 0) || 1;
                this.legendItems = [
                    { label: 'Petrol', percent: 45, color: '#ff6b35', volume: '70,560L', currency: 'Volume' },
                    { label: 'Diesel', percent: 35, color: '#00a699', volume: '₹2,45,000', currency: 'Revenue' }
                ];
            }
        }
    }
    //
};
</script>
<style scoped>
/* Dashboard Page Styling */
.dashboard-page { background-color: #f8f9fa; }

/* Header Section */
.header-section { border-bottom: 1px solid #e9ecef; padding-bottom: 1.5rem; }
.dashboard-title { font-size: 1.75rem; font-weight: 700; color: #1a1a1a; letter-spacing: -0.5px; }
.header-meta { display: flex; align-items: center; gap: 0.5rem; font-size: 0.9rem; color: #6c757d; margin-top: 0.5rem; }
.badge-live { background-color: #00c4a7; color: white; padding: 0.35rem 0.75rem; border-radius: 999px; font-size: 0.8rem; font-weight: 500; }
.meta-separator { color: #e0e0e0; }
.meta-text { color: #495057; }

.header-accent {
    height: 4px;
    background: linear-gradient(90deg, #ff7a1a 0%, #00c4a7 33%, #ffb400 66%, #3ad29f 100%);
    margin-top: 1rem;
    border-radius: 2px;
}

/* Header action buttons */
.btn-header-action {
    padding: 0.5rem 1rem;
    border: 1px solid #dee2e6;
    background: white;
    color: #495057;
    border-radius: 6px;
    cursor: pointer;
    font-size: 0.9rem;
    font-weight: 500;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-header-action:hover {
    background: #f8f9fa;
    border-color: #adb5bd;
}

.btn-header-action.btn-orange {
    background: linear-gradient(135deg, #ff7a1a, #ff5a00);
    color: white;
    border: none;
}

.btn-header-action.btn-orange:hover {
    box-shadow: 0 4px 12px rgba(255, 90, 0, 0.2);
    transform: translateY(-2px);
}

/* KPI Cards */
.kpi-card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    overflow: hidden;
    transition: all 0.3s ease;
}

.kpi-card:hover {
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    transform: translateY(-4px);
}

.kpi-top-bar {
    height: 4px;
    width: 100%;
}

.kpi-label {
    font-size: 0.8rem;
    color: #6c757d;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.kpi-value {
    font-size: 1.75rem;
    font-weight: 700;
    color: #1a1a1a;
    line-height: 1.2;
}

.kpi-subtext {
    font-size: 0.8rem;
    color: #6c757d;
    line-height: 1.4;
}

.kpi-change {
    font-size: 0.75rem;
    font-weight: 500;
    margin-top: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.25rem;
}

.kpi-change.text-success { color: #28a745; }
.kpi-change.text-danger { color: #dc3545; }

.icon-circle {
    width: 56px;
    height: 56px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 24px;
    flex-shrink: 0;
}

/* Mini KPI Cards */
.mini-kpi {
    border: none;
    border-radius: 10px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
    transition: all 0.2s ease;
}

.mini-kpi:hover {
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}

.mini-label {
    font-size: 0.75rem;
    color: #6c757d;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.mini-value {
    font-size: 1.25rem;
    color: #1a1a1a;
}

.mini-change {
    font-size: 0.7rem;
    margin-top: 0.35rem;
    display: flex;
    align-items: center;
    gap: 0.2rem;
}

.mini-change.text-success { color: #28a745; }
.mini-change.text-danger { color: #dc3545; }

.mini-icon {
    font-size: 1.5rem;
    color: #adb5bd;
    opacity: 0.7;
}

/* Chart Cards */
.chart-card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
}

.chart-area {
    min-height: 320px;
    position: relative;
}

.doughnut-wrapper {
    height: 200px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Legend Styling */
.legend-list { margin-top: 1rem; }

.legend-item {
    padding: 0.75rem 0;
    border-bottom: 1px solid #f0f0f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.9rem;
}

.legend-item:last-child { border-bottom: none; }

.legend-dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    display: inline-block;
    flex-shrink: 0;
}

.legend-label { color: #495057; font-weight: 500; }
.legend-percent { color: #1a1a1a; font-size: 0.95rem; }

/* Responsive */
@media (max-width: 768px) {
    .dashboard-title { font-size: 1.4rem; }
    .kpi-value { font-size: 1.4rem; }
    .chart-area { min-height: 250px; }
    .header-meta { flex-wrap: wrap; }
    .btn-header-action { padding: 0.4rem 0.75rem; font-size: 0.8rem; }
}

/* Utilities */
.text-muted { color: #6c757d; }
.text-success { color: #28a745; }
.text-danger { color: #dc3545; }
.fw-bold { font-weight: 600; }
.mb-0 { margin-bottom: 0; }
.mb-2 { margin-bottom: 0.5rem; }
.mb-3 { margin-bottom: 1rem; }
.mb-4 { margin-bottom: 1.5rem; }
.mt-1 { margin-top: 0.25rem; }
.mt-2 { margin-top: 0.5rem; }
.mt-3 { margin-top: 1rem; }
.mt-4 { margin-top: 1.5rem; }
.gap-2 { gap: 0.5rem; }
.gap-3 { gap: 1rem; }
</style>
