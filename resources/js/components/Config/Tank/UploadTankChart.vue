<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <form @submit.prevent="submitform" class="form-horizontal">
                <div class="card-body">
                    <div class="position-relative">
                        <div v-if="formLoading"
                            class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                            style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                            <i class="fa fa-refresh mr-3" :class="{ 'fa-spin': formLoading }"></i>
                            <strong> {{ $t("Please_Wait...") }}</strong>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">
                                <span class="text-danger">*</span>{{ $t("Plant_Code") }}
                            </label>
                            <div class="col-sm-4">
                                <input name="Site_Id" type="text" class="form-control" :value="para.Site_Id"
                                    @input="updatesiteid" required disabled />
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">
                                <span class="text-danger">*</span>{{ $t("Tank_No") }}
                            </label>
                            <div class="col-sm-4">
                                <v-select name="AllTank" label="name" :value="para.ChartTank_No" @input="updatetankno"
                                    :reduce="tank => tank.id" placeholder="Select Tank No" :options="para.AllTank">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!para.ChartTank_No" v-bind="attributes"
                                            v-on="events" />
                                    </template>
                                </v-select>
                            </div>
                            <!-- Download Button -->
                            <div class="col-sm-4">
                                <!-- <button type="button" class="btn btn-primary" @click="downloadTankChart"
                          :disabled="!para.ChartTank_No">
                          Export Tank Chart
                          </button> -->

                                <button type="button" class="btn btn-primary" @click="downloadTankChart"
                                    :disabled="!para.ChartTank_No || tankchartreport.length === 0">
                                    {{ $t("Export_Tank_Chart") }}
                                </button>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">
                                <span class="text-danger">*</span>{{ $t("Upload_Tank_Chart") }}
                            </label>
                            <div class="col-sm-4">
                                <input type="file" @change="updateFile" class="form-control" accept=".csv, .xlsx"
                                    required />

                            </div>
                            <p v-if="uploadMessage"><strong>{{ uploadMessage }}</strong></p>
                        </div>
                    </div>
                </div>
                <cardfooter-component :footerprops="footerprops"></cardfooter-component>
            </form>
        </div>
    </div>
</template>
<script>
// import axios from 'axios';
import * as XLSX from 'xlsx';
import { mapGetters, mapActions } from "vuex";
export default {
    data() {
        return {
            page_head: {
                name: this.$t("Tank_Chart_Upload")
            },
            headerprops: {
                headername: this.$t("TankChart_-_Upload"),
                issummary: false
            },
            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: this.$t("Upload"),
                disabled: false
            },
            uploadMessage: "",
        };
    },
    watch: {
        formLoading(newVal) {
            this.footerprops.disabled = newVal;
        }
    },
    created() {
        //If Site id is undefind then redirect to tank index page
        let Site_Id = this.$route.params.Site_Id;
        if (Site_Id == undefined) {
            return this.$router.push({ name: "config.summary" }).catch(() => { });
        } else {
            this.setsiteid(this.DecodeValue(Site_Id));
        }
        // this.fetchproduct();
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("TankIndex", [
            "loading",
            "formLoading",
            "para",
            "tankchartreport",
        ])
    },
    methods: {
        ...mapActions("TankIndex", [
            "resetstate",
            "setsiteid",
            "setcharttankno",
            "uploaddata",
            "setFile",
            "setTankChartData",
        ]),

        //Decode value
        DecodeValue(val) {
            //Decode the value
            return atob(val);
        },
        updatesiteid(e) {
            this.setsiteid(e.target.value);
        },
        updatetankno(value) {
            this.setcharttankno(value);
        },
        updateFile(event) {
            const file = event.target.files[0];
            if (!file) return;
            this.uploadMessage = `File Selected: ${file.name}`;
            this.setFile(file);
            this.parseFile(file);
        },

        parseFile(file) {
            const reader = new FileReader();
            reader.onload = (event) => {
                const data = new Uint8Array(event.target.result);
                const workbook = XLSX.read(data, { type: "array" });
                const sheetName = workbook.SheetNames[0];
                const sheet = workbook.Sheets[sheetName];
                // Convert sheet to JSON (including headers)
                const jsonData = XLSX.utils.sheet_to_json(sheet, { header: 1 });
                // Find the row where "Height" and "Volume" appear (case-insensitive)
                let startRowIndex = jsonData.findIndex(row =>
                    row.some(cell => cell && cell.toString().toLowerCase() === "height") &&
                    row.some(cell => cell && cell.toString().toLowerCase() === "volume")
                );
                if (startRowIndex === -1) {
                    this.$awn.warning("Columns Name Should Be Height and Volume.");
                    console.error("Height and Volume columns not found.");
                    return;
                }
                // Extract data starting from the found row
                const headers = jsonData[startRowIndex].map(header => header.toString().toLowerCase()); // Normalize headers to lowercase
                const dataRows = jsonData.slice(startRowIndex + 1); // Data after header row
                // Convert array to object format using headers
                const formattedData = dataRows.map(row => {
                    let obj = {};
                    headers.forEach((header, index) => {
                        obj[header] = row[index] || null; // Avoid undefined values
                    });
                    return obj;
                });
                this.setTankChartData(formattedData);
                // console.log("Parsed Data:", formattedData);
            };
            reader.readAsArrayBuffer(file);
        },
        submitform() {
            this.uploaddata()
                .then(response => {
                    this.$awn.success(response);
                    this.$router.go(-1);
                })
                .catch(error => {
                    this.$awn.warning(error);
                });
        },
        downloadTankChart() {
            if (!this.tankchartreport || this.tankchartreport.length === 0) {
                alert("No data available to export.");
                return;
            }
            // Convert Tank_Chart data into an array of objects
            let jsonExcel = this.tankchartreport['Tank_Chart'].map((entry) => {
                let [height, volume] = entry.split(":"); // Splitting "1:4.01" into ["1", "4.01"]
                return { Height: height, Volume: volume };
            });
            // Create a worksheet
            const ws = XLSX.utils.json_to_sheet(jsonExcel);
            // Create a workbook and append the worksheet
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, "Tank Chart");
            // Save and download the Excel file
            let fileName = `${this.tankchartreport.Site_Id}_TankNo_${this.tankchartreport.Tank_No}_TankChart.xlsx`;
            XLSX.writeFile(wb, fileName);
        }
    }
};
</script>
