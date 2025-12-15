function initialstate() {
    return {
        loading: false,
        newregistration: [],
    };
}
const getters = {
    loading: (state) => state.loading,
    newregistration: (state) => state.newregistration,
};
const actions = {
    fetchdata({ commit }) {
        commit("setloading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/new/registration/summary")
                .then((response) => {
                    let details = response.data;
                    commit("setnewregistration", details);
                })
                .catch((error) => {
                    let err = error.response.data.message;
                    reject(err);
                })
                .finally(() => {
                    commit("setloading", false);
                    resolve();
                });
        });
    },
    ApproveRegistration({ commit }, value) {
        commit("setloading", true);
        return new Promise((resolve, reject) => {
            let id = value.id;
            let message = "";
            axios
                .get("/new/registration/approve/" + id)
                .then((response) => {
                    message = response;
                })
                .catch((error) => {
                    message = error.response;
                    reject(message);
                })
                .finally(() => {
                    commit("setloading", false);
                    resolve(message);
                });
        });
    },
    RejectRegistration({ commit }, value) {
        commit("setloading", true);
        return new Promise((resolve, reject) => {
            let id = value.id;
            let message = "";
            axios
                .get("/new/registration/reject/" + id)
                .then((response) => {
                    message = response.data;
                })
                .catch((error) => {
                    message = error.response.data;
                    reject(message);
                })
                .finally(() => {
                    commit("setloading", false);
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
    setnewregistration(state, newregistration) {
        state.newregistration = newregistration;
    },
};
export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
