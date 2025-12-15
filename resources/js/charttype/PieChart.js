import { Pie, mixins } from 'vue-chartjs';
const { reactiveProp } = mixins;

export default {
    extends: Pie,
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
                        
                        display: false
                    }],
                    xAxes: [{
                        display: false,
                        beginAtZero: true,
                        ticks: {
                            autoSkip: false

                        }
                    }]
                },
                legend: { position: "bottom" },
                responsive: true,
                maintainAspectRatio: false
            }
        }
    },
    mounted() {
        this.renderChart(this.chartData
            , this.options)
    }
}