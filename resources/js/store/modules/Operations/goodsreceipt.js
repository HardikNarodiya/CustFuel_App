function initialstate() {
    return {
        loading: false,
        formLoading: false,
        tableLoading: false,
        user: [],
        sitelist: [],
        goodsreceipt: [],
        loadedportlist: [],
        productlist: [],
        IsExistDenote: false,
        para: {
            Dnote: null,
            // Quantity: null,
            Transporter: null,
            Driver: null,
            TruckNumber: null,
            LoadedPort: null,
            // Product: null,
            Site_Id: null,
            Site_Name: null,
            Sid: null,
            site: null,
            dieselqty: "",
            petrolqty: "",
        },
    };
}
const getters = {
    loading: (state) => state.loading,
    formLoading: state => state.formLoading,
    tableLoading: state => state.tableLoading,
    user: (state) => state.user,
    sitelist: (state) => state.sitelist,
    loadedportlist: (state) => state.loadedportlist,
    goodsreceipt: (state) => state.goodsreceipt,
    para: (state) => state.para,
    IsExistDenote: (state) => state.IsExistDenote,
    productlist: (state) => state.productlist,
};
const actions = {
    fetchsite({ commit }) {
        commit("setFormLoading", true);
        axios
            .get("/site/summary")
            .then((response) => {
                //using js set site_name modified as we want
                let siteList = response.data.map((item) => ({
                    ...item,
                    // Create a custom label combining fields
                    Site_Name: `${item.Site_Id} - ${item.Site_Name}`,
                    Site_Nm: `${item.Site_Name}`,
                }));
                commit("setsitelist", siteList);
            })
            .catch((error) => {
                //Display error in sweet alert
            })
            .finally(() => {
                commit("setFormLoading", false);
            });
    },
    fetchloadingport({ commit }) {
        commit("setloading", true);
        axios
            .get("/loadedportlist")
            .then((response) => {
                let details = response.data;
                commit("setloadedportlist", details);
            })
            .catch((error) => {
                //Display error in sweet alert
            })
            .finally(() => {
                commit("setloading", false);
            });
    },
    createdata({ commit }, value) {
        commit("setTableLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(value);
            axios
                .post("/save/goodsreceipt", params)
                .then((response) => {
                    message = response.data;
                })
                .catch((error) => {
                    reject(error.response.data.message);
                })
                .finally(() => {
                    commit("setTableLoading", false);
                    resolve(message);
                });
        });
    },
    fetchdata({ commit }) {
        commit("setloading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/get/goodsreceipt")
                .then((response) => {
                    let details = response.data;
                    commit("setgoodsreceipt", details);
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
    //fetch denote no (to validate if another denote exist or not)
    findDonteNo({ commit }, denoteno) {
        commit("setloading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/fetch/goodsreceipt/denoteno/" + denoteno)
                .then((response) => {
                    let details = response.data;
                    commit("setIsDenoteExsist", details.IsExistDenote);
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
    setdnote({ commit }, value) {
        commit("setdnote", value);
    },
    settransporter({ commit }, value) {
        commit("settransporter", value);
    },
    setdriver({ commit }, value) {
        commit("setdriver", value);
    },
    settrucknumber({ commit }, value) {
        commit("settrucknumber", value);
    },
    setloadedport({ commit }, value) {
        commit("setloadedport", value);
    },
    setdieselqty({ commit }, value) {
        commit("setdieselqty", value);
    },
    setpetrolqty({ commit }, value) {
        commit("setpetrolqty", value);
    },
    setsite({ commit, dispatch }, value) {
        commit("setsite", value);
        if (value != null) {
            //Dispatch function for product according to Ro
            dispatch("fetchproductbysite", value.Site_Id);
        }
    },
    //Fetch Product by site
    fetchproductbysite({ commit }, SiteId) {
        // fetch order limit
        commit("setloading", true);
        axios
            .get("/order/getproductby/siteid/" + SiteId)
            .then((response) => {
                let productlist = response.data.productlist;
                commit("mutateproductlist", productlist);
            })
            .catch((error) => {
                //Display error in sweet alert
            })
            .finally(() => {
                commit("setloading", false);
            });
    },
    resetstate({ commit }) {
        commit("resetstate");
    },
    resetdata({ commit }) {
        commit("resetdata");
    },
};
const mutations = {
    resetstate(state) {
        state = Object.assign(state, initialstate());
    },
    resetdata(state) {
        state.para.Site_Id = null;
        state.para.Dnote = null;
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
    setuser(state, user) {
        state.user = user;
    },
    //While add new denote check found or not
    setIsDenoteExsist(state, value) {
        state.IsExistDenote = value;
    },
    setdnote(state, value) {
        state.para.Dnote = value;
    },
    settransporter(state, value) {
        state.para.Transporter = value;
    },
    setdriver(state, value) {
        state.para.Driver = value;
    },
    settrucknumber(state, value) {
        state.para.TruckNumber = value;
    },
    setloadedport(state, value) {
        state.para.LoadedPort = value;
    },
    setdieselqty(state, value) {
        state.para.dieselqty = value;
    },
    setpetrolqty(state, value) {
        state.para.petrolqty = value;
    },
    setsitelist(state, items) {
        state.sitelist = items;
    },
    setsite(state, value) {
        if (value != null) {
            state.para.Site_Id = value.Site_Id;
            state.para.Sid = value.Sid;
            state.para.Site_Name = value.Site_Name;
        } else {
            state.para.Site_Id = null;
            state.para.Sid = null;
        }
    },
    setgoodsreceipt(state, value) {
        state.goodsreceipt = value;
    },
    setloadedportlist(state, items) {
        state.loadedportlist = items;
    },
    mutateproductlist(state, list) {
        state.productlist = list;
    },
};
export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
