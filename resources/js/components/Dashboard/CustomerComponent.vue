<template>
    <div class="dashboard-page p-4">
        <!-- Header Section -->
        <div class="header-section mb-4">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h1 class="dashboard-title mb-2">My Dashboard</h1>
                    <div class="header-meta">
                        <span class="badge-live">
                            <i class="fas fa-circle" style="font-size: 0.6rem; margin-right: 0.4rem;"></i>Active
                        </span>
                        <span class="meta-separator">•</span>
                        <span class="meta-text">{{ formatDate() }}</span>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn-header-action">
                        <i class="fas fa-download"></i> Export
                    </button>
                    <button class="btn-header-action btn-orange">
                        <i class="fas fa-plus"></i> New Order
                    </button>
                </div>
            </div>
            <div class="header-accent"></div>
        </div>

        <!-- KPI Cards Row -->
        <div class="row g-3 mb-4">
            <!-- Total Orders Card -->
            <div class="col-lg-3 col-md-6">
                <div class="card kpi-card h-100">
                    <div class="kpi-top-bar" :style="{ backgroundColor: '#ff7a1a' }"></div>
                    <div class="card-body d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <p class="kpi-label mb-2">Total Orders</p>
                            <h3 class="kpi-value mb-2">{{ CustomerData.Total_Order || 0 }}</h3>
                            <div class="kpi-change text-success">
                                <i class="fas fa-arrow-up"></i> {{ orderChange }}% this month
                            </div>
                        </div>
                        <div class="icon-circle" style="background: linear-gradient(135deg, #ff7a1a, #ff5a00);">
                            <i class="fas fa-gas-check"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Available Balance Card -->
            <div class="col-lg-3 col-md-6">
                <div class="card kpi-card h-100">
                    <div class="kpi-top-bar" :style="{ backgroundColor: '#00c4a7' }"></div>
                    <div class="card-body d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <p class="kpi-label mb-2">Available Balance</p>
                            <h3 class="kpi-value mb-2">₹{{ formatAmount(CustomerData.CustAvaBal || 0) }}</h3>
                            <p class="kpi-subtext mb-0">{{ CustomerData.CustPaycur || 'INR' }}</p>
                        </div>
                        <div class="icon-circle" style="background: linear-gradient(135deg, #00c4a7, #00b5d8);">
                            <i class="fas fa-wallet"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Completed Amount Card -->
            <div class="col-lg-3 col-md-6">
                <div class="card kpi-card h-100">
                    <div class="kpi-top-bar" :style="{ backgroundColor: '#3ad29f' }"></div>
                    <div class="card-body d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <p class="kpi-label mb-2">Completed Orders</p>
                            <h3 class="kpi-value mb-2">₹{{ formatAmount(CustomerData.Complete_Amount || 0) }}</h3>
                            <div class="kpi-change text-success">
                                <i class="fas fa-arrow-up"></i> +15.8% growth
                            </div>
                        </div>
                        <div class="icon-circle" style="background: linear-gradient(135deg, #3ad29f, #00c4a7);">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending Amount Card -->
            <div class="col-lg-3 col-md-6">
                <div class="card kpi-card h-100">
                    <div class="kpi-top-bar" :style="{ backgroundColor: '#ffb400' }"></div>
                    <div class="card-body d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <p class="kpi-label mb-2">Processing Orders</p>
                            <h3 class="kpi-value mb-2">₹{{ formatAmount(CustomerData.Pending_Amount || 0) }}</h3>
                            <div class="kpi-change text-danger">
                                <i class="fas fa-hourglass-end"></i> {{ pendingCount }} pending
                            </div>
                        </div>
                        <div class="icon-circle" style="background: linear-gradient(135deg, #ffb400, #ff8f00);">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mini Metrics Row -->
        <div class="row g-3 mb-4">
            <div class="col-lg-3 col-md-6">
                <div class="card mini-kpi h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mini-label mb-2">Avg Order Value</p>
                            <p class="mini-value mb-1">₹{{ formatAmount(avgOrderValue) }}</p>
                            <div class="mini-change text-success">
                                <i class="fas fa-arrow-up"></i> +5.2%
                            </div>
                        </div>
                        <i class="fas fa-chart-bar mini-icon"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card mini-kpi h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mini-label mb-2">Delivery Rate</p>
                            <p class="mini-value mb-1">{{ deliveryRate }}%</p>
                            <div class="mini-change text-success">
                                <i class="fas fa-arrow-up"></i> +2.1%
                            </div>
                        </div>
                        <i class="fas fa-truck mini-icon"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card mini-kpi h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mini-label mb-2">Active Orders</p>
                            <p class="mini-value mb-1">{{ activeOrders }}</p>
                            <div class="mini-change">
                                <i class="fas fa-info-circle"></i> in transit
                            </div>
                        </div>
                        <i class="fas fa-boxes mini-icon"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card mini-kpi h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mini-label mb-2">Payment Status</p>
                            <p class="mini-value mb-1" style="color: #28a745;">Clear</p>
                            <div class="mini-change text-success">
                                <i class="fas fa-check"></i> No pending
                            </div>
                        </div>
                        <i class="fas fa-credit-card mini-icon"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="row g-3 mb-4">
            <div class="col-lg-8">
                <div class="card chart-card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 font-weight-bold">Last 7 Days Order Record</h6>
                        <small class="text-muted">Weekly overview</small>
                    </div>
                    <div class="card-body">
                        <div class="chart-area">
                            <bar-chart :chart-data="datalastweekorder" />
                        </div>
                          <div class="legend-list">
                            <div v-for="item in fuelLegend" :key="item.label" class="legend-item">
                                <div>
                                    <span class="legend-dot" :style="{ backgroundColor: item.color }"></span>
                                    <span class="legend-label">{{ item.label }}</span>
                                </div>
                                <span class="legend-percent">{{ item.percent }}%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card chart-card h-100">
                    <div class="card-header">
                        <h6 class="mb-0 font-weight-bold">Fuel Distribution</h6>
                    </div>
                    <div class="card-body">
                        <div class="doughnut-wrapper">
                            <doughnut-chart :chart-data="fuelDistribution" />
                        </div>
                        <div class="legend-list">
                            <div v-for="item in fuelLegend" :key="item.label" class="legend-item">
                                <div>
                                    <span class="legend-dot" :style="{ backgroundColor: item.color }"></span>
                                    <span class="legend-label">{{ item.label }}</span>
                                </div>
                                <span class="legend-percent">{{ item.percent }}%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="row">
            <div class="col-12">
                <div class="card chart-card">
                    <div class="card-header">
                        <h6 class="mb-0 font-weight-bold">Recent Notifications</h6>
                    </div>
                    <div class="card-body">
                        <div class="recent-activity">
                            <div v-for="(notification, index) in OrderNotifications.slice(0, 5)" :key="notification.id || index" class="activity-item">
                                <div class="activity-icon">
                                    <i class="fas fa-bell"></i>
                                </div>
                                <div class="activity-content">
                                    <p class="activity-message">{{ notification.Message }}</p>
                                    <small class="activity-time">Just now</small>
                                </div>
                            </div>
                            <div v-if="OrderNotifications.length === 0" class="text-center py-4">
                                <p class="text-muted">No recent notifications</p>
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
import BarChart from "../../charttype/BarChartforCust";
import DoughnutChart from "../../charttype/DoughnutChart";

export default {
  components: {
    BarChart,
    DoughnutChart,
  },
  data() {
    return {
      User: User,
      dataMaster: {},
      datalastweekorder: {
        labels: ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
        datasets: [
          {
            label: 'Diesel',
            backgroundColor: '#9b84c2',
            data: [1200, 1900, 1500, 2200, 1800, 2100, 1600],
          },
          {
            label: 'Petrol',
            backgroundColor: '#1cc88a',
            data: [800, 1200, 1400, 1600, 1300, 1500, 1100],
          },
        ],
      },
      fuelDistribution: {
        labels: ['Petrol', 'Diesel'],
        datasets: [
          {
            data: [45, 55],
            backgroundColor: ['#efbf05', '#21888b'],
            borderColor: ['#efbf05', '#21888b'],
            borderWidth: 2,
          },
        ],
      },
      fuelLegend: [
        { label: 'Petrol', color: '#efbf05', percent: 45 },
        { label: 'Diesel', color: '#21888b', percent: 55 },
      ],
      orderChange: 12,
      pendingCount: 3,
      avgOrderValue: 28500,
      deliveryRate: 98,
      activeOrders: 5,
    };
  },
  mounted() {
    // Component initialization
  },
  created() {
    this.fatchData()
      .then(() => {
        this.updateSummary();
      })
      .catch((error) => {
        console.log(error);
      });
  },
  computed: {
    ...mapGetters("DashboardIndex", [
      "loading",
      "para",
      "CustomerData",
      "TotalorderCount",
      "OrderNotifications",
    ]),
  },
  destroyed() {
    this.resetState();
  },
  methods: {
    ...mapActions("DashboardIndex", [
      "fatchData",
      "resetState",
      "orderbargraph",
    ]),
    formatDate() {
      const now = new Date();
      return now.toLocaleString('en-IN', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: true,
        timeZone: 'Asia/Kolkata'
      }) + ' IST';
    },
    formatAmount(amount) {
      if (!amount) return '0';
      return Math.abs(amount) >= 1000000
        ? (amount / 1000000).toFixed(2) + 'M'
        : Math.abs(amount) >= 1000
        ? (amount / 1000).toFixed(2) + 'K'
        : amount.toFixed(2);
    },
    updateSummary() {
      this.orderbargraph().then((response) => {
        if (response && response.labels) {
          this.datalastweekorder = {
            labels: response.labels,
            datasets: [
              {
                label: 'Diesel',
                backgroundColor: '#21888b',
                data: response.diesel.map((item) => item.volume),
              },
              {
                label: 'Petrol',
                backgroundColor: '#efbf05',
                data: response.petrol.map((item) => item.volume),
              },
            ],
          };
        }
      });
    },
  },
};
</script>

<style scoped>
/* Dashboard Page Styling - refined */
.dashboard-page { background-color: #f8f9fa; min-height: 100vh; font-family: 'Poppins', 'Segoe UI', system-ui, -apple-system, 'Helvetica Neue', Arial, sans-serif; color: #0b0b0b; }

/* Header Section */
.header-section { border-bottom: 1px solid #e9ecef; padding-bottom: 1.5rem; }
.dashboard-title { font-size: 1.75rem; font-weight: 700; color: #1a1a1a; letter-spacing: -0.5px; }
.header-meta { display: flex; align-items: center; gap: 0.5rem; font-size: 0.9rem; color: #6c757d; margin-top: 0.5rem; }
.badge-live { background-color: #00c4a7; color: white; padding: 0.35rem 0.75rem; border-radius: 999px; font-size: 0.8rem; font-weight: 600; }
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
    border-radius: 8px;
    cursor: pointer;
    font-size: 0.9rem;
    font-weight: 600;
    transition: all 0.18s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-header-action:hover { background: #f8f9fa; border-color: #d0d7de; transform: translateY(-2px); }

.btn-header-action.btn-orange { background: linear-gradient(135deg, #ff7a1a, #ff5a00); color: white; border: none; }

.btn-header-action.btn-orange:hover { box-shadow: 0 6px 18px rgba(255,90,0,0.12); }

/* KPI Cards */
.kpi-card { border: none; border-radius: 12px; box-shadow: 0 6px 20px rgba(36,59,85,0.04); overflow: hidden; transition: all 0.25s ease; }
.kpi-card:hover { box-shadow: 0 12px 34px rgba(18,38,63,0.06); transform: translateY(-6px); }
.kpi-top-bar { height: 6px; width: 100%; }
.kpi-label { font-size: 0.78rem; color: #6c757d; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; }
.kpi-value { font-size: 1.6rem; font-weight: 700; color: #02164f; line-height: 1.1; }
.kpi-subtext { font-size: 0.8rem; color: #6c757d; }
.kpi-change { font-size: 0.78rem; font-weight: 600; margin-top: 0.5rem; display: flex; align-items: center; gap: 0.25rem; }
.kpi-change.text-success { color: #28a745; }
.kpi-change.text-danger { color: #dc3545; }
.icon-circle { width: 56px; height: 56px; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-size: 22px; flex-shrink: 0; }

/* Mini KPI Cards */
.mini-kpi { border: none; border-radius: 10px; box-shadow: 0 4px 14px rgba(18,38,63,0.04); transition: all 0.18s ease; }
.mini-kpi:hover { box-shadow: 0 8px 20px rgba(18,38,63,0.06); transform: translateY(-4px); }
.mini-label { font-size: 0.72rem; color: #6c757d; font-weight: 600; text-transform: uppercase; letter-spacing: 0.3px; }
.mini-value { font-size: 1.2rem; color: #02164f; font-weight: 700; }
.mini-change { font-size: 0.75rem; margin-top: 0.3rem; display: flex; align-items: center; gap: 0.25rem; }
.mini-change.text-success { color: #28a745; }
.mini-change.text-danger { color: #dc3545; }
.mini-icon { font-size: 1.6rem; color: #adb5bd; opacity: 0.7; }

/* Chart Cards */
.chart-card { border: none; border-radius: 12px; box-shadow: 0 8px 26px rgba(13,45,79,0.04); }
.chart-card .card-header { border-bottom: 1px solid #e9ecef; padding: 1.25rem; background: white; }
.chart-card .card-header h6 { font-size: 1rem; color: #1a1a1a; margin: 0; }
.chart-area { min-height: 320px; position: relative; }
.doughnut-wrapper { height: 200px; display: flex; align-items: center; justify-content: center; }

/* Legend Styling */
.legend-list { margin-top: 1rem; }
.legend-item { padding: 0.75rem 0; border-bottom: 1px solid #f0f0f0; display: flex; justify-content: space-between; align-items: center; font-size: 0.9rem; }
.legend-item:last-child { border-bottom: none; }
.legend-dot { width: 12px; height: 12px; border-radius: 50%; display: inline-block; flex-shrink: 0; margin-right: 0.5rem; }
.legend-label { color: #495057; font-weight: 600; }
.legend-percent { color: #1a1a1a; font-weight: 700; }

/* Recent Activity */
.recent-activity { max-height: 400px; overflow-y: auto; }
.activity-item { padding: 1rem 0; border-bottom: 1px solid #f0f0f0; display: flex; gap: 1rem; align-items: flex-start; }
.activity-item:last-child { border-bottom: none; }
.activity-icon { width: 40px; height: 40px; border-radius: 8px; background: #e7f5f3; display: flex; align-items: center; justify-content: center; color: #00c4a7; font-size: 0.9rem; flex-shrink: 0; }
.activity-message { font-size: 0.9rem; color: #495057; margin-bottom: 0.25rem; }
.activity-time { color: #adb5bd; font-size: 0.8rem; }

/* Utilities */
.gap-2 { gap: 0.5rem; }
.gap-3 { gap: 1rem; }
.g-3 { gap: 1rem; }

/* Responsive */
@media (max-width: 768px) {
    .dashboard-title { font-size: 1.4rem; }
    .kpi-value { font-size: 1.2rem; }
    .chart-area { min-height: 250px; }
    .header-meta { flex-wrap: wrap; }
    .btn-header-action { padding: 0.4rem 0.75rem; font-size: 0.8rem; }
    .dashboard-page { padding: 1rem !important; }
}
</style>
