import { Doughnut, mixins } from "vue-chartjs";

const { reactiveProp } = mixins;
// const hoverLable={
// id:'hoverlable',
// afterDraw(chart,args,options)
// }
export default {
    extends: Doughnut,
    mixins: [reactiveProp],
    props: {
        chartData: {
            type: Object,
            default: null
        },
        doughnutCenterText: {
            type: String,
            default: "Default Text"
        },
        doughnutCenterTextColor: {
            type: String,
            default: "#e74a3b"
        }
    },
    data() {
        return {
            options: {
                tooltips: {
                    enabled: false // <-- this option disables tooltips
                },
                animation: {
                    animateRotate: false //for some reason it is false so please don't turn true
                },
                scales: {
                    yAxes: [
                        {
                            display: false
                        }
                    ],
                    xAxes: [
                        {
                            display: false,
                            beginAtZero: true,
                            ticks: {
                                autoSkip: false
                            }
                        }
                    ]
                },
                cutoutPercentage: 75, //chnage thickness of chart
                legend: { position: "bottom" },
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    doughnutCenterText: {
                        text: this.doughnutCenterText,
                        color: this.doughnutCenterTextColor,
                        // color: '#e74a3b', // Text color
                        fontStyle: "normal", // Font style
                        fontFamily: "Arial", // Font family
                        fontSize: 12
                    }
                }
            }
        };
    },
    watch: {
        doughnutCenterText: function(newText) {
            this.options.plugins.doughnutCenterText.text = newText;
            this.renderChart(this.chartData, this.options);
        },
        doughnutCenterTextColor: function(newColor) {
            this.options.plugins.doughnutCenterText.color = newColor;
            this.renderChart(this.chartData, this.options);
        }
    },
    methods: {
        addCenterTextPlugin() {
            this.addPlugin({
                id: "doughnutCenterText",
                beforeDraw(chart) {
                    const width = chart.chart.width;
                    const height = chart.chart.height;
                    const ctx = chart.chart.ctx;
                    ctx.restore();
                    // const fontSize = (height / 400).toFixed(2);
                    const fontSize = 1.5;
                    ctx.font = fontSize + "em Arial";
                    ctx.textBaseline = "middle";
                    ctx.fillStyle =
                        chart.options.plugins.doughnutCenterText.color;
                    const text = chart.options.plugins.doughnutCenterText.text;
                    const myArray = text.split(":");
                    const Lable = myArray[0];
                    const value = myArray[1];
                    ctx.textAlign = "center";
                    // const textX = Math.round((width - ctx.measureText(text).width) / 2);
                    const textX = Math.round(chart.chart.width / 2);
                    const textY = height / 2;
                    // ctx.fillText(text, textX, textY);
                    if (
                        Lable &&
                        Lable != undefined &&
                        Lable != "Default Text"
                    ) {
                        ctx.fillText(Lable, textX, 150);
                        ctx.fillText(value, textX, 200);
                    }
                    ctx.save();
                }
            });
        }
    },
    mounted() {
        // this.textCenter(880,"doughnut");
        // this.addPlugin({
        //     id: 'doughnut-chart',
        //     beforeDraw: function(chart) {}
        //   })
        this.addCenterTextPlugin();
        this.renderChart(this.chartData, this.options);
    }
};
