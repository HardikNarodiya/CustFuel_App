function initialstate() {
    const currentDate = new Date();

    // Set StartminDay to one day before the current date
    const startDate = new Date(currentDate);
    startDate.setDate(startDate.getDate());
    const StartminDay = `${startDate.getFullYear()}-${(
        "0" +
        (startDate.getMonth() + 1)
    ).slice(-2)}-${("0" + startDate.getDate()).slice(-2)}`;

    return {
        User: User, //this user details get from main blade page
        loading: false,
        tableLoading: false,
        formLoading: false,
        // site: [],
        excel: [],
        recordlist: [],
        para: {
            // Site_Id: null,
            User_Id: User.id != undefined ? User.id : null, //this is for get siteaccess in api/ttreceipt controller
            Start_Date: StartminDay,
            End_Date: StartminDay,
        },
    };
}

const getters = {
    loading: (state) => state.loading,
    formLoading: (state) => state.formLoading,
    tableLoading: (state) => state.tableLoading,
    para: (state) => state.para,
    excel: (state) => state.excel,
    // site: (state) => state.site,
    recordlist: (state) => state.recordlist,
};

const actions = {
    // fetchsitedata({ commit, state, dispatch }) {
    //     commit("setloading", true);
    //     var details = "";
    //     return new Promise((resolve, reject) => {
    //         axios
    //             //Site lsit with siteid-name
    //             .get("/get-sitesforddl")
    //             .then((response) => {
    //                 details = response.data;
    //                 commit("setsite", details);

    //             })
    //             .catch((error) => {
    //                 let err = error.response.data.message;
    //                 reject(err);
    //             })
    //             .finally(() => {
    //                 commit("setloading", false);
    //                 resolve(details);
    //             });
    //     });
    // },
    fetchpendingoffloading({ commit, state }) {
        commit("setTableLoading", true);
        var details = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.para);
            axios
                .post(
                    "/relcon-tech/ro-transaction/get-pendingoffloadings",
                    params
                )
                .then((response) => {
                    details = response.data.pendingoffloading;
                    commit("setpendingoffloading", details);
                })
                .catch((error) => {
                    commit("setTableLoading", false);
                    let err = error.response.data.message;
                    reject(err);
                })
                .finally(() => {
                    commit("setTableLoading", false);
                    resolve(details);
                });
        });
    },
    approveoffloading({ commit, state }, approvedata) {
        commit("setTableLoading", true);
        var message = "";
        var approvedata = approvedata;
        return new Promise((resolve, reject) => {
            axios
                .post(
                    "/relcon-tech/ro-transaction/approve-pendingoffloadings",
                    approvedata
                )
                .then((response) => {
                    message = response.data;
                })
                .catch((error) => {
                    commit("setTableLoading", false);
                    let err = error.response.data.message;
                    reject(err);
                })
                .finally(() => {
                    commit("setTableLoading", false);
                    resolve(message);
                });
        });
    },
    deleteoffloading({ commit, state }, deletedata) {
        commit("setTableLoading", true);
        var message = "";
        var deletedata = deletedata;
        return new Promise((resolve, reject) => {
            axios
                .post(
                    "/relcon-tech/ro-transaction/delete-pendingoffloadings",
                    deletedata
                )
                .then((response) => {
                    message = response.data;
                })
                .catch((error) => {
                    commit("setTableLoading", false);
                    let err = error.response.data.message;
                    reject(err);
                })
                .finally(() => {
                    commit("setTableLoading", false);
                    resolve(message);
                });
        });
    },
    setSdate({ commit }, value) {
        commit("setSdate", value);
    },
    setEdate({ commit }, value) {
        commit("setEdate", value);
    },
    resetstate({ commit }) {
        commit("resetstate");
    },
    // setSiteId({ commit }, value) {
    //     commit("setSiteId", value);
    // },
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
    // setSiteId(state, value) {
    //     state.para.Site_Id = value;
    // },
    // setsite(state, items) {
    //     state.site = items;
    // },
    setSdate(state, value) {
        state.para.Start_Date = value;
    },
    setEdate(state, value) {
        state.para.End_Date = value;
    },
    setpendingoffloading(state, items) {
        state.recordlist = items;
    },
};

export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
