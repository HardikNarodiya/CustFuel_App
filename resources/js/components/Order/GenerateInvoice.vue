<template>
    <div class="container">

        <div id="div_receipt" align="center">
            <table id="table_headerpart"
                style="width: 350px; border: 1px solid grey; font-size: 10px; font-weight: bold;">
                <tr>
                    <td>
                        <table>
                            <tr>
                                <td width="30%"></td>
                                <td width="30%" align="center">
                                    <img src="/images/karan_logo.png" alt="Project Logo"
                                        style="width: 150px;height: 60px;" />
                                </td>
                                <td width="30%"></td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>

            <table id="table_middlepart" cellpadding="0" cellspacing="0"
                style="width: 350px; border: 1px solid grey; font-size: 14px; font-weight: bold;">
                <tr>
                    <td>
                        <table width="100%">
                            <tr>
                                <td width="35%" align="left">Customer Name</td>
                                <td width="10%">:</td>
                                <td width="40%" align="left">{{ invoiceData.id.Customer_Name }}</td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td>
                        <table width="100%">
                            <tr>
                                <td width="35%" align="left">Order Number</td>
                                <td width="10%">:</td>
                                <td width="40%" align="left">{{ invoiceData.id.Order_No }}</td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td>
                        <table width="100%">
                            <tr>
                                <td width="35%" align="left">Generate Date</td>
                                <td width="10%">:</td>
                                <td width="40%" align="left">{{ invoiceData.id.Create_Date }}</td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td>
                        <table width="100%">
                            <tr>
                                <td width="35%" align="left">Product</td>
                                <td width="10%">:</td>
                                <td width="40%" align="left">{{ invoiceData.id.Product_Name }}</td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <tr>
                    <td>
                        <table width="100%">
                            <tr>
                                <td width="35%" align="left">Quantity</td>
                                <td width="10%">:</td>
                                <td width="40%" align="left">{{ invoiceData.id.Volume }}</td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <tr>
                    <td>
                        <table width="100%">
                            <tr>
                                <td width="35%" align="left">Vehicle No</td>
                                <td width="10%">:</td>
                                <td width="40%" align="left">{{ invoiceData.id.Vehicle_No }}</td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <tr>
                    <td>
                        <table width="100%">
                            <tr>
                                <td width="35%" align="left">Driver Name</td>
                                <td width="10%">:</td>
                                <td width="40%" align="left">{{ invoiceData.id.Driver_Name }}</td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td>
                        <table width="100%">
                            <tr>
                                <td width="35%" align="left">Driver No</td>
                                <td width="10%">:</td>
                                <td width="40%" align="left">{{ invoiceData.id.Driver_No }}</td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>

            <table id="table_footerpart"
                style="width: 350px; border: 1px solid grey; font-size: 17px; font-weight: bold;">
                <tr>
                    <td align="center" style="color:black;font-weight: 700;">
                        Thank You
                    </td>
                </tr>

            </table>
        </div>

    </div>
</template>

<script>
export default {
    data() {
        return {
            invoiceData: {}
        };
    },
    created() {
        this.invoiceData = this.$route.params;
    },
    methods: {
        generatePDF() {
            // Logic to generate PDF
            console.log('Generating PDF for:', this.invoiceData);
            // Add your PDF generation logic here
        }
    }
};
</script>
