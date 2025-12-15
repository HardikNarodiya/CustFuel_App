<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <div class="card-body">
                <!-- Full screen loader -->
                <!-- <loadingoverlay-component v-if="loading"></loadingoverlay-component> -->
                <!-- Simple loader -->
                <!-- <loadingtable-component v-if="loading"></loadingtable-component> -->
                <form @submit.prevent="submitForm" class="form-horizontal">
                    <div class="card-body">
                        <div class="form-group row position-relative">
                            <!-- 🔄 Spinner Overlay -->
                            <div v-if="formLoading"
                                class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                                style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                                <i class="fa fa-refresh mr-3" :class="{ 'fa-spin': formLoading }"></i>
                                <strong>{{ $t("Please_Wait...") }}</strong>
                            </div>
                            <div class="form-group row w-100">

                                <!-- <div class="col-md-1"></div> -->
                                <label class="col-sm-2 col-form-label">{{ $t("Start_Date") }}</label>
                                <div class="col-md-3">
                                    <date-picker id="Start_Date" :value="para.Start_Date" @input="updateSdate"
                                        :config="options" required autocomplete="off"></date-picker>
                                </div>
                                <!-- <div class="col-md-1"></div> -->
                                <label class="col-sm-2 col-form-label">{{ $t("End_Date") }}</label>
                                <div class="col-md-3">
                                    <date-picker id="End_Date" :value="para.End_Date" @input="updateEdate"
                                        :config="options" required autocomplete="off"></date-picker>
                                </div>
                            </div>
                            <div class="form-group row w-100">
                                <label class="col-sm-2 col-form-label">{{ $t("Customer") }}</label>
                                <div class="col-md-3">
                                    <v-select name="Cust_Id" label="Customer_Name" @input="updatecustomer"
                                        :value="para.Cust_Id" :reduce="(Cust_Id) => Cust_Id.Cust_Id" :options="customer"
                                        :disabled="user.Role_Id === 5">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!para.Cust_Id" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                                <div class="col-sm-2"></div>
                                <div class="col-md-1">
                                    <vue-button-spinner class="btn btn-primary btn-block btn-sm"
                                        :isLoading="tableLoading" :disabled="tableLoading">
                                        <template v-if="!tableLoading">{{ $t("Go") }}</template>
                                        <template v-if="tableLoading">{{ $t("Wait...") }}</template>
                                    </vue-button-spinner>
                                </div>
                                <div class="col-md-1">
                                    <download-excel :data="excel" :header="ExcelHeader" name="CustomerLedgerReport.xls">
                                        <input type="button" class="btn btn-block btn-sm btn-success" value="XLS"
                                            :disabled="reportdata.length == 0" />
                                    </download-excel>
                                </div>
                                <div class="col-md-1">
                                    <input @click="generatePDF" type="button" class="btn btn-block btn-sm btn-info"
                                        value="PDF" :disabled="reportdata.length == 0">
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                <!-- <h5>{{ payment }}</h5> -->
                <div class="table-responsive"
                    :style="(reportdata.length > 0) ? { maxHeight: '650px', overflowY: 'auto' } : {}">
                    <table class="table table-striped table-hover table-bordered  text-center table-sm"
                        style="color: #194894">
                        <thead>
                            <tr>
                                <th>{{ $t("Index") }}</th>
                                <th>{{ $t("Station") }}</th>
                                <th>{{ $t("StationName") }}</th>
                                <th>{{ $t("DateTime") }}</th>
                                <th>{{ $t("Order_No") }}</th>
                                <th>{{ $t("Reference_No") }}</th>
                                <th>{{ $t("Truck_No") }}</th>
                                <th>{{ $t("Product") }}</th>
                                <th>{{ $t("Quantity") }}</th>
                                <th>{{ $t("Unit_Price") }}</th>
                                <!-- <th>{{ $t("NormalAmount") }}</th> -->
                                <th>{{ $t("Amount") }}</th>
                                <th>{{ $t("Entry_Type") }}</th>
                                <!-- <th>{{ $t("NormalCumulative") }}</th> -->
                                <th>{{ $t("Cumulative") }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-if="tableLoading">
                                <td colspan="15"><strong>{{ $t("Loading_data...") }} </strong></td>
                            </tr>
                            <tr v-else-if="reportdata.length === 0">
                                <td class="text-center" colspan="15">({{ $t("No_Data") }})</td>
                            </tr>
                            <tr v-else v-for="(list, index) in reportdata" :key="list.id">
                                <td>{{ index + 1 }}</td>
                                <td>{{ list.Site_Id }}</td>
                                <td>{{ list.Site_Name }}</td>
                                <td>{{ list.DateTime }}</td>
                                <td>{{ list.Order_No }}</td>
                                <td :class="(list.EntryType) == 'Credit' ? 'text-info font-weight-bold' : ''">
                                    {{ list.OrderRefNo }}</td>
                                <td>{{ list.Vehicle_No }}</td>
                                <td>{{ list.Product_Name }}</td>
                                <!-- <td>{{ isNaN(parseFloat(list.Volume)) ? '' : parseFloat(list.Volume).toFixed(2) }}
                                </td> -->
                                <td>{{ isNaN(parseFloat(list.Volume)) ? '' :
                                    parseFloat(list.Volume).toLocaleString('en-US', {
                                        minimumFractionDigits: 2, maximumFractionDigits: 2
                                    }) }}</td>
                                <td>{{ list.unit_price }}</td>
                                <!-- <td>{{ list.FuelAmount }}</td> -->
                                <!-- <td>{{ Number(list.FuelAmount).toLocaleString() }}</td> -->

                                <td v-if="['RWF', 'MWK', 'MZN'].includes(payment.Payment_CurrencyType)">
                                    {{ (Number(list.FuelAmount) * payment.ExchangeRate).toLocaleString() }}
                                </td>

                                <td v-else-if="payment.Payment_CurrencyType === 'USD'">
                                    {{ (Number(list.FuelAmount) / payment.ExchangeRate).toLocaleString() }}
                                </td>

                                <td v-else>
                                    {{ Number(list.FuelAmount).toLocaleString() }}
                                </td>

                                <td>
                                    <div :class="(list.EntryType) == 'Credit' ? 'bg-success' : 'bg-danger'"
                                        style="color: white">
                                        {{ list.EntryType }}
                                    </div>
                                </td>

                                <!-- <td>
                                    {{ Number(list.cumulative).toLocaleString() }}
                                </td> -->
                                <td v-if="['RWF', 'MWK', 'MZN'].includes(payment.Payment_CurrencyType)">
                                    {{ (Number(list.cumulative) * payment.ExchangeRate).toLocaleString() }}
                                </td>

                                <td v-else-if="payment.Payment_CurrencyType === 'USD'">
                                    {{ (Number(list.cumulative) / payment.ExchangeRate).toLocaleString() }}
                                </td>

                                <td v-else>
                                    {{ Number(list.cumulative).toLocaleString() }}
                                </td>

                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import { mapGetters, mapActions } from "vuex";
import jsPDF from "jspdf";
import autoTable from "jspdf-autotable";
import Status from "../../Extra/Comp/TdOrderStatus.vue";
export default {
    data() {
        return {
            page_head: {
                name: "Customer Ledger Report",
            },
            options: {
                // format: "YYYY-MM-DD hh:mm",
                format: "YYYY/MM/DD", // 24hours
                useCurrent: true,
            },
            payment: payment,
            tblClass: "table-bordered",
            tblStyle: "color:#194894",
            columns: [
                //not in use
                { title: "Customer Name", field: "Customer_Name" },
                {
                    title: "Entry Type",
                    field: "EntryType",
                    tdComp: Status,
                    tdStyle: "width:8%",
                    tdClass: "text-center",
                    thClass: "text-center",
                },
                { title: "Date", field: "DateTime" },
                { title: "Reference No", field: "Ref_No" },
                { title: "Amount", field: "Amount" },
                { title: "Opening Balance", field: "Opening_bal" },
                { title: "Closing Balance", field: "Closing_bal" },
                { title: "Vehicle No", field: "Vehicle_No" },
            ],
            total: 0,
            query: {},
            Pagination: false,
            HeaderSettings: false,
            headerprops: {
                headername: "Customer Ledger Report",
                issummary: true,
                isadd_icon: false,
                isrestore_icon: false,
            },
        };
    },
    created() {
        this.fetchcustomer()
            .then(() => { })
            .catch((error) => {
                this.$awn.warning(error);
                this.$router.push({ name: "unauthorize" });
            });
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("CustomerLedgerIndex", [
            "formLoading",
            "tableLoading",
            "para",
            "customer",
            "customerdata", //this is for Excel and Pdf header data
            "reportdata",
            "excel",
            "user",
            "ExcelHeader"
        ]),
    },
    methods: {
        ...mapActions("CustomerLedgerIndex", [
            "resetstate",
            "fetchcustomer",
            "fetchdata",
            "setSdate",
            "setEdate",
            "setcustomer",
        ]),
        updatecustomer(value) {
            this.setcustomer(value);
        },
        updateSdate(value) {
            this.setSdate(value);
        },
        updateEdate(value) {
            this.setEdate(value);
        },
        submitForm() {
            this.fetchdata().then(response => {
                // this.$awn.success(response);
            })
                .catch((error) => {
                    this.$awn.warning(error);
                });
        },
        generatePDF() {
            const orientation = "landscape";
            const doc = new jsPDF({ orientation: orientation });
            const ReportDates =
                this.para.Start_Date + " - " + this.para.End_Date;
            const Currency =
                this.customerdata.Payment_Currency == 1
                    ? "ZMW"
                    : this.customerdata.Payment_Currency == 2
                        ? "USD"
                        : this.customerdata.Payment_Currency == 3
                            ? "RWF"
                            : "";
            // Company Name
            doc.setFontSize(15);
            doc.setFont("helvetica", "bold");
            doc.text("Karan Group", 20, 15);

            // Company Address
            doc.setFontSize(12);
            doc.setFont("helvetica", "normal");
            doc.text("P.O.BOX 31874, SUB 3/N1/609, OFF ZAMBEZI ROAD, ROMA, LUSAKA - ZAMBIA", 20, 25);

            // Logo
            const logo = "/images/karan_logo.png";
            doc.addImage(logo, "PNG", doc.internal.pageSize.width - 60, 10, 40, 15); // Right-aligned logo

            // Line Separator
            doc.setLineWidth(0.);
            doc.line(20, 30, doc.internal.pageSize.width - 20, 30);

            // Customer Details (Left aligned)
            // Set Font Size
            doc.setFontSize(10);

            // Set base Y position and line spacing
            let yPos = 40;
            const lineSpacing = 7; // Adjust this to control spacing

            // Customer Details (Left-aligned)
            doc.setFont("helvetica", "bold");
            doc.text("Bill To:", 20, yPos);
            doc.setFont("helvetica", "normal");
            doc.text('', 60, yPos);
            yPos += lineSpacing;

            doc.setFont("helvetica", "bold");
            doc.text("Customer Name:", 20, yPos);
            doc.setFont("helvetica", "normal");
            doc.text(this.customerdata.Customer_Name, 60, yPos);
            yPos += lineSpacing;

            doc.setFont("helvetica", "bold");
            doc.text("Address:", 20, yPos);
            doc.setFont("helvetica", "normal");
            doc.text(this.customerdata.Address, 60, yPos);
            yPos += lineSpacing;

            doc.setFont("helvetica", "bold");
            doc.text("TPIN:", 20, yPos);
            doc.setFont("helvetica", "normal");
            doc.text(this.customerdata.Company_Register_No != null ? this.customerdata.Company_Register_No : '', 60, yPos);
            yPos += lineSpacing;

            doc.setFont("helvetica", "bold");
            doc.text("Phone No:", 20, yPos);
            doc.setFont("helvetica", "normal");
            doc.text(this.customerdata.Mobile_No, 60, yPos);
            yPos += lineSpacing;

            doc.setFont("helvetica", "bold");
            doc.text("Currency:", 20, yPos);
            doc.setFont("helvetica", "normal");
            doc.text(Currency, 60, yPos);
            yPos += lineSpacing;

            // Financial Details (Right-aligned)
            const pageWidth = doc.internal.pageSize.width;
            let rightYPos = 40; // Reset Y position for right-aligned text

            doc.setFont("helvetica", "bold");
            doc.text("Credit Days:", pageWidth - 100, rightYPos);
            doc.setFont("helvetica", "normal");
            doc.text("14", pageWidth - 40, rightYPos, { align: "right" });
            rightYPos += lineSpacing;

            doc.setFont("helvetica", "bold");
            doc.text("Credit Limit:", pageWidth - 100, rightYPos);
            doc.setFont("helvetica", "normal");
            doc.text(this.customerdata.Opening_Balance, pageWidth - 40, rightYPos, { align: "right" });
            rightYPos += lineSpacing;

            doc.setFont("helvetica", "bold");
            doc.text("Statement Period:", pageWidth - 100, rightYPos);
            doc.setFont("helvetica", "normal");
            doc.text(ReportDates, pageWidth - 30, rightYPos, { align: "right" });
            rightYPos += lineSpacing;

            doc.setFont("helvetica", "bold");
            doc.text("Previous Balance:", pageWidth - 100, rightYPos);
            doc.setFont("helvetica", "normal");
            doc.text(this.customerdata.Previous_bal.toFixed(2), pageWidth - 40, rightYPos, { align: "right" });
            rightYPos += lineSpacing;

            doc.setFont("helvetica", "bold");
            doc.text("Total Credit:", pageWidth - 100, rightYPos);
            doc.setFont("helvetica", "normal");
            doc.text(this.customerdata.Total_Credit.toFixed(2), pageWidth - 40, rightYPos, { align: "right" });
            rightYPos += lineSpacing;

            doc.setFont("helvetica", "bold");
            doc.text("Total Debit:", pageWidth - 100, rightYPos);
            doc.setFont("helvetica", "normal");
            doc.text(this.customerdata.Total_Debit.toFixed(2), pageWidth - 40, rightYPos, { align: "right" });
            rightYPos += lineSpacing;

            doc.setFont("helvetica", "bold");
            doc.text("Total Due:", pageWidth - 100, rightYPos);
            doc.setFont("helvetica", "normal");
            doc.text(this.customerdata.Total_Due.toFixed(2), pageWidth - 40, rightYPos, { align: "right" });
            rightYPos += lineSpacing;

            // Line Separator before Table
            doc.line(20, rightYPos + 2, pageWidth - 20, rightYPos + 2);

            // Define table columns
            const columns = [
                "Index",
                "Station",
                "StationName",
                "DateTime",
                "Order No",
                "Reference No",
                "Truck No",
                "Product",
                "Quantity",
                "Unit Price",
                "Amount",
                "Entry Type",
                "Cumulative",
            ];
            // Format data into table rows
            const rows = this.reportdata.map((list, index) => [
                index + 1, // Increment index properly
                list.Site_Id,
                list.Site_Name,
                list.DateTime,
                list.Order_No,
                list.OrderRefNo,
                list.Vehicle_No,
                list.Product_Name,
                list.Volume,
                list.unit_price,
                list.FuelAmount,
                list.EntryType,
                list.cumulative,
            ]);

            // Generate table with styling
            autoTable(doc, {
                startY: 100, // Position below header & details
                head: [columns],
                body: rows,
                headStyles: {
                    fontSize: 10,
                    fontStyle: "bold",
                    fillColor: [100, 100, 255], // Light blue background
                    textColor: [255, 255, 255], // White text
                },
                styles: {
                    fontSize: 10,
                    overflow: "linebreak",
                    cellPadding: 2,
                },
                columnStyles: {
                    0: { cellWidth: "auto" },
                    1: { cellWidth: "auto" },
                    2: { cellWidth: "auto" },
                },
            });

            // Save PDF
            doc.save("CustomerLedgerReport.pdf");
        }

        //Old One Working(but change formate)
        // generatePDF() {
        //     // Create PDF in landscape mode
        //     const doc = new jsPDF({ orientation: "landscape" });

        //     // Set logo (Ensure it's inside the 'public/images/' folder)
        //     const logo = "/images/karan_logo.png";

        //     // Add logo in the top-left corner
        //     doc.addImage(logo, "PNG", 20, 10, 40, 15); // (image, type, X, Y, width, height)

        //     // Get the page width for right-aligned text
        //     const pageWidth = doc.internal.pageSize.width;

        //     doc.setFontSize(10);
        //     // Add title (Right aligned)
        //     doc.text("INVOICE STATEMENT", pageWidth - 20, 15, { align: "right" });
        //     doc.text(`${this.customerdata.Customer_Name}`, pageWidth - 20, 30, { align: "right" });
        //     // Add date range (Right aligned, below title)
        //     doc.text(`From: ${this.para.Start_Date} - ${this.para.End_Date}`, pageWidth - 20, 25, { align: "right" });

        //     // Define table columns
        //     const columns = [
        //         "Index",
        //         "DateTime",
        //         "Order No",
        //         "Truck No",
        //         "Station",
        //         "Product",
        //         "Quantity",
        //         "Unit Price",
        //         "Amount",
        //         "Entry Type",
        //         "Opening Balance",
        //         "Closing Balance",
        //     ];

        //     // Format data into table rows
        //     const rows = this.reportdata.map((list, index) => [
        //         index + 1,  // Increment index properly
        //         list.DateTime,
        //         list.Order_No,
        //         list.Vehicle_No,
        //         list.Site_Id,
        //         list.Product_Name,
        //         list.Volume,
        //         list.unit_price,
        //         list.FuelAmount,
        //         list.EntryType,
        //         list.Opening_bal,
        //         list.Closing_bal,
        //     ]);

        //     // Generate table with styling
        //     autoTable(doc, {
        //         startY: 35, // Position below header & logo
        //         head: [columns],
        //         body: rows,
        //         headStyles: {
        //             fontSize: 10,            // Larger header font
        //             fontStyle: "bold",       // Bold headers
        //             fillColor: [100, 100, 255], // Light blue background
        //             textColor: [255, 255, 255], // White text
        //         },
        //         styles: {
        //             fontSize: 10,             // Default table font size
        //             overflow: "linebreak",    // Prevent text cutoff
        //             cellPadding: 2,           // Padding inside cells
        //         },
        //         columnStyles: {
        //             0: { cellWidth: "auto" }, // Adjust column widths dynamically
        //             1: { cellWidth: "auto" },
        //             2: { cellWidth: "auto" },
        //         },
        //     });

        //     // Save PDF
        //     doc.save("CustomerLedgerReport.pdf");
        // }

    },
};
</script>
