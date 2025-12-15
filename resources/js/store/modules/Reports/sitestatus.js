function initialstate() {
    return {
        loading: false,
        tableLoading: false,
        reportdata: [],
        devicestatus: [],
        tankstatus: [], //extra
        siteid: null,
        loadingstatus: true,
    };
}

const getters = {
    loading: (state) => state.loading,
    tableLoading: (state) => state.tableLoading,
    loadingstatus: (state) => state.loadingstatus,
    reportdata: (state) => state.reportdata,
    devicestatus: (state) => state.devicestatus,
    tankstatus: (state) => state.tankstatus, //extra
    siteid: (state) => state.siteid,
};

const actions = {
    fetchdata({ commit, state }) {
        commit("setTableLoading", true);
        // commit("setloading", true);
        let params = _.cloneDeep(state.para);
        return new Promise((resolve, reject) => {
            axios
                .get("/sitestatus/summary", params)
                .then((response) => {
                    let details = response.data;
                    commit("setsummarylist", details);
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
    fetchstatusdata({ commit, state }, sid) {
        commit("setloadingstatus", true);
        // commit("setTableLoading", true);
        axios
            .get("/status/summary/get/" + sid)
            .then((response) => {
                let details = response.data;
                commit("setdevicestatus", details.devicestatus);
                commit("setsiteid", details.siteid);
                commit("settankdata", details.tankstatus);
            })
            .catch((error) => {
                //Display error in sweet alert
            })
            .finally(() => {
                commit("setloadingstatus", false);
                // commit("setTableLoading", false);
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
    setloadingstatus(state, status) {
        state.loadingstatus = status;
    },
    setsummarylist(state, list) {
        state.reportdata = list;
    },
    setdevicestatus(state, list) {
        state.devicestatus = list;
    },
    settankdata(state, list) {
        state.tankstatus = list;
    },
    setsiteid(state, id) {
        state.siteid = id;
    },
};

export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
