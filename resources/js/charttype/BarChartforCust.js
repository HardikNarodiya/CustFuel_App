import { Bar, mixins } from 'vue-chartjs';
const { reactiveProp } = mixins;

export default {
    extends: Bar,
    mixins: [reactiveProp],
    props: {
        chartData: {
            type: Object,
            default: null
        }
    },
    data() {
        return {
            options: {
                scales: {
                    yAxes: [{
                        display: true,
                        ticks: {
                            beginAtZero: true
                        }
                    }],
                    xAxes: [{
                        display: true,
                    }]
                },
                tooltips: {
                    callbacks: {
                        label: function (tooltipItem, data) {
                            const dataset = data.datasets[tooltipItem.datasetIndex];
                            const volume = tooltipItem.yLabel;
                            const amount = dataset.amountData ? dataset.amountData[tooltipItem.index] : 0;
                            const productName = dataset.label.split(" ")[0]; // Extracts "Diesel" or "Petrol"
                            return [
                                `${productName} Volume: ${volume}`,
                                `${productName} Amount: ${amount}`
                            ];
                        }
                    }
                },                
                legend: { position: "bottom" },
                responsive: true,
                maintainAspectRatio: false
            }
        }
    },
    mounted() {
        this.renderChart(this.chartData, this.options);
    }
};
