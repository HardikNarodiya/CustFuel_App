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
        formLoading: false,
        tableLoading: false,
        recordlist: [],
        site: [],
        excel: [],
        shiftlist: [],
        card_image: [],
        deposit_image: [],
        para: {
            Site_Id: null,
            Shift_Id: null,
            Start_Date: StartminDay,
        },
    };
}

const getters = {
    formLoading: state => state.formLoading,
    tableLoading: state => state.tableLoading,
    para: (state) => state.para,
    excel: (state) => state.excel,
    site: (state) => state.site,
    shiftlist: (state) => state.shiftlist,
    card_image: (state) => state.card_image,
    deposit_image: (state) => state.deposit_image,
    recordlist: (state) => state.recordlist,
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
    //Get Shift List By open time
    updateShiftOptions({ commit, state }) {
        commit("setFormLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = {
                Site_Id: _.cloneDeep(state.para.Site_Id),
                Start_Date: _.cloneDeep(state.para.Start_Date),
            };
            // Fetch shift details (use same function as work in attendent balance because same shift required soo)
            axios
                .post("/reports/get-shifts", params)
                .then((response) => {
                    let details = response.data.shiftdata;
                    commit("setshiftlist", details);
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
    FetchShiftData({ commit, state }) {
        commit("setTableLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.para);
            // Fetch shift details -
            axios
                .post("/get/shift-meterdata", params)
                .then((response) => {
                    let details = response.data.ShiftDataResult;
                    let card_images = response.data.Card_Image;
                    let deposit_img = response.data.Deposit_Image;
                    commit("setrecordlist", details);
                    commit("setcardimages", card_images);
                    commit("setdepositimages", deposit_img);
                })
                .catch((error) => {
                    commit("setTableLoading", false);
                    reject(error.resolve.data.message);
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
        commit("setShiftId", null);
    },
    setEdate({ commit }, value) {
        commit("setEdate", value);
    },
    setSiteId({ commit, dispatch }, value) {
        commit("setshiftlist", []);
        commit("setrecordlist", []);
        commit("setShiftId", null);
        commit("setSiteId", value);
        if (value != null) {
            dispatch("updateShiftOptions");
        }
    },
    setShiftId({ commit }, data) {
        commit("setShiftId", data);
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
    setSiteId(state, value) {
        state.para.Site_Id = value;
    },
    setShiftId(state, value) {
        state.para.Shift_Id = value;
    },
    setsite(state, items) {
        state.site = items;
        if (state.User !== null) {
            if (state.User.Role_Id == 4 && state.site.length == 1) {
                state.para.Site_Id = state.site[0].Site_Id;
            }
        }
    },
    setrecordlist(state, list) {
        state.recordlist = list;
    },
    setSdate(state, value) {
        state.para.Start_Date = value;
    },
    setExcel(state, items) {
        state.excel = items;
    },
    setshiftlist(state, list) {
        state.shiftlist = list;
    },
    setcardimages(state, items) {
        state.card_image = items;
    },
    setdepositimages(state, value) {
        state.deposit_image = value;
    },
};

export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
