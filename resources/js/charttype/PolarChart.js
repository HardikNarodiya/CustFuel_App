import Chart from "chart.js";

export default {
    props: {
        labels: {
            type: Array,
            required: true,
        },
        dataValues: {
            type: Array,
            required: true,
        },
        colors: {
            type: Array,
            required: true,
        },
    },
    data() {
        return {
            chart: null,
        };
    },
    methods: {
        renderChart() {
            const ctx = this.$refs.polarCanvas.getContext("2d");

            // Destroy existing chart if it exists
            if (this.chart) {
                this.chart.destroy();
            }

            // Create a new Polar Area Chart
            this.chart = new Chart(ctx, {
                type: "polarArea",
                data: {
                    // labels: ["Diesel Volume", "Petrol Volume", "Blend Volume"],
                    labels: this.labels,
                    datasets: [
                        {
                            data: this.dataValues, // Dynamically passed from the main component
                            backgroundColor: this.colors,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    legend: {
                        // position: "right",
                        position: "bottom",
                    },
                    tooltips: {
                        callbacks: {
                            label: function (tooltipItem, data) {
                                const label = data.labels[tooltipItem.index];
                                const value =
                                    data.datasets[0].data[tooltipItem.index];
                                return `${label}: ${value}`;
                            },
                        },
                    },
                },
            });
        },
    },
    watch: {
        dataValues: {
            handler() {
                this.renderChart();
            },
            deep: true,
        },
    },
    mounted() {
        this.renderChart();
    },
    template: `
    <div>
      <canvas ref="polarCanvas" width="300" height="300"></canvas>
    </div>
  `,
};
