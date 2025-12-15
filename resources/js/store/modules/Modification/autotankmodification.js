function initialstate() {

    return {
        loading: false,
        formLoading: false,
        tableLoading: false,
        shifteditdata: [],
        // diplist: [],
        para: {
            Site_Id: null,
            Shift_Id: null,
            // Closedip: null,
            // closestock: null
        },
    };
}

const getters = {
    loading: (state) => state.loading,
    formLoading: state => state.formLoading,
    tableLoading: state => state.tableLoading,
    para: (state) => state.para,
    shifteditdata: (state) => state.shifteditdata,
    // diplist: (state) => state.diplist
};

const actions = {
    resetstate({ commit }) {
        commit("resetstate");
    },
    // GetTankDipList({ commit, state }, data) {
    //     commit("setloading", true);
    //     let message = "";
    //     return new Promise((resolve, reject) => {
    //         var tankno = data.Tank_No;
    //         var sid = data.Sid;
    //         let params = {
    //             Sid: sid,
    //             Tank_No: tankno
    //         };
    //         axios
    //             .post("/get/manualdecantation/diplist", params)
    //             .then((response) => {
    //                 let details = response.data;
    //                 commit("setdiplist", details);
    //             })
    //             .catch((error) => {
    //                 commit("setloading", false);
    //                 reject(error.resolve.data.message);
    //             })
    //             .finally(() => {
    //                 commit("setloading", false);
    //                 resolve(message);
    //             });
    //     });
    // },
    // setClosedip({ commit, dispatch }, tankdata) {
    //     if (tankdata != null && tankdata != "") {
    //         var closedip = tankdata.closedip
    //         commit("setClosedip", closedip);
    //         return dispatch("gettankvolbyheight", tankdata);
    //     } else {
    //         commit("setClosedip", null);
    //     }
    // },
    // gettankvolbyheight({ commit, state }, tankdata) {
    //     // commit("setloading", true);
    //     let message = "";
    //     return new Promise((resolve, reject) => {
    //         var params = {
    //             Sid: tankdata.sid,
    //             Tank_No: tankdata.tankno,
    //             Tank_Height: tankdata.closedip,
    //         };
    //         axios
    //             .post("/get/tankvolbyheight", params)
    //             .then((response) => {
    //                 if (response.data.length == 0) {
    //                     message =
    //                         "Stock Data Is Not Available For " + params.Tank_Height + " Dip !"; // send error msg when tank chart data is not available for the site
    //                 } else if (response.data.status == 400) {
    //                     var dip = params.Tank_Height;
    //                     message = "Stock Data Is Not AvailableFor " + dip + " Dip !";
    //                 }
    //                 else {
    //                     let details = response.data.volume;
    //                     commit("setClosestock", details);
    //                     message = "";
    //                 }
    //             })
    //             .catch((error) => {
    //                 // commit("setloading", false);
    //                 reject(error.resolve.data.message);
    //             })
    //             .finally(() => {
    //                 // commit("setloading", false);
    //                 resolve(message);
    //             });
    //     });
    // },
    SaveTankdata({ commit, state }, tankdata) {
        commit("setTableLoading", true);
        let params = tankdata;
        let message = '';
        return new Promise((resolve, reject) => {
            axios
                .post("/modify/auto/tank", params)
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
    // setdiplist(state, items) {
    //     state.diplist = items;
    // },
    // setClosedip(state, value) {
    //     state.para.Closedip = value;
    // },
    // setClosestock(state, value) {
    //     state.para.closestock = value;
    // }
};

export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
