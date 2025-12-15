function initialstate() {
    return {
        User: User, //this user details get from main blade page
        formLoading: false,
        tableLoading: false,
        para: {
            Start_Date: new Date(),
            End_Date: new Date(),
            Site_Id: null,
            Sid: null,
            Atten_No: null,
            Atten_Name: null
        },
        site: [],
        attendantlist: [],
        excel: [],
        record: []
    };
}

const getters = {
    formLoading: state => state.formLoading,
    tableLoading: state => state.tableLoading,
    para: (state) => state.para,
    site: (state) => state.site,
    attendantlist: (state) => state.attendantlist,
    record: (state) => state.record,
    excel: (state) => state.excel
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
            .post("/get-attendantwisereport", params)
            .then((response) => {
                let details = response.data;
                let jsonExcel = [];
                for (let i = 0; i < details.length; i++) {
                    let val = details[i];
                    let temp = {
                        "Date": val["Date"],
                        "Station Name": val["Site_Name"],
                        "Attendant Name": val["Attendant_Name"],
                        "Shift Name": val["Shift_Name"],
                        "Total Sales(Ltrs)": val["Attendant_Volume"],
                        "Credit Sales(Ltrs)": val["credit_sale"],
                        "Cash Sales(Ltrs)": val["cash_sale"],
                        "Cash Amount(Value)": val["cash_amount"],
                        "Cash Collected": val["Cash_Collected"],
                        "Expected Cash": val["cash_amount"],
                        "Shortage": (val["cash_amount"] - val["Cash_Collected"]).toFixed(2),
                        "Remarks": ""
                    };
                    jsonExcel.push(temp);
                }
                commit("setExcel", jsonExcel);
                commit("setrecord", details);
            })
            .catch((error) => {
             
            })
            .finally(() => {
                commit("setTableLoading", false);
            });
    },

    setSdate({ commit }, value) {
        commit("setSdate", value);
    },
    setEdate({ commit }, value) {
        commit("setEdate", value);
    },
    setSiteId({ commit, dispatch }, items) {
        if (items != null) {
            commit("setExcel", []);
            // commit("setreconciliationlist", []);
            commit("setSiteId", items.Site_Id);
            commit("setSiteSid", items.Sid);
            dispatch("GetAttendantBySiteid", items.Site_Id);
        } else {
            commit("setExcel", []);
            // commit("setreconciliationlist", []);
            commit("setSiteId", null);
            commit("setSiteSid", null);
        }

    },
    GetAttendantBySiteid({ commit }, site_id) {
        commit("setFormLoading", true);
        let params = {
            "Site_Id": site_id
        };
        return new Promise((resolve, reject) => {
            axios
                //Site lsit with siteid-name
                .post("/get-attendantforddl", params)
                .then((response) => {
                    let details = response.data;
                    commit("setattendantlist", details);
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
    setAttendant({ commit }, items) {
        if (items != null) {
            commit("setAttenNo", items.id);
            commit("setAttenName", items.First_Name);
        } else {
            commit("setAttenNo", null);
            commit("setAttenName", null);
        }
    },
    resetstate({ commit }) {
        commit("resetstate");
    }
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
    setSiteId(state, value) {
        state.para.Site_Id = value;
    },
    setSiteSid(state, value) {
        state.para.Sid = value;
    },
    setDivisionId(state, value) {
        state.para.Division_Id = value;
    },
    setSubdivisionId(state, value) {
        state.para.District_Id = value;
    },
    setsite(state, value) {
        state.site = value;
        // if (state.User !== null) {
        //     if (state.User.Role_Id == 4 && state.site.length == 1) {
        //         state.para.Site_Id = state.site[0].Site_Id;
        //     }
        // }
    },
    setattendantlist(state, items) {
        state.attendantlist = items;
    },
    setAttenNo(state, value) {
        state.para.Atten_No = value;
    },
    setAttenName(state, value) {
        state.para.Atten_Name = value;
    },
    setrecord(state, items) {
        state.record = items;
    },
    setExcel(state, items) {
        state.excel = items;
    }
};

export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};