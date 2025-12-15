function initialstate() {
    return {
        User: User, //this user details get from main blade page
        formLoading: false,
        tableLoading: false,
        reconciliationlist: [],
        productlist: [],
        para: {
            Site_Id: null,
            Sid: null,
            Start_Date: new Date(),
            End_Date: new Date(),
            Type_Id: 2,
            Product: null,
            Product_No: null,
            Product_Name: null,
            ReportType: null,
        },
        reporttype: [
            {
                Product: "Product-Wise",
                ReportType: "1",
            },
        ],
        site: [],
        excel: [],
        dayshift: [
            {
                Type_Id: 1,
                Type_Name: "Day",
            },
            {
                Type_Id: 2,
                Type_Name: "Shift",
            },
        ],
    };
}

const getters = {
    formLoading: state => state.formLoading,
    tableLoading: state => state.tableLoading,
    reconciliationlist: (state) => state.reconciliationlist,
    para: (state) => state.para,
    site: (state) => state.site,
    excel: (state) => state.excel,
    dayshift: (state) => state.dayshift,
    productlist: (state) => state.productlist,
    reporttype: (state) => state.reporttype,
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
            .post("/get-reconciliation", params)
            .then((response) => {
                let details = response.data;
                let jsonExcel = [];
                for (let i = 0; i < details.length; i++) {
                    let val = details[i];
                    let temp = {
                        Rocode: val["Site_Id"],
                        // Set "Shift Id and Day"
                        ...(() => {
                            if ("Shift_Id" in val) {
                                return { "Shift Id": val["Shift_Id"] };
                            } else {
                                return { "Day Id": val["Day_Id"] };
                            }
                        })(),
                        // Set "Product" is select Product Wise
                        ...(() => {
                            if (params.ReportType == 1) {
                                return { Product: val["Product_Name"] };
                            } else {
                                return;
                            }
                        })(),
                        "Open Time": val["Open_Time"],
                        "Close Time": val["Close_Time"],
                        "Open Stock": val["Opening_Stock"],
                        "Offloaded Stock": val["Receipt"],
                        "Stock Transfer": 0.0,
                        DaySales: val["Transaction_Sale"],
                        "Book Stock": val["Dip_sale"],
                        "CumBook Stock": val["Cuml_Bookstock"],
                        "Close Stock": val["Close_Stock"],
                        "Day Short": val["Variation"],
                        "Accum&#46; Short": val["Accum_Short"],
                        "Accum&#46; Sale": val["Accum_Sale"],
                        "Short(%)": val["Short"],
                    };
                    jsonExcel.push(temp);
                }
                commit("setExcel", jsonExcel);
                commit("setreconciliationlist", details);
            })
            .catch((error) => {
                console.log(error);
            })
            .finally(() => {
                commit("setTableLoading", false);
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
    setreporttype({ commit, dispatch, state }, value) {
        commit("setExcel", []);
        commit("setreconciliationlist", []);
        // product
        commit("mutatereporttype", value);
        //fetch productlist according to site
        if (value != "" && value != null) {
            let sid = state.para.Sid;
            dispatch("ddlchangedreporttype", sid);
        }
    },
    ddlchangedreporttype({ commit }, sid) {
        commit("setFormLoading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/get-productforddl/" + sid)
                .then((response) => {
                    let details = response.data;
                    commit("mutateproductlist", details);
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
    setSiteId({ commit }, items) {
        commit("setExcel", []);
        commit("setreconciliationlist", []);
        commit("setSiteId", items.Site_Id);
        commit("setSiteSid", items.Sid);
    },
    setType({ commit }, value) {
        commit("setExcel", []);
        commit("setreconciliationlist", []);
        commit("setType", value);
    },
    setproduct({ commit }, items) {
        commit("mutateprodetails", items);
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
    setType(state, value) {
        state.para.Type_Id = value;
    },
    setreconciliationlist(state, items) {
        state.reconciliationlist = items;
    },
    setsite(state, value) {
        state.site = value;
        if (state.User !== null) {
            if (state.User.Role_Id == 4 && state.site.length == 1) {
                state.para.Site_Id = state.site[0].Site_Id;
            }
        }
    },
    setExcel(state, items) {
        state.excel = items;
    },
    mutatereporttype(state, value) {
        state.para.ReportType = value;
    },
    mutateproductlist(state, items) {
        state.productlist = items;
    },
    mutateprodetails(state, items) {
        if (items != null) {
            state.para.Product_No = items.Product_No;
            state.para.Product_Name = items.Product_Name;
        } else {
            state.para.Product_No = null;
            state.para.Product_Name = null;
        }
    },
};

export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
