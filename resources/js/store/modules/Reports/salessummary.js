function initialstate() {
    return {
        loading: false,
        reportdata: []
    };
}

const getters = {
    loading: state => state.loading,
    reportdata: state => state.reportdata
};

const actions = {
    fetchdata({ commit, state }) {
        commit("setloading", true);
        let params = _.cloneDeep(state.para);
        return new Promise((resolve, reject) => {
            axios
                .get("/salessummary/summary", params)
                .then(response => {
                    let details = response.data;
                    commit("setsummarylist", details);
                })
                .catch(error => {
                    let err = error.response.data.message;
                    reject(err);
                })
                .finally(() => {
                    commit("setloading", false);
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
    setloading(state, status) {
        state.loading = status;
    },
    setsummarylist(state, list) {
        state.reportdata = list;
    }
};

export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations
};