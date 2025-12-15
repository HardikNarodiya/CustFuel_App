function initialstate() {
    return {
        User: User,
        loading: false,
        tableLoading: false,
        formLoading: false,
        paylist: [],
        customer: [],
        vehicle: [],
        user: [],
        currency: [],
        methods_list: [
            {
                Method_Type: 1,
                Method_Name: "Cash",
            },
            {
                Method_Type: 2,
                Method_Name: "UPI/Online",
            },
            {
                Method_Type: 3,
                Method_Name: "Credit Card",
            },
            {
                Method_Type: 4,
                Method_Name: "Debit Card",
            },
            {
                Method_Type: 5,
                Method_Name: "Net Banking",
            },
            {
                Method_Type: 6,
                Method_Name: "Other",
            },
        ],
        // currency: [
        //     // The dropdown options
        //     { Currencytype: "ZMW", Currencyid: 1 },
        //     { Currencytype: "USD", Currencyid: 2 },
        //     { Currencytype: "RWF", Currencyid: 3 },
        //     { Currencytype: "MWK", Currencyid: 4 },
        //     { Currencytype: "MZN", Currencyid: 5 },
        // ],
        para: {
            Cust_Id: null,
            Method: null,
            Description: null,
            Amount: null,
            Image: null,
            Ref_No: null,
            Pay_Date: new Date(),
            CustCurrency: null,
            Paycurrency: null,
        },
    };
}
const getters = {
    loading: (state) => state.loading,
    formLoading: (state) => state.formLoading,
    tableLoading: (state) => state.tableLoading,
    paylist: (state) => state.paylist,
    customer: (state) => state.customer,
    vehicle: (state) => state.vehicle,
    methods_list: (state) => state.methods_list,
    para: (state) => state.para,
    user: (state) => state.user,
    currency: (state) => state.currency,
};
const actions = {
    fetchdata({ commit }) {
        commit("setFormLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            axios
                .get("/payment/customer/summary")
                .then((response) => {
                    let details = response.data;
                    commit("setuser", details.user);
                    //using js set Customer_Name modified as we want
                    let customerlist = details.customerlist.map((item) => ({
                        ...item,
                        // Create a custom label combining fields
                        Customer_Name: `${item.Customer_No} - ${item.Customer_Name}`,
                    }));
                    commit("setcustomerlist", customerlist);
                })
                .catch((error) => {
                    commit("setFormLoading", false);
                    message = error.response.data.message;
                    reject(message);
                })
                .finally(() => {
                    commit("setFormLoading", false);
                    resolve();
                });
        });
    },
    //For payments list
    fetchpayments({ commit }) {
        commit("setTableLoading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/payment/summary")
                .then((response) => {
                    let paylist = response.data;
                    commit("setpaylist", paylist);
                })
                .catch((error) => {
                    commit("setTableLoading", false);
                    let err = error.response.data.message;
                    reject(err);
                })
                .finally(() => {
                    commit("setTableLoading", false);
                    resolve();
                });
        });
    },
    createpayment({ commit, state }) {
        commit("setFormLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            const config = {
                headers: { "content-type": "multipart/form-data" },
            };
            let formData = new FormData();
            let params = _.cloneDeep(state.para);
            formData.append("Custid", params.Cust_Id);
            formData.append("Method", params.Method);
            formData.append("Ref_No", params.Ref_No);
            formData.append("Description", params.Description);
            formData.append("Amount", params.Amount);
            formData.append("Pay_Date", params.Pay_Date);
            formData.append("CustCurrency", params.CustCurrency);
            formData.append("Paycurrency", params.Paycurrency);
            //set for loop because card images might be multiple
            if (params.Image != null) {
                for (var i = 0; i < params.Image.length; i++) {
                    let file = params.Image[i];
                    formData.append("Image[" + i + "]", file);
                }
            }
            axios
                .post("/payment/create", formData, config)
                .then((response) => {
                    message = response.data;
                })
                .catch((error) => {
                    commit("setFormLoading", false);
                    reject(error.response.data.message);
                })
                .finally(() => {
                    commit("setFormLoading", false);
                    resolve(message);
                });
        });
    },
    fetchcurrency({ commit }) {
        commit("setFormLoading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/get-currency")
                .then((response) => {
                    let details = response.data;
                    commit("setcurrency", details);
                })
                .catch((error) => {
                    commit("setFormLoading", false);
                    let err = error.response.data.message;
                    reject(err);
                })
                .finally(() => {
                    commit("setFormLoading", false);
                    resolve();
                });
        });
    },

    setcustomer({ commit }, value) {
        commit("setcustomer", value);
    },
    setmethod({ commit }, value) {
        commit("setmethod", value);
    },
    setdescription({ commit }, value) {
        commit("setdescription", value);
    },
    setamount({ commit }, value) {
        commit("setamount", value);
    },
    setimage({ commit }, value) {
        commit("setimage", value);
    },
    setreference({ commit }, value) {
        commit("setreference", value);
    },
    setPdate({ commit }, value) {
        commit("setPdate", value);
    },
    setpaycurrency({ commit }, value) {
        commit("setpaycurrency", value);
    },
    resetstate({ commit }) {
        commit("resetstate");
    },
};
const mutations = {
    resetstate(state) {
        state = Object.assign(state, initialstate());
    },
    setloading(state, status) {
        state.loading = status;
    },
    setFormLoading(state, status) {
        state.formLoading = status;
    },
    setTableLoading(state, status) {
        state.tableLoading = status;
    },
    setpaylist(state, paylist) {
        state.paylist = paylist;
    },
    setcustomerlist(state, customer) {
        state.customer = customer;
        if (state.User != null && state.User.Role_Id === 5) {
            var index = state.customer.findIndex(
                (item) => item.Cust_Id === state.User.Custid
            );
            if (index !== -1) {
                state.para.Cust_Id = state.customer[index].Cust_Id;
                const currencyId = state.customer[index].Payment_Currency;
                const matchedCurrency = state.currency.find(
                    (c) => c.id == currencyId
                );
                // Set the Currencytype (name like "USD", "ZMW", etc.)
                state.para.CustCurrency = matchedCurrency
                    ? matchedCurrency.Currencytype
                    : null;
            } else {
                console.log("Customer not found");
            }
        }
    },
    setvehiclelist(state, vehicle) {
        state.vehicle = vehicle;
    },
    setvehicletag(state, items) {
        state.para.Tag_No = items.Tag_No;
    },
    setmethods_list(state, list) {
        state.methods_list = list;
    },
    mutateparauser(state, value) {
        state.para = value;
    },
    setcustomer(state, value) {
        state.para.Cust_Id = null;
        state.para.CustCurrency = null;
        if (value != null) {
            state.para.Cust_Id = value;
            const customer = state.customer.find(
                (c) => c.Cust_Id === state.para.Cust_Id
            );
            if (customer) {
                const matchedCurrency = state.currency.find(
                    (c) => c.id == customer.Payment_Currency
                );
                state.para.CustCurrency = matchedCurrency
                    ? matchedCurrency.Currencytype
                    : null;
            }
        }
        //set customer payment currency according to cusotmer
    },
    setmethod(state, value) {
        state.para.Method = value;
    },
    setdescription(state, value) {
        state.para.Description = value;
    },
    setamount(state, value) {
        state.para.Amount = value;
    },
    setimage(state, value) {
        state.para.Image = value;
    },
    setreference(state, value) {
        state.para.Ref_No = value;
    },
    setuser(state, items) {
        state.user = items;
    },
    setPdate(state, value) {
        state.para.Pay_Date = value;
    },
    setpaycurrency(state, value) {
        state.para.Paycurrency = value;
    },
    setcurrency(state, items) {
        state.currency = items;
    },
};
export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
