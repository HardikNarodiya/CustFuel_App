
function initialstate() {
    return {
        loading: false,
        tabledata: [],
        para: {
            Permission_Name: null,
            Path_Name: null,
            Menu_Name: null,
            Page_Description: null
        }
    };
}
const getters = {
    loading: state => state.loading,
    tabledata: state => state.tabledata,
    para: state => state.para
};
const actions = {
    fetchdata({ commit }) {
        commit("setloading", true);
        axios
            .get("/page/summary")
            .then(response => {
                let details = response.data;
                commit("settabledata", details);
            })
            .catch(error => {
                //Display error in sweet alert
            })
            .finally(() => {
                commit("setloading", false);
            });
    },
    createdata({ commit, state }) {
        commit("setloading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.para);
            axios
                .post("/page/summary/create", params)
                .then(response => {
                    message = response.data;
                })
                .catch(error => {
                    reject(error.response.data.message);
                })
                .finally(() => {
                    commit("setloading", false);
                    resolve(message);
                });
        });
    },
    fetcheditdata({ commit, dispatch }, value) {
        commit("setloading", true);
        axios
            .get("/page/summary/get/" + value)
            .then(response => {
                let details = response.data;
                commit("mutatepara", details);
                dispatch("filterusertype");
            })
            .catch(error => {
                //Display error in sweet alert
            })
            .finally(() => {
                commit("setloading", false);
            });
    },
    updatedata({ commit, state }) {
        commit("setloading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.para);
            axios
                .post("/page/summary/update", params)
                .then(response => {
                    message = response.data;
                })
                .catch(error => {
                    commit("setloading", false);
                    reject(error.response.data.message);
                })
                .finally(() => {
                    commit("setloading", false);
                    resolve(message);
                });
        });
    },
    setpermissionname({ commit }, value) {
        commit("setpermissionname", value);
    },
    setpathname({ commit }, value) {
        commit("setpathname", value);
    },
    setmenuname({ commit }, value) {
        commit("setmenuname", value);
    },
    setdiscription({ commit }, value) {
        commit("setdiscription", value);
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
    settabledata(state, data) {
        state.tabledata = data;
    },
    mutatepara(state, value) {
        state.para = value;
    },
    setpermissionname(state, value) {
        state.para.Permission_Name = value;
    },
    setpathname(state, value) {
        state.para.Path_Name = value;
    },
    setmenuname(state, value) {
        state.para.Menu_Name = value;
    },
    setdiscription(state, value) {
        state.para.Page_Description = value;
    }
};
export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations
};
