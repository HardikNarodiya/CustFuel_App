function initialstate() {
    const currentDate = new Date().toLocaleString("en-US", {
        timeZone: "Africa/Lusaka",
    });

    // Create a new Date object to avoid mutating the original
    const startDate = new Date(currentDate);

    startDate.setHours(startDate.getHours() + 1);
    startDate.setMinutes(startDate.getMinutes());

    const StartminDay = `${startDate.getFullYear()}-${(
        "0" +
        (startDate.getMonth() + 1)
    ).slice(-2)}-${("0" + startDate.getDate()).slice(-2)} ${(
        "0" + startDate.getHours()
    ).slice(-2)}:${("0" + startDate.getMinutes()).slice(-2)}:${(
        "0" + startDate.getSeconds()
    ).slice(-2)}`;
    return {
        loading: false,
        loadingtbl: false,
        formLoading: false,
        tableLoading: false,
        isActive: false,
        pumplist: [],
        para: {
            Site_Id: [],
            Division_Id: null, //as country
            SDate: StartminDay,
            IsScheduleApply: 0, //default instant apply
        },
        site: [],
        division: [],
        pricelist: [],
    };
}

const getters = {
    loading: (state) => state.loading,
    loadingtbl: (state) => state.loadingtbl,
    formLoading: state => state.formLoading,
    tableLoading: state => state.tableLoading,
    para: (state) => state.para,
    pumplist: (state) => state.pumplist,
    site: (state) => state.site,
    division: (state) => state.division,
    isActive: (state) => state.isActive,
    pricelist: (state) => state.pricelist,
};

const actions = {
    //Not working from 13122024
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
    //working from 13122024 (Work as Country)
    fetchdevisiondata({ commit }) {
        commit("setFormLoading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/fetch/division/pricechange/summary")
                .then((response) => {
                    let details = response.data;
                    commit("setdivision", details); //Set as country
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
    savedata({ commit, state }) {
        commit("setTableLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state);
            // Save Price details -
            axios
                .post("/price/save", params)
                .then((response) => {
                    message = response.data.message;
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
    },
    setSiteId({ commit, dispatch }, value) {
        commit("mutateSiteId", value);
        commit("setpumplist", []);
        commit("setpricelist", []);
        if (value.length > 0) {
            dispatch("ddlchangesite");
        }
    },
    ddlchangesite({ commit, state }) {
        // get pump list by site id-
        const params = state.para;
        commit("setTableLoading", true);
        axios
            .post("/price/product/summary", params)
            .then((response) => {
                let ProductList = response.data.ProductList;
                let PriceList = response.data.PriceList;
                commit("setpumplist", ProductList);
                commit("setpricelist", PriceList);
            })
            .catch((error) => {
                //Display error in sweet alert
            })
            .finally(() => {
                commit("setTableLoading", false);
            });
    },
    setDivisionId({ commit, dispatch }, value) {
        commit("setDivisionId", value);
        commit("mutateSiteId", []);
        commit("setsite", []);
        commit("setpumplist", []);
        commit("setpricelist", []);
        if (value != null) {
            dispatch("ddlchangedivision", value);
        }
    },
    ddlchangedivision({ commit }, divisionid) {
        // get sites division id-
        commit("setFormLoading", true);
        axios
            .get("/get-sitesbydivision/" + divisionid)
            .then((response) => {
                //using js set site_name modified as we want
                let siteList = response.data.map((item) => ({
                    ...item,
                    // Create a custom label combining fields
                    Site_Name: `${item.Site_Id} - ${item.Site_Name}`,
                }));
                commit("setsite", siteList);
            })
            .catch((error) => {
                //Display error in sweet alert
            })
            .finally(() => {
                commit("setFormLoading", false);
            });
    },
    SetNewPrice({ commit }, data) {
        commit("mutatepriceset", data);
    },
    SetErpPrice({ commit }, data) {
        commit("mutateerppriceset", data);
    },
    setDate({ commit }, data) {
        commit("setDate", data);
    },
    setisscheduleapply({ commit }, data) {
        commit("mutateisscheduleapply", data);
    },
    fetchPricelist({ commit, state }) {
        commit("setTableLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let Site_Id = _.cloneDeep(state.para.Site_Id);

            // Save Price details -
            axios
                .get("/fetch/price-list/", { params: Site_Id })
                .then((response) => {
                    let PriceList = response.data.PriceList;
                    commit("setpricelist", PriceList);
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
    setloadingtbl(state, status) {
        state.loadingtbl = status;
    },
    setisActive(state, isActive) {
        state.isActive = isActive;
    },
    mutateSiteId(state, value) {
        if (value.includes(-1)) {
            var temp = state.para.Site_Id;
            var index = temp.indexOf(-1);
            var indexv = value.indexOf(-1);
            if (index !== -1 && indexv !== -1) {
                // Remove the element at the found index

                // if (state.para.Site_Id.length > 1) {
                if (state.para.Site_Id.length != 1) {
                    state.para.Site_Id.splice(index, 1);
                    value.splice(indexv, 1);
                    state.para.Site_Id = value;
                } else {
                    state.para.Site_Id.splice(index, 1);
                    value.splice(indexv, 1);
                    state.para.Site_Id = value;
                }
                if (value.length === 0) {
                    state.para.Site_Id = [-1];
                }
                // }
            } else {
                // state.para.Device_Id = value;
                state.para.Site_Id = [];
                state.para.Site_Id.push(-1);
            }
        } else {
            var temp = state.para.Site_Id;
            var index = temp.indexOf(value);
            if (index !== -1) {
                // Remove the element at the found index
                state.para.Site_Id.splice(index, 1);
            } else {
                state.para.Site_Id = value;
            }
        }
    },
    setDivisionId(state, value) {
        state.para.Division_Id = value;
    },
    setSdate(state, value) {
        state.para.SDate = value;
    },
    setpumplist(state, list) {
        state.pumplist = list;
    },
    setpricelist(state, list) {
        state.pricelist = list;
    },
    setsite(state, items) {
        if (items.length > 1) {
            items.unshift({ id: -1, Site_Id: -1, Site_Name: "All Ro" });
        }
        state.site = items;
    },
    setdivision(state, list) {
        state.division = list;
    },
    setDate(state, value) {
        state.para.Date = value;
    },
    mutateisscheduleapply(state, list) {
        state.para.IsScheduleApply = list.ischecked;
    },
    mutatepriceset(state, data) {
        //New Key Push to existing array if user modified
        state.pumplist[data.index].New_Price = data.value;
    },
    mutateerppriceset(state, data) {
        //New Key Push to existing array if user modified
        state.pumplist[data.index].NewErp_Price = data.value;
        state.pumplist[data.index].ErpModified = 1;
    },
};

export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
