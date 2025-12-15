function initialstate() {
    return {
        loading: false,
        tableLoading: false,
        formLoading: false,
        custpaylist: [],
    };
}
const getters = {
    loading: (state) => state.loading,
    formLoading: (state) => state.formLoading,
    tableLoading: (state) => state.tableLoading,
    custpaylist: (state) => state.custpaylist,
};
const actions = {
    fetchdata({ commit }) {
        commit("setTableLoading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/customer/payment/summary")
                .then((response) => {
                    let details = response.data;
                    commit("setcustpaylist", details);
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
    updatepaystatus({ commit }, value) {
        commit("setTableLoading", true);
        return new Promise((resolve, reject) => {
            let id = value;
            let message = "";
            axios
                .post("/customer/payment/updatepaystatus/" + id)
                .then((response) => {
                    message = response.data.message;
                })
                .catch((error) => {
                    commit("setTableLoading", false);
                    message = error.response.data.message;
                    reject(message);
                })
                .finally(() => {
                    commit("setTableLoading", false);
                    resolve(message);
                });
        });
    },
    deletepayment({ commit }, value) {
        commit("setTableLoading", true);
        return new Promise((resolve, reject) => {
            let id = value;
            let message = "";

            axios
                .get("/customer/payment/delete/" + id)
                .then((response) => {
                    message = response.data.message;
                })
                .catch((error) => {
                    commit("setTableLoading", false);
                    message = error.response.data.message;
                    reject(message);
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
    setcustpaylist(state, custpaylist) {
        state.custpaylist = custpaylist;
    },
};
export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
