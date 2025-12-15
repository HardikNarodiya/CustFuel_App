function initialstate() {
    return {
        loading: false,
        tableLoading: false,
        formLoading: false,
        dispenser: [],
        dutypelist: [],
        pumptypelist: [],
        productlist: [
            {
                Product_No: 1,
                Product_Name: "Diesel",
            },
            {
                Product_No: 2,
                Product_Name: "Petrol",
            },
            {
                Product_No: 3,
                Product_Name: "Blend",
            },
            {
                Product_No: 4,
                Product_Name: "kerosine",
            },
        ],
        tanklist: [],
        para: {
            Sid: null,
            Site_Id: null,
            DU_No: null,
            DU_Make: null,
            DU_Serial_No: null,
            Pump_Type: null,
            Type: null,
            Pump_No: null,
            Phy_Add: null,
            Loop_Id: null,
            Phy_Opt_Add: null,
            Module_Address: null,
            NozzCheck1: 0,
            NozzCheck2: 0,
            NozzCheck3: 0,
            NozzCheck4: 0,
            NozzCheck5: 0,
            NozzCheck6: 0,
            PhyId1: 1,
            PhyId2: 2,
            PhyId3: 3,
            PhyId4: 4,
            PhyId5: 5,
            PhyId6: 6,
            Product1: 0,
            Product2: 0,
            Product3: 0,
            Product4: 0,
            Product5: 0,
            Product6: 0,
            Tank1: 0,
            Tank2: 0,
            Tank3: 0,
            Tank4: 0,
            Tank5: 0,
            Tank6: 0,
            Volume_Devider: null,
            Amount_Devider: null,
            Price_Devider: null,
            Meter_Devider: null,
            Enable: null,
        },
    };
}
const getters = {
    loading: (state) => state.loading,
    formLoading: (state) => state.formLoading,
    tableLoading: (state) => state.tableLoading,
    dispenser: (state) => state.dispenser,
    dutypelist: (state) => state.dutypelist,
    pumptypelist: (state) => state.pumptypelist,
    productlist: (state) => state.productlist,
    tanklist: (state) => state.tanklist,
    para: (state) => state.para,
};
const actions = {
    fetchdata({ commit, state }, value) {
        commit("setTableLoading", true);
        let sid = _.cloneDeep(state.para.Sid);
        if (value === undefined) {
            value = sid;
        }
        axios
            .get("/dispenser/summary/" + value)
            .then((response) => {
                let details = response.data;
                commit("setdispenser", details);
                if (details.length > 0) {
                    // if not a first du for the site
                    let maxDU = Math.max.apply(
                        Math,
                        details.map(function (o) {
                            return o.DU_No;
                        })
                    );
                    let newduno = maxDU + 1;
                    commit("setduno", newduno);
                    let maxPump = Math.max.apply(
                        Math,
                        details.map(function (o) {
                            return o.Pump_No;
                        })
                    );
                    let newpumpno = maxPump + 1;
                    commit("setpumpno", newpumpno);
                    // mutate site id -
                    commit("mutatesiteid", details[0].Site_Id);
                    commit("mutatesid", details[0].Sid);
                } else {
                    // if configuring first du for the site
                    commit("setduno", 1);
                    commit("setpumpno", 1);
                    axios
                        .get("/site/summary/get/" + value)
                        .then((response) => {
                            let sitedetails = response.data;
                            commit("mutatesiteid", sitedetails.Site_Id);
                            commit("mutatesid", sitedetails.id);
                        })
                        .catch((error) => {
                            commit("setTableLoading", false);
                            //Display error in sweet alert
                        })
                        .finally(() => {
                            commit("setTableLoading", false);
                        });
                }
            })
            .catch((error) => {
                commit("setTableLoading", false);
                //Display error in sweet alert
            })
            .finally(() => {
                commit("setTableLoading", false);
            });
    },
    fetchdutype({ commit }) {
        commit("setFormLoading", true);
        axios
            .get("/dutype/summary")
            .then((response) => {
                let details = response.data;
                commit("setdutyplist", details);
            })
            .catch((error) => {
                //error
                commit("setFormLoading", false);
            })
            .finally(() => {
                commit("setFormLoading", false);
            });
    },
    fetchpumptype({ commit }) {
        commit("setFormLoading", true);
        axios
            .get("/pumptype/summary")
            .then((response) => {
                let details = response.data;
                commit("setpumptyplist", details);
            })
            .catch((error) => {
                commit("setFormLoading", false);
                //error
            })
            .finally(() => {
                commit("setFormLoading", false);
            });
    },
    fetchtank({ commit, state }) {
        commit("setFormLoading", false);
        let sid = _.cloneDeep(state.para.Sid);
        axios
            .get("/tank/summary/" + sid)
            .then((response) => {
                //using js set tank_no modified as we want
                let tankList = response.data.map((item) => ({
                    ...item,
                    // Create a custom label combining fields
                    Tank_No_Label: `${item.Tank_No} - ${item.Product_Name}`,
                }));
                commit("settanklist", tankList);
            })
            .catch((error) => {
                commit("setFormLoading", false);
                //error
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
                .post("/dispenser/summary/createupdate", params)
                .then((response) => {
                    message = response.data.message;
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
    fetcheditdata({ commit, dispatch }, data) {
        commit("setFormLoading", true);
        axios
            .post("/dispenser/summary/get", data)
            .then((response) => {
                let details = response.data;
                commit("mutateparadu", details);
                dispatch("ddlchangedu", details.Dispenser_Type);
            })
            .catch((error) => {
                commit("setFormLoading", false);
                //Display error in sweet alert
            })
            .finally(() => {
                commit("setFormLoading", false);
            });
    },
    deletedata({ commit }, data) {
        // let du = data.DU_No;
        commit("setTableLoading", true);
        return new Promise((resolve, reject) => {
            let message = "";
            axios
                .post("/dispenser/summary/delete", data)
                .then((response) => {
                    message = response.data.message;
                })
                .catch((error) => {
                    commit("setTableLoading", false);
                    reject(error.response.data.message);
                })
                .finally(() => {
                    commit("setTableLoading", false);
                    resolve(message);
                });
        });
    },
    setsiteid({ commit }, value) {
        commit("mutatesiteid", value);
    },
    setduno({ commit }, value) {
        commit("setduno", value);
    },
    setdumake({ commit, dispatch }, data) {
        commit("setdumake", data.value);
        dispatch("ddlchangedu", data.text);
    },
    ddlchangedu({ commit }, dutype) {
        commit("setFormLoading", true);
        axios
            .get("/pumptype/getlike/" + dutype)
            .then((response) => {
                let details = response.data;
                commit("setpumptyplist", details);
            })
            .catch((error) => {
                commit("setFormLoading", false);
                //Display error in sweet alert
            })
            .finally(() => {
                commit("setFormLoading", false);
            });
    },
    setduserialno({ commit }, value) {
        commit("setduserialno", value);
    },
    setfuellingtype({ commit }, data) {
        commit("setfuellingtype", data.value);
        commit("setpumptypename", data.text);
    },
    setpumpno({ commit }, value) {
        commit("setpumpno", value);
    },
    setphyadd({ commit }, value) {
        commit("setphyadd", value);
    },
    setloopid({ commit }, value) {
        commit("setloopid", value);
    },
    setphyoptadd({ commit }, value) {
        commit("setphyoptadd", value);
    },
    setmoduleaddress({ commit }, value) {
        commit("setmoduleaddress", value);
    },
    setnozzcheck1({ commit }, value) {
        commit("setnozzcheck1", value);
    },
    setnozzcheck2({ commit }, value) {
        commit("setnozzcheck2", value);
    },
    setnozzcheck3({ commit }, value) {
        commit("setnozzcheck3", value);
    },
    setnozzcheck4({ commit }, value) {
        commit("setnozzcheck4", value);
    },
    setnozzcheck5({ commit }, value) {
        commit("setnozzcheck5", value);
    },
    setnozzcheck6({ commit }, value) {
        commit("setnozzcheck6", value);
    },
    setphyid1({ commit }, value) {
        commit("setphyid1", value);
    },
    setphyid2({ commit }, value) {
        commit("setphyid2", value);
    },
    setphyid3({ commit }, value) {
        commit("setphyid3", value);
    },
    setphyid4({ commit }, value) {
        commit("setphyid4", value);
    },
    setphyid5({ commit }, value) {
        commit("setphyid5", value);
    },
    setphyid6({ commit }, value) {
        commit("setphyid6", value);
    },
    setproduct1({ commit }, value) {
        commit("setproduct1", value);
    },
    setproduct2({ commit }, value) {
        commit("setproduct2", value);
    },
    setproduct3({ commit }, value) {
        commit("setproduct3", value);
    },
    setproduct4({ commit }, value) {
        commit("setproduct4", value);
    },
    setproduct5({ commit }, value) {
        commit("setproduct5", value);
    },
    setproduct6({ commit }, value) {
        commit("setproduct6", value);
    },
    settank1({ commit }, value) {
        commit("settank1", value);
    },
    settank2({ commit }, value) {
        commit("settank2", value);
    },
    settank3({ commit }, value) {
        commit("settank3", value);
    },
    settank4({ commit }, value) {
        commit("settank4", value);
    },
    settank5({ commit }, value) {
        commit("settank5", value);
    },
    settank6({ commit }, value) {
        commit("settank6", value);
    },
    setvdp({ commit }, value) {
        commit("setvdp", value);
    },
    setadp({ commit }, value) {
        commit("setadp", value);
    },
    setpdp({ commit }, value) {
        commit("setpdp", value);
    },
    setmdp({ commit }, value) {
        commit("setmdp", value);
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
    setdispenser(state, dispenser) {
        state.dispenser = dispenser;
    },
    mutateparadu(state, value) {
        state.para = value;
    },
    mutatesid(state, value) {
        state.para.Sid = value;
    },
    mutatesiteid(state, value) {
        state.para.Site_Id = value;
    },
    setdutyplist(state, list) {
        state.dutypelist = list;
    },
    setpumptyplist(state, list) {
        state.pumptypelist = list;
    },
    settanklist(state, list) {
        state.tanklist = list;
    },
    setduno(state, value) {
        state.para.DU_No = value;
    },
    setdumake(state, value) {
        state.para.DU_Make = value;
    },
    setduserialno(state, value) {
        state.para.DU_Serial_No = value;
    },
    setfuellingtype(state, value) {
        state.para.Pump_Type = value;
    },
    setpumptypename(state, value) {
        state.para.Type = value;
    },
    setpumpno(state, value) {
        state.para.Pump_No = value;
    },
    setphyadd(state, value) {
        state.para.Phy_Add = value;
    },
    setloopid(state, value) {
        state.para.Loop_Id = value;
    },
    setphyoptadd(state, value) {
        state.para.Phy_Opt_Add = value;
    },
    setmoduleaddress(state, value) {
        state.para.Module_Address = value;
    },
    setnozzcheck1(state, value) {
        state.para.NozzCheck1 = value;
    },
    setnozzcheck2(state, value) {
        state.para.NozzCheck2 = value;
    },
    setnozzcheck3(state, value) {
        state.para.NozzCheck3 = value;
    },
    setnozzcheck4(state, value) {
        state.para.NozzCheck4 = value;
    },
    setnozzcheck5(state, value) {
        state.para.NozzCheck5 = value;
    },
    setnozzcheck6(state, value) {
        state.para.NozzCheck6 = value;
    },
    setphyid1(state, value) {
        state.para.PhyId1 = value;
    },
    setphyid2(state, value) {
        state.para.PhyId2 = value;
    },
    setphyid3(state, value) {
        state.para.PhyId3 = value;
    },
    setphyid4(state, value) {
        state.para.PhyId4 = value;
    },
    setphyid5(state, value) {
        state.para.PhyId5 = value;
    },
    setphyid6(state, value) {
        state.para.PhyId6 = value;
    },
    setproduct1(state, value) {
        state.para.Product1 = value;
    },
    setproduct2(state, value) {
        state.para.Product2 = value;
    },
    setproduct3(state, value) {
        state.para.Product3 = value;
    },
    setproduct4(state, value) {
        state.para.Product4 = value;
    },
    setproduct5(state, value) {
        state.para.Product5 = value;
    },
    setproduct6(state, value) {
        state.para.Product6 = value;
    },
    settank1(state, value) {
        state.para.Tank1 = value;
    },
    settank2(state, value) {
        state.para.Tank2 = value;
    },
    settank3(state, value) {
        state.para.Tank3 = value;
    },
    settank4(state, value) {
        state.para.Tank4 = value;
    },
    settank5(state, value) {
        state.para.Tank5 = value;
    },
    settank6(state, value) {
        state.para.Tank6 = value;
    },
    setvdp(state, value) {
        state.para.Volume_Devider = value;
    },
    setadp(state, value) {
        state.para.Amount_Devider = value;
    },
    setpdp(state, value) {
        state.para.Price_Devider = value;
    },
    setmdp(state, value) {
        state.para.Meter_Devider = value;
    },
};
export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
