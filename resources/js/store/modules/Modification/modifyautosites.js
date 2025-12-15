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
        loading: false,
        formLoading: false,
        tableLoading: false,
        sitelist: [],
        shiftlist: [],
        para: {
            Sid: null,
            Site_Id: null,
            // isManual: null,
            Start_Date: StartminDay,
            Shift_Id: null,
        },
        tankdetails: [],
        pumpdetails: [],
    };
}

const getters = {
    loading: (state) => state.loading,
    formLoading: (state) => state.formLoading,
    tableLoading: (state) => state.tableLoading,
    para: (state) => state.para,
    sitelist: (state) => state.sitelist,
    shiftlist: (state) => state.shiftlist,
    tankdetails: (state) => state.tankdetails,
    pumpdetails: (state) => state.pumpdetails,
};

const actions = {
    //Manual sites
    //below function used in both transaction and shift
    fetchsitedata({ commit }) {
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
    setSiteId({ commit, dispatch }, value) {
        // commit("settrxdata", []);
        commit("setpumpdata", []);
        commit("settankdata", []);
        commit("setshift", []);
        // commit("setOffloadingdata", []);
        commit("setShiftId", null);
        commit("setSiteId", value);
        if (value != null) {
            dispatch("ddlchangeshift");
        }
    },
    setSdate({ commit, dispatch }, value) {
        // commit("settrxdata", []);
        commit("setpumpdata", []);
        commit("settankdata", []);
        commit("setshift", []);
        commit("setShiftId", null);
        commit("setSdate", value);
        if (value != null) {
            dispatch("ddlchangeshift");
        }
    },
    ddlchangeshift({ commit, state }) {
        // get Shift data by Date and site_id-
        // commit("setloading", true);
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
        // commit("settrxdata", []);
        commit("setpumpdata", []);
        commit("setShiftId", null);
        commit("settankdata", []);
        if (value != null) {
            commit("setShiftId", value);
        }
    },
    FetchPumpTankData({ commit, state }) {
        commit("setTableLoading", true);
        let params = _.cloneDeep(state.para);
        return new Promise((resolve, reject) => {
            axios
                .post("/autosite/fetch-pump-modification", params)
                .then((response) => {
                    let pumpdetails = response.data.Pump_Data;
                    commit("setpumpdata", pumpdetails);

                    let tankdetails = response.data.Tank_Data;
                    commit("settankdata", tankdetails);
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
    setsitelist(state, list) {
        state.sitelist = list;
    },
    setSiteId(state, value) {
        if (value != null) {
            state.para.Site_Id = value.Site_Id;
            state.para.Sid = value.Sid;
            // state.para.isManual = value.isTankchartAvl;
        } else {
            state.para.Site_Id = null;
            state.para.Sid = null;
            // state.para.isManual = null;
        }
    },
    setSdate(state, value) {
        state.para.Start_Date = value;
    },
    setshift(state, list) {
        state.shiftlist = list;
    },
    setShiftId(state, value) {
        state.para.Shift_Id = value;
    },
    settankdata(state, list) {
        state.tankdetails = list;
    },
    setpumpdata(state, list) {
        state.pumpdetails = list;
    },
};
export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
