function initialstate() {
    return {
        loading: false,
        sitelist: [],
        divisionlist: [],
        districtlist: [],
        stampingdulist: [],
        para: {
            Division_Id: null,
            District_Id: null,
            Sid: null
        },
        annualorrestamping: [
            {
                value: 0,
                text: "Annual Stamping"
            },
            {
                value: 1,
                text: "Restamping"
            }
        ]
    };
}
const getters = {
    loading: state => state.loading,
    sitelist: state => state.sitelist,
    divisionlist: state => state.divisionlist,
    districtlist: state => state.districtlist,
    stampingdulist: state => state.stampingdulist,
    para: state => state.para,
    annualorrestamping: state => state.annualorrestamping
};
const actions = {
    fetchdivision({ commit }) {
        commit("setloading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/stamping/summary")
                .then(response => {
                    let details = response.data;
                    commit("setdivisionlist", details);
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
            let params = _.cloneDeep(state.stampingdulist);
            // Save Stamping details in dispenser_list-
            axios
                .post("/stamping/update", params)
                .then(response => {
                    message = response.data.message;
                })
                .catch(error => {
                    commit("setloading", false);
                    reject(error.resolve.data.message);
                })
                .finally(() => {
                    commit("setloading", false);
                    resolve(message);
                });
        });
    },
    fetcheditdata({ commit, dispatch }, value) {
        commit("setloading", true);
        axios
            .get("/site/summary/get/" + value)
            .then(response => {
                let details = response.data;
                commit("mutateparasite", details);
                dispatch("fetchdistrict");
            })
            .catch(error => {
                //Display error in sweet alert
            })
            .finally(() => {
                commit("setloading", false);
            });
    },
    updatedata({ commit, state }) {
        commit("setloading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.para);
            axios
                .post("/site/summary/update", params)
                .then(response => {
                    message = response.data;
                })
                .catch(error => {
                    commit("setloading", false);
                    reject(error.response.data.message);
                })
                .finally(() => {
                    commit("setloading", false);
                    resolve(message);
                });
        });
    },
    setdivision({ commit, dispatch }, value) {
        commit("mutatedivision", value);
        commit("mutatedistrict", null);
        commit("mutatesid", null);
        commit("setdulist", []);
        commit("setsitelist", []);
        dispatch("fetchdistrict");
    },
    fetchdistrict({ commit, state }) {
        commit("setloading", true);
        let params = _.cloneDeep(state.para);
        let divisionid = params.Division_Id;
        axios
            .get("/get-district/" + divisionid)
            .then(response => {
                let details = response.data;
                commit("setdistrictlist", details);
            })
            .catch(error => {
                //Display error in sweet alert
            })
            .finally(() => {
                commit("setloading", false);
            });
    },
    setdistrict({ commit, dispatch }, value) {
        commit("mutatedistrict", value);
        commit("mutatesid", null);
        dispatch("fetchsite", value);
    },
    fetchsite({ commit }, subdivisionid) {
        // get site by subdivision(district) id-
        commit("setloading", true);
        axios
            .get("/get-sitebydistrict/" + subdivisionid)
            .then(response => {
                let details = response.data;
                commit("setsitelist", details);
            })
            .catch(error => {
                //Display error in sweet alert
            })
            .finally(() => {
                commit("setloading", false);
            });
    },
    setsid({ commit, dispatch }, value) {
        commit("mutatesid", value);
        dispatch("fetchdudetail", value);
    },
    fetchdudetail({ commit }, sid) {
        // get du details by sid-
        commit("setloading", true);
        axios
            .get("/dispenser/stamping/" + sid)
            .then(response => {
                let details = response.data;
                commit("setdulist", details);
            })
            .catch(error => {
                //Display error in sweet alert
            })
            .finally(() => {
                commit("setloading", false);
            });
    },
    setdumake({ commit }, value) {
        commit("mutatedumake", value);
    },
    setlaststampdate({ commit }, data) {
        commit("mutatelaststampdate", data);
    },
    setstampduedate({ commit }, data) {
        commit("mutatestampduedate", data);
    },
    setstampamount({ commit }, data) {
        commit("setstampamount", data);
    },
    setisadvancesent({ commit }, data) {
        commit("setisadvancesent", data);
    },
    setisromms({ commit }, data) {
        commit("setisromms", data);
    },
    setletternometro({ commit }, data) {
        commit("setletternometro", data);
    },
    setdatemetro({ commit }, data) {
        commit("setdatemetro", data);
    },
    setannualorrestamp({ commit }, data) {
        commit("setannualorrestamp", data);
    },
    setpesoexpiredate({ commit }, data) {
        commit("setpesoexpiredate", data);
    },
    resetstate({ commit }) {
        commit("resetstate");
    }
};
const mutations = {
    resetstate(state) {
        state = Object.assign(state, initialstate());
    },
    setloading(state, status) {
        state.loading = status;
    },
    setsitelist(state, site) {
        state.sitelist = site;
    },
    setdivisionlist(state, divisionlist) {
        state.divisionlist = divisionlist;
    },
    setdistrictlist(state, district) {
        state.districtlist = district;
    },
    setdulist(state, dulist) {
        state.stampingdulist = dulist;
    },
    mutateparasite(state, value) {
        state.para = value;
    },
    mutatesid(state, value) {
        state.para.Sid = value;
    },
    mutatedivision(state, value) {
        state.para.Division_Id = value;
    },
    mutatedistrict(state, value) {
        state.para.District_Id = value;
    },
    mutatelaststampdate(state, data) {
        state.stampingdulist[data.index].Last_Stamping_Date = data.value;
    },
    mutatestampduedate(state, data) {
        state.stampingdulist[data.index].Stamping_Due_Date = data.value;
    },
    setstampamount(state, data) {
        state.stampingdulist[data.index].Stamping_Amount = data.value;
    },
    setisadvancesent(state, data) {
        state.stampingdulist[data.index].IsAdvanceSent = data.ischecked;
    },
    setisromms(state, data) {
        state.stampingdulist[data.index].IsROMMSRegistered = data.ischecked;
    },
    setletternometro(state, data) {
        state.stampingdulist[data.index].Comm_LetterNo_Metrolory = data.value;
    },
    setdatemetro(state, data) {
        state.stampingdulist[data.index].Comm_DateTo_Metrology = data.value;
    },
    setannualorrestamp(state, data) {
        state.stampingdulist[data.index].AnnualStampingOrRestamping =
            data.value;
    },
    setpesoexpiredate(state, data) {
        state.stampingdulist[data.index].PESO_Expiry_Date = data.value;
    }
};
export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations
};
