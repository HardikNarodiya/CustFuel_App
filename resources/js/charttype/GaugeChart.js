import Chart from "chart.js";

export default class GaugeChart {
    constructor(ctx, data, legendElement) {
        this.ctx = ctx;
        this.data = data;
        this.chart = null;
        this.legendElement = legendElement;
        this.initChart();
    }

    initChart() {
        this.chart = new Chart(this.ctx, {
            type: "doughnut",
            data: {
                labels: Object.keys(this.data),
                datasets: [
                    {
                        data: Object.values(this.data),
                        backgroundColor: ["#FF6B6B", "#6BCB77", "#4D96FF"],
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                cutoutPercentage: 80, // Makes it look like a gauge
                legend: {
                    display: false // Disable the default legend
                },
                rotation: Math.PI, // Start angle for half-circle
                circumference: Math.PI // End angle for half-circle
            }
        });

        this.createLegend();
    }

    createLegend() {
        // Create the legend below the chart
        const legendHTML = Object.keys(this.data).map((label, index) => {
            return `
                <div style="display: inline-block; margin-right: 10px;">
                    <span style="display: inline-block; width: 10px; height: 10px; background-color: ${this.chart.data.datasets[0].backgroundColor[index]};"></span>
                    ${label}: ${this.data[label]} 
                </div>
            `;
        }).join('');

        // Add the legend HTML to the specified element
        this.legendElement.innerHTML = legendHTML;
    }
    destroyChart() {
        if (this.chart) {
            this.chart.destroy();
        }
    }
}
