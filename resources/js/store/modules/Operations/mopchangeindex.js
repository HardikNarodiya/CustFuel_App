function initialstate() {
    const currentDate = new Date();
    currentDate.setDate(currentDate.getDate() - 1); // Subtract one day

    // Create a new Date object for End_Date with the same date as currentDate and time 5 minutes ahead
    const endDateTime = new Date();
    endDateTime.setHours(currentDate.getHours());
    endDateTime.setMinutes(currentDate.getMinutes() + 5);
    return {
        loading: false,
        formLoading: false,
        tableLoading: false,
        recordlist: [],
        site: [],
        division: [],
        excel: [],
        para: {
            Division_Id: null,
            Site_Id: null,
            Start_Date: currentDate,
            End_Date: endDateTime,
            MOP: null,
        },
        //For popup modal variable
        MOPlist: [
            {
                Mop_Type: "CASH",
            },
            {
                Mop_Type: "CREDIT",
            },
            {
                Mop_Type: "CARD",
            },
            {
                Mop_Type: "ONLINE",
            },
            {
                Mop_Type: "PUMPTEST",
            },
        ],
        Machinelist: [
            {
                Machine_Type: "FNB",
            },
            {
                Machine_Type: "TINGG",
            },
            {
                Machine_Type: "FCB",
            },
            {
                Machine_Type: "FCB",
            },
            {
                Machine_Type: "ZANACO",
            },
        ],
    };
}

const getters = {
    loading: (state) => state.loading,
    formLoading: (state) => state.formLoading,
    tableLoading: (state) => state.tableLoading,
    para: (state) => state.para,
    division: (state) => state.division,
    excel: (state) => state.excel,
    site: (state) => state.site,
    recordlist: (state) => state.recordlist,
    MOPChange: (state) => state.MOPChange,
    MOPlist: (state) => state.MOPlist,
    Machinelist: (state) => state.Machinelist,
};

const actions = {
    //working from 16042025 (Work as Country)
    fetchdevisiondata({ commit }) {
        commit("setFormLoading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/fetch/division/mopchange/summary")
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
    setDivisionId({ commit, dispatch, state }, value) {
        commit("setDivisionId", value);
        commit("setSiteId", null);
        commit("setsite", []);
        // commit("setrecordlist", []);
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
                let err = error.response.data.message;
                reject(err);
            })
            .finally(() => {
                commit("setFormLoading", false);
            });
    },
    // fetchsitedata({ commit }) {
    //     commit("setFormLoading", true);
    //     return new Promise((resolve, reject) => {
    //         axios
    //             //Site lsit with siteid-name
    //             .get("/get-sitesforddl")
    //             .then((response) => {
    //                 let details = response.data;
    //                 commit("setsite", details);
    //             })
    //             .catch((error) => {
    //                 let err = error.response.data.message;
    //                 reject(err);
    //             })
    //             .finally(() => {
    //                 commit("setFormLoading", false);
    //                 resolve();
    //             });
    //     });
    // },
    FetchMOPData({ commit, state }, page) {
        commit("setTableLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.para);
            // Fetch Tally sales details -
            axios
                .post("/get/mop-data?page=" + page, params)
                .then((response) => {
                    let details = response.data.MOPTrxList;
                    let MOPexcel = response.data.MOPexcel;
                    let jsonExcel = [];
                    for (let i = 0; i < MOPexcel.length; i++) {
                        let val = MOPexcel[i];
                        let temp = {
                            // 'name': 'name' + val
                            "Site Id": val["Site_Id"],
                            "Trx Id": val["Transaction_Id"],
                            "Trx Date": val["Transaction_Date"],
                            "Pump No": val["Pump_No"],
                            "Nozzle No": val["Nozzle_No"],
                            "Product Name": val["Product_Name"],
                            Volume: val["Volume"],
                            Amount: val["Amount"],
                            Price: val["Unit_Price"],
                            "Start Tot": val["Start_Totalizer"],
                            "End Tot": val["End_Totalizer"],
                            MOP: val["MOP"],
                            "Vehicle No": val["Vehicle_No"],
                            "Tag Id": val["Tag_Id"],
                            "Order No": val["Depo_No"],
                            "Order Qty": val["Odometer"],
                            "Driver Name": val["Driver_Id"],
                            "Cust No": val["Route_Id"],
                            "Cust Name": val["Route_Id3"],
                            "DSM Name": val["Route_Id2"],
                        };
                        jsonExcel.push(temp);
                    }
                    commit("setExcel", jsonExcel);
                    commit("setrecordlist", details);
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
    updateMopType({ commit }, MopChange) {
        commit("setTableLoading", true);
        let data = "";
        return new Promise((resolve, reject) => {
            axios
                .post("/update/trx-mop", MopChange)
                .then((response) => {
                    data = response;
                })
                .catch((error) => {
                    let err = error.response.data.message;
                    reject(err);
                })
                .finally(() => {
                    commit("setTableLoading", false);
                    resolve(data);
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
    setSiteId({ commit }, value) {
        commit("setExcel", []);
        // commit("setrecordlist", []);
        commit("setSiteId", value);
    },
    setMOP({ commit }, value) {
        commit("setMOP", value);
    },
    // setDate({ commit }, data) {
    //     commit("setDate", data);
    // }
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
    setdivision(state, list) {
        state.division = list;
    },
    setsite(state, items) {
        if (items.length > 1) {
            items.unshift({ id: -1, Site_Id: -1, Site_Name: "All Plants" });
        }
        state.site = items;
    },
    setrecordlist(state, list) {
        state.recordlist = list;
    },
    setDivisionId(state, value) {
        state.para.Division_Id = value;
    },
    setSiteId(state, value) {
        state.para.Site_Id = value;
    },
    setSdate(state, value) {
        state.para.Start_Date = value;
    },
    setEdate(state, value) {
        state.para.End_Date = value;
    },
    setExcel(state, items) {
        state.excel = items;
    },
    setMOP(state, value) {
        state.para.MOP = value;
    },
};

export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
