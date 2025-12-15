function initialstate() {
    const currentDate = new Date();

    // Set StartminDay to one day before the current date
    const startDate = new Date(currentDate);
    startDate.setDate(startDate.getDate());
    const StartminDay = `${startDate.getFullYear()}-${(
        "0" +
        (startDate.getMonth() + 1)
    ).slice(-2)}-${("0" + startDate.getDate()).slice(-2)}`;
    return {
        User: User, //this user details get from main blade page
        formLoading: false,
        tableLoading: false,
        transactions: [],
        excel: [],
        para: {
            Shift_Id: null,
            Site_Id: null,
            Start_Date: StartminDay,
            MOP: null,
            // Start_Date:  null
            // End_Date: new Date()
        },
        site: [],
        moplist: [
            {
                MOP: "CASH",
            },
            {
                MOP: "CREDIT",
            },
            {
                MOP: "CARD",
            },
            {
                MOP: "ONLINE",
            },
            {
                MOP: "PUMPTEST",
            },
        ],
        shiftlist: [],
    };
}

const getters = {
    formLoading: state => state.formLoading,
    tableLoading: state => state.tableLoading,
    transactions: (state) => state.transactions,
    para: (state) => state.para,
    site: (state) => state.site,
    excel: (state) => state.excel,
    shiftlist: (state) => state.shiftlist,
    moplist: (state) => state.moplist,
};

const actions = {
    fetchsitedata({ commit }) {
        commit("setFormLoading", true);
        return new Promise((resolve, reject) => {
            axios
                //Site lsit with siteid-name
                .get("/get-sitesforddl")
                .then((response) => {
                    let details = response.data;
                    commit("setsite", details);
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
    fetchdata({ commit, state }, page) {
        commit("setTableLoading", true);
        let params = _.cloneDeep(state.para);
        axios
            .post("/get-transactions?page=" + page, params)
            .then((response) => {
                let details = response.data;
                let jsonExcel = [];
                for (let i = 0; i < details.data.length; i++) {
                    let val = details.data[i];
                    let temp = {
                        // 'name': 'name' + val
                        "Plant Code": val["Site_Id"],
                        "Trx Id": val["Transaction_Id"],
                        "Trx Date": val["Transaction_Date"],
                        "Pump No": val["Pump_No"],
                        "Nozzle No": val["Nozzle_No"],
                        Product: val["Product_Name"],
                        Price: val["Unit_Price"],
                        "Volume ": val["Volume"],
                        Amount: val["Amount"].toLocaleString(),
                        MOP: val["MOP"],
                        "Start Totalizer": val["Start_Totalizer"],
                        "End Totalizer": val["End_Totalizer"],
                        "Mobile No": val["Mobile_No"],
                        "Vehicle No": val["Vehicle_No"],
                        // "HOS Rcv Date": val["ReceivedDate"],
                        "Tag Id": val["Tag_Id"],
                        "Order No": val["Depo_No"],
                        "Order Qty": val["Odometer"],
                        "Driver Name": val["Driver_Id"],
                        "Cust. No": val["Route_Id"],
                        "Cust. Name": val["Route_Id3"],
                        "DSM Name": val["Route_Id2"],
                    };
                    jsonExcel.push(temp);
                }
                commit("setExcel", jsonExcel);
                commit("settransactions", details);
            })
            .catch((error) => {
                console.log(error);
            })
            .finally(() => {
                commit("setTableLoading", false);
            });
    },
    setSdate({ commit, dispatch }, value) {
        commit("setSdate", value);
        commit("setShiftId", null);
        dispatch("ddlchangeshift");
    },
    setEdate({ commit }, value) {
        commit("setEdate", value);
    },
    setSiteId({ commit, dispatch }, value) {
        commit("setSiteId", value);
        commit("setShiftId", null);
        dispatch("ddlchangeshift");
    },
    ddlchangeshift({ commit, state }) {
        // get Shift data by Date and site_id-
        commit("setFormLoading", true);
        let params = _.cloneDeep(state.para);
        var data = {
            Site_Id: params.Site_Id,
            Start_Date: params.Start_Date,
        };
        axios
            .post("/get-shift", data)
            .then((response) => {
                let details = response.data.shiftdata;
                commit("setshift", details);
            })
            .catch((error) => {
                //Display error in sweet alert
            })
            .finally(() => {
                commit("setFormLoading", false);
            });
    },
    setShiftId({ commit }, value) {
        commit("setShiftId", value);
    },
    setMOP({ commit }, value) {
        commit("setMOP", value);
    },
    SearchTransactionByOrder({ commit }, orderno) {
        commit("setTableLoading", true);
        return new Promise((resolve, reject) => {
            axios
                //Site lsit with siteid-name
                .get("/get-transbyorderno/" + orderno)
                .then((response) => {
                    let details = response.data;
                    let jsonExcel = [];
                    for (let i = 0; i < details.data.length; i++) {
                        let val = details.data[i];
                        let temp = {
                            // 'name': 'name' + val
                            "Ro Number": val["Site_Id"],
                            "Trx Id": val["Transaction_Id"],
                            "Trx Date": val["Transaction_Date"],
                            "Pump No": val["Pump_No"],
                            "Nozzle No": val["Nozzle_No"],
                            Product: val["Product_Name"],
                            Price: val["Unit_Price"],
                            "Volume ": val["Volume"],
                            Amount: val["Amount"],
                            MOP: val["MOP"],
                            "Start Totalizer": val["Start_Totalizer"],
                            "End Totalizer": val["End_Totalizer"],
                            "Mobile No": val["Mobile_No"],
                            "Vehicle No": val["Vehicle_No"],
                            // "HOS Rcv Date": val["ReceivedDate"],
                            "Tag Id": val["Tag_Id"],
                            "Order No": val["Depo_No"],
                            "Order Qty": val["Odometer"],
                            "Driver Name": val["Driver_Id"],
                            "Cust. No": val["Route_Id"],
                            "Cust. Name": val["Route_Id3"],
                            "DSM Name": val["Route_Id2"],
                        };
                        jsonExcel.push(temp);
                    }
                    commit("setExcel", jsonExcel);
                    commit("settransactions", details);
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
    resetstate({ commit }) {
        commit("resetstate");
    }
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
    setSiteId(state, value) {
        state.para.Site_Id = value;
    },
    setShiftId(state, value) {
        state.para.Shift_Id = value;
    },
    settransactions(state, transactions) {
        state.transactions = transactions;
    },
    setsite(state, value) {
        state.site = value;
        if (state.User !== null) {
            if (state.User.Role_Id == 4 && state.site.length == 1) {
                state.para.Site_Id = state.site[0].Site_Id;
            }
        }
    },
    setshift(state, list) {
        state.shiftlist = list;
    },
    setExcel(state, items) {
        state.excel = items;
    },
    setMOP(state, value) {
        state.para.MOP = value;
    },
};

export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
