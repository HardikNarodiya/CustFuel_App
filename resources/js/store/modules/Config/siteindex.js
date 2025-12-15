function initialstate() {
    return {
        loading: false,
        tableLoading: false,
        formLoading: false,
        site: [],
        divisionlist: [],
        districtlist: [],
        para: {
            Site_Id: null,
            Site_Name: null,
            // Depo_No: null,
            Dealer_Name: null,
            Mobile_No: null,
            Division_Id: null,
            District_Id: null,
            Address1: null,
            Address2: null,
            Address3: null,
            City: null,
            Pincode: null,
            Contact: null,
            Email: null,
            Sales_Area: null,
            isManual: 0,
            isTankchartAvl: 0,
            Target_Sale: 0,
            // Petty_Cash: 0,
        },
    };
}
const getters = {
    loading: (state) => state.loading,
    formLoading: (state) => state.formLoading,
    tableLoading: (state) => state.tableLoading,
    site: (state) => state.site,
    divisionlist: (state) => state.divisionlist,
    districtlist: (state) => state.districtlist,
    para: (state) => state.para,
};
const actions = {
    fetchdata({ commit }) {
        commit("setTableLoading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/site/summary")
                .then((response) => {
                    let details = response.data;
                    commit("setsite", details);
                })
                .catch((error) => {
                    commit("setTableLoading", false);
                    let err = error.response.data.message;
                    reject(err);
                })
                .finally(() => {
                    commit("setTableLoading", false);
                    resolve();
                });
        });
    },
    fetchdivision({ commit }) {
        commit("setFormLoading", true);
        axios
            .get("/division/summary")
            .then((response) => {
                let details = response.data;
                commit("setdivisionlist", details);
            })
            .catch((error) => {
                commit("setFormLoading", false);
                //Display error in sweet alert
            })
            .finally(() => {
                commit("setFormLoading", false);
            });
    },
    createdata({ commit, state }) {
        commit("setFormLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.para);
            axios
                .post("/site/summary/create", params)
                .then((response) => {
                    message = response.data;
                })
                .catch((error) => {
                    commit("setFormLoading", false);
                    reject(error.response.data.message);
                })
                .finally(() => {
                    commit("setFormLoading", false);
                    resolve(message);
                });
        });
    },
    fetcheditdata({ commit, dispatch }, value) {
        commit("setFormLoading", true);
        axios
            .get("/site/summary/get/" + value)
            .then((response) => {
                let details = response.data;
                commit("mutateparasite", details);
                dispatch("fetchdistrict");
            })
            .catch((error) => {
                commit("setFormLoading", false);
                //Display error in sweet alert
            })
            .finally(() => {
                commit("setFormLoading", false);
            });
    },
    updatedata({ commit, state }) {
        commit("setFormLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.para);
            axios
                .post("/site/summary/update", params)
                .then((response) => {
                    message = response.data;
                })
                .catch((error) => {
                    commit("setFormLoading", false);
                    reject(error.response.data.message);
                })
                .finally(() => {
                    commit("setFormLoading", false);
                    resolve(message);
                });
        });
    },
    setsiteid({ commit }, value) {
        commit("mutatesiteid", value);
    },
    setsitename({ commit }, value) {
        commit("mutatesitename", value);
    },
    // setdepono({ commit }, value) {
    //     commit("mutatedepono", value);
    // },
    setdealer({ commit }, value) {
        commit("mutatedealer", value);
    },
    setmobile({ commit }, value) {
        commit("mutatemobileno", value);
    },
    setdivision({ commit, dispatch }, value) {
        commit("mutatedivision", value);
        commit("mutatedistrict", "");
        dispatch("fetchdistrict");
    },
    fetchdistrict({ commit, state }) {
        commit("setFormLoading", true);
        let params = _.cloneDeep(state.para);
        let divisionid = params.Division_Id;
        axios
            .get("/get-district/" + divisionid)
            .then((response) => {
                let details = response.data;
                commit("setdistrictlist", details);
            })
            .catch((error) => {
                commit("setFormLoading", false);
                //Display error in sweet alert
            })
            .finally(() => {
                commit("setFormLoading", false);
            });
    },
    setdistrict({ commit }, value) {
        commit("mutatedistrict", value);
    },
    setaddress1({ commit }, value) {
        commit("mutateaddress1", value);
    },
    setaddress2({ commit }, value) {
        commit("mutateaddress2", value);
    },
    setaddress3({ commit }, value) {
        commit("mutateaddress3", value);
    },
    setcity({ commit }, value) {
        commit("mutatecity", value);
    },
    setpincode({ commit }, value) {
        commit("mutatepincode", value);
    },
    setcontact({ commit }, value) {
        commit("mutatecontact", value);
    },
    setemail({ commit }, value) {
        commit("mutateemail", value);
    },
    setsalesarea({ commit }, value) {
        commit("mutatesalesarea", value);
    },
    setsitemanualcheck({ commit }, value) {
        commit("mutatesitemanualcheck", value);
    },
    setsitetankchartcheck({ commit }, value) {
        commit("mutatesitetankchartcheck", value);
    },
    setsitetargetsale({ commit }, value) {
        commit("mutatesitetargetsale", value);
    },
    setsitepettycash({ commit }, value) {
        commit("mutatesitepettycash", value);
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
    setFormLoading(state, status) {
        state.formLoading = status;
    },
    setTableLoading(state, status) {
        state.tableLoading = status;
    },
    setsite(state, site) {
        state.site = site;
    },
    setdivisionlist(state, divisionlist) {
        state.divisionlist = divisionlist;
    },
    setdistrictlist(state, district) {
        state.districtlist = district;
    },
    mutateparasite(state, value) {
        state.para = value;
    },
    mutatesiteid(state, value) {
        state.para.Site_Id = value;
    },
    mutatesitename(state, value) {
        state.para.Site_Name = value;
    },
    // mutatedepono(state, value) {
    //     state.para.Depo_No = value;
    // },
    mutatedealer(state, value) {
        state.para.Dealer_Name = value;
    },
    mutatemobileno(state, value) {
        state.para.Mobile_No = value;
    },
    mutatedivision(state, value) {
        state.para.Division_Id = value;
    },
    mutatedistrict(state, value) {
        state.para.District_Id = value;
    },
    mutateaddress1(state, value) {
        state.para.Address1 = value;
    },
    mutateaddress2(state, value) {
        state.para.Address2 = value;
    },
    mutateaddress3(state, value) {
        state.para.Address3 = value;
    },
    mutatecity(state, value) {
        state.para.City = value;
    },
    mutatepincode(state, value) {
        state.para.Pincode = value;
    },
    mutatecontact(state, value) {
        state.para.Contact = value;
    },
    mutateemail(state, value) {
        state.para.Email = value;
    },
    mutatesalesarea(state, value) {
        state.para.Sales_Area = value;
    },
    mutatesitemanualcheck(state, value) {
        state.para.isManual = value;
    },
    mutatesitetankchartcheck(state, value) {
        state.para.isTankchartAvl = value;
    },
    mutatesitetargetsale(state, value) {
        if (value == "" || value == null) {
            state.para.Target_Sale = 0;
        } else {
            state.para.Target_Sale = value;
        }
    },
    mutatesitepettycash(state, value) {
        state.para.Petty_Cash = value;
    },
};
export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
