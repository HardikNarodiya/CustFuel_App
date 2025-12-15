function initialstate() {
    const currentStartDate =
        new Date().getFullYear() +
        "-" +
        ("0" + (new Date().getMonth() + 1)).slice(-2) +
        "-" +
        ("0" + new Date().getDate()).slice(-2);
    const endOfDay = currentStartDate;
    return {
        formLoading: false,
        tableLoading: false,
        Role_Id: null,
        transactions: [],
        sitelist: [],
        excel: [],
        para: {
            Site_Id: null,
            Start_Date: currentStartDate,
            End_Date: endOfDay,
            Start_Time: "00:00",
            End_Time: "23:59",
        },
    };
}

const getters = {
    formLoading: (state) => state.formLoading,
    tableLoading: (state) => state.tableLoading,
    transactions: (state) => state.transactions,
    para: (state) => state.para,
    excel: (state) => state.excel,
    Role_Id: (state) => state.Role_Id,
    sitelist: (state) => state.sitelist,
};

const actions = {
    fetchautosites({ commit }) {
        commit("setFormLoading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/get-sitesforddl/Automation")
                .then((response) => {
                    var sitelist = response.data;
                    commit("setsitelist", sitelist);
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
    fetchtrxdata({ commit, state }) {
        commit("setTableLoading", true);
        var params = _.cloneDeep(state.para);
        params.Start_Date =
            params.Start_Date + " " + params.Start_Time + "" + ":01";
        params.End_Date = params.End_Date + " " + params.End_Time + "" + ":59";
        axios
            .post("/get-irregular-transactions", params)
            .then((response) => {
                let details = response.data.missingTotalizer;
                // let excel = response.data.excel;
                let jsonExcel = [];
                for (let i = 0; i < details.length; i++) {
                    let val = details[i];
                    let temp = {
                        // 'name': 'name' + val
                        PlantCode: val["Site_Id"],
                        PlantName: val["Site_Name"],
                        "Transaction Date": val["Transaction_Date"],
                        "Pump No": val["Pump_No"],
                        "Nozzle No": val["Nozzle_No"],
                        Product: val["Product_Name"],
                        "Start Totalizer": val["TodayStartTotalizer"],
                        "End Totalizer": val["PreviusEndTotalizer"],
                        Diffrence: val["diffrenceTotalizer"],
                    };
                    jsonExcel.push(temp);
                }
                commit("setExcel", jsonExcel);
                commit("settransactions", details);
            })
            .catch((error) => {
                commit("setTableLoading", false);
                console.log(error);
            })
            .finally(() => {
                commit("setTableLoading", false);
            });
    },
    // current Date EX 11.12.23 (Used in Start Date)
    setCurrentDate({ commit }) {
        const today = new Date();
        const year = today.getFullYear();
        const month = today.getMonth() + 1; // Months are zero-indexed
        const day = today.getDate();
        const time = "23:59:59";
        var End_Date = `${year}-${month < 10 ? "0" : ""}${month}-${
            day < 10 ? "0" : ""
        }${day} `;
        commit("setEdate", End_Date);
    },
    // Before 1 month Ex 11.11.2023 (Used in End Date)
    calculateOneMonthAgoDate({ commit }) {
        const today = new Date();
        // today.setMonth(today.getMonth() - 1); // Month
        const year = today.getFullYear();
        const month = today.getMonth() + 1;
        today.setDate(today.getDate() - 1);
        const day = today.getDate();
        const time = "00:00:01";
        var Start_Date = `${year}-${month < 10 ? "0" : ""}${month}-${
            day < 10 ? "0" : ""
        }${day}`;
        commit("setSdate", Start_Date);
    },
    resetstate({ commit }) {
        commit("resetstate");
    },
    setSiteId({ commit }, value) {
        commit("setExcel", []);
        commit("settransactions", []);
        commit("setSiteId", value);
    },
    setSdate({ commit }, value) {
        commit("setSdate", value);
    },
    setStime({ commit }, value) {
        commit("mutateStime", value);
    },
    setEtime({ commit }, value) {
        commit("mutateEtime", value);
    },
    setEdate({ commit }, value) {
        commit("setEdate", value);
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
    setsitelist(state, list) {
        state.sitelist = list;
    },
    setSiteId(state, value) {
        state.para.Site_Id = value;
    },
    setSdate(state, value) {
        state.para.Start_Date = value;
    },
    mutateStime(state, value) {
        state.para.Start_Time = value;
    },
    mutateEtime(state, value) {
        state.para.End_Time = value;
    },
    setEdate(state, value) {
        state.para.End_Date = value;
    },
    settransactions(state, transactions) {
        state.transactions = transactions;
    },
    setExcel(state, items) {
        state.excel = items;
    },
    setrollid(state, items) {
        state.Role_Id = items.Role_Id;
    },
};

export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
