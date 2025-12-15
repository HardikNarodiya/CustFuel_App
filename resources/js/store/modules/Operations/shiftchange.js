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
        formLoading: false,
        tableLoading: false,
        CurentShift: [],
        ShiftList: [],
        site: [],
        excel: [],
        para: {
            Site_Id: null,
            isManualSite: null,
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
    site: (state) => state.site,
    CurentShift: (state) => state.CurentShift,
    ShiftList: (state) => state.ShiftList,
};

const actions = {
    fetchsitedata({ commit, state, dispatch }) {
        commit("setFormLoading", true);
        var details = "";
        return new Promise((resolve, reject) => {
            axios
                //Site lsit with siteid-name
                .get("/get-sitesforddl")
                .then((response) => {
                    details = response.data;
                    commit("setsite", details);
                    if (state.User.Role_Id == 4 && state.site.length == 1) {
                        dispatch("FetchSiteShiftData");
                    }
                })
                .catch((error) => {
                    commit("setFormLoading", false);
                    let err = error.response.data.message;
                    reject(err);
                })
                .finally(() => {
                    commit("setFormLoading", false);
                    resolve(details);
                });
        });
    },
    FetchSiteShiftData({ commit, state }) {
        commit("setTableLoading", true);
        commit("setFormLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let Site_Id = _.cloneDeep(state.para.Site_Id);
            // Fetch Tally sales details -
            axios
                .get("/get/site-shift/data/" + Site_Id)
                .then((response) => {
                    let LatestShift = response.data.LatestShift;
                    let isManual = response.data.isManual;
                    let ShiftList = response.data.ShiftList;
                    commit("setlatestshift", LatestShift);
                    commit("setshiftlist", ShiftList);
                    commit("setIsSiteManual", isManual);
                    message = response.data;
                })
                .catch((error) => {
                    message = error.response.data.message;
                    commit("setTableLoading", false);
                    commit("setFormLoading", false);
                    reject(message);
                })
                .finally(() => {
                    commit("setTableLoading", false);
                    commit("setFormLoading", false);
                    resolve(message);
                });
        });
    },
    //Save Redis Site Shift End
    RedisShiftEndCommand({ commit, state }) {
        commit("setFormLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = {
                Site_Id: _.cloneDeep(state.para.Site_Id),
            };
            // save shift data
            axios
                .post("/save/shift-end-redis/data", params)
                .then((response) => {
                    message = response.data;
                })
                .catch((error) => {
                    commit("setFormLoading", false);
                    reject(error.resolve.data.message);
                })
                .finally(() => {
                    commit("setFormLoading", false);
                    resolve(message);
                });
        });
    },
    //Save New Manual Shift(Not in use)
    SaveNewManualShiftStart({ commit, state }) {
        commit("setFormLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = {
                Site_Id: _.cloneDeep(state.para.Site_Id),
            };
            // Fetch  details -
            axios
                .post("/save-manual/new-shift/data", params)
                .then((response) => {
                    message = response.data;
                })
                .catch((error) => {
                    commit("setFormLoading", false);
                    reject(error.resolve.data.message);
                })
                .finally(() => {
                    commit("setFormLoading", false);
                    resolve(message);
                });
        });
    },
    //update manual shift end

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
        // var message = "";
        commit("setlatestshift", []);
        commit("setshiftlist", []);
        commit("setSiteId", value);
        // if (value != null) {
        //     dispatch("FetchSiteShiftData");
        // }
    },
    // setDate({ commit }, data) {
    //     commit("setDate", data);
    // }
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
        state.site = items;
        if (state.User !== null) {
            if (state.User.Role_Id == 4 && state.site.length == 1) {
                state.para.Site_Id = state.site[0].Site_Id;
            }
        }
    },
    setlatestshift(state, item) {
        state.CurentShift = item;
    },
    setshiftlist(state, item) {
        state.ShiftList = item;
    },
    setIsSiteManual(state, value) {
        state.para.isManualSite = value;
    },
    setSdate(state, value) {
        state.para.Start_Date = value;
    },
    setEdate(state, value) {
        state.para.End_Date = value;
    },
    setExcel(state, items) {
        state.excel = items;
    },
};

export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
