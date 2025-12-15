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
        site: [],
        shiftlist: [],
        ShiftJsonArray: [],
        SiteCountry: 0, //this is for final checkout validation according to site country for amount check
        para: {
            Sid: null, //it will be use in Decandation page when Shift flow goes
            Site_Id: null,
            Shift_Id: null,
            Start_Date: StartminDay,
            Chkverify: 0,
            DepositeAmount: 0,
            CollectedAmount: 0,
            CashSaleAmount: 0,
            PettyCashAmount: 0,
            isOffloadingComplete: false,
        },
    };
}

const getters = {
    loading: (state) => state.loading,
    formLoading: (state) => state.formLoading,
    tableLoading: (state) => state.tableLoading,
    para: (state) => state.para,
    site: (state) => state.site,
    shiftlist: (state) => state.shiftlist,
    ShiftJsonArray: (state) => state.ShiftJsonArray,
    SiteCountry: (state) => state.SiteCountry,
};

const actions = {
    fetchsitedata({ state, commit, dispatch }) {
        commit("setFormLoading", true);
        return new Promise((resolve, reject) => {
            axios
                //only manual Site list with siteid-name
                .get("/get-manual-sitesforddl")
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
    //Get Shift List By open time/close time
    updateShiftOptions({ commit, state }) {
        commit("setFormLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = {
                Site_Id: _.cloneDeep(state.para.Site_Id),
                Start_Date: _.cloneDeep(state.para.Start_Date),
            };
            // Fetch shift details -
            axios
                .post("/fetch/manual-site/shift/finalcheckpoint", params)
                .then((response) => {
                    let details = response.data;
                    commit("setshiftlist", details.Shiftlist);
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

    setSiteId({ commit, dispatch }, value) {
        commit("setShiftJsonData", []);
        commit("setShiftId", null);
        commit("setSiteId", value);
        if (value != null) {
            dispatch("updateShiftOptions");
            dispatch("fetchsitecountry", value); //for further use
        }
    },
    fetchsitecountry({ commit }, siteid) {
        commit("setFormLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            // Fetch site details -
            axios
                .get("/fetch/site-country/shift/finalcheckpoint/" + siteid)
                .then((response) => {
                    let details = response.data;
                    commit("setsitecountry", details.SiteDetails);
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
    setSdate({ commit }, value) {
        commit("setShiftJsonData", []);
        commit("setShiftId", null);
        commit("setshiftlist", []);
        commit("setSdate", value);
    },
    setShiftId({ commit, dispatch }, data) {
        commit("setShiftJsonData", []);
        commit("setShiftId", data);
        commit("setShiftId", data);
        // if (data != null) {
        //     dispatch("FetchShiftJsonData", data);
        // }
    },
    //Fetch Shift_Json Data
    FetchShiftJsonData({ commit, state }) {
        commit("setTableLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = state.para;
            // Fetch shift details -
            axios
                .post("/fetch/manual-site/shift/shift_json", params)
                .then((response) => {
                    let details = response.data;
                    commit("setShiftJsonData", details.ShiftJsonData);
                })
                .catch((error) => {
                    commit("setTableLoading", false);
                    reject(error.resolve.data.message);
                })
                .finally(() => {
                    commit("setTableLoading", false);
                    resolve(message);
                });
        });
    },
    //save Final ShiftEnd Function
    proceedtoshiftend({ commit, state }) {
        commit("setFormLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = state.para;
            // Fetch shift details -
            axios
                .post("/save/manual-site/proceedto-shiftend", params)
                .then((response) => {
                    message = response.data;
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
    SetSid({ commit }, value) {
        commit("SetSid", value);
    },
    setverify({ commit }, value) {
        commit("setverify", value);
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
    setFormLoading(state, status) {
        state.formLoading = status;
    },
    setTableLoading(state, status) {
        state.tableLoading = status;
    },
    setsite(state, items) {
        state.site = items;
        if (state.User !== null) {
            if (state.User.Role_Id == 4 && state.site.length == 1) {
                state.para.Site_Id = state.site[0].Site_Id;
            }
        }
    },
    setSdate(state, value) {
        state.para.Start_Date = value;
    },
    setshiftlist(state, list) {
        state.shiftlist = list;
    },

    setShiftId(state, value) {
        state.para.Shift_Id = value;
    },
    setSiteId(state, value) {
        state.para.Site_Id = value;
    },
    SetSid(state, value) {
        state.para.Sid = value;
    },
    setShiftJsonData(state, item) {
        state.ShiftJsonArray = item;
        //if Shift already closed than show checkbox will be fill auto
        if (item.length > 0) {
            //set Deposite amount & Collected Amount
            state.para.DepositeAmount = item[0]?.["depositsale_amount"];
            state.para.CollectedAmount = item[0]?.["collected_amount"];
            state.para.CashSaleAmount = item[0]?.["cashsale_amount"];
            state.para.PettyCashAmount = item[0]?.["pettycash_amount"];
            state.para.isOffloadingComplete =
                item[0]?.["Shift_Json"]["isOffloadingComplete"];
            state.para.Chkverify = item[0]?.["Shift_Json"]["ShiftCloseChk"]
                ? item[0]?.["Shift_Json"]["ShiftCloseChk"]
                : 0;
        }
    },
    setverify(state, value) {
        state.para.Chkverify = value;
    },
    //set site country
    setsitecountry(state, item) {
        state.SiteCountry = item.Division_Id;
    },
};

export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
