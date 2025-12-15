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
        loading: false,
        tableLoading: false,
        formLoading: false,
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
        approvelist: {
            pumpreadingcheck: 0,
            tankreadingcheck: 0,
            stocksummarycheck: 0,
            salessummarycheck: 0,
            attendantsummarycheck: 0,
            offloadingsummarycheck: 0,
            attendantsalescheck: 0,
            creditsalescheck: 0,
            cardsalescheck: 0,
        },
        // card_image: [],
        // deposit_image: [],
        para: {
            Site_Id: null,
            Shift_Id: null,
            Start_Date: StartminDay,
            isShiftVerified: 0,
            shiftverifyremark: null,
            // End_Date: StartminDay
        },
    };
}

const getters = {
    loading: (state) => state.loading,
    formLoading: (state) => state.formLoading,
    tableLoading: (state) => state.tableLoading,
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
    approvelist: (state) => state.approvelist,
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
                .post("/get/shifts-approve", params)
                .then((response) => {
                    let details = response.data.Shiftlist;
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
                .post("/get/daily/shift-data/approve", params)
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
                    commit("setresetapprovelist"); // reset approve list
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
        commit("setisShiftVerified", 0); //set 0 before get new data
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
            // dispatch("updateShiftOptions");
        }
    },
    setShiftId({ commit }, data) {
        commit("setisShiftVerified", 0); //set 0 before get new data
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
    setshiftpumpreadingcheck({ commit }, value) {
        commit("setshiftpumpreadingcheck", value);
    },
    setshifttankreadingcheck({ commit }, value) {
        commit("setshifttankreadingcheck", value);
    },
    setshiftstocksummarycheck({ commit }, value) {
        commit("setshiftstocksummarycheck", value);
    },
    setshiftsalessummarycheck({ commit }, value) {
        commit("setshiftsalessummarycheck", value);
    },
    setshiftattendantsummarycheck({ commit }, value) {
        commit("setshiftattendantsummarycheck", value);
    },
    setshiftoffloadingsummarycheck({ commit }, value) {
        commit("setshiftoffloadingsummarycheck", value);
    },
    setshiftattendantsalescheck({ commit }, value) {
        commit("setshiftattendantsalescheck", value);
    },
    setshiftcreditsalescheck({ commit }, value) {
        commit("setshiftcreditsalescheck", value);
    },
    setshiftcardsalescheck({ commit }, value) {
        commit("setshiftcardsalescheck", value);
    },
    setshiftverfiyremark({ commit }, value) {
        commit("setshiftverfiyremark", value);
    },
    SaveVerifyRecord({ commit, state }) {
        commit("setTableLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.para);
            // Fetch shift details -
            axios
                .post("/update/daily/shift-data/approve", params)
                .then((response) => {
                    commit("setisShiftVerified", 1); //set 1 after save success
                    message = response;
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
    setSiteId(state, value) {
        state.para.Site_Id = value;
    },
    setShiftId(state, value) {
        state.para.Shift_Id = value;
        if (value != null) {
            state.para.isShiftVerified = value.isShiftVerified;
        }
    },
    setsite(state, items) {
        state.User;
        state.site = items;
        if (state.User != null && state.User.Role_Id === 4) {
            state.para.Site_Id = items[0]["Site_Name"];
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
    //Pump Reading Check
    setshiftpumpreadingcheck(state, value) {
        state.approvelist.pumpreadingcheck = value;
    },
    //Tank Reading Check
    setshifttankreadingcheck(state, value) {
        state.approvelist.tankreadingcheck = value;
    },
    //Stock Summary Check
    setshiftstocksummarycheck(state, value) {
        state.approvelist.stocksummarycheck = value;
    },
    //Sales Summary Check
    setshiftsalessummarycheck(state, value) {
        state.approvelist.salessummarycheck = value;
    },
    //Attendant Summary Check
    setshiftattendantsummarycheck(state, value) {
        state.approvelist.attendantsummarycheck = value;
    },
    // Offloading Summary
    setshiftoffloadingsummarycheck(state, value) {
        state.approvelist.offloadingsummarycheck = value;
    },
    // Attendant Sales
    setshiftattendantsalescheck(state, value) {
        state.approvelist.attendantsalescheck = value;
    },
    // Credit Sales Details
    setshiftcreditsalescheck(state, value) {
        state.approvelist.creditsalescheck = value;
    },
    // Card Sales Details
    setshiftcardsalescheck(state, value) {
        state.approvelist.cardsalescheck = value;
    },
    setisShiftVerified(state, value) {
        state.para.isShiftVerified = value;
    },
    setresetapprovelist(state) {
        // reset approve list
        state.approvelist.pumpreadingcheck = 0;
        state.approvelist.tankreadingcheck = 0;
        state.approvelist.stocksummarycheck = 0;
        state.approvelist.salessummarycheck = 0;
        state.approvelist.attendantsummarycheck = 0;
        state.approvelist.offloadingsummarycheck = 0;
        state.approvelist.attendantsalescheck = 0;
        state.approvelist.creditsalescheck = 0;
        state.approvelist.cardsalescheck = 0;
    },
    setshiftverfiyremark(state, value) {
        state.para.shiftverifyremark = value;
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
