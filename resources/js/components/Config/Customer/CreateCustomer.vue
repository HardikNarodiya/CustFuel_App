<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <!-- <form @submit.prevent="submitform" class="form-horizontal"> -->
            <div class="card-body">
                <div class="position-relative">
                    <div v-if="formLoading"
                        class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                        style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                        <i class="fa fa-refresh mr-3" :class="{ 'fa-spin': formLoading }"></i>
                        <strong> {{ $t("Please_Wait...") }}</strong>
                    </div>
                    <div class="form-group row">
                        <!-- customer no -->
                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                            {{ $t("Customer_No") }}
                        </label>
                        <div class="col-sm-4">
                            <input name="Customerno" label="Customerno" type="text" class="form-control"
                                v-model="Custno" minlength="6" maxlength="6" @input="updatecustno"
                                @keypress="isNumber($event)" required>
                        </div>
                        <!-- Division as country -->
                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>{{ $t("Country")
                            }}</label>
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
                            {{ $t("Customer_Name") }}</label>
                        <div class="col-sm-4">
                            <input name="Customer_Name" type="text" class="form-control" maxlength="99"
                                placeholder="Enter Customer Name.." :value="para.Customer_Name" @input="updatename"
                                required />
                        </div>
                        <!-- RoCode -->
                        <label class="col-sm-2 col-form-label"><span class="text-danger"></span>
                            {{ $t("Plant_Code") }}</label>
                        <div class="col-sm-4">
                            <v-select name="Ro_Name" label="Site_Name" :value="para.Site_Id_Sid"
                                :reduce="(site) => ({ Sid: site.Sid, Site_Id: site.Site_Id })"
                                placeholder="Select RO Code" :options="rolist" @input="updateSiteSid" multiple>
                                <template #search="{ attributes, events }">
                                    <input class="vs__search" :required="!para.Site_Id_Sid" v-bind="attributes"
                                        v-on="events" />
                                </template>
                            </v-select>
                        </div>

                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">{{ $t("Mobile_No") }}</label>
                        <div class="col-sm-4">
                            <input name="Mobile_No" type="text" class="form-control" minlength="10" maxlength="12"
                                placeholder="Enter Mobile No.." @keypress="isNumber($event)" :value="para.Mobile_No"
                                @input="updatemobileno" />
                        </div>
                        <label class="col-sm-2 col-form-label">{{ $t("Email_Id") }}</label>
                        <div class="col-sm-4">
                            <input name="Email_Id" type="text" class="form-control" placeholder="Enter Email Id.."
                                :value="para.Email" @input="updateemail" />
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">{{ $t("Address") }}</label>
                        <div class="col-sm-4">
                            <input name="Address" type="text" class="form-control" minlength="50" maxlength="100"
                                placeholder="Enter Address.." :value="para.Address" @input="updateAddress" />
                        </div>

                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                            {{ $t("Customer_Type") }}</label>
                        <div class="col-sm-4">
                            <v-select name="Customer_Type" label="Type" :value="para.Customer_Type"
                                @input="updatecusttype" :reduce="Type => Type.Type" placeholder="Select Customer Type"
                                :options="custtypelist" required>
                                <template #search="{ attributes, events }">
                                    <input class="vs__search" :required="!para.Customer_Type" v-bind="attributes"
                                        v-on="events" />
                                </template>
                            </v-select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label"><span class="text-danger"></span>
                            {{ $t("Payment_Currency") }}</label>
                        <div class="col-sm-4">
                            <v-select name="Currency" placeholder="Select Payment Currency" label="Currencytype"
                                :value="selectedCurrency" :options="Currency"
                                :reduce="(Currency) => Currency.id" @input="updateCurrency">
                            </v-select>
                        </div>

                        <label class="col-sm-2 col-form-label" v-if="para.Customer_Type === 'Credit'">
                            <span class="text-danger">*</span>
                            {{ $t("Opening_Balance") }}</label>
                        <div class="col-sm-4" v-if="para.Customer_Type === 'Credit'">
                            <input name="Opening_Balance" type="text" class="form-control" @keypress="isNumber($event)"
                                placeholder="Enter Opening Balance.." :value="para.OPbalance" maxlength="10"
                                @input="updateOPbalance" />
                        </div>
                        <label class="col-sm-2 col-form-label" v-if="para.Customer_Type === 'Advance'">
                            <span class="text-danger">*</span>
                            {{ $t("Advance_Amount") }}</label>
                        <div class="col-sm-4" v-if="para.Customer_Type === 'Advance'">
                            <input name="Opening_Balance" type="text" class="form-control" @keypress="isNumber($event)"
                                placeholder="Enter Advance Amount.." :value="para.OPbalance" maxlength="10"
                                @input="updateOPbalance" />
                        </div>
                    </div>
                    <div class="form-group row">
                        <!-- Company Register No. -->
                        <label class="col-sm-2 col-form-label">{{ $t("Company_Register_No.") }}</label>
                        <div class="col-sm-4">
                            <input name="Com_RegisterNo" type="text" class="form-control"
                                placeholder="Enter Company Register No." :value="para.ComRegisterNo" maxlength="20"
                                @input="updateComRegisterNo" />
                        </div>

                        <!-- Conditionally Credit or Advance Amount according to Customer Type-->
                        <label class="col-sm-2 col-form-label" v-if="para.Customer_Type === 'Credit'">
                            <span class="text-danger">*</span>
                            {{ $t("Credit_Limit") }}</label>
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
                    <!-- Discount (If any) -->
                    <div class="box border p-4">
                        <h5 style="color: #0000FF;">{{ $t("Discount_(If_any)") }}</h5>
                        <!-- <h5 style="color: #0000FF;">
                        <span style="color: #FF0000;">*</span> Discount (If any)
                    </h5> -->

                        <div class="form-group">
                            <div class="row align-items-center">
                                <label class="col-sm- col-form-label"><span class="text-danger"></span>
                                    {{ $t("Plant_Code") }}</label>
                                <div class="col-sm-2">
                                    <v-select name="site" label="Site_Id" :value="para.Site_Id"
                                        :reduce="(site) => ({ Sid: site.Sid, Site_Id: site.Site_Id })"
                                        placeholder="RO Code" :options="tempsitearray" @input="updateSite" multiple>
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!para.Site_Id" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                                <!-- <label class="col-sm-2 col-form-label"><span class="text-danger"></span>Petrol Discount</label>
                            <div class="col-sm-1">
                                <input type="text" placeholder="" class="form-control" v-model="PetrolDiscount"
                                    maxlength="5" @keypress="isNumber($event)" />
                            </div>
                            <label class="col-sm-2 col-form-label"><span class="text-danger"></span>Diesel Discount</label>
                            <div class="col-sm-1">
                                <input type="text" placeholder="" class="form-control" v-model="DieselDiscount"
                                    maxlength="5" @keypress="isNumber($event)" />
                            </div> -->

                                <div class="col-sm-8">
                                    <div class="d-flex flex-wrap align-items-center">
                                        <template v-for="(product, index) in productlist">
                                            <div class="d-flex align-items-center">
                                                <label class="col-form-label me-2" style="margin-right: 10px;">
                                                    <span class="text-danger"></span>{{ product.Product_Name }}
                                                </label>
                                                <input type="text" class="form-control"
                                                    style="width: 50px;margin-right: 10px;"
                                                    v-model="productDiscounts[product.Product_Name]" maxlength="5"
                                                    @keypress="isNumber($event)" />
                                            </div>
                                        </template>
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col-sm-2" style="text-align: center;">
                                        <button type="button" class="btn btn-primary" @click="addTempData"
                                            :disabled="formLoading">
                                            {{ $t("Add") }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Display Temporary Data -->
                        <template>
                            <div v-if="tempData.length > 0" class="table-responsive mt-3">
                                <div class="container-fluid">
                                    <!-- Line above the table with blinking text -->
                                    <div
                                        style="color: skyblue; font-weight: bold; animation: blinker 15.5s linear infinite;">
                                        {{ $t("You_Want_To_Remove_Plant_From_Discount_Then_Click_On_Plant_Code") }}
                                    </div>
                                    <!-- Discount Table -->
                                    <div class="table-responsive mt-3">
                                        <div style="max-height: 400px; overflow-y: auto; border: 1px solid #ccc;">
                                            <table class="table table-bordered table-striped table-hover table-sm"
                                                style="color: #194894; width: 100%;">
                                                <thead>
                                                    <tr>
                                                        <th>{{ $t("Plant_Code") }}</th>
                                                        <th>{{ $t("Product") }}</th>
                                                        <th>{{ $t("Discount") }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(item, index) in tempData" :key="index">
                                                        <td @click="deleteTempData(index)" style="cursor: pointer;">
                                                            {{ item.Site_Id }}</td>
                                                        <td>{{ item.Product }}</td>
                                                        <td>{{ item.Discount }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
                <div>&nbsp;</div>
                <div class=" col">
                    <button type="button" class="btn btn-primary  float-right" @click="SaveData"
                        :disabled="formLoading">
                        {{ $t("SAVE") }}</button>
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
                name: this.$t("Create_Customer")
            },
            headerprops: {
                headername: this.$t("Customer_-_Create"), //Customer
                issummary: false
            },
            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: this.$t("Save")
            },
            products: ['Petrol', 'Diesel'],
            // Currency: [
            //     // The dropdown options
            //     { Currencytype: "ZMW", Currencyid: 1 },
            //     { Currencytype: "USD", Currencyid: 2 },
            //     { Currencytype: "RWF", Currencyid: 3 },
            //     { Currencytype: "MWK", Currencyid: 4 },
            //     { Currencytype: "MZN", Currencyid: 5 },
            // ],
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
                this.fetchcurrency();
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("CustomerIndex", [
            "loading",
            "formLoading",
            "para",
            "rolist",
            "custtypelist",
            "divisionlist",
            "Customerno",
            "productlist",
            "Currency"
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
            "fetchAllproductlist",
            "fetchcurrency"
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
        updateCurrency(id) {            
            this.selectedCurrency = id;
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
            if (this.para.Site_Id_Sid.length == 0) {
                this.$awn.warning("Please select at least one Plant Code.");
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
            if (this.para.Customer_Type === null) {
                this.$awn.warning("Please Select Customer Type.");
                return;
            }

            if (this.tempData.length === 0) {
                //old logic- static product
                // const petrolDiscount = this.PetrolDiscount ? this.PetrolDiscount : 0;
                // const dieselDiscount = this.DieselDiscount ? this.DieselDiscount : 0;

                // this.para.Site_Id.forEach((site) => {
                //     const existingPetrolEntry = this.tempData.find(item => item.Site_Id === site.Site_Id && item.Product === 'Petrol');
                //     const existingDieselEntry = this.tempData.find(item => item.Site_Id === site.Site_Id && item.Product === 'Diesel');

                //     if (existingPetrolEntry) {
                //         this.$awn.warning(`Site_Id ${site.Site_Id} with Petrol discount already exists.`);
                //     } else {
                //         this.tempData.push({
                //             Site_Id: site.Site_Id,
                //             Product: 'Petrol',
                //             Discount: petrolDiscount
                //         });
                //     }
                //     if (existingDieselEntry) {
                //         this.$awn.warning(`Site_Id ${site.Site_Id} with Diesel discount already exists.`);
                //     } else {
                //         this.tempData.push({
                //             Site_Id: site.Site_Id,
                //             Product: 'Diesel',
                //             Discount: dieselDiscount
                //         });
                //     }
                // });

                // this.PetrolDiscount = '';
                // this.DieselDiscount = '';
                // this.para.Site_Id = [];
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
