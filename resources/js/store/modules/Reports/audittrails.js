function initialstate() {
    const currentDate = new Date();
    currentDate.setDate(currentDate.getDate() - 1); // Subtract one day

    // Create a new Date object for End_Date with the same date as currentDate and time 5 minutes ahead
    const endDateTime = new Date();
    endDateTime.setHours(currentDate.getHours() + 5);
    endDateTime.setMinutes(currentDate.getMinutes());
    return {
        formLoading: false,
        tableLoading: false,
        User: User,
        site: [],
        para: {
            Site_Id: null,
            Start_Date: currentDate,
            End_Date: endDateTime,
        },
        reportdata: [],
        excel: [],
    };
}

const getters = {
    formLoading: state => state.formLoading,
    tableLoading: state => state.tableLoading,
    para: (state) => state.para,
    site: (state) => state.site,
    reportdata: (state) => state.reportdata,
    excel: (state) => state.excel,
};

const actions = {
    fetchsitedata({ commit }) {
        let message = "";
        commit("setFormLoading", true);
        return new Promise((resolve, reject) => {
            axios
                //Site lsit with siteid-name
                .get("/get-sitesforddl")
                .then((response) => {
                    let details = response.data;

                    //   Add "Select All" option as the first item
                    details.unshift({
                        Sid: -1,
                        Site_Id: -1,
                        Site_Name: "All Ro",
                    });
                    commit("setsite", details);
                })
                .catch((error) => {
                    message = error.response.data.message;
                    reject(message);
                })
                .finally(() => {
                    commit("setFormLoading", false);
                    resolve();
                });
        });
    },
    // Fetch audit data
    fetchdata({ commit, state }, page) {
        commit("setTableLoading", true);
        let message = "";
        let params = _.cloneDeep(state.para);
        return new Promise((resolve, reject) => {
            axios
                .post("/audittrails/reportdata?page=" + page, params)
                .then((response) => {
                    let details = response.data.auditreport;
                    let jsonExcel = [];
                    for (let i = 0; i < details.data.length; i++) {
                        let val = details.data[i];
                        let temp = {
                            PlantCode: val["Site_Id"],
                            Module: val["Module"],
                            Operation: val["Operation"],
                            Old_Value: val["Old_Value"],
                            New_Value: val["New_Value"],
                            Created_By: val["Created_By"],
                            Created_Date: val["Created_Date"],
                        };
                        jsonExcel.push(temp);
                    }
                    commit("setExcel", jsonExcel);
                    commit("setauditdata", details);
                })
                .catch((error) => {
                    message = error.response.data.message;
                    reject(message);
                })
                .finally(() => {
                    commit("setTableLoading", false);
                    resolve();
                });
        });
    },
    setSiteId({ commit, dispatch }, value) {
        commit("setSiteId", value);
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
    setsite(state, items) {
        state.site = items;
        if (state.User !== null) {
            if (state.User.Role_Id == 4 && state.site.length == 1) {
                state.para.Site_Id = state.site[0].Site_Id;
            }
        }
    },
    setSiteId(state, value) {
        state.para.Site_Id = value;
    },
    setSdate(state, value) {
        state.para.Start_Date = value;
    },
    setEdate(state, value) {
        state.para.End_Date = value;
    },
    setauditdata(state, items) {
        state.reportdata = items;
    },
    setExcel(state, items) {
        state.excel = items;
    },
    // setuser(state, items) {
    //     state.user = items;
    // },
};

export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
