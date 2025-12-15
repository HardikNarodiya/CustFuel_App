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
        loading: false,
        recordlist: [],
        site: [],
        excel: [],
        shiftlist: [],
        card_image: [],
        deposit_image: [],
        PumpReading: [],
        TankReading: [],
        para: {
            Site_Id: null,
            Shift_Id: null,
            Start_Date: StartminDay,
            // End_Date: StartminDay
        },
    };
}

const getters = {
    loading: (state) => state.loading,
    para: (state) => state.para,
    excel: (state) => state.excel,
    site: (state) => state.site,
    shiftlist: (state) => state.shiftlist,
    recordlist: (state) => state.recordlist,
    PumpReading: (state) => state.PumpReading,
    TankReading: (state) => state.TankReading,
};

const actions = {
    fetchsitedata({ commit }) {
        commit("setloading", true);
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
                    commit("setloading", false);
                    resolve();
                });
        });
    },
    //Get Shift List By open time
    updateShiftOptions({ commit, state }) {
        commit("setloading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = {
                Site_Id: _.cloneDeep(state.para.Site_Id),
                Start_Date: _.cloneDeep(state.para.Start_Date),
            };
            // Fetch shift details (use same function as work in attendent balance because same shift required soo)
            axios
                .post("/get/attendent/shift", params)
                .then((response) => {
                    let details = response.data.Shiftlist;
                    commit("setshiftlist", details);
                })
                .catch((error) => {
                    commit("setloading", false);
                    reject(error.resolve.data.message);
                })
                .finally(() => {
                    commit("setloading", false);
                    resolve(message);
                });
        });
    },
    FetchShiftData({ commit, state }) {
        commit("setloading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.para);
            // Fetch shift details -
            axios
                .post("/get/shift-meterreading/data", params)

                .then((response) => {
                    let ShiftRowData = response.data.ShiftRowData;
                   
                   commit("setshift", ShiftRowData);
                //    commit("setrecordlist", ShiftRowData);
                })
                .catch((error) => {
                    commit("setloading", false);
                    reject(error.resolve.data.message);
                })
                .finally(() => {
                    commit("setloading", false);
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
    setloading(state, status) {
        state.loading = status;
    },
    setSiteId(state, value) {
        state.para.Site_Id = value;
    },
    setShiftId(state, value) {
        state.para.Shift_Id = value;
    },
    setsite(state, items) {
        state.site = items;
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
    setshift(state, item) {
        state.CurentShift = item;
        if (item != null) {
            state.para.Rowid = item[0].id; //set for row update
            state.PumpReading = JSON.parse(item[0].Pump_Json); //pump json
            state.TankReading = JSON.parse(item[0].Tank_Json); //tank json
        }
         console.log("ShiftRowData: ", item);
    },
    
};

export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
