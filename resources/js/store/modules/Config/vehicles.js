function initialstate() {
    return {
        loading: false,
        tableLoading: false,
        customer: [],
        customerlist: [],
        vehiclelist: [],
        UserRole: [],
        para: {
            Vehicle_No: null,
            Driver_Name: null,
            Mobile_No: null,
            Customer_No: null,
        },
    };
}
let searchCancelToken;
const getters = {
    loading: (state) => state.loading,
    tableLoading: (state) => state.tableLoading,
    customer: (state) => state.customer,
    para: (state) => state.para,
    customerlist: (state) => state.customerlist,
    vehiclelist: (state) => state.vehiclelist,
    UserRole: (state) => state.UserRole,
};
const actions = {
    fetchCustomer({ commit }) {
        // commit("setloading", true);
        commit("setTableLoading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/vehicle/customer")
                .then((response) => {
                    let details = response.data;
                    commit("setcustomerlist", details.customerlist);
                    commit("setuserrole", details.UserRole);
                })
                .catch((error) => {
                    let err = error.response.data.message;
                    reject(err);
                })
                .finally(() => {
                    // commit("setloading", false);
                    commit("setTableLoading", false);
                    resolve();
                });
        });
    },
    //index page data get
    fetchdata({ commit }, page) {
        // commit("setloading", true);
        commit("setTableLoading", true);
        return new Promise((resolve, reject) => {
            axios
                // .get("/vehicle/summary")
                .get("/vehicle/summary?page=" + page)
                .then((response) => {
                    let details = response.data;
                    commit("setvehiclelist", details.VehicleList);
                })
                .catch((error) => {
                    let err = error.response.data.message;
                    reject(err);
                })
                .finally(() => {
                    // commit("setloading", false);
                    commit("setTableLoading", false);
                    resolve();
                });
        });
    },
    //create vehicle
    createdata({ commit, state }, data) {
        // commit("setloading", true);
        commit("setTableLoading", true);
        let message = "";

        return new Promise((resolve, reject) => {
            // let params = _.cloneDeep(state.para);
            let params = data;

            axios
                .post("/vehicle/summary/create", params)
                .then((response) => {
                    message = response.data;
                })
                .catch((error) => {
                    reject(error.response.data.message);
                })
                .finally(() => {
                    // commit("setloading", false);
                    commit("setTableLoading", false);
                    resolve(message);
                });
        });
    },
    //Fetch primary user data for update
    fetcheditdata({ commit, dispatch }, value) {
        // commit("setloading", true);
        commit("setTableLoading", true);
        axios
            .get("/vehicle/summary/getbyid/" + value)
            .then((response) => {
                let details = response.data.VehicleRow;
                commit("mutateparavehicle", details);
            })
            .catch((error) => {
                //Display error in sweet alert
            })
            .finally(() => {
                // commit("setloading", false);
                commit("setTableLoading", false);
            });
    },
    //upadte vehicle data
    updatevehicledata({ commit, state }) {
        // commit("setloading", true);
        commit("setTableLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.para);
            axios
                .post("/vehicle/summary/update", params)
                .then((response) => {
                    message = response.data;
                })
                .catch((error) => {
                    // commit("setloading", false);
                    commit("setTableLoading", false);
                    reject(error.response.data.message);
                })
                .finally(() => {
                    // commit("setloading", false);
                    commit("setTableLoading", false);
                    resolve(message);
                });
        });
    },
    VehicleSearchdata({ commit }, value) {
        // commit("setloading", true);
        commit("setTableLoading", true);

        // Cancel previous request if it exists
        if (searchCancelToken) {
            searchCancelToken.cancel("Previous search canceled");
        }

        // Create new cancel token
        searchCancelToken = axios.CancelToken.source();

        axios
            .get("/get/vehicle-detail/search/" + value, {
                cancelToken: searchCancelToken.token, // Pass cancel token to request
            })
            .then((response) => {
                let detail = response.data;
                commit("setvehiclelist", detail);
            })
            .catch((error) => {
                if (!axios.isCancel(error)) {
                    // commit("setloading", false);
                    commit("setTableLoading", false);
                }
            })
            .finally(() => {
                // commit("setloading", false);
                commit("setTableLoading", false);
            });
    },
    setcustomer({ commit }, value) {
        commit("mutateCustomer", value);
    },
    setvehicleno({ commit }, value) {
        commit("mutatevehicleno", value);
    },
    setname({ commit }, value) {
        commit("mutatename", value);
    },
    setmobileno({ commit }, value) {
        commit("mutatemobileno", value);
    },
    setcountry({ commit }, value) {
        commit("mutateCountry", value);
    },
    deletecustomer({ commit }, vehiclerowid) {
        // commit("setloading", true);
        commit("setTableLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            axios
                .get("/vehicle/summary/delete/" + vehiclerowid)
                .then((response) => {
                    message = response.data.message;
                })
                .catch((error) => {
                    // commit("setloading", false);
                    commit("setTableLoading", false);
                    reject(error.response.data.message);
                })
                .finally(() => {
                    // commit("setloading", false);
                    commit("setTableLoading", false);
                    resolve(message);
                });
        });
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
    setcustomer(state, customer) {
        state.customer = customer;
    },
    setcustomerlist(state, list) {
        state.customerlist = list;
    },
    setuserrole(state, value) {
        state.UserRole = value;
    },
    mutateparacustomer(state, items) {
        state.para.id = items.id;
        state.para.Customer_No = items.Customer_No;
        state.para.Customer_Name = items.Customer_Name;
        state.para.Mobile_No = items.Mobile_No;
        state.para.Email = items.Email;
        state.para.Discount = items.Discount;
        state.para.OPbalance = items.Opening_Balance;
        state.para.Customer_Type = items.Customer_Type;
        state.para.Country = items.Country;
    },
    mutatevehicleno(state, value) {
        state.para.Vehicle_No = value;
    },
    mutatename(state, value) {
        state.para.Driver_Name = value;
    },
    mutatemobileno(state, value) {
        state.para.Mobile_No = value;
    },
    mutateCustomer(state, value) {
        state.para.Customer_No = value;
    },
    setvehiclelist(state, items) {
        state.vehiclelist = items;
    },
    mutateparavehicle(state, list) {
        state.para.id = list.id;
        state.para.Customer_No = list.Custid;
        state.para.Vehicle_No = list.Vehicle_No;
        state.para.Driver_Name = list.Driver_Name;
        state.para.Mobile_No = list.Driver_No;
    },
};
export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
