function initialstate() {
    const currentDate = new Date();
    return {
        User: User,
        loading: false,
        tableLoading: false,
        formLoading: false,
        site: [],
        currency: [],
        para: {
            Tally_Date: currentDate,
            LoadedPort: null,
            Site_Id: null,
            Pump_Test: false,
            PettyCashSiteId: null,
            SitePetty_Cash: null,
            TallySiteId: null,
            Currencyid: null,
            Currencyvalue: null,
        },
    };
}
const getters = {
    loading: (state) => state.loading,
    formLoading: (state) => state.formLoading,
    tableLoading: (state) => state.tableLoading,
    para: (state) => state.para,
    site: (state) => state.site,
    currency: (state) => state.currency,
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
    //Update Tally data
    updateTallyData({ state, commit }) {
        let message = "";
        commit("setFormLoading", true);
        let params = _.cloneDeep(state.para);
        return new Promise((resolve, reject) => {
            axios
                .post("/update/tallysummary", params)
                .then((response) => {
                    message = response;
                })
                .catch((error) => {
                    commit("setFormLoading", false);
                    let err = error.response.data.message;
                    reject(err);
                })
                .finally(() => {
                    commit("setFormLoading", false);
                    resolve(message);
                });
        });
    },
    //Save Supply point
    saveloadedport({ state, commit }) {
        let message = "";
        commit("setFormLoading", true);
        let params = {};
        params = {
            Para_Value: state.para.LoadedPort,
        };
        return new Promise((resolve, reject) => {
            axios
                .post("/save/loadedport", params)
                .then((response) => {
                    message = response;
                })
                .catch((error) => {
                    commit("setFormLoading", false);
                    let err = error.response.data.message;
                    reject(err);
                })
                .finally(() => {
                    commit("setFormLoading", false);
                    resolve(message);
                });
        });
    },
    // Update Pump Test
    savepumptest({ state, commit }, value) {
        let message = "";
        commit("setFormLoading", true);
        let params = {};
        params = {
            ispumptest: value,
            Site_Id: state.para.Site_Id,
        };
        return new Promise((resolve, reject) => {
            axios
                .post("/update/pumptest", params)
                .then((response) => {
                    message = response.data;
                })
                .catch((error) => {
                    commit("setFormLoading", false);
                    let err = error.response.data.message;
                    reject(err);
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

    resetstate({ commit }) {
        commit("resetstate");
    },
    settallysite({ commit }, value) {
        commit("settallysite", value);
    },
    settallydate({ commit }, value) {
        commit("settallydate", value);
    },
    setloadedport({ commit }, value) {
        commit("setloadedport", value);
    },
    setSiteId({ commit, dispatch }, value) {
        commit("setPumptest", 0); //set default 0
        commit("setSiteId", value);
    },
    getpumptest({ commit }, siteid) {
        commit("setFormLoading", true);
        axios
            .get("/get-ispumptest/" + siteid)
            .then((response) => {
                let pumptest = response.data.PumpTest;
                commit("setPumptest", pumptest);
            })
            .catch((error) => {
                commit("setFormLoading", false);
                //Display error in sweet alert
            })
            .finally(() => {
                commit("setFormLoading", false);
            });
    },
    setPettyCashSiteId({ commit }, value) {
        commit("setPettyCashSiteId", value);
    },
    setcurrencytype({ commit }, value) {
        commit("setcurrencytype", value);
    },
    setcurrencyvalue({ commit }, value) {
        commit("setcurrencyvalue", value);
    },
    setsitepettycash({ commit }, value) {
        commit("setsitepettycash", value);
    },
    savesitepettycash({ state, commit }) {
        let message = "";
        commit("setFormLoading", true);
        let params = {};
        params = {
            SiteId: state.para.PettyCashSiteId,
            SitePetty_Cash: state.para.SitePetty_Cash,
        };
        return new Promise((resolve, reject) => {
            axios
                .post("/update/plant/petty-cash", params)
                .then((response) => {
                    message = response.data;
                })
                .catch((error) => {
                    commit("setFormLoading", false);
                    let err = error.response.data.message;
                    reject(err);
                })
                .finally(() => {
                    commit("setFormLoading", false);
                    resolve(message);
                });
        });
    },
    saveexchangerate({ state, commit }) {
        let message = "";
        commit("setFormLoading", true);
        // let params = {};
        // params = {
        //     Currencyid: state.para.Currencyid.id,
        //     Currencyvalue: state.para.Currencyvalue,
        // };
        let params = _.cloneDeep(state.para);
        return new Promise((resolve, reject) => {
            axios
                .post("/update/currency/exchangerate", params)
                .then((response) => {
                    message = response.data;
                })
                .catch((error) => {
                    commit("setFormLoading", false);
                    let err = error.response.data.message;
                    reject(err);
                })
                .finally(() => {
                    commit("setFormLoading", false);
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
    settallysite(state, value) {
        state.para.TallySiteId = value;
    },
    settallydate(state, value) {
        state.para.Tally_Date = value;
    },
    setloadedport(state, value) {
        state.para.LoadedPort = value;
    },
    setsite(state, items) {
        state.site = items;
    },
    setcurrency(state, items) {
        state.currency = items;
    },
    setSiteId(state, value) {
        state.para.Site_Id = value;
    },
    setPumptest(state, value) {
        state.para.Pump_Test = value;
    },
    setPettyCashSiteId(state, item) {
        // set current Petty Cash if exist..
        state.para.PettyCashSiteId = item?.Site_Id;
        state.para.SitePetty_Cash = item?.Petty_Cash;
    },
    setsitepettycash(state, value) {
        state.para.SitePetty_Cash = value;
    },
    setcurrencytype(state, item) {
        //set full array of currency
        state.para.Currencyid = item;
        state.para.Currencyvalue = item?.Currencyvalue;
    },
    setcurrencyvalue(state, value) {
        state.para.Currencyvalue = value;
    },
};
export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
