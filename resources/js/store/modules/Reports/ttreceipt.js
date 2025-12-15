function initialstate() {
    return {
        formLoading: false,
        tableLoading: false,
        ttreceipt: [],
        para: {
            Site_Id: null,
            Start_Date: new Date(),
            End_Date: new Date(),
        },
        site: [],
        division: [],
        subdivision: [],
    };
}

const getters = {
    formLoading: state => state.formLoading,
    tableLoading: state => state.tableLoading,
    ttreceipt: (state) => state.ttreceipt,
    para: (state) => state.para,
    site: (state) => state.site,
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
    fetchdata({ commit, state, dispatch }) {
        let message = "";
        commit("setTableLoading", true);
        let params = _.cloneDeep(state.para);
        return new Promise((resolve, reject) => {
            axios
                .post("/get-ttreceipt", params)
                .then((response) => {
                    let details = response.data;
                    commit("setttreceipt", details);
                })
                .catch((error) => {
                    message = error.response.data.message;
                    // console.log(message);
                    reject(message);
                })
                .finally(() => {
                    commit("setTableLoading", false);
                });
        });
    },
    resetstate({ commit }) {
        commit("resetstate");
    },
    setSdate({ commit }, value) {
        commit("setSdate", value);
    },
    setEdate({ commit }, value) {
        commit("setEdate", value);
    },
    setSiteId({ commit }, value) {
        commit("setSiteId", value);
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
    setSdate(state, value) {
        state.para.Start_Date = value;
    },
    setEdate(state, value) {
        state.para.End_Date = value;
    },
    setSiteId(state, value) {
        state.para.Site_Id = value;
    },
    setttreceipt(state, ttreceipt) {
        state.ttreceipt = ttreceipt;
    },
    setsite(state, value) {
        state.site = value;
    },
};

export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
