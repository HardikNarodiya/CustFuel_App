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
        pumpdetails: [],
        tankdetails: [],
        dsmdetails: [],
        stocksummary: [],
        salessummary: [],
        creditsales: [],
        cardsales: [],
        site: [],
        excel: [],
        shiftlist: [],
        offloadingsummary: [],
        attendantsummary: [],
        // card_image: [],
        // deposit_image: [],
        para: {
            Site_Id: null,
            Shift_Id: null,
            Start_Date: StartminDay,
            // End_Date: StartminDay
        },
    };
}

const getters = {
    formLoading: state => state.formLoading,
    tableLoading: state => state.tableLoading,
    para: (state) => state.para,
    excel: (state) => state.excel,
    site: (state) => state.site,
    shiftlist: (state) => state.shiftlist,
    // card_image: (state) => state.card_image,
    // deposit_image: (state) => state.deposit_image,
    pumpdetails: (state) => state.pumpdetails,
    tankdetails: (state) => state.tankdetails,
    dsmdetails: (state) => state.dsmdetails,
    stocksummary: (state) => state.stocksummary,
    salessummary: (state) => state.salessummary,
    creditsales: (state) => state.creditsales,
    cardsales: (state) => state.cardsales,
    offloadingsummary: (state) => state.offloadingsummary,
    attendantsummary: (state) => state.attendantsummary,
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
    //Get Shift List By open time
    updateShiftOptions({ commit, state }) {
        commit("setFormLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = {
                Site_Id: _.cloneDeep(state.para.Site_Id),
                Start_Date: _.cloneDeep(state.para.Start_Date),
            };
            // Fetch shift details (use same function as work in attendent balance because same shift required soo)
            axios
                .post("/reports/get-shifts", params)
                .then((response) => {
                    let details = response.data.shiftdata;
                    commit("setshiftlist", details);
                })
                .catch((error) => {
                    commit("setFormLoading", false);
                    reject(error.resolve.data.message);
                })
                .finally(() => {
                    commit("setFormLoading", false);
                    resolve(message);
                });
        });
    },
    FetchShiftData({ commit, state }) {
        commit("setTableLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.para);
            // Fetch shift details -
            axios
                .post("/get/daily/shift-data/report", params)
                .then((response) => {
                    let pumpdetails = response.data.Pump_Data;
                    let tankdetails = response.data.Tank_Data;
                    let dsmdetails = response.data.DSM_Data;
                    let stocksummary = response.data.stock_summary;
                    let salessummary = response.data.sales_summary;
                    let creditsales = response.data.credit_sales;
                    let cardsales = response.data.card_sales;
                    let offloadingsummary = response.data.offloading_summary;
                    let attendantsummary = response.data.attendantsummary;
                    // this is for TOTAL Array move to last (because some time in production mode total aaray index missplace insted of last)
                    let attendantsumm = attendantsummary
                        .filter((item) => item.attendant !== "TOTAL")
                        .concat(
                            attendantsummary.filter(
                                (item) => item.attendant === "TOTAL"
                            )
                        );
                    commit("setpumplist", pumpdetails);
                    commit("settanklist", tankdetails);
                    commit("setdsmlist", dsmdetails);
                    commit("setstocksummary", stocksummary);
                    commit("setsalessummary", salessummary);
                    commit("setcreditsales", creditsales);
                    commit("setcardsales", cardsales);
                    commit("setoffloadingsummary", offloadingsummary);
                    commit("setattendantsummary", attendantsumm);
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
    resetstate({ commit }) {
        commit("resetstate");
    },
    setSdate({ commit }, value) {
        commit("setSdate", value);
        commit("setshiftlist", []);
        commit("setpumplist", []);
        commit("settanklist", []);
        commit("setdsmlist", []);
        commit("setstocksummary", []);
        commit("setsalessummary", []);
        commit("setcreditsales", []);
        commit("setcardsales", []);
        commit("setoffloadingsummary", []);
        commit("setattendantsummary", []);
        commit("setShiftId", null);
    },
    setEdate({ commit }, value) {
        commit("setEdate", value);
    },
    setSiteId({ commit, dispatch }, value) {
        commit("setshiftlist", []);
        commit("setpumplist", []);
        commit("settanklist", []);
        commit("setdsmlist", []);
        commit("setstocksummary", []);
        commit("setsalessummary", []);
        commit("setcreditsales", []);
        commit("setcardsales", []);
        commit("setoffloadingsummary", []);
        commit("setattendantsummary", []);
        commit("setShiftId", null);
        commit("setSiteId", value);
        if (value != null) {
            dispatch("updateShiftOptions");
        }
    },
    setShiftId({ commit }, data) {
        commit("setShiftId", data);
        commit("setpumplist", []);
        commit("settanklist", []);
        commit("setdsmlist", []);
        commit("setstocksummary", []);
        commit("setsalessummary", []);
        commit("setcreditsales", []);
        commit("setcardsales", []);
        commit("setattendantsummary", []);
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
    setSiteId(state, value) {
        state.para.Site_Id = value;
    },
    setShiftId(state, value) {
        state.para.Shift_Id = value;
    },
    setsite(state, items) {
        state.User;
        state.site = items;
        if (state.User != null && state.User.Role_Id === 4) {
            if (items.length == 1) {
                state.para.Site_Id = items[0]["Site_Name"];
            }
        }
    },
    setpumplist(state, list) {
        state.pumpdetails = list;
    },
    settanklist(state, list) {
        state.tankdetails = list;
    },
    setdsmlist(state, list) {
        state.dsmdetails = list;
    },
    setstocksummary(state, list) {
        state.stocksummary = list;
    },
    setsalessummary(state, list) {
        state.salessummary = list;
    },
    setcreditsales(state, list) {
        state.creditsales = list;
    },
    setcardsales(state, list) {
        state.cardsales = list;
    },
    setSdate(state, value) {
        state.para.Start_Date = value;
    },
    setExcel(state, items) {
        state.excel = items;
    },
    setshiftlist(state, list) {
        state.shiftlist = list;
    },
    setoffloadingsummary(state, list) {
        state.offloadingsummary = list;
    },
    setattendantsummary(state, list) {
        state.attendantsummary = list;
    },
    // setcardimages(state, items) {
    //     state.card_image = items;
    // },
    // setdepositimages(state, value) {
    //     state.deposit_image = value;
    // },
};

export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
