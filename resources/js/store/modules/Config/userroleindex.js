function initialstate() {
    return {
        loading: false,
        tableLoading: false,
        formLoading: false,
        userrole: [],
        para: {
            Role_Name: null,
            Discription: null,
        },
    };
}
const getters = {
    loading: (state) => state.loading,
    formLoading: (state) => state.formLoading,
    tableLoading: (state) => state.tableLoading,
    userrole: (state) => state.userrole,
    para: (state) => state.para,
};
const actions = {
    fetchdata({ commit }) {
        commit("setTableLoading", true);
        axios
            .get("/userrole/summary")
            .then((response) => {
                let details = response.data;
                commit("setuserrole", details);
            })
            .catch((error) => {
                commit("setTableLoading", false);
                //Display error in sweet alert
            })
            .finally(() => {
                commit("setTableLoading", false);
            });
    },
    // createdata({ commit, state }) {
    //     commit("setloading", true);
    //     let message = "";
    //     return new Promise((resolve, reject) => {
    //         let params = _.cloneDeep(state.para);
    //         axios
    //             .post("/userrole/summary/create", params)
    //             .then(response => {
    //                 message = response.data;
    //             })
    //             .catch(error => {
    //                 reject(error.response.data.message);
    //             })
    //             .finally(() => {
    //                 commit("setloading", false);
    //                 resolve(message);
    //             });
    //     });
    // },
    fetcheditdata({ commit }, value) {
        commit("setFormLoading", true);
        axios
            .get("/userrole/summary/get/" + value)
            .then((response) => {
                let details = response.data;
                commit("mutatepararole", details);
            })
            .catch((error) => {
                commit("setFormLoading", false);
                //Display error in sweet alert
            })
            .finally(() => {
                commit("setFormLoading", false);
            });
    },
    updatedata({ commit, state }) {
        commit("setFormLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.para);
            axios
                .post("/userrole/summary/update", params)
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
    setrolename({ commit }, value) {
        commit("mutaterolename", value);
    },
    setdiscription({ commit }, value) {
        commit("mutatediscription", value);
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
    setuserrole(state, userrole) {
        state.userrole = userrole;
    },
    mutatepararole(state, value) {
        state.para = value;
    },
    mutaterolename(state, value) {
        state.para.Role_Name = value;
    },
    mutatediscription(state, value) {
        state.para.Discription = value;
    },
};
export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
