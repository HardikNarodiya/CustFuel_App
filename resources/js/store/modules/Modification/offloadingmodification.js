function initialstate() {
    return {
        loading: false,
        formLoading: false,
        tableLoading: false,
    };
}

const getters = {
    loading: (state) => state.loading,
    formLoading: state => state.formLoading,
    tableLoading: state => state.tableLoading
};

const actions = {
    resetstate({ commit }) {
        commit("resetstate");
    },
    UpdateOffloadingDate({ commit, state }, newoffloadingdata) {
        commit("setTableLoading", true);
        let params = newoffloadingdata;
        let message = '';
        return new Promise((resolve, reject) => {
            axios
                .post("/modify/offloading", params)
                .then((response) => {
                    message = response.data;
                })
                .catch((error) => {
                    let err = error.response.data.message;
                    reject(err);
                })
                .finally(() => {
                    commit("setTableLoading", false);
                    resolve(message);
                });
        });
    }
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
    }
};

export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};