<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <div class="card-body">
                <div class="row">
                    <div class="form-group col-md-12 row" align="right">
                        <div class="col-md-8 col-form-label">
                            <i class="fas fa-fw fa-search"></i>
                            <label for="search" class="col-form-label">{{ $t("Search:") }}</label>
                        </div>
                        <div class="col-md-3">
                            <input id="myInput" class="form-control" type="search" :placeholder="typeValue"
                                :disabled="tableLoading" @input="search" style="margin-top: 7px" />
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="fas fa-file-excel fa-2x text-700"
                                style="color: #22850a; background: none; border: none; padding: 0; margin: 0; outline: none; box-shadow: none;"
                                :disabled="tableLoading" @click="ExportCustomer()">
                            </button>
                        </div>
                    </div>
                </div>

                <div class="table-responsive"
                    :style="(indexedData.length > 0) ? { maxHeight: '650px', overflowY: 'auto' } : {}">
                    <!-- <datatable v-if="!loading" v-bind="$data" :data="indexedData" /> -->
                    <table class="table table-striped table-hover text-center table-bordered table-sm"
                        style="color: #194894">
                        <thead>
                            <tr>
                                <th>{{ $t("Index") }}</th>
                                <th>{{ $t("Actions") }}</th>
                                <th>{{ $t("Edit") }}</th>
                                <th>{{ $t("Delete") }}</th>
                                <th>{{ $t("Customer_No") }}</th>
                                <th>{{ $t("Status") }}</th>
                                <th>{{ $t("Customer_Name") }}</th>
                                <th>{{ $t("Available_Balance") }}</th>
                                <th>{{ $t("Mobile_No") }}</th>
                                <th>{{ $t("Email_Id") }}</th>
                                <th>{{ $t("Customer_Type") }}</th>
                                <th>{{ $t("Country") }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Loading State -->
                            <tr v-if="tableLoading">
                                <td colspan="26" align="center"><strong> {{ $t("Loading_data...") }}</strong></td>
                            </tr>
                            <!-- No Data State -->
                            <tr v-else-if="indexedData.length == 0">
                                <td colspan="25" align="center" style="background-color: #efefef;">
                                    ({{ $t("No_Data") }})
                                </td>
                            </tr>
                            <!-- Data Rows -->
                            <tr v-else v-for="(data, index) in indexedData" :key="data.id">

                                <td>{{ data.index }}</td>
                                <td>
                                    <DisableCustomer :row="data, xprops" />
                                </td>
                                <td>
                                    <Editbutton :row="data, xprops" />
                                </td>
                                <td>
                                    <Deletebutton :row="data, xprops" />
                                </td>
                                <td> <strong>{{ data.Customer_No }}</strong></td>
                                <td>{{ data.Status }}</td>
                                <td>{{ data.Customer_Name }}</td>
                                <td class="text-right">
                                    <strong>
                                        {{ Number(data.Final_Available).toLocaleString() }}
                                    </strong>
                                </td>
                                <td>{{ data.Mobile_No }}</td>
                                <td>{{ data.Email }}</td>
                                <td>{{ data.Customer_Type }}</td>
                                <td>{{ data.Country_name }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <br>
                <pagination class="pagination justify-content-center" v-if="!tableLoading"
                    :data="Object.assign({}, customer)" @pagination-change-page="submitForm" :limit="2"
                    style="margin-top: 5px"></pagination>
                <!-- </div> -->
            </div>
        </div>
    </div>
</template>
<script>
import { mapGetters, mapActions } from "vuex";
// import Status from "../../Extra/Comp/TdCustomerStatus.vue";
import Deletebutton from "../../Extra/Table/DeletebuttonComponent.vue";
import Editbutton from "../../Extra/Table/EditbuttonComponent.vue";
import DisableCustomer from "../../Extra/Table/DisableCustomerComponent.vue"
// import Configbutton from "../../Extra/Table/ConfigbuttonComponent.vue";

export default {
    components: {
        DisableCustomer,
        Editbutton,
        Deletebutton,
    },
    data() {
        return {
            typeValue: "",
            typeStatus: false,
            displayTextArray: [
                "You Can Search with Customer No..",
                "You Can Search with Customer Name..",
                "You Can Search with Mobile No..",
                "You Can Search with Customer Type..",
                "You Can Search with Customer Email..",
                "You Can Search with Customer Country..",
            ],
            typingSpeed: 50,
            erasingSpeed: 50,
            newTextDelay: 1000,
            displayTextArrayIndex: 0,
            charIndex: 0,

            tblClass: "table-bordered",
            tblStyle: "color:#194894",
            columns: [
                { title: this.$t("Index"), field: "index", visible: true },
                {
                    title: this.$t("Actions"),
                    tdComp: DisableCustomer,
                    visible: true,
                    thClass: "text-center",
                    tdClass: "text-center",
                },
                {
                    title: this.$t("Edit"),
                    tdComp: Editbutton,
                    visible: true,
                    thClass: "text-center",
                    tdClass: "text-center",
                },
                {
                    title: this.$t("Delete"),
                    tdComp: Deletebutton,
                    visible: true,
                    thClass: "text-center",
                    tdClass: "text-center"
                },
                { title: this.$t("Customer_No"), field: "Customer_No" },
                { title: this.$t("Status"), field: "Status" },
                { title: this.$t("Customer_Name"), field: "Customer_Name" },
                { // this is for displaying amount with coma
                    title: "Available_Balance",
                    tdComp: {
                        functional: true,
                        render(h, { props }) {
                            const amount = Number(props.row.Final_Available || 0);
                            return h("span", amount.toLocaleString());
                        }
                    },
                    thClass: "text-center",
                    tdClass: "text-right",
                },
                { title: this.$t("Mobile_No"), field: "Mobile_No" },
                { title: this.$t("Email_Id"), field: "Email" },
                { title: this.$t("Customer_Type"), field: "Customer_Type" },
                { title: this.$t("Country"), field: "Country_name" },
            ],
            page: 1,
            data: [],
            total: 0,
            summary: {},
            query: {},
            Pagination: false,
            HeaderSettings: false,
            page_head: {
                name: this.$t("Customer_Detail"), //Customer
            },
            xprops: {
                module: "CustomerIndex",
                title: this.$t("Are_you_sure_?"),
                button: "Delete",
                btnvalue: "Delete",
                btnclass: "btn-danger",
                btnaction: "deletecustomer",
                btnbackaction: "fetchdata",
                editroute: "customer.edit",
                btncolor: '#0080FF',
                cancel: true,
                Disablebtnaction: "CustomerEnableDisable", // js page action method
                Disabletitle: this.$t("Are_you_sure_Active_?"),
                Enabletitle: this.$t("Are_you_sure_Inactive_?"),
            },
            headerprops: {
                headername: this.$t("Customer_Detail"),
                issummary: true,
                isadd_icon: true,
                add_icon: "fa fa-plus",
                add_route: "customer.create",
                add_title: this.$t("Add_Customer"),
                isrestore_icon: false,
            },
        };
    },
    created() {
        if (!this.customer.data) this.customer.data = [];
        setTimeout(this.typeText, this.newTextDelay + 200); //this is for search placeholder
        this.fetchdata(this.page)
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
        ...mapGetters("CustomerIndex", ["loading", "tableLoading", "customer"]),

        //set Index no in customer list
        indexedData() {
            var startIndex = '';
            startIndex = (this.customer.current_page - 1) * this.customer.per_page;
            if (!this.customer.current_page) {
                startIndex = 0;
            }
            // return this.customer.data.map((item, index) => {
            //     return {
            //         ...item, index: startIndex + index + 1, Customer_Amount: item.Customer_Amount * -1  // Multiply by -1
            //     };
            // });
            return (this.customer?.data || []).map((item, index) => {
                return {
                    ...item,
                    index: startIndex + index + 1,
                    Customer_Amount: item.Customer_Type === 'Credit'
                        ? item.Customer_Amount * -1
                        : item.Customer_Amount
                };
            });
        }
    },
    methods: {
        ...mapActions("CustomerIndex", [
            "resetstate",
            "fetchdata",
            "deletecustomer",
            "CustomerSearchdata",
            "ExportCustomerAll",
        ]),

        submitForm(page) {
            if (typeof page === "undefined") {
                page = 1;
            }
            this.fetchdata(page);
        },
        search(e) {
            if (e.target.value.length == 0) {
                this.fetchdata();
            } else if (e.target.value.length > 5) {
                this.CustomerSearchdata(e.target.value);
            }
        },
        typeText() {
            if (
                this.charIndex <
                this.displayTextArray[this.displayTextArrayIndex].length
            ) {
                if (!this.typeStatus) this.typeStatus = true;
                this.typeValue += this.displayTextArray[
                    this.displayTextArrayIndex
                ].charAt(this.charIndex);
                this.charIndex += 1;
                setTimeout(this.typeText, this.typingSpeed);
            } else {
                this.typeStatus = false;
                setTimeout(this.eraseText, this.newTextDelay);
            }
        },
        eraseText() {
            if (this.charIndex > 0) {
                if (!this.typeStatus) this.typeStatus = true;
                this.typeValue = this.displayTextArray[
                    this.displayTextArrayIndex
                ].substring(0, this.charIndex - 1);
                this.charIndex -= 1;
                setTimeout(this.eraseText, this.erasingSpeed);
            } else {
                this.typeStatus = false;
                this.displayTextArrayIndex += 1;
                if (this.displayTextArrayIndex >= this.displayTextArray.length)
                    this.displayTextArrayIndex = 0;
                setTimeout(this.typeText, this.typingSpeed + 1000);
            }
        },
        ExportCustomer() {
            this.ExportCustomerAll()
                .then(() => {
                    // this.$eventHub.$awn.success("Customer List Downloaded Successfully");
                })
                .catch((error) => {
                    console.log(error);
                    this.$eventHub.$awn.warning("Failed To Download File");
                });
        }
    },
};
</script>
<style scoped>
.datatable-container {
    overflow-x: auto;
    /* Add scroll bar to horizontal axis */
    white-space: nowrap;
    /* Prevent content from wrapping */
}
</style>
