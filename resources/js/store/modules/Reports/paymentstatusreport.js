function initialstate() {
    return {
        User: User, //this user details get from main blade page
        formLoading: false,
        tableLoading: false,
        para: {
            Start_Date: new Date(),
            End_Date: new Date(),
            Cust_Id: null,
            Customer_Name: null,
        },
        // site: [],
        customer: [],
        excel: [],
        record: [],
    };
}

const getters = {
    formLoading: state => state.formLoading,
    tableLoading: state => state.tableLoading,
    para: (state) => state.para,
    customer: (state) => state.customer,
    record: (state) => state.record,
    excel: (state) => state.excel,
};

const actions = {
    //For Get Customer list
    fetchcustomer({ commit }) {
        commit("setFormLoading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/customer/summary/report")
                .then((response) => {
                    let details = response.data;
                    //using js set Customer_Name modified as we want
                    let customerlist = details.customerlist.map((item) => ({
                        ...item,
                        // Create a custom label combining fields
                        Customer_Name: `${item.Customer_No} - ${item.Customer_Name}`,
                    }));
                    commit("setcustomerlist", customerlist);
                    // commit("setuser", details.user);
                })
                .catch((error) => {
                    let err = error.response.data.message;
                    reject(err);
                })
                .finally(() => {
                    commit("setFormLoading", false);
                    resolve();
                });
        });
    },
    fetchdata({ commit, state }) {
        commit("setTableLoading", true);
        let params = _.cloneDeep(state.para);
        return new Promise((resolve, reject) => {
            axios
                .post("/payment-status-report", params)
                .then((response) => {
                    let paymentstatusdata = response.data;
                    commit("setrecord", paymentstatusdata);

                    let jsonExcel = [];

                    for (let i = 0; i < paymentstatusdata.length; i++) {
                        let val = paymentstatusdata[i];
                        let temp = {
                            Date: val["Create_Date"],
                            "Customer Name": val["Customer_Name"],
                            // "Amount Due": "",
                            "Amount Paid": val["Amount"],
                            // "Payment Mode": "",
                            "Ref No": val["Ref_No"],
                            "Payment Date": val["Pay_Date"],
                            "Approved By": val["Modified_By"],
                            "Approval Status": val["Flag"],
                        };
                        jsonExcel.push(temp);
                    }
                    commit("setExcel", jsonExcel);
                })
                .catch((error) => {
                    let err = error.response.data.message;
                    reject(err);
                })
                .finally(() => {
                    commit("setTableLoading", false);
                    resolve();
                });
        });
    },

    setSdate({ commit }, value) {
        commit("setSdate", value);
    },
    setEdate({ commit }, value) {
        commit("setEdate", value);
    },
    setcustomer({ commit }, value) {
        commit("setcustomer", value);
    },
    resetstate({ commit }) {
        commit("resetstate");
    },
};

const mutations = {
    resetstate(state) {
        state = Object.assign(state, initialstate());
    },
    setFormLoading(state, status) {
        state.formLoading = status;
    },
    setTableLoading(state, status) {
        state.tableLoading = status;
    },
    setSdate(state, value) {
        state.para.Start_Date = value;
    },
    setEdate(state, value) {
        state.para.End_Date = value;
    },
    setcustomerlist(state, customer) {
        state.customer = customer;
        if (customer.length > 1) {
            customer.unshift({
                Cust_Id: -1,
                Customer_Name: "All Customers",
                Customer_No: "All Customers",
            });
        }
    },
    setcustomer(state, value) {
        state.para.Cust_Id = value;
        var index = state.customer.findIndex((item) => item.Cust_Id === value);
        if (index !== -1) {
            state.para.Customer_Name = state.customer[index].Customer_Name;
        }
    },
    setrecord(state, items) {
        state.record = items;
    },
    setExcel(state, items) {
        state.excel = items;
    },
};

export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
