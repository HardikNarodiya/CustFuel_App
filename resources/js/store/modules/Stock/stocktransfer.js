function initialstate() {
    return {
        loading: false,
        formLoading: false,
        tableLoading: false,
        user: [],
        sitelist: [],
        productlist: [],
        PumpNoList: [],
        shiftlist: [],
        attendantlist: [],
        IsExistDenote: false,
        para: {
            Receipt: null,
            StartReading: null,
            EndReading: null,
            ReadingDiff: null,
            Transporter: null,
            Driver: null,
            TruckNumber: null,
            Site_Id_From: null,
            Site_Name_From: null,
            Sid_From: null,
            Site_Id_To: null,
            Site_Name_To: null,
            Sid_To: null,
            selectedProduct: null,
            selectedPumpNo: null,
            Shift_Id: null,
            Start_Date: null,
            selectedAttendant: null,
        },
    };
}

const getters = {
    loading: (state) => state.loading,
    formLoading: (state) => state.formLoading,
    tableLoading: (state) => state.tableLoading,
    user: (state) => state.user,
    sitelist: (state) => state.sitelist,
    para: (state) => state.para,
    IsExistDenote: (state) => state.IsExistDenote,
    productlist: (state) => state.productlist,
    attendantlist: (state) => state.attendantlist,
    PumpNoList: (state) => state.PumpNoList,
    shiftlist: (state) => state.shiftlist,
};

const actions = {
    fetchsite({ commit }) {
        // commit("setloading", true);
        commit("setFormLoading", true);
        axios
            .get("/site/summary")
            .then((response) => {
                const siteList = response.data.map((item) => ({
                    ...item,
                    Site_Name: `${item.Site_Id} - ${item.Site_Name}`,
                }));
                commit("setsitelist", siteList);
            })
            .catch((error) => {
                console.error(error);
            })
            .finally(() => {
                // commit("setloading", false);
                commit("setFormLoading", false);
            });
    },

    createdata({ commit }, value) {
        // commit("setloading", true);
        commit("setTableLoading", true);
        return new Promise((resolve, reject) => {
            axios
                .post("/save/stocktransfer", value)
                .then((response) => {
                    resolve(response.data);
                })
                .catch((error) => {
                    commit("setTableLoading", false);
                    reject(error.response?.data?.message || "Error");
                })
                .finally(() => {
                    commit("setTableLoading", false);
                    // commit("setloading", false);
                });
        });
    },
    setReceipt({ commit }, value) {
        commit("setReceipt", value);
    },
    setStartReading({ commit }, value) {
        commit("setStartReading", value);
    },
    setEndReading({ commit }, value) {
        commit("setEndReading", value);
    },
    setReadingDiff({ commit }, value) {
        commit("setReadingDiff", value);
    },
    setProduct({ commit }, value) {
        commit("setProduct", value);
    },
    setPumpNo({ commit }, value) {
        commit("setPumpNo", value);
    },
    setattendant({ commit }, value) {
        commit("setattendant", value);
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
    setsite({ commit, dispatch }, value) {
        commit("setsite", value);
        if (value) {
            dispatch("fetchproductbysite", value.Site_Id);
            dispatch("fetchPumpNobysite", value.Site_Id);
            dispatch("fetchAttendantbysite", value.Site_Id);
        }
    },
    setsiteTo({ commit }, value) {
        commit("setsiteTo", value);
    },

    fetchPumpNobysite({ commit }, SiteId) {
        // commit("setloading", true);
        commit("setFormLoading", true);
        axios
            .get(`/getPumpNo/bysiteid/${SiteId}`)
            .then((response) => {
                commit("mutatePumpNoList", response.data.Pump_No);
            })
            .catch((error) => {
                commit("setFormLoading", false);
                console.error(error);
            })
            .finally(() => {
                commit("setFormLoading", false);
                // commit("setloading", false);
            });
    },

    fetchproductbysite({ commit }, SiteId) {
        // commit("setloading", true);
        commit("setFormLoading", true);
        axios
            .get(`/order/getproductby/siteid/${SiteId}`)
            .then((response) => {
                commit("mutateproductlist", response.data.productlist);
            })
            .catch((error) => {
                commit("setFormLoading", false);
                console.error(error);
            })
            .finally(() => {
                // commit("setloading", false);
                commit("setFormLoading", false);
            });
    },

    fetchAttendantbysite({ commit }, SiteId) {
        // commit("setloading", true);
        commit("setFormLoading", true);
        axios
            .get(`/getAttendantList/bysiteid/${SiteId}`)
            .then((response) => {
                commit("mutateAttendantList", response.data.AttendantList);
            })
            .catch((error) => {
                commit("setFormLoading", false);
                console.error(error);
            })
            .finally(() => {
                // commit("setloading", false);
                commit("setFormLoading", false);
            });
    },

    //fetch Receipt no (to validate if another denote exist or not)
    findDonteNo({ commit }, invoiceno) {
        commit("setloading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/fetch/goodsreceipt/denoteno/" + invoiceno)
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
    setSdate({ commit, dispatch }, value) {
        commit("setSdate", value);
        commit("setShiftId", null);
        dispatch("ddlchangeshift");
    },
    ddlchangeshift({ commit, state }) {
        // get Shift data by Date and site_id-
        commit("setFormLoading", true);
        let params = _.cloneDeep(state.para);
        var data = {
            Site_Id: params.Site_Id_From,
            Start_Date: params.Start_Date,
        };
        axios
            .post("/get-shift", data)
            .then((response) => {
                let details = response.data.shiftdata;
                commit("setshift", details);
            })
            .catch((error) => {
                //Display error in sweet alert
            })
            .finally(() => {
                commit("setFormLoading", false);
            });
    },
    setShiftId({ commit }, value) {
        commit("setShiftId", value);
    },
    resetstate({ commit }) {
        commit("resetstate");
    },
};

const mutations = {
    resetstate(state) {
        Object.assign(state, initialstate());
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
    setReceipt(state, value) {
        state.para.Receipt = value;
    },
    setStartReading(state, value) {
        state.para.StartReading = value;
        state.para.ReadingDiff =
            state.para.EndReading - state.para.StartReading;
    },
    setEndReading(state, value) {
        state.para.EndReading = value;
        state.para.ReadingDiff =
            state.para.EndReading - state.para.StartReading;
    },
    setProduct(state, value) {
        state.para.selectedProduct = value;
    },
    setPumpNo(state, value) {
        state.para.selectedPumpNo = value;
    },
    setattendant(state, value) {
        state.para.selectedAttendant = value;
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
    setsitelist(state, items) {
        state.sitelist = items;
    },
    setsite(state, value) {
        if (value) {
            state.para.Site_Id_From = value.Site_Id;
            state.para.Sid_From = value.Sid;
            state.para.Site_Name_From = value.Site_Name;
        } else {
            state.para.Site_Id_From = null;
            state.para.Sid_From = null;
            state.para.Site_Name_From = null;
        }
        state.para.selectedProduct = null;
        state.para.selectedPumpNo = null;
        state.para.selectedAttendant = null;
        state.para.Shift_Id = null;
        state.para.Start_Date = null;
        state.para.Site_Id_To = null;
        state.para.Sid_To = null;
        state.para.Site_To = null;
        state.para.Site_Name_To = null;
    },
    setsiteTo(state, value) {
        if (value) {
            state.para.Site_Id_To = value.Site_Id;
            state.para.Sid_To = value.Sid;
            state.para.Site_Name_To = value.Site_Name;
        } else {
            state.para.Site_Id_To = null;
            state.para.Sid_To = null;
            state.para.Site_Name_To = null;
        }
    },
    mutateproductlist(state, list) {
        state.productlist = list;
    },
    mutateAttendantList(state, list) {
        state.attendantlist = list;
    },
    mutatePumpNoList(state, list) {
        state.PumpNoList = list;
    },
    //While add new denote check found or not
    setIsDenoteExsist(state, value) {
        state.IsExistDenote = value;
    },
    setSdate(state, value) {
        state.para.Start_Date = value;
    },
    setshift(state, list) {
        state.shiftlist = list;
    },
    setShiftId(state, value) {
        state.para.Shift_Id = value;
    },
};

export default {
    namespaced: true,
    state: initialstate(),
    getters,
    actions,
    mutations,
};
