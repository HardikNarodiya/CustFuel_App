import axios from "axios";
axios.defaults.headers.common["Authorization"] = `Bearer ${token}`;
function initialstate() {
    const currentDate = new Date().toLocaleString("en-US", {
        timeZone: "Africa/Lusaka",
    });
    // Create a new Date object to avoid mutating the original
    const startDate = new Date(currentDate);
    startDate.setMinutes(startDate.getMinutes() + 30);
    const StartminDay = `${startDate.getFullYear()}-${(
        "0" +
        (startDate.getMonth() + 1)
    ).slice(-2)}-${("0" + startDate.getDate()).slice(-2)} ${(
        "0" + startDate.getHours()
    ).slice(-2)}:${("0" + startDate.getMinutes()).slice(-2)}:${(
        "0" + startDate.getSeconds()
    ).slice(-2)}`;
    return {
        loading: false,
        formLoading: false,
        tableLoading: false,
        isUpdatemode: false,
        mduorderlist: [],
        mdulist: [],
        mducustomerlist: [],
        vehiclelist: [],
        driverlist: [],
        productlist: [
            {
                Product_No: 1,
                Product_Name: "Diesel",
            },
            {
                Product_No: 2,
                Product_Name: "Petrol",
            },
        ],
        para: {
            Custid: null,
            Product_No: null,
            Product_Name: null,
            Volume: null,
            Amount: null,
            Reference_No: null,
            Cust_Price: 25.25,
            OrderDate: StartminDay,
            Vehicle_No: null,
            Driver_Name: null,
            Driver_No: null,
        },
    };
}
const getters = {
    loading: (state) => state.loading,
    formLoading: (state) => state.formLoading,
    tableLoading: (state) => state.tableLoading,
    isUpdatemode: (state) => state.isUpdatemode,
    para: (state) => state.para,
    mdulist: (state) => state.mdulist,
    mduorderlist: (state) => state.mduorderlist,
    mducustomerlist: (state) => state.mducustomerlist,
    vehiclelist: (state) => state.vehiclelist,
    driverlist: (state) => state.driverlist,
    productlist: (state) => state.productlist,
};
const actions = {
    fetchmdulist({ commit }) {
        commit("setFormLoading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/relcon-tech/mdu-web/mdu-order/get-mdu/summary")
                .then((response) => {
                    let details = response.data;
                    commit("setmdulist", details.MDUList);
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
    fetchdata({ commit }) {
        commit("setFormLoading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/relcon-tech/mdu-web/mdu-order/get-customers/summary")
                .then((response) => {
                    let details = response.data;
                    //using js set customer_name modified as we want
                    let CustomerList = response.data.MDUCustomerList.map(
                        (item) => ({
                            ...item,
                            // Create a custom label combining fields
                            Customer_Name: `${item.Customer_No} - ${item.Customer_Name}`,
                        })
                    );
                    commit("setmducustomerlist", CustomerList);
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
    fetchorders({ commit }) {
        commit("setTableLoading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/relcon-tech/mdu-web/mdu-order/get-pending-orders")
                .then((response) => {
                    let details = response.data;
                    commit("setmduorderlist", details.MDUOrderList);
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
    //create MDU order
    createmduorder({ commit, state }) {
        commit("setFormLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.para);
            axios
                .post("/relcon-tech/mdu-web/mdu-order/create/order", params)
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
    //Set Udpate data
    setupdatedata({ commit, dispatch }, data) {
        if (data != null) {
            commit("mutateisUpdatemode", true);
            commit("mutateupdatedata", data);
            dispatch("fetchvehicle");
            dispatch("fetchDriver");
        }
    },
    //Update MDU Order
    updatemduorder({ commit, state }) {
        commit("setFormLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.para);
            axios
                .post("/relcon-tech/mdu-web/mdu-order/update/order", params)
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
    //Delete MDU Order
    deletemduorder({ commit, dispatch }, RowId) {
        commit("setTableLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            axios
                .get("/relcon-tech/mdu-web/mdu-order/order/delete/" + RowId)
                .then((response) => {
                    commit("setmduorderlist", []);
                    message = response.data.message;
                    dispatch("fetchorders");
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
    setcustomer({ commit, dispatch }, value) {
        commit("setvehiclelist", []);
        commit("setdriverlist", []);
        commit("setvolume", null);
        commit("setamount", null);
        commit("setrefno", null);
        commit("setvehicle", null);
        commit("setdriver", null);
        commit("setcustomer", value);
        if (value != null) {
            dispatch("fetchvehicle");
            dispatch("fetchDriver");
        }
    },
    fetchvehicle({ commit, state }) {
        commit("setFormLoading", true);
        let custid = _.cloneDeep(state.para.Custid);
        return new Promise((resolve, reject) => {
            axios
                .get("/relcon-tech/mdu-web/mdu-order/get-vehicle/" + custid)
                .then((response) => {
                    let details = response.data;
                    commit("setvehiclelist", details.VehicleList);
                })
                .catch((error) => {
                    commit("setFormLoading", false);
                    let err = error.response.data.message;
                    reject(err);
                    //Display error in sweet alert
                })
                .finally(() => {
                    commit("setFormLoading", false);
                });
        });
    },
    fetchDriver({ commit, state }) {
        commit("setFormLoading", true);
        let custid = _.cloneDeep(state.para.Custid);
        return new Promise((resolve, reject) => {
            axios
                .get("/relcon-tech/mdu-web/mdu-order/driver-info/" + custid)
                .then((response) => {
                    let details = response.data.DriverInfo;
                    commit("setdriverlist", details);
                })
                .catch((error) => {
                    commit("setFormLoading", false);
                    let err = error.response.data.message;
                    reject(err);
                })
                .finally(() => {
                    commit("setFormLoading", false);
                });
        });
    },
    mapmdutoorder({ commit, state }, data) {
        commit("setTableLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = data;
            axios
                .post("/relcon-tech/mdu-web/mdu-order/update/map-mdu", params)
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
    setproduct({ commit }, value) {
        commit("setproduct", value);
    },
    setvolume({ commit, state }, value) {
        commit("setvolume", value);
        var custprice = state.para.Cust_Price;
        var cusamt = parseFloat(custprice * value).toFixed(2); // custprice * qty
        commit("setamount", cusamt);
    },
    setrefno({ commit }, value) {
        commit("setrefno", value);
    },
    setvehicle({ commit }, value) {
        commit("setvehicle", value);
    },
    setdriver({ commit }, value) {
        commit("setdriver", value);
    },
    resetstate({ commit }) {
        commit("resetstate");
    },
    setisUpdatemode({ commit }, value) {
        commit("mutateisUpdatemode", value);
    },
    setOrderdate({ commit }, value) {
        commit("setOrderdate", value);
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
    setFormLoading(state, status) {
        state.formLoading = status;
    },
    setmdulist(state, items) {
        state.mdulist = items;
    },
    mutateisUpdatemode(state, status) {
        state.isUpdatemode = status;
    },
    setmducustomerlist(state, itmes) {
        state.mducustomerlist = itmes;
    },
    setmduorderlist(state, itmes) {
        state.mduorderlist = itmes;
    },
    setvehiclelist(state, list) {
        state.vehiclelist = list;
    },
    setdriverlist(state, list) {
        state.driverlist = list;
    },
    mutateupdatedata(state, items) {
        state.para.id = items.id;
        state.para.Order_No = items.Order_No;
        state.para.OTP = items.OTP;
        state.para.Custid = items.Custid;
        state.para.Product_No = items.Product_No;
        state.para.Product_Name = items.Product_Name;
        state.para.Volume = items.Volume;
        state.para.Amount = items.Amount;
        state.para.Reference_No = items.Reference_No;
        state.para.Cust_Price = items.Cust_Price;
        state.para.Vehicle_No = items.Vehicle_No;
        state.para.Driver_Name = items.Driver_Name;
        state.para.Driver_No = items.Driver_No;
    },
    setcustomer(state, value) {
        state.para.Custid = value;
    },
    setproduct(state, value) {
        state.para.Product_Name = value.Product_Name;
        state.para.Product_No = value.Product_No;
    },
    setvolume(state, value) {
        state.para.Volume = value;
    },
    setamount(state, value) {
        state.para.Amount = value;
    },
    setrefno(state, value) {
        state.para.Reference_No = value;
    },
    setvehicle(state, value) {
        state.para.Vehicle_No = value;
    },
    setdriver(state, value) {
        if (value != null) {
            state.para.Driver_Name = value?.Driver_Name;
            state.para.Driver_No = value?.Driver_No;
        } else {
            state.para.Driver_Name = null;
            state.para.Driver_No = null;
        }
    },
    setOrderdate(state, value) {
        state.para.Createdate = value;
    },
};
export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
