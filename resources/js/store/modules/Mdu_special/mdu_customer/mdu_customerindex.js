// import * as XLSX from "xlsx";
import axios from "axios";

axios.defaults.headers.common["Authorization"] = `Bearer ${token}`;
function initialstate() {
    //this page working as both sides (create, update)
    return {
        loading: false,
        tableLoading: false,
        mducustomerlist: [],
        currencylist: [],
        para: {
            Customer_No: null,
            Customer_Name: null,
            Mobile_No: null,
            Email: null,
            Address: null,
            Customer_Amount: null,
            // Opening_Balance: 0,
            Company_Register_No: null,
            Customer_Type: "Advance", //default
            Payment_Currency: null,
        },
        custtypelist: [
            // { Type: "Bulk" },
            { Type: "Advance" },
            { Type: "Credit" },
            // { Type: "Discount" },
        ],
        // currencylist: [
        //     // The dropdown options
        //     { Currencytype: "ZMW", Currencyid: 1 },
        //     { Currencytype: "USD", Currencyid: 2 },
        //     { Currencytype: "RWF", Currencyid: 3 },
        //     { Currencytype: "MWK", Currencyid: 4 },
        //     { Currencytype: "MZN", Currencyid: 5 },
        // ],
    };
}
// let searchCancelToken;
const getters = {
    loading: (state) => state.loading,
    tableLoading: (state) => state.tableLoading,
    mducustomerlist: (state) => state.mducustomerlist,
    para: (state) => state.para,
    custtypelist: (state) => state.custtypelist,
    currencylist: (state) => state.currencylist,
};
const actions = {
    //index page data get
    fetchdata({ commit }, page) {
        commit("setTableLoading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/relcon-tech/mdu-web/mdu-customer/summary?page=" + page)
                .then((response) => {
                    let details = response.data;
                    commit("setmducustomerlist", details.CustomerList);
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

    //Find Customer No for Create
    fetchcustomerno({ commit }) {
        commit("setTableLoading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/relcon-tech/mdu-web/mdu-customerno/summary")
                .then((response) => {
                    let details = response.data;
                    commit("setcustomerno", details.Customerno);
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

    //Create MDU Customer Data
    createmducustomerdata({ commit, state }) {
        commit("setTableLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.para);
            axios
                .post(
                    "/relcon-tech/mdu-web/mdu-customer/summary/create",
                    params
                )
                .then((response) => {
                    message = response.data;
                })
                .catch((error) => {
                    reject(error.response.data.message);
                })
                .finally(() => {
                    commit("setTableLoading", false);
                    resolve(message);
                });
        });
    },

    // Fetch Customer For Update by PrimaryId
    fetcheditdata({ commit }, value) {
        let message = "";
        commit("setTableLoading", true);
        return new Promise((resolve, reject) => {
            axios
                .get(
                    "/relcon-tech/mdu-web/mdu-customer/summary/getbyid/" + value
                )
                .then((response) => {
                    let details = response.data.CustomerRow;
                    commit("mutatecustomerow", details);
                })
                .catch((error) => {
                    commit("setTableLoading", false);
                    reject(error.response.data.message);
                    //Display error in sweet alert
                })
                .finally(() => {
                    commit("setTableLoading", false);
                    resolve(message);
                });
        });
    },

    // Update Customer
    updatemducustomerdata({ commit, state }) {
        commit("setTableLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.para);
            axios
                .post(
                    "/relcon-tech/mdu-web/mdu-customer/summary/update",
                    params
                )
                .then((response) => {
                    message = response.data;
                })
                .catch((error) => {
                    commit("setTableLoading", false);
                    reject(error.response.data.message);
                })
                .finally(() => {
                    commit("setTableLoading", false);
                    resolve(message);
                });
        });
    },
    //Delete Customer
    deletemducustomer({ commit }, RowId) {
        commit("setTableLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            axios
                .get(
                    "/relcon-tech/mdu-web/mdu-customer/summary/delete/" + RowId
                )
                .then((response) => {
                    message = response.data.message;
                })
                .catch((error) => {
                    commit("setTableLoading", false);
                    message = error.response.data.message;
                    reject(message);
                })
                .finally(() => {
                    commit("setTableLoading", false);
                    resolve(message);
                });
        });
    },
    MDUCustomerEnableDisable({ commit }, value) {
        commit("setTableLoading", true);
        return new Promise((resolve, reject) => {
            let id = value;
            let message = "";
            axios
                .get(
                    "/relcon-tech/mdu-web/mdu-customer/mducustomer-enable-disable",
                    { params: id }
                )
                .then((response) => {
                    message = response.data;
                })
                .catch((error) => {
                    commit("setTableLoading", false);
                    reject(error.response.data);
                })
                .finally(() => {
                    commit("setTableLoading", false);
                    resolve(message);
                });
        });
    },
    fetchcurrency({ commit }) {
        commit("setTableLoading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/get-currency")
                .then((response) => {
                    let details = response.data;
                    commit("setcurrency", details);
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
    setcustno({ commit }, value) {
        commit("setcustno", value);
    },
    setcustname({ commit }, value) {
        commit("setcustname", value);
    },
    setmoblieno({ commit }, value) {
        commit("setmoblieno", value);
    },
    setemail({ commit }, value) {
        commit("setemail", value);
    },
    setaddress({ commit }, value) {
        commit("setaddress", value);
    },
    setCustType({ commit }, value) {
        commit("setCustType", value);
    },
    setadvanceamt({ commit }, value) {
        commit("setadvanceamt", value);
    },
    setOPbalance({ commit }, value) {
        commit("setOPbalance", value);
    },
    setcompregisterno({ commit }, value) {
        commit("setcompregisterno", value);
    },
    setcurrencyid({ commit }, value) {
        commit("setcurrencyid", value);
    },
    setCreditAmount({ commit }, value) {
        commit("setCreditAmount", value);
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
    setTableLoading(state, status) {
        state.tableLoading = status;
    },
    setmducustomerlist(state, list) {
        if (list.length == 0) {
            state.mducustomerlist.data = list;
        } else {
            state.mducustomerlist = list;
        }
    },
    setcustomerno(state, Customerno) {
        state.para.Customer_No = Customerno;
    },
    setcustno(state, value) {
        state.para.Customer_No = value;
    },
    setcustname(state, value) {
        state.para.Customer_Name = value;
    },
    setmoblieno(state, value) {
        state.para.Mobile_No = value;
    },
    setemail(state, value) {
        state.para.Email = value;
    },
    setaddress(state, value) {
        state.para.Address = value;
    },
    setCustType(state, value) {
        state.para.Customer_Type = value;
    },
    setadvanceamt(state, value) {
        state.para.Customer_Amount = value;
    },
    setOPbalance(state, value) {
        //Store Credit limit
        //When Credit customer add value in (Customer_Amount) column
        state.para.Customer_Amount = value;
    },
    setcompregisterno(state, value) {
        state.para.Company_Register_No = value;
    },
    setcurrencyid(state, value) {
        state.para.Payment_Currency = value;
    },
    setCreditAmount(state, value) {
        //When Credit customer add value in (Opening_Balance) column
        state.para.Opening_Balance = value;
    },
    mutatecustomerow(state, items) {
        state.para.rowid = items.id;
        state.para.Customer_No = items.Customer_No;
        state.para.Customer_Name = items.Customer_Name;
        state.para.Mobile_No = items.Mobile_No;
        state.para.Email = items.Email;
        state.para.Company_Register_No = items.Company_Register_No;
        state.para.Customer_Type = items.Customer_Type;
        state.para.Address = items.Address;
        state.para.Customer_Amount = -1 * items.Customer_Amount; //to show in positive
        state.para.Opening_Balance = items.Opening_Balance;
        state.para.Payment_Currency = parseInt(items.Payment_Currency);
    },
    setcurrency(state, items) {
        state.currencylist = items;
    },
};
export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
