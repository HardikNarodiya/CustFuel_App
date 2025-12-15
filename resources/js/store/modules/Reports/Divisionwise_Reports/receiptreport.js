function initialstate() {
    return {
        loading: false,
        datalist: [],
        excel: [],
        para: {
            Division_Id: null,
            District_Id: null,
            Start_Date: new Date(),
            End_Date: new Date(),
            Report_Type: 0,
        },
        division: [],
        subdivision: [],
        type: [
            {
                type: 1,
                name: "Day",
            },
            {
                type: 2,
                name: "Month",
            },
        ],
    };
}

const getters = {
    loading: (state) => state.loading,
    datalist: (state) => state.datalist,
    excel: (state) => state.excel,
    para: (state) => state.para,
    division: (state) => state.division,
    subdivision: (state) => state.subdivision,
    type: (state) => state.type,
};

const actions = {
    fetchdivisiondata({ commit }) {
        commit("setloading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/divreceipt/summary")
                .then((response) => {
                    let details = response.data;
                    commit("setdivision", details);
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
    fetchdata({ commit, state }) {
        commit("setloading", true);
        let params = _.cloneDeep(state.para);
        axios
            .post("/get-divreceiptreport", params)
            .then((response) => {
                let details = response.data;
                let jsonExcel = [];
                for (let i = 0; i < details.length; i++) {
                    let val = details[i];
                    let temp = {
                        date: "date" + i,
                    };
                    jsonExcel.push(temp);
                }
                commit("setExcel", jsonExcel);
                commit("setdatalist", details);
            })
            .catch((error) => {
                console.log(error);
            })
            .finally(() => {
                commit("setloading", false);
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
    setDivisionId({ commit, dispatch }, value) {
        // corporation
        commit("setDivisionId", value);
        commit("setSubdivisionId", null);
        commit("setdatalist", []);
        dispatch("ddlchangedivision", value);
    },
    ddlchangedivision({ commit }, divisionid) {
        // get subdivision(district) by division(corporation) id-
        commit("setloading", true);
        axios
            .get("/get-district/" + divisionid)
            .then((response) => {
                let details = response.data;
                commit("setsubdivision", details);
            })
            .catch((error) => {
                //Display error in sweet alert
            })
            .finally(() => {
                commit("setloading", false);
            });
    },
    setSubdivId({ commit }, value) {
        // division
        commit("setSubdivisionId", value);
    },
    setReporttype({ commit }, value) {
        commit("setdatalist", []);
        commit("setReporttype", value);
    },
};

const mutations = {
    resetstate(state) {
        state = Object.assign(state, initialstate());
    },
    setloading(state, status) {
        state.loading = status;
    },
    setSdate(state, value) {
        state.para.Start_Date = value;
    },
    setEdate(state, value) {
        state.para.End_Date = value;
    },
    setDivisionId(state, value) {
        state.para.Division_Id = value;
    },
    setSubdivisionId(state, value) {
        state.para.District_Id = value;
    },
    setdatalist(state, datalist) {
        state.datalist = datalist;
    },
    setdivision(state, list) {
        state.division = list;
    },
    setsubdivision(state, list) {
        state.subdivision = list;
    },
    setReporttype(state, value) {
        state.para.Report_Type = value;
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
