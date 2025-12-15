function initialstate() {
    return {
        formLoading: false,
        tableLoading: false,
        masterlist: [],
        mastertype: [
            {
                Type_Id: 1,
                Type_Name: "Pump",
            },
            {
                Type_Id: 2,
                Type_Name: "Tank",
            },
        ],
        para: {
            Site_Id: null,
            Type_Id: 1,
        },
        site: [],
    };
}

const getters = {
    formLoading: state => state.formLoading,
    tableLoading: state => state.tableLoading,
    masterlist: (state) => state.masterlist,
    mastertype: (state) => state.mastertype,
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
    fetchdata({ commit, state }) {
        commit("setTableLoading", true);
        let params = _.cloneDeep(state.para);
        axios
            .post("/get-masterreport", params)
            .then((response) => {
                let details = response.data;
                commit("setmasterlist", details);
            })
            .catch((error) => {
                console.log(error);
            })
            .finally(() => {
                commit("setTableLoading", false);
            });
    },
    resetstate({ commit }) {
        commit("resetstate");
    },
    setmastertype({ commit }, value) {
        commit("setmasterlist", []);
        commit("setmastertype", value);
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
    setmastertype(state, value) {
        state.para.Type_Id = value;
    },
    setSiteId(state, value) {
        state.para.Site_Id = value;
    },
    setmasterlist(state, list) {
        state.masterlist = list;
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
