function initialstate() {
    const currentDate = new Date();
    currentDate.setDate(currentDate.getDate() - 1); // Subtract one day

    // Create a new Date object for End_Date with the same date as currentDate and time 5 minutes ahead
    const endDateTime = new Date();
    endDateTime.setHours(currentDate.getHours());
    endDateTime.setMinutes(currentDate.getMinutes() + 5);
    return {
        formLoading: false,
        tableLoading: false,
        Role_Id: null,
        para: {
            Site_Id: null,
            Sid: null,
            Start_Date: currentDate,
            End_Date: endDateTime,
        },
        site: [],
        reportdata: [],
        excel: [],
        user: [],
    };
}

const getters = {
    formLoading: state => state.formLoading,
    tableLoading: state => state.tableLoading,
    para: (state) => state.para,
    site: (state) => state.site,
    Role_Id: (state) => state.Role_Id,
    reportdata: (state) => state.reportdata,
    excel: (state) => state.excel,
    user: (state) => state.user,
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
    // Fetch data on go btn
    fetchdata({ commit, state }) {
        commit("setTableLoading", true);
        let message = "";
        let params = _.cloneDeep(state.para);
        return new Promise((resolve, reject) => {
            axios
                .post("/report/shiftend", params)
                .then((response) => {
                    let details = response.data;
                    commit("setshiftenddata", details);
                    let jsonExcel = [];
                    for (let i = 0; i < details.length; i++) {
                        let val = details[i];
                        let temp = {
                            "Plant Code": val["Site_Id"],
                            "Shift Id": val["Shift_Id"],
                            "Shift No": val["Shift_No"],
                            "Open Time": val["Open_Time"],
                            "Close Time": val["Close_Time"],
                            Pump: val["pump_cnt"],
                            Tank: val["tank_cnt"],
                            Credit: val["credit_sale"],
                            Card: val["card_sale"],
                            Offloadings: val["delivery_count"],
                            "Total Cash": val["cash_sale"],
                            "Total Sale": val["total_sale"],
                            "Actual Deposit": val["deposit_slip_amount"],
                            Status:
                                val["ShiftStatus"] == 1
                                    ? "Completed"
                                    : "Pending",
                        };
                        jsonExcel.push(temp);
                    }
                    commit("setExcel", jsonExcel);
                })
                .catch((error) => {
                    message = error.response.data.message;
                    reject(message);
                })
                .finally(() => {
                    commit("setTableLoading", false);
                    // resolve();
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
        commit("setshiftenddata", []);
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
    setSdate(state, value) {
        state.para.Start_Date = value;
    },
    setEdate(state, value) {
        state.para.End_Date = value;
    },
    setrollid(state, items) {
        state.Role_Id = items.Role_Id;
    },
    setshiftenddata(state, items) {
        state.reportdata = items;
    },
    setcustomer(state, value) {
        state.para.Cust_Id = value;
    },
    setExcel(state, items) {
        state.excel = items;
    },
    setuser(state, items) {
        state.user = items;
    },
    setsite(state, value) {
        if (value.length > 1) {
            value.unshift({ Sid: -1, Site_Id: "All Ro", Site_Name: "All Ro" });
        }
        state.site = value;
        // if (state.User !== null) {
        //     if (state.User.Role_Id == 4 && state.site.length == 1) {
        //         state.para.Site_Id = state.site[0].Site_Id;
        //     }
        // }
    },
    setSiteId(state, value) {
        if (value != null) {
            state.para.Site_Id = value.Site_Id;
            state.para.Sid = value.Sid;
        } else {
            state.para.Site_Id = null;
            state.para.Sid = null;
        }
    },
};

export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
