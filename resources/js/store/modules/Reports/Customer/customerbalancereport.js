function initialstate() {
    // const currentDate = new Date();
    // currentDate.setDate(currentDate.getDate() - 1); // Subtract one day

    // // Create a new Date object for End_Date with the same date as currentDate and time 5 minutes ahead
    // const endDateTime = new Date();
    // endDateTime.setHours(currentDate.getHours());
    // endDateTime.setMinutes(currentDate.getMinutes() + 5);
    return {
        User: User,
        formLoading: false,
        tableLoading: false,
        Role_Id: null,
        para: {
            Cust_Id: null,
            // Start_Date: currentDate,
            // End_Date: endDateTime,
        },
        customer: [],
        reportdata: [],
        excel: [],
        user: [],
    };
}

const getters = {
    formLoading: state => state.formLoading,
    tableLoading: state => state.tableLoading,
    para: (state) => state.para,
    customer: (state) => state.customer,
    Role_Id: (state) => state.Role_Id,
    reportdata: (state) => state.reportdata,
    excel: (state) => state.excel,
    user: (state) => state.user,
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

                    // Add "Select All" option as the first item
                    // customerlist.unshift({
                    //     Cust_Id: -1,
                    //     Customer_No: "All",
                    //     Customer_Name: "Select All",
                    // });
                    commit("setcustomerlist", customerlist);
                    commit("setuser", details.user);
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
    // For selecting customer balance
    fetchdata({ commit, state }, d1) {
        commit("setTableLoading", true);
        let message = "";
        if (state.para.Cust_Id != null) {
            var params = _.cloneDeep(state.para);
        } else {
            var params = d1;
        }
        return new Promise((resolve, reject) => {
            axios
                .post("/customer/balancereport", params)
                .then((response) => {
                    let details = response.data.custreport;
                    let jsonExcel = [];
                    for (let i = 0; i < details.length; i++) {
                        let val = details[i];
                        let temp = {
                            Sr_No: i + 1,
                            Customer_Name: val["customer_name"],
                            Customer_No: val["customer_no"],
                            Customer_Type: val["customer_type"],
                            ...(val["payment_currency"] == 1 && {
                                Currency: "ZMW",
                            }),
                            ...(val["payment_currency"] == 2 && {
                                Currency: "USD",
                            }),
                            ...(val["payment_currency"] == 3 && {
                                Currency: "RWF",
                            }),
                            // Credit_Limit: val['credit_limit'],
                            Credit_Left: val['credit_left']
                        };
                        jsonExcel.push(temp);
                    }
                    commit("setExcel", jsonExcel);
                    commit("setcustomerdata", details);
                })
                .catch((error) => {
                    message = error.response.data.message;
                    reject(message);
                })
                .finally(() => {
                    commit("setTableLoading", false);
                    // resolve();
                });
        });
    },

    resetstate({ commit }) {
        commit("resetstate");
    },
    setcustomer({ commit, dispatch }, value) {
        if (value != null) {
            commit("setcustomerdata", []);
            commit("setcustomer", value);
        } else {
            commit("setcustomerdata", []);
            commit("setcustomer", value);
            var d1 = {
                Cust_Id: -1
            };
            dispatch("fetchdata", d1); // if customer is null than select all data
        }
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
    setrollid(state, items) {
        state.Role_Id = items.Role_Id;
    },
    setcustomerlist(state, customer) {
        state.customer = customer;
        if (state.User != null && state.User.Role_Id === 5) {
            var index = state.customer.findIndex(
                (item) => item.Cust_Id === state.User.Custid
            );
            if (index !== -1) {
                state.para.Cust_Id = state.customer[index].Cust_Id;
            } else {
                console.log("Customer not found");
            }
        }
    },
    setcustomerdata(state, items) {
        state.reportdata = items;
    },
    setcustomer(state, value) {
        state.para.Cust_Id = value;
    },
    setExcel(state, items) {
        state.excel = items;
    },
    setuser(state, items) {
        state.user = items;
    },
};

export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
