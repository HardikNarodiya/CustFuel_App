function initialstate() {
    return {
        loading: false,
        tableLoading: false,
        formLoading: false,
        tank: [],
        tankChartData: [],
        productlist: [
            {
                Product_No: 3,
                Product_Name: "Blend",
            },
            {
                Product_No: 2,
                Product_Name: "Petrol",
            },
            {
                Product_No: 4,
                Product_Name: "Kerosene",
            },
            {
                Product_No: 1,
                Product_Name: "Diesel",
            },
        ],
        probelist: [
            {
                Probe_Type: 16,
                Probe_Name: "Omntec",
            },
            {
                Probe_Type: 17,
                Probe_Name: "OPW",
            },
            {
                Probe_Type: 18,
                Probe_Name: "Veader root",
            },
            {
                Probe_Type: 29,
                Probe_Name: "Start Italiana",
            },
            {
                Probe_Type: 30,
                Probe_Name: "SBEM",
            },
        ],
        para: {
            Sid: null,
            Site_Id: null,
            Tank_No: null,
            Product_No: null,
            Tank_Dia: null,
            Capacity: null,
            Delivery_Delay: null,
            Probe_Type: null,
            Probe_Address: null,
            Probe_Offset: null,
            Water_Offset: null,
            IsWater_Float: 1,
            Overflow_Capacity: null,
            Low_Product: null,
            High_Volume: null,
            High_Water: null,
            AllTank: [],
            ChartTank_No: null,
            File: null,
        },
        tankchart: [],
        tankchartreport: [],
    };
}
const getters = {
    loading: (state) => state.loading,
    formLoading: (state) => state.formLoading,
    tableLoading: (state) => state.tableLoading,
    tank: (state) => state.tank,
    productlist: (state) => state.productlist,
    probelist: (state) => state.probelist,
    para: (state) => state.para,
    tankchartreport: (state) => state.tankchartreport,
};
const actions = {
    fetchdata({ commit, state }, value) {
        commit("setTableLoading", true);
        let sid = _.cloneDeep(state.para.Sid);
        if (value === undefined) {
            value = sid;
        }
        axios
            .get("/tank/summary/" + value)
            .then((response) => {
                let details = response.data;
                commit("settank", details);
                if (details.length > 0) {
                    // if not a first tank for the site
                    let maxTank = Math.max.apply(
                        Math,
                        details.map(function (o) {
                            return o.Tank_No;
                        })
                    );
                    // // set last tank no. + 1 when creating new tank -
                    // let len = details.length - 1;
                    // commit("settankno", details[len].Tank_No + 1);
                    let newtankno = maxTank + 1;
                    commit("settankno", newtankno);
                    // mutate site id -
                    commit("mutatesiteid", details[0].Site_Id);
                    commit("mutatesid", details[0].Sid);
                    let Alltankno = details.map(function (tank) {
                        return {
                            id: tank.Tank_No,
                            name: `Tank - ${tank.Tank_No} - ${tank.Product_Name}`,
                        };
                    });
                    commit("setAlltankno", Alltankno);
                } else {
                    // if configuring first tank for the site
                    commit("settankno", 1);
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
                //Display error in sweet alert
            })
            .finally(() => {
                commit("setTableLoading", false);
            });
    },
    // fetchproduct({ commit, state }) {
    //     commit("setloading", true);
    //     let sid = _.cloneDeep(state.para.Sid);
    //     axios
    //         .get("/product/summary/" + sid)
    //         .then(response => {
    //             let details = response.data;
    //             commit("setproductlist", details);
    //         })
    //         .catch(error => {
    //             //error
    //         })
    //         .finally(() => {
    //             commit("setloading", false);
    //         });
    // },
    createdata({ commit, state }) {
        commit("setFormLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.para);
            //before tank add we need to splice this keys because we don't need this
            delete params.AllTank;
            delete params.ChartTank_No;
            delete params.File;
            axios
                .post("/tank/summary/create", params)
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

    //Tank chart upload data function
    uploaddata({ commit, state }) {
        commit("setFormLoading", true);
        let message = "";

        return new Promise((resolve, reject) => {
            const config = {
                headers: { "content-type": "multipart/form-data" },
            };
            let formData = new FormData();

            formData.append("Sid", state.para.Sid);
            formData.append("Site_Id", state.para.Site_Id);
            formData.append("Tank_No", state.para.ChartTank_No);
            formData.append("File", state.para.File);
            formData.append(
                "tankChartData",
                JSON.stringify(state.tankChartData)
            ); // Convert array to JSON

            axios
                .post("/tank/chart/upload", formData, config)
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

    fetcheditdata({ commit }, value) {
        commit("setFormLoading", true);
        axios
            .get("/tank/summary/get/" + value)
            .then((response) => {
                let details = response.data;
                commit("mutateparatank", details);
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
            //before tank add we need to splice this keys because we don't need this
            delete params.AllTank;
            delete params.ChartTank_No;
            delete params.File;
            axios
                .post("/tank/summary/update", params)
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
    deletedata({ commit }, value) {
        commit("setTableLoading", true);
        return new Promise((resolve, reject) => {
            let id = value;
            let message = "";
            axios
                .get("/tank/summary/delete/" + id)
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
    settankno({ commit }, value) {
        commit("settankno", value);
    },
    setAlltankno({ commit }, value) {
        commit("setAlltankno", value);
    },
    setproduct({ commit }, value) {
        commit("setproduct", value);
    },
    settankdia({ commit }, value) {
        commit("settankdia", value);
    },
    setcapacity({ commit }, value) {
        commit("setcapacity", value);
    },
    setdeliverydelay({ commit }, value) {
        commit("setdeliverydelay", value);
    },
    setprobetype({ commit }, value) {
        commit("setprobetype", value);
    },
    setprobeaddress({ commit }, value) {
        commit("setprobeaddress", value);
    },
    setprobeoffset({ commit }, value) {
        commit("setprobeoffset", value);
    },
    setwateroffset({ commit }, value) {
        commit("setwateroffset", value);
    },
    setiswaterfloat({ commit }, value) {
        commit("setiswaterfloat", value);
    },
    setoverflowcapacity({ commit }, value) {
        commit("setoverflowcapacity", value);
    },
    setlowproduct({ commit }, value) {
        commit("setlowproduct", value);
    },
    sethighvolume({ commit }, value) {
        commit("sethighvolume", value);
    },
    sethighwater({ commit }, value) {
        commit("sethighwater", value);
    },
    setFile({ commit }, value) {
        commit("setFile", value);
    },
    setTankChartData({ commit }, data) {
        commit("setTankChartData", data);
    },
    setcharttankno({ commit, dispatch }, data) {
        commit("setcharttankno", data);
        if (data != null) {
            dispatch("fetchTankChartData", data);
        }
    },
    fetchTankChartData({ commit, state }) {
        commit("setFormLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.para);
            axios
                .post("/tank/chart/get", params)
                .then((response) => {
                    let details = response.data;
                    commit("setTankChartReport", details);
                })
                .catch((error) => {
                    commit("setFormLoading", false);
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
    settank(state, tank) {
        state.tank = tank;
    },
    mutateparatank(state, value) {
        state.para = value;
    },
    setTankChartReport(state, value) {
        state.tankchartreport = value;
    },
    mutatesid(state, value) {
        state.para.Sid = value;
    },
    mutatesiteid(state, value) {
        state.para.Site_Id = value;
    },
    // setproductlist(state, list) {
    //     state.productlist = list;
    // },
    settankno(state, value) {
        state.para.Tank_No = value;
    },
    setAlltankno(state, value) {
        state.para.AllTank = value;
    },
    setproduct(state, value) {
        state.para.Product_No = value;
    },
    settankdia(state, value) {
        state.para.Tank_Dia = value;
    },
    setcapacity(state, value) {
        state.para.Capacity = value;
    },
    setdeliverydelay(state, value) {
        state.para.Delivery_Delay = value;
    },
    setprobetype(state, value) {
        state.para.Probe_Type = value;
    },
    setprobeaddress(state, value) {
        state.para.Probe_Address = value;
    },
    setprobeoffset(state, value) {
        state.para.Probe_Offset = value;
    },
    setwateroffset(state, value) {
        state.para.Water_Offset = value;
    },
    setiswaterfloat(state, value) {
        state.para.IsWater_Float = value;
    },
    setoverflowcapacity(state, value) {
        state.para.Overflow_Capacity = value;
    },
    setlowproduct(state, value) {
        state.para.Low_Product = value;
    },
    sethighvolume(state, value) {
        state.para.High_Volume = value;
    },
    sethighwater(state, value) {
        state.para.High_Water = value;
    },
    setFile(state, value) {
        state.para.File = value;
    },
    setTankChartData(state, data) {
        state.tankChartData = data;
    },
    setcharttankno(state, data) {
        state.para.ChartTank_No = data;
    },
};
export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
