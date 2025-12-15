function initialstate() {
    return {
        loading: false,
        datalist: [],
        para: {
            Site_Id: null,
            Division_Id: null,
            District_Id: null,
        },
        site: [],
        division: [],
        subdivision: [],
    };
}

const getters = {
    loading: (state) => state.loading,
    datalist: (state) => state.datalist,
    para: (state) => state.para,
    site: (state) => state.site,
    division: (state) => state.division,
    subdivision: (state) => state.subdivision,
};

const actions = {
    fetchsitedata({ commit, dispatch }) {
        commit("setloading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/stampingreport/summary")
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
    fetchdata({ commit, state }, sid) {
        commit("setloading", true);
        // let params = _.cloneDeep(state.para);
        // let sid = params.Site_Id;
        // get du details by sid-
        commit("setloading", true);
        axios
            .get("/dispenser/stamping/" + sid)
            .then((response) => {
                let details = response.data;
                commit("setdatalist", details);
            })
            .catch((error) => {
                //Display error in sweet alert
                console.log(error);
            })
            .finally(() => {
                commit("setloading", false);
            });
    },
    setDivisionId({ commit, dispatch }, value) {
        commit("setDivisionId", value);
        commit("setSubdivisionId", null);
        commit("setSiteId", null);
        commit("setdatalist", []);
        dispatch("ddlchangedivision", value);
    },
    ddlchangedivision({ commit }, divisionid) {
        // get subdivision(district) by division id-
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
    setSubdivId({ commit, dispatch }, value) {
        commit("setSubdivisionId", value);
        commit("setSiteId", null);
        dispatch("ddlchangesubdivision", value);
    },
    ddlchangesubdivision({ commit }, subdivisionid) {
        // get site by subdivision(district) id-
        commit("setloading", true);
        axios
            .get("/get-sitebydistrict/" + subdivisionid)
            .then((response) => {
                let details = response.data;
                commit("setsite", details);
            })
            .catch((error) => {
                //Display error in sweet alert
            })
            .finally(() => {
                commit("setloading", false);
            });
    },
    setSiteId({ commit, dispatch }, value) {
        commit("setSiteId", value);
        dispatch("fetchdata", value);
    },
    resetstate({ commit }) {
        commit("resetstate");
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
    setDivisionId(state, value) {
        state.para.Division_Id = value;
    },
    setSubdivisionId(state, value) {
        state.para.District_Id = value;
    },
    setdatalist(state, datalist) {
        state.datalist = datalist;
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
};

export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
