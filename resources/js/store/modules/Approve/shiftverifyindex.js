function initialstate() {
    const currentDate = new Date();
    // Set StartminDay to one day before the current date
    //Start Date
    const startDate = new Date(currentDate);
    startDate.setDate(startDate.getDate() - 1);
    const StartminDay = `${startDate.getFullYear()}-${(
        "0" +
        (startDate.getMonth() + 1)
    ).slice(-2)}-${("0" + startDate.getDate()).slice(-2)}`;
    //End Date
    const EndDate = new Date(currentDate);
    EndDate.setDate(EndDate.getDate());
    const EndminDay = `${EndDate.getFullYear()}-${(
        "0" +
        (EndDate.getMonth() + 1)
    ).slice(-2)}-${("0" + EndDate.getDate()).slice(-2)}`;
    return {
        User: User, //this user details get from main blade page
        loading: false,
        tableLoading: false,
        formLoading: false,
        site: [],
        shiftdatalist: [],
        para: {
            Site_Id: null,
            Start_Date: StartminDay,
            End_Date: EndminDay,
        },
    };
}

const getters = {
    loading: (state) => state.loading,
    formLoading: (state) => state.formLoading,
    tableLoading: (state) => state.tableLoading,
    para: (state) => state.para,
    site: (state) => state.site,
    shiftdatalist: (state) => state.shiftdatalist,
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
    FindShiftData({ commit, state }) {
        let message = "";
        commit("setTableLoading", true);
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.para);
            axios
                .post("/get-shiftdata/verification", params)
                .then((response) => {
                    let Shiftlist = response.data.Shiftlist;
                    commit("setshiftdata", Shiftlist);
                })
                .catch((error) => {
                    message = error.response;
                    commit("setTableLoading", false);
                    reject(message);
                })
                .finally(() => {
                    commit("setTableLoading", false);
                    resolve();
                });
        });
    },
    //ShfitEnd(Clsoed) Reopen
    CloseShiftReopen({ commit, state }, rowid) {
        let message = "";
        commit("setTableLoading", true);
        return new Promise((resolve, reject) => {
            let params = {
                Site_Id: _.cloneDeep(state.para.Site_Id),
                rowid: rowid,
            };
            axios
                .post("/update-shiftdata/verification/reopen", params)
                .then((response) => {
                    message = response.data;
                })
                .catch((error) => {
                    message = error.response;
                    commit("setTableLoading", false);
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
    setSdate({ commit }, value) {
        commit("setSdate", value);
    },
    setEdate({ commit }, value) {
        commit("setEdate", value);
    },
    setSiteId({ commit }, value) {
        commit("setshiftdata", []);
        commit("setSiteId", value);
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
    setSiteId(state, value) {
        state.para.Site_Id = value;
    },
    setsite(state, items) {
        state.User;
        state.site = items;
        if (state.User != null && state.User.Role_Id === 4) {
            if (items.length == 1) {
                state.para.Site_Id = items[0]["Site_Name"];
            }
        }
    },
    setSdate(state, value) {
        state.para.Start_Date = value;
    },
    setEdate(state, value) {
        state.para.End_Date = value;
    },
    setshiftdata(state, list) {
        state.shiftdatalist = list;
    },
};

export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
