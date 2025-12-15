function initialstate() {
    const currentDate = new Date();

    // Set StartminDay to one day before the current date
    const startDate = new Date(currentDate);
    startDate.setDate(startDate.getDate());
    const StartminDay = `${startDate.getFullYear()}-${(
        "0" +
        (startDate.getMonth() + 1)
    ).slice(-2)}-${("0" + startDate.getDate()).slice(-2)}`;
    return {
        loading: false,
        formLoading: false,
        tableLoading: false,
        sitelist: [],
        shiftlist: [],
        Trxdata: [],
        excel: [],
        para: {
            Sid: null,
            Site_Id: null,
            Shift_Id: null,
            Start_Date: StartminDay,
            End_Date: StartminDay,
            Start_Date_offloading: StartminDay,
            isTankchartAvl: null,
            //tab 5
            Site_Idtab5: null,
            Sidtab5: null,
            StartDateTab5: StartminDay,
            EndDateTab5: StartminDay,
        },
        //Tab 2
        site: [],
        shiftdata: [],
        para1: {
            Site_Id: null,
        },
        pumpdetails: [],
        tankdetails: [],
        offloadinglist: [],
        sitelisttab5: [],
        tallydatalist: [],
    };
}

const getters = {
    loading: (state) => state.loading,
    formLoading: (state) => state.formLoading,
    tableLoading: (state) => state.tableLoading,
    para: (state) => state.para,
    sitelist: (state) => state.sitelist,
    shiftlist: (state) => state.shiftlist,
    Trxdata: (state) => state.Trxdata,
    excel: (state) => state.excel,
    //tab 2
    para1: (state) => state.para1,
    site: (state) => state.site,
    shiftdata: (state) => state.shiftdata,
    //tab3
    pumpdetails: (state) => state.pumpdetails,
    tankdetails: (state) => state.tankdetails,
    offloadinglist: (state) => state.offloadinglist,
    //tab5
    sitelisttab5: (state) => state.sitelisttab5,
    tallydatalist: (state) => state.tallydatalist,
};

const actions = {
    //Manual sites
    //below function used in both transaction and shift
    fetchsitedata({ commit }) {
        commit("setFormLoading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/get-sitesforddl-modification-trx")
                .then((response) => {
                    //using js set site_name modified as we want
                    let siteList = response.data.map((item) => ({
                        ...item,
                        // Create a custom label combining fields
                        Sid: item.id,
                        Site_Name: `${item.Site_Id} - ${item.Site_Name}`,
                    }));
                    commit("setsitelist", siteList);

                    commit("setSitelistTab5", [...siteList]); // pass a copy as want to set all plants for this only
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
    resetstate({ commit }) {
        commit("resetstate");
    },
    setSiteId({ commit, dispatch }, value) {
        commit("settrxdata", []);
        commit("setpumpdata", []);
        commit("settankdata", []);
        commit("setOffloadingdata", []);
        commit("setShiftId", null);
        commit("setSiteId", null);
        if (value != null) {
            commit("setSiteId", value);
            dispatch("ddlchangeshift");
        }
    },
    setSdate({ commit, dispatch }, value) {
        commit("settrxdata", []);
        commit("setpumpdata", []);
        commit("settankdata", []);
        commit("setShiftId", null);
        commit("setSdate", null);
        if (value != null) {
            commit("setSdate", value);
            dispatch("ddlchangeshift");
        }
    },
    setSdateOffloading({ commit }, value) {
        commit("setOffloadingdata", []);
        commit("setSdateOffloading", value);
    },
    setEdate({ commit }, value) {
        commit("setEdate", value);
    },
    ddlchangeshift({ commit, state }) {
        // get Shift data by Date and site_id-
        // commit("setloading", true);
        commit("setFormLoading", true);

        let params = _.cloneDeep(state.para);
        var data = {
            Site_Id: params.Site_Id,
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
        commit("settrxdata", []);
        commit("setpumpdata", []);
        commit("settankdata", []);
        commit("setShiftId", null);
        if (value != null) {
            commit("setShiftId", value);
        }
    },
    FetchTrxDataForupdate({ commit, state }) {
        commit("setTableLoading", true);
        let params = _.cloneDeep(state.para);
        return new Promise((resolve, reject) => {
            axios
                .post("/fetch-trx-modification", params)
                .then((response) => {
                    let details = response.data;
                    commit("settrxdata", details);
                    let jsonExcel = [];
                    for (let i = 0; i < details.length; i++) {
                        let val = details[i];
                        let temp = {
                            "Transaction Id": val["Transaction_Id"],
                            "Transaction Date": val["Transaction_Date"],
                            Product: val["Product_Name"],
                            Price: val["Unit_Price"],
                            Volume: val["Volume"],
                            Amount: val["Amount"],
                            MOP: val["MOP"],
                            "Order No": val["Depo_No"],
                            "Order Qty": val["Odometer"],
                            "DSM Name": val["Route_Id2"],
                        };
                        jsonExcel.push(temp);
                    }
                    commit("setExcel", jsonExcel);
                })
                .catch((error) => {
                    let err = error.response.data.message;
                    reject(err);
                })
                .finally(() => {
                    commit("setTableLoading", false);
                    resolve();
                });
        });
    },
    //Tab 2 functinos
    setSiteIdtab2({ commit }, value) {
        commit("setShiftlist", []);
        commit("setSiteIdtab2", value);
    },
    FetchSiteShiftData({ commit, state }) {
        commit("setTableLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let Site_Id = _.cloneDeep(state.para1.Site_Id);
            // Fetch Tally sales details -
            axios
                .get("/get/modification/shiftdata/" + Site_Id)
                .then((response) => {
                    let shiftdetails = response.data.ShiftList;
                    commit("setShiftlist", shiftdetails);
                })
                .catch((error) => {
                    message = error.response.data.message;
                    commit("setTableLoading", false);
                    reject(message);
                })
                .finally(() => {
                    commit("setTableLoading", false);
                    resolve(message);
                });
        });
    },
    //Tab3 Functions
    FethcPumpData({ commit, state }) {
        commit("setTableLoading", true);
        let params = _.cloneDeep(state.para);
        return new Promise((resolve, reject) => {
            axios
                .post("/fetch-pump-modification", params)
                .then((response) => {
                    let pumpdetails = response.data.Pump_Data;
                    commit("setpumpdata", pumpdetails);

                    let tankdetails = response.data.Tank_Data;
                    commit("settankdata", tankdetails);
                })
                .catch((error) => {
                    let err = error.response.data.message;
                    reject(err);
                })
                .finally(() => {
                    commit("setTableLoading", false);
                    resolve();
                });
        });
    },
    //Tab 4 functions
    FetchOffloadingData({ commit, state }) {
        commit("setTableLoading", true);
        let params = _.cloneDeep(state.para);
        return new Promise((resolve, reject) => {
            axios
                .post("/fetch-offloading-data", params)
                .then((response) => {
                    let offloading = response.data.Offloading_Data;
                    commit("setOffloadingdata", offloading);
                })
                .catch((error) => {
                    let err = error.response.data.message;
                    reject(err);
                })
                .finally(() => {
                    commit("setTableLoading", false);
                    resolve();
                });
        });
    },

    // Tab  5 functions
    // fetchsitedatatab5({ commit }) {
    //     commit("setloading", true);
    //     return new Promise((resolve, reject) => {
    //         axios
    //             //Site lsit with siteid-name
    //             .get("/get-sitesforddl")
    //             .then((response) => {
    //                 let details = response.data;
    //                 // commit("setsite", details);
    //                 commit("setSitelistTab5", details);
    //             })
    //             .catch((error) => {
    //                 let err = error.response.data.message;
    //                 reject(err);
    //             })
    //             .finally(() => {
    //                 commit("setloading", false);
    //                 resolve();
    //             });
    //     });
    // },
    setSiteIdtab5({ commit }, value) {
        commit("setsiteidtab5", value);
    },
    SetSdateTab5({ commit }, value) {
        commit("setsdatetab5", value);
    },
    SetEdateTab5({ commit }, value) {
        commit("setedatetab5", value);
    },
    FetchTallyData({ commit, state }) {
        commit("setTableLoading", true);
        let params = _.cloneDeep(state.para);

        let params1 = {
            Sid: params.Sidtab5,
            Site_Idtab5: params.Site_Idtab5,
            Start_Date: params.StartDateTab5,
            End_Date: params.EndDateTab5,
        };
        return new Promise((resolve, reject) => {
            axios
                .post("/fetch-tally-data", params1)
                .then((response) => {
                    let tallydata = response.data.Tally_Data;
                    commit("setTallyData", tallydata);
                })
                .catch((error) => {
                    let err = error.response.data.message;
                    reject(err);
                })
                .finally(() => {
                    commit("setTableLoading", false);
                    resolve();
                });
        });
    },
    settallydata({ commit, state }, tallydata) {
        commit("setloading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            axios
                .post("/update-tally-data", tallydata)
                .then((response) => {
                    message = response.data;
                })
                .catch((error) => {
                    let err = error.response.data.message;
                    reject(err);
                })
                .finally(() => {
                    commit("setloading", false);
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
    setsitelist(state, list) {
        state.sitelist = list;
    },
    setshift(state, list) {
        state.shiftlist = list;
    },
    setSiteId(state, value) {
        if (value != null) {
            state.para.Site_Id = value.Site_Id;
            state.para.Sid = value.Sid;
            state.para.isTankchartAvl = value.isTankchartAvl;
        } else {
            state.para.Site_Id = null;
            state.para.Sid = null;
            state.para.isTankchartAvl = null;
        }
    },
    setSdate(state, value) {
        state.para.Start_Date = value;
    },
    setSdateOffloading(state, value) {
        state.para.Start_Date_offloading = value;
    },
    setEdate(state, value) {
        state.para.End_Date = value;
    },
    setShiftId(state, value) {
        state.para.Shift_Id = value;
    },
    settrxdata(state, list) {
        state.Trxdata = list;
    },
    setExcel(state, items) {
        state.excel = items;
    },
    //Tab2 functions
    setSiteIdtab2(state, value) {
        state.para1.Site_Id = value;
    },
    setsitetab2(state, items) {
        state.site = items;
    },
    setShiftlist(state, items) {
        state.shiftdata = items;
    },
    setpumpdata(state, list) {
        state.pumpdetails = list;
    },
    //Tank data start
    settankdata(state, list) {
        state.tankdetails = list;
    },
    //offloading data start
    setOffloadingdata(state, list) {
        state.offloadinglist = list;
    },
    //tab 5 functions
    setSitelistTab5(state, items1) {
        state.sitelisttab5 = items1;
        if (items1.length > 1) {
            items1.unshift({
                Sid: -1,
                Site_Id: "All Plants",
                Site_Name: "All Plants",
            });
        }
    },
    setsiteidtab5(state, value1) {
        if (value1 != null) {
            state.para.Site_Idtab5 = value1.Site_Id;
            state.para.Sidtab5 = value1.Sid;
        } else {
            state.para.Site_Idtab5 = null;
            state.para.Sidtab55 = null;
        }
    },
    setsdatetab5(state, value) {
        state.para.StartDateTab5 = value;
    },
    setedatetab5(state, value) {
        state.para.EndDateTab5 = value;
    },
    setTallyData(state, items) {
        state.tallydatalist = items;
    },
};

export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
