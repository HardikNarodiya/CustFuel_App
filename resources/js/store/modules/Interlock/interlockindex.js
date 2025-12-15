function initialstate() {
    return {
        loading: false,
        pumplist: [],
        para: {
            Site_Id: null,
            Division_Id: null,
            District_Id: null
        },
        site: [],
        division: [],
        subdivision: []
    };
}

const getters = {
    loading: state => state.loading,
    para: state => state.para,
    pumplist: state => state.pumplist,
    site: state => state.site,
    division: state => state.division,
    subdivision: state => state.subdivision
};

const actions = {
    fetchdevisiondata({ commit }) {
        commit("setloading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/interlock/summary")

                .then(response => {
                    let details = response.data;

                    commit("setdivision", details);
                })
                .catch(error => {
                    let err = error.response.data.message;
                    reject(err);
                })
                .finally(() => {
                    commit("setloading", false);
                    resolve();
                });
        });
    },
    savedata({ commit, state }) {
        commit("setloading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.pumplist);
            // Save Interlock details -
            axios
                .post("/interlock/update", params)
                .then(response => {
                    message = response.data.message;
                })
                .catch(error => {
                    commit('setloading', false);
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
    },
    setEdate({ commit }, value) {
        commit("setEdate", value);
    },
    setSiteId({ commit, dispatch }, value) {
        commit("setSiteId", value);
        commit("setpumplist", []);
        dispatch("ddlchangesite", value);
    },
    ddlchangesite({ commit }, siteid) {
        // get pump list by site id-
        commit("setloading", true);
        axios
            .get("/pump/summary/" + siteid)
            .then(response => {
                let details = response.data;
                // let arr = details.sort((a,b) => a[1] - b[1]);        // to sort array
                commit("setpumplist", details);
            })
            .catch(error => {
                //Display error in sweet alert
            })
            .finally(() => {
                commit("setloading", false);
            });
    },
    setDivisionId({ commit, dispatch }, value) {
        commit("setDivisionId", value);
        commit("setSubdivisionId", null);
        commit("setSiteId", null);
        commit("setpumplist", []);
        dispatch("ddlchangedivision", value);
    },
    ddlchangedivision({ commit }, divisionid) {
        // get subdivision(district) by division id-
        commit("setloading", true);
        axios
            .get("/get-district/" + divisionid)
            .then(response => {
                let details = response.data;
                commit("setsubdivision", details);
            })
            .catch(error => {
                //Display error in sweet alert
            })
            .finally(() => {
                commit("setloading", false);
            });
    },
    setSubdivId({ commit, dispatch }, value) {
        commit("setSubdivisionId", value);
        commit("setSiteId", null);
        commit("setpumplist", []);

        dispatch("ddlchangesubdivision", value);

    },
    ddlchangesubdivision({ commit }, subdivisionid) {
        // get site by subdivision(district) id-
        commit("setloading", true);
        axios
            .get("/get-sitebydistrict/" + subdivisionid)
            .then(response => {
                let details = response.data;

                commit("setsite", details);

            })
            .catch(error => {
                //Display error in sweet alert
            })
            .finally(() => {
                commit("setloading", false);
            });
    },
    setpumptestenable({ commit }, data) {
        commit("mutatepumptestenable", data);
    },
    setpumptestvalue({ commit }, data) {
        commit("mutatepumptestvalue", data);
    },
    setpumptesttimeenable({ commit }, data) {
        commit("mutatepumptesttimeenable", data);
    },
    setpumptesttime({ commit }, data) {
        commit("mutatepumptesttime", data);
    },
    setttreceiptenable({ commit }, data) {
        commit("mutatettreceiptenable", data);
    },
    setttreceipttime({ commit }, data) {
        commit("mutatettreceipttime", data);
    },
    setnoatgnofuel({ commit }, data) {
        commit("mutatenoatgnofuel", data);
    },
    setlowproduct({ commit }, data) {
        commit("mutatelowproduct", data);
    },
    sethighwater({ commit }, data) {
        commit("mutatehighwater", data);
    },
    setproductdecantation({ commit }, data) {
        commit("mutateproductdecantation", data);
    }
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
    setDivisionId(state, value) {
        state.para.Division_Id = value;
    },
    setSubdivisionId(state, value) {
        state.para.District_Id = value;
    },
    setpumplist(state, list) {
        state.pumplist = list;
    },
    setsite(state, value) {
        state.site = value;
    },
    setdivision(state, list) {
        state.division = list;
    },
    setsubdivision(state, list) {
        state.subdivision = list;
    },
    mutatepumptestenable(state, data) {
        state.pumplist[data.index].Pump_Test_Flag = data.ischecked; // mutate pump test flag in array
    },
    mutatepumptestvalue(state, data) {
        state.pumplist[data.index].Pump_Test_Value = data.value;
    },
    mutatepumptesttimeenable(state, data) {
        state.pumplist[data.index].Pump_Test_Time_Flag = data.ischecked;
    },
    mutatepumptesttime(state, data) {
        state.pumplist[data.index].Pump_Test_Time = data.value;
    },
    mutatettreceiptenable(state, data) {
        state.pumplist[data.index].TT_Receipt_Lock_Flag = data.ischecked;
    },
    mutatettreceipttime(state, data) {
        state.pumplist[data.index].TT_Receipt_Lock_Tm = data.value;
    },
    mutatenoatgnofuel(state, data) {
        state.pumplist[data.index].NANF_Flag = data.ischecked;
    },
    mutatelowproduct(state, data) {
        state.pumplist[data.index].Product_Low_Flag = data.ischecked;
    },
    mutatehighwater(state, data) {
        state.pumplist[data.index].Water_High_Flag = data.ischecked;
    },
    mutateproductdecantation(state, data) {
        state.pumplist[data.index].In_Delivery_Flag = data.ischecked;
    }
};

export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations
};
