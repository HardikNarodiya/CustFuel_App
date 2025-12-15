function initialstate() {

    return {
        loading: false,
        formLoading: false,
        tableLoading: false,
        shiftlist: [],
        productlist: [],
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
    productlist: (state) => state.productlist,
    shiftlist: (state) => state.shiftlist,
    shifteditdata: (state) => state.shifteditdata
};

const actions = {
    fetcheditdata({ commit }, shiftrowid) {
        commit("setFormLoading", true);
        let params = {
            shiftrowid: shiftrowid
        };
        return new Promise((resolve, reject) => {
            axios
                .post("/fetch-shift-byshiftrowid", params)
                .then((response) => {
                    let shift_details = response.data.Shifteditdata; //shift details
                    commit("setshifteditdata", shift_details);
                    // let productlist = response.data.productlist; // product dropdown
                    // commit("setproductlist", productlist);

                    // let shiftlist = response.data.shiftlist; // shift dropdown
                    // commit("setshiftlist", shiftlist)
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
    resetstate({ commit }) {
        commit("resetstate");
    },
    setremark({ commit }, value) {
        commit("setremark", value);
    },
    setattendant({ commit }, list) {
        commit("setattendantdetails", list);
    },
    setproduct({ commit }, value) {
        commit("setproduct", value);
    },
    setclosetime({ commit }, value) {
        commit("setclosetime", value);
    },
    updateShiftdata({ commit, state }, value) {
        commit("setTableLoading", true);
        let params = value;
        let message = '';
        return new Promise((resolve, reject) => {
            axios
                .post("/modify/shift", params)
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
    },
    setshiftlist(state, items) {
        state.shiftlist = items;
    },
    setclosetime(state, value) {
        state.shifteditdata.Close_Time = value;
    },
    setremark(state, value) {
        state.shifteditdata.Remark = value;
    },
};

export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
