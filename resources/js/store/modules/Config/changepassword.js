function initialstate() {
    return {
        loading: false,
        formLoading: false,
        user: [],
        para: {
            // Id: null,
            Login_Id: null,
            old_password: null,
            password: null,
            Confirm_Password: null,
        },
    };
}
const getters = {
    loading: (state) => state.loading,
    formLoading: (state) => state.formLoading,
    user: (state) => state.user,
    para: (state) => state.para,
};
const actions = {
    fetchdata({ commit }) {
        commit("setFormLoading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/customer/change/password")
                .then((response) => {
                    let details = response.data;
                    commit("setuser", details.Login_Id);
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
    updatedata({ commit, state }) {
        commit("setFormLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.para);
            axios
                .post("/customer/update/password", params)
                .then((response) => {
                    message = response.data;
                })
                .catch((error) => {
                    commit("setFormLoading", false);
                    reject(error.response.data.message);
                })
                .finally(() => {
                    commit("setFormLoading", false);
                    resolve(message);
                });
        });
    },
    setloginid({ commit }, value) {
        commit("setloginid", value);
    },
    setoldpassword({ commit }, value) {
        commit("setoldpassword", value);
    },
    setpassword({ commit }, value) {
        commit("setpassword", value);
    },
    setconfpass({ commit }, value) {
        commit("setconfpass", value);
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
    setuser(state, value) {
        state.para.Login_Id = value;
    },
    mutateparauser(state, value) {
        state.para = value;
    },
    setloginid(state, value) {
        state.para.Login_Id = value;
    },
    setoldpassword(state, value) {
        state.para.old_password = value;
    },
    setpassword(state, value) {
        state.para.password = value;
    },
    setconfpass(state, value) {
        state.para.Confirm_Password = value;
    },
};
export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
