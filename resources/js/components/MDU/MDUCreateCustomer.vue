<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <!-- <form @submit.prevent="submitform" class="form-horizontal"> -->
            <div class="card-body">
                <!-- Full screen loader -->
                <loadingoverlay-component v-if="loading"></loadingoverlay-component>
                <!-- Simple loader -->
                <!-- <loadingtable-component v-if="loading"></loadingtable-component> -->
                <!-- Simple type text input form -->
                <div class="form-group row">
                    <!-- customer no -->
                    <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                        Customer No
                    </label>
                    <div class="col-sm-4">
                        <input name="Customerno" label="Customerno" type="text" class="form-control" v-model="Custno"
                            minlength="6" maxlength="6" @input="updatecustno" @keypress="isNumber($event)" required>
                    </div>
                    <!-- Division as country -->
                    <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>Country</label>
                    <div class="col-md-4">
                        <v-select name="Division" label="Division_Name" @input="updateDivision"
                            placeholder="Select Country" :value="para.Division_Id" :reduce="Division => Division.id"
                            :options="divisionlist">
                            <template #search="{ attributes, events }">
                                <input class="vs__search" :required="!para.Division_Id" v-bind="attributes"
                                    v-on="events" />
                            </template>
                        </v-select>
                    </div>

                </div>
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                        Customer Name</label>
                    <div class="col-sm-4">
                        <input name="Customer_Name" type="text" class="form-control" maxlength="99"
                            placeholder="Enter Customer Name.." :value="para.Customer_Name" @input="updatename"
                            required />
                    </div>
                    <!-- RoCode -->
                  <label class="col-sm-2 col-form-label">Address</label>
                    <div class="col-sm-4">
                        <input name="Address" type="text" class="form-control" minlength="50" maxlength="100"
                            placeholder="Enter Address.." :value="para.Address" @input="updateAddress" />
                    </div>

                </div>
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">Mobile No</label>
                    <div class="col-sm-4">
                        <input name="Mobile_No" type="text" class="form-control" minlength="10" maxlength="12"
                            placeholder="Enter Mobile No.." @keypress="isNumber($event)" :value="para.Mobile_No"
                            @input="updatemobileno" />
                    </div>
                    <label class="col-sm-2 col-form-label">Email Id</label>
                    <div class="col-sm-4">
                        <input name="Email_Id" type="text" class="form-control" placeholder="Enter Email Id.."
                            :value="para.Email" @input="updateemail" />
                    </div>
                </div>
              
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label"><span class="text-danger"></span>Payment Currency</label>
                    <div class="col-sm-4">
                        <v-select name="Currency" placeholder="Select Payment Currency" label="Currencytype"
                            :value="selectedCurrency" :options="Currency" :reduce="(Currency) => Currency.Currencyid"
                            @input="updateCurrency">
                        </v-select>
                    </div>

                    
                    <label class="col-sm-2 col-form-label" ><span
                            class="text-danger">*</span>Advance Amount</label>
                    <div class="col-sm-4" >
                        <input name="Opening_Balance" type="text" class="form-control" @keypress="isNumber($event)"
                            placeholder="Enter Advance Amount.." :value="para.OPbalance" maxlength="10"
                            @input="updateOPbalance" />
                    </div>
                </div>
                <div class="form-group row">
                    <!-- Company Register No. -->
                    <label class="col-sm-2 col-form-label">Company Register No.</label>
                    <div class="col-sm-4">
                        <input name="Com_RegisterNo" type="text" class="form-control"
                            placeholder="Enter Company Register No." :value="para.ComRegisterNo" maxlength="20"
                            @input="updateComRegisterNo" />
                    </div>

                    <!-- Conditionally Credit or Advance Amount according to Customer Type-->
                    <label class="col-sm-2 col-form-label" v-if="para.Customer_Type === 'Credit'"><span
                            class="text-danger">*</span>Credit Limit</label>
                    <div class="col-sm-4" v-if="para.Customer_Type === 'Credit'">
                        <input name="Credit_Amount" type="text" class="form-control" @keypress="isNumber($event)"
                            placeholder="Enter Credit Amount.." :value="para.CreditAmount" maxlength="10"
                            @input="updateCreditAmount" />
                    </div>

                    <!-- <label class="col-sm-2 col-form-label" v-else-if="para.Customer_Type === 'Advance'"><span
                            class="text-danger">*</span>Advance
                        Amount</label>
                    <div class="col-sm-4" v-if="para.Customer_Type === 'Advance'">
                        <input name="Advance_Amount" type="text" class="form-control"
                            placeholder="Enter Advance Amount.." :value="para.AdvanceAmount" maxlength="7"
                            @keypress="isNumber($event)" @input="updateAdvanceAmount" />
                    </div> -->
                </div>
            
                <div class=" col">
                    <button type="button" class="btn btn-primary  float-right" @click="SaveData">SAVE</button>
                </div>
            </div>
            <!-- <cardfooter-component :footerprops="footerprops"></cardfooter-component> -->
            <!-- </form> -->
        </div>
    </div>
</template>
<script>
import { mapGetters, mapActions } from "vuex";
export default {
    data() {
        return {
            Discount: "",
            selectedProductno: null,
            selectedProduct: null, // To store the selected product
            selectedCurrency: null,
            PetrolDiscount: '',
            DieselDiscount: '',
            KeroseneDiscount: '',
            BlendDiscount: '',
            tempData: [], // Array to hold temporary data
            tempsitearray: [], // Array to store site data
            page_head: {
                name: "Create Customer"
            },
            headerprops: {
                headername: "MDUCustomer - Create", //Customer
                issummary: false
            },
            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: "Save"
            },
            products: ['Petrol', 'Diesel'],
            Currency: [
                // The dropdown options
                { Currencytype: "ZMW", Currencyid: 1 },
                { Currencytype: "USD", Currencyid: 2 },
                { Currencytype: "RWF", Currencyid: 3 },
                { Currencytype: "MWK", Currencyid: 4 },
                { Currencytype: "MZN", Currencyid: 5 },

            ],
            productDiscounts: {},
            Custno: '',
            Isallsiteselected: false
        };
    },
    created() {
        this.fetchCountry();
        this.fetchcustomerno().then(response => {
            this.Custno = this.Customerno //for customer no used v-model as when any dropdown changes it was reseting cust no to initial value
        });
        this.fetchAllproductlist();
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("CustomerIndex", [
            "loading",
            "para",
            "rolist",
            "custtypelist",
            "divisionlist",
            "Customerno",
            "productlist"
        ])
    },
    methods: {
        ...mapActions("CustomerIndex", [
            "resetstate",
            "createdata",
            "fetchCountry",
            "setcustno",
            "setname",
            "setmobileno",
            "setAddress",
            "setemail",
            "setdiscount",
            "setOPbalance",
            "setComRegisterNo",
            "setCustType",
            "fetchcustomerno",
            "setDivisionId",
            "setsite",
            "setsiteSid",
            "setCreditAmount",
            "setAdvanceAmount",
            "fetchrocode",
            "fetchAllproductlist"
        ]),
        updateSite(value) {
            this.setsite(value);
        },
        // updateSiteSid(value) {
        //     this.setsiteSid(value);
        //     this.addtempsitearray(this.para.Site_Id_Sid);
        // },
        // addtempsitearray() {
        //     this.tempsitearray = this.para.Site_Id_Sid;
        // },

        updateSiteSid(value) {
            this.setsiteSid(value);
            const hasNegativeSid = Array.isArray(value) && value.some(item => item.Sid === -1);
            if (hasNegativeSid) {
                this.tempsitearray = this.rolist;  // If Sid: -1 is present
            } else {
                if (value.length == 0) {
                    this.para.Site_Id = [];
                }
                this.tempsitearray = this.para.Site_Id_Sid;  // If Sid: -1 is not present
            }
        },
        addtempsitearray() {
            this.tempsitearray = this.para.Site_Id_Sid;
        },
        updateProduct(value) {
            this.selectedProductno = value?.proid;
            this.selectedProduct = value?.proname;
        },
        updateCurrency(Currencyid) {
            this.selectedCurrency = Currencyid;
        },
        updatecustno(e) {
            this.setcustno(e.target.value);
        },
        updatename(e) {
            this.setname(e.target.value);
        },
        updatemobileno(e) {
            this.setmobileno(e.target.value);
        },
        updateAddress(e) {
            this.setAddress(e.target.value);
        },
        updateemail(e) {
            this.setemail(e.target.value);
        },
        updateDivision(value) {
            this.tempsitearray = [];
            this.tempData = [];
            this.setDivisionId(value);
        },
        updatecusttype(value) {
            this.setCustType(value);
        },
        updateCreditAmount(e) {
            this.setCreditAmount(e.target.value);
        },
        updateAdvanceAmount(e) {
            this.setAdvanceAmount(e.target.value);
        },
        updateOPbalance(e) {
            this.setOPbalance(e.target.value);
        },
        updateComRegisterNo(e) {
            this.setComRegisterNo(e.target.value);
        },
        //old function
        // addTempData() {
        //     if (this.para.Site_Id == 0) {
        //         this.$awn.warning("Please fill all the required fields");
        //         return;
        //     }

        //     // const productDiscounts = this.productDiscounts;
        //     const petrolDiscount = this.PetrolDiscount ? this.PetrolDiscount : 0;
        //     const dieselDiscount = this.DieselDiscount ? this.DieselDiscount : 0;

        //     this.para.Site_Id.forEach((site) => {
        //         const existingPetrolEntry = this.tempData.find(item => item.Site_Id === site.Site_Id && item.Product === 'Petrol');
        //         const existingDieselEntry = this.tempData.find(item => item.Site_Id === site.Site_Id && item.Product === 'Diesel');

        //         if (existingPetrolEntry) {
        //             this.$awn.warning(`Site_Id ${site.Site_Id} with Petrol discount already exists.`);
        //         } else {
        //             this.tempData.push({
        //                 Site_Id: site.Site_Id,
        //                 Product: 'Petrol',
        //                 Discount: petrolDiscount
        //             });
        //         }
        //         if (existingDieselEntry) {
        //             this.$awn.warning(`Site_Id ${site.Site_Id} with Diesel discount already exists.`);
        //         } else {
        //             this.tempData.push({
        //                 Site_Id: site.Site_Id,
        //                 Product: 'Diesel',
        //                 Discount: dieselDiscount
        //             });
        //         }
        //     });

        //     this.PetrolDiscount = '';
        //     this.DieselDiscount = '';
        //     this.para.Site_Id = [];
        // },
        //new function
        addTempData() {
            if (this.para.Site_Id == 0) {
                this.$awn.warning("Please fill all the required fields");
                return;
            }
            const productDiscounts = this.productDiscounts; // Dynamic product list

            this.para.Site_Id.forEach((site) => {
                Object.keys(productDiscounts).forEach((product) => {
                    const discountKey = `${product}`; // Dynamically generate discount key
                    var productDiscount = productDiscounts[product] ? productDiscounts[product] : 0;
                    // Check if the entry already exists
                    const existingEntry = this.tempData.find(item => item.Site_Id === site.Site_Id && item.Product === product);
                    const hasAllRo = this.tempData.some(item => item.Site_Id == "All Ro");
                    if (hasAllRo == true && site.Sid != -1) {
                        this.$awn.warning(`Cannot Add Other Sites If All Ro Is Already Selected.`);
                        return;
                    }
                    if (site.Sid == -1 && hasAllRo == false) { // If All Ro selected no other sites are allowed
                        this.tempData = [];
                    }

                    if (existingEntry) {
                        this.$awn.warning(`Site_Id ${site.Site_Id} with ${product} discount already exists.`);
                        return;
                    } else {
                        this.tempData.push({
                            Site_Id: site.Site_Id,
                            Product: product,
                            Discount: productDiscount
                        });
                    }
                    this.productDiscounts = {};
                });
            });

            this.setsite([]); //Empty plant code value after adding it to temp array
        },
        deleteTempData(index) {
            this.tempData.splice(index, 1); // Remove the item at the given index
        },

        SaveData() {
            if (this.para.Customer_Name == null) {
                this.$awn.warning("Please Enter Customer Name.");
                return;
            }
          

            if (this.para.Customer_Type === 'Credit' && (this.para.OPbalance == null || this.para.OPbalance === "")) {
                this.$awn.warning("Please Enter Opening Balance.");
                return;
            }


            if (this.para.Customer_Type === 'Credit' && (this.para.CreditAmount == null || this.para.CreditAmount == "")) {
                this.$awn.warning("Please enter Credit Amount for Credit customers.");
                return;
            }

            if (this.para.Customer_Type === 'Advance' && (this.para.OPbalance == null || this.para.OPbalance == "")) {
                this.$awn.warning("Please enter Advance Amount for Advance customers.");
                return;
            }
        
            if (this.tempData.length === 0) {
                const productDiscounts = this.productDiscounts; // Dynamic product list
                this.para.Site_Id.forEach((site) => {
                    Object.keys(productDiscounts).forEach((product) => {
                        const discountKey = `${product}`; // Dynamically generate discount key
                        var productDiscount = productDiscounts[product] ? productDiscounts[product] : 0;
                        // Check if the entry already exists
                        const existingEntry = this.tempData.find(item => item.Site_Id === site.Site_Id && item.Product === product);

                        if (existingEntry) {
                            this.$awn.warning(`Site_Id ${site.Site_Id} with ${product} discount already exists.`);
                        } else {
                            this.tempData.push({
                                Site_Id: site.Site_Id,
                                Product: product,
                                Discount: productDiscount
                            });
                        }

                        // Clear the discount fields dynamically
                        this.productDiscounts = {};
                    });
                });
            }
            // if (this.tempData.length == 0) {
            //     this.$awn.warning("Please Fill Discount");
            //     return;
            // }  
            //****** Here Now swap values in data base in columns(22032025) ******
            //multiply Opening Balance with (-1) and store it into Customer_Amount column 
            //store credit limit into Opening_Balance
            // var Customer_Amount = (-1) * this.para.OPbalance;
            let Customer_Amount;
            if (this.para.Customer_Type === 'Credit' && this.para.CreditAmount != null) {
                Customer_Amount = (-1) * this.para.OPbalance;
            } else if (this.para.Customer_Type === 'Advance' && this.para.OPbalance != null) {
                Customer_Amount = this.para.OPbalance;
            } else {
                Customer_Amount = (-1) * this.para.OPbalance;
            };

            let Opening_Balance = 0.00;
            if (this.para.Customer_Type === 'Credit') {
                Opening_Balance = this.para.CreditAmount;
            } else if (this.para.Customer_Type === 'Advance') {
                Opening_Balance = 0.00;
            }

            const dataToSave = {
                Sid: this.para.Site_Id_Sid,
                Customer_No: this.Custno,
                Customer_Name: this.para.Customer_Name,
                Country: this.para.Division_Id,
                Division_Id: this.para.Division_Id, //Work as country id
                Mobile_No: this.para.Mobile_No,
                Email: this.para.Email,
                Customer_Type: this.para.Customer_Type,
                Discount_Jsonb: this.tempData, // store tempData as JSON
                Payment_Currency: this.selectedCurrency,
                Address: this.para.Address,
                Company_Register_No: this.para.ComRegisterNo,
                // Opening_Balance: this.para.Customer_Type == 'Credit' ? this.para.CreditAmount : this.para.AdvanceAmount,
                Opening_Balance: Opening_Balance,
                Customer_Amount: Customer_Amount
            };

            // Send the data to the backend API
            this.createdata(dataToSave)
                .then(response => {
                    this.$awn.success(response.message);
                    this.$router.push({ name: "customer.summary" });
                })
                .catch(error => {
                    this.$awn.warning(error);
                });
        },
        isNumber: function (evt) {
            evt = evt ? evt : window.event;
            var charCode = evt.which ? evt.which : evt.keyCode;
            if (
                charCode > 31 &&
                (charCode < 48 || charCode > 57) &&
                charCode !== 46
            ) {
                evt.preventDefault();
            } else {
                return true;
            }
        }
    }
};
</script>
<style>
@keyframes blinker {
    50% {
        opacity: 0;
    }
}
</style>
