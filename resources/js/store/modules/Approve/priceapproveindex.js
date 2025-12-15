function initialstate() {
    return {
        loading: false,
        tableLoading: false,
        formLoading: false,
        para: {
            Site_Id: null,
        },
        site: [],
        pricelist: [],
    };
}

const getters = {
    loading: (state) => state.loading,
    formLoading: (state) => state.formLoading,
    tableLoading: (state) => state.tableLoading,
    para: (state) => state.para,
    pricelist: (state) => state.pricelist,
};

const actions = {
    fetchPricelist({ commit }) {
        commit("setTableLoading", true);
        return new Promise((resolve, reject) => {
            axios
                //Site lsit with siteid-name
                .get("/get-price-approval/list")
                .then((response) => {
                    let details = response.data.Approvepricelist;
                    commit("setapprovalprice", details);
                })
                .catch((error) => {
                    commit("setTableLoading", false);
                    let err = error.response.data.message;
                    reject(err);
                })
                .finally(() => {
                    commit("setTableLoading", false);
                    resolve();
                });
        });
    },
    //for Approve price button
    approveprice({ commit }, rowId) {
        let data = "";
        commit("setTableLoading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/price-approve/" + rowId)
                .then((response) => {
                    data = response;
                })
                .catch((error) => {
                    commit("setTableLoading", false);
                    let err = error.response.data.message;
                    reject(err);
                })
                .finally(() => {
                    commit("setTableLoading", false);
                    resolve(data);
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
    setapprovalprice(state, list) {
        state.pricelist = list;
    },
};

export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
