function initialstate() {

    return {
        loading: false,
        formLoading: false,
        tableLoading: false,
        shifteditdata: [],
        para: {
            Site_Id: null,
            Shift_Id: null
        },
    };
}

const getters = {
    loading: (state) => state.loading,
    formLoading: state => state.formLoading,
    tableLoading: state => state.tableLoading,
    para: (state) => state.para,
    shifteditdata: (state) => state.shifteditdata
};

const actions = {
    resetstate({ commit }) {
        commit("resetstate");
    },
    UpdateAutoPumpEndTot({ commit }, transdata) {
        commit("setTableLoading", true);
        let params = transdata;
        let message = '';
        return new Promise((resolve, reject) => {
            axios
                .post("/auto/modify/pump", params)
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
    },
    setshifteditdata(state, list) {
        state.shifteditdata = list;
    }
};

export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
