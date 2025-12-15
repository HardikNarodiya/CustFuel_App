// import { data, param } from "jquery";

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
        User: User, //this user details get from main blade page
        loading: false,
        formLoading: false,
        formLoading2: false,
        tableLoading: false,
        isManual: null,
        recordlist: [],
        startdecantationdata: [],
        site: [],
        // shift: [],
        excel: [],
        // image: [],
        // deposit_img: [],

        para: {
            Site_Id: null,
            Shift_Id: null,
            Start_Date: StartminDay,
            // End_Date: StartminDay
            PrevInvoiceSumtab1: null,
        },
        //manual
        para1: {
            Site_Idtab2: null,
            Sidtab2: null,
            Start_Datetab2: StartminDay,
            Shift_Idtab2: null,
            Tank_Notab2: null,
            Tank_Nametab2: null,
            Dnote_Notab2: null,
            Opendiptab2: null,
            Openstocktab2: null,
            Closediptab2: null,
            Closestocktab2: null,
            Driver_Nametab2: null,
            Truck_Notab2: null,
            Transportertab2: null,
            Supply_Pointtab2: null,
            // supervisortab2: null,
            Product_Notab2: null,
            PrevInvoiceSum: null,
            Netvoltab2: null,
            MaxTankHeight: null,
            Site_Idtab3: null,
            Sidtab3: null,
        },
        sitetab2: [],
        shiftlisttab2: [],
        tanklisttab2: [],
        dnotetab2: [],
        diplisttab2: [],
        sitetab3: [],
        prevmanualdecanlist: [],
        compartmentlist: [
            {
                Compart_Id: 1,
                Compartment: "Compartment - 1",
            },
            {
                Compart_Id: 2,
                Compartment: "Compartment - 2",
            },
            {
                Compart_Id: 3,
                Compartment: "Compartment - 3",
            },
            {
                Compart_Id: 4,
                Compartment: "Compartment - 4",
            },
            {
                Compart_Id: 5,
                Compartment: "Compartment - 5",
            },
            {
                Compart_Id: 6,
                Compartment: "Compartment - 6",
            },
            {
                Compart_Id: 7,
                Compartment: "Compartment - 7",
            },
            {
                Compart_Id: 8,
                Compartment: "Compartment - 8",
            },
        ],
        productlist: [
            {
                Product: "Petrol",
                Product_No: "2",
            },
            {
                Product: "Diesel",
                Product_No: "1",
            },
        ],
        isTankchartAvl: null,
        DivisonId: null,
    };
}

const getters = {
    loading: (state) => state.loading,
    formLoading: (state) => state.formLoading,
    formLoading2: (state) => state.formLoading2,
    tableLoading: (state) => state.tableLoading,
    para: (state) => state.para,
    excel: (state) => state.excel,
    site: (state) => state.site,
    shift: (state) => state.shift,
    image: (state) => state.image,
    deposit_img: (state) => state.deposit_img,
    recordlist: (state) => state.recordlist,
    startdecantationdata: (state) => state.startdecantationdata,
    //manual
    sitetab2: (state) => state.sitetab2,
    sitetab3: (state) => state.sitetab3,
    para1: (state) => state.para1,
    shiftlisttab2: (state) => state.shiftlisttab2,
    tanklisttab2: (state) => state.tanklisttab2,
    dnotetab2: (state) => state.dnotetab2,
    prevmanualdecanlist: (state) => state.prevmanualdecanlist,
    compartmentlist: (state) => state.compartmentlist,
    isManual: (state) => state.isManual,
    isTankchartAvl: (state) => state.isTankchartAvl,
    DivisonId: (state) => state.DivisonId,
    diplisttab2: (state) => state.diplisttab2,
};

const actions = {
    //Automation
    fetchsitedata({ commit }) {
        commit("setFormLoading", true);
        return new Promise((resolve, reject) => {
            axios
                //Site lsit with siteid-name
                // .get("/get-sitesforddl")
                .get("/get-sitesforddl/Automation")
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
    startDecantation({ commit }, rocode) {
        commit("setloading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            var data = {
                rocode: rocode,
                user: User,
            };
            axios
                .get("/relcon-tech/ro-transaction/get/decantation", {
                    params: data,
                })
                .then((response) => {
                    var Startdecantation = response.data.Startdecantation;
                    commit("setstartdecantation", Startdecantation);
                    message = response;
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
    EndDecantation({ commit }, rocode) {
        commit("setloading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            var data = {
                rocode: rocode,
                user: User,
            };
            axios
                .get("/relcon-tech/ro-transaction/end/decantation", {
                    params: data,
                })
                .then((response) => {
                    var Enddecantation = response.data.Enddecantation;
                    commit("setstartdecantation", Enddecantation);
                    message = response;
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
    RedisCurrentData({ commit }, rocode) {
        commit("setTableLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            var data = {
                rocode: rocode,
                user: User,
            };
            axios
                .get("/relcon-tech/ro-transaction/redis/decantation", {
                    params: data,
                })
                .then((response) => {
                    var LastDeliveryDataManual =
                        response.data.LastDeliveryDataManual;
                    commit("setstartdecantation", LastDeliveryDataManual);
                    message = response;
                })
                .catch((error) => {
                    let err = error.response.data.message;
                    commit("setstartdecantation", []);
                    reject(err);
                })
                .finally(() => {
                    commit("setTableLoading", false);
                    resolve(message);
                });
        });
    },
    GetInvoiceList({ commit }, data) {
        commit("setFormLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            axios
                .get("/relcon-tech/ro-transaction/InvoiceList", {
                    params: data,
                })
                .then((response) => {
                    message = response;
                })
                .catch((error) => {
                    let err = error.response.data.message;
                    reject(err);
                })
                .finally(() => {
                    commit("setFormLoading", false);
                    resolve(message);
                });
        });
    },
    getprevdnoteqtytab1({ commit }, params) {
        commit("setFormLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            axios
                .post("/relcon-tech/ro-transaction/PrevDnoteQty", params)
                .then((response) => {
                    let previnvoicesumtab1 = response.data.previnvoicesumtab1;
                    commit("setprevinvoicesumtab1", previnvoicesumtab1);
                })
                .catch((error) => {
                    let err = error.response.data.message;
                    reject(err);
                })
                .finally(() => {
                    commit("setFormLoading", false);
                    resolve(message);
                });
        });
    },
    UpdateInvoiceData({ commit }, Data) {
        commit("setFormLoading", true);
        let message = "";
        var data = {
            id: Data.id,
            invoiceDetails: Data.invoiceDetails,
            ManualData: Data.ManualData,
            user: User,
            MeterData: Data.MeterData,
        };
        const formData = new FormData();
        formData.append("Data", JSON.stringify(data));
        Data.image.forEach((file) => {
            formData.append("Image[]", file);
        });
        const config = {
            headers: { "content-type": "multipart/form-data" },
        };
        return new Promise((resolve, reject) => {
            // return data;
            axios
                .post(
                    "/relcon-tech/ro-transaction/updateInvoice",
                    formData,
                    config
                )
                .then((response) => {
                    message = response;
                })
                .catch((error) => {
                    let err = error.response.data.message;
                    reject(err);
                })
                .finally(() => {
                    commit("setFormLoading", false);
                    resolve(message);
                });
        });
    },
    resetstate({ commit }) {
        commit("resetstate");
    },
    setSiteId({ commit, dispatch }, value) {
        commit("setstartdecantation", []);
        commit("setSiteId", value);
    },
    //manual start
    fetchsitedatatab2({ commit }) {
        commit("setFormLoading", true);
        return new Promise((resolve, reject) => {
            axios
                //Site lsit with siteid-name
                .get("/get-manual-sitesforddl")
                .then((response) => {
                    let details = response.data;
                    // //using js set Site_Name modified as we want
                    // let siteList = response.data.map((item) => ({
                    //     ...item,
                    //     // Create a custom label combining fields
                    //     Site_Name: `${item.Site_Id} - ${item.Site_Name}`,
                    // }));
                    commit("setsitetab2", details);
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
    //tab 3 stock in site only
    fetchsitedatatab3({ commit }) {
        commit("setFormLoading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/get-stockin-site")
                .then((response) => {
                    let details = response.data.StockInSite;
                    commit("setsitetab3", details);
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
    setSiteIdtab2({ commit, dispatch }, value) {
        commit("setSiteIdtab2", value);
        commit("setshiftlisttab2", []);
        commit("setShiftIdtab2", null);
        commit("setTanktab2", []);
        commit("setDnotetab2", []); // empty dnote array
        commit("setdnotedata", null);
        commit("setOpenstocktab2", null);
        commit("setnetvoltab2", null);
        commit("setClosestocktab2", null);
        commit("setOpendiptab2", null);
        commit("setClosediptab2", null);

        if (value != null) {
            dispatch("updateShiftOptions");
            dispatch("GetTankData");
            // dispatch("GetDnoteList");
        }
    },
    setSiteIdtab3({ commit, dispatch }, value) {
        commit("setSiteIdtab3", value);
        commit("setshiftlisttab2", []);
        commit("setShiftIdtab2", null);
        commit("setTanktab2", []);
        commit("setDnotetab2", []); // empty dnote array
        commit("setdnotedata", null);
        commit("setOpenstocktab2", null);
        commit("setnetvoltab2", null);
        commit("setClosestocktab2", null);
        commit("setOpendiptab2", null);
        commit("setClosediptab2", null);

        if (value != null) {
            dispatch("updateShiftOptions");
            dispatch("GetTankData");
            // dispatch("GetDnoteList");
        }
    },
    setSdatetab2({ commit }, value) {
        commit("setSdatetab2", value);
        commit("setShiftIdtab2", null);
    },
    //Get Shift List By open time
    updateShiftOptions({ commit, state }) {
        commit("setFormLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            // let params = {
            //     Site_Id: _.cloneDeep(state.para1.Site_Idtab2),
            //     Start_Date: _.cloneDeep(state.para1.Start_Datetab2),
            // };
            // Select Site_Id from tab2 or tab3
            let siteId = state.para1.Site_Idtab2 || state.para1.Site_Idtab3;

            let params = {
                Site_Id: _.cloneDeep(siteId),
                Start_Date: _.cloneDeep(state.para1.Start_Datetab2),
            };
            // Fetch shift details (use same function as work in attendent balance because same shift required soo)
            axios
                .post("/get/attendent/shift", params)
                .then((response) => {
                    let details = response.data.Shiftlist;
                    commit("setshiftlisttab2", details);
                })
                .catch((error) => {
                    commit("setFormLoading", false);
                    reject(error.resolve.data.message);
                })
                .finally(() => {
                    commit("setFormLoading", false);
                    resolve(message);
                });
        });
    },
    setShiftIdtab2({ commit }, data) {
        commit("setShiftIdtab2", data);
    },
    GetTankData({ commit, state }) {
        commit("setFormLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            // Select Site_Idtab2 if available, otherwise use Site_Idtab3
            let siteId = state.para1.Site_Idtab2 || state.para1.Site_Idtab3;

            let params = {
                Site_Id: _.cloneDeep(siteId),
            };
            // let params = {
            //     Site_Id: _.cloneDeep(state.para1.Site_Idtab2),
            // };
            // Fetch shift details (use same function as work in attendent balance because same shift required soo)
            axios
                .post("/get/manualdecantation/tankdata", params)
                .then((response) => {
                    let details = response.data.tanklist;
                    let tankList = details.map((item) => ({
                        ...item,
                        // Create a custom label combining fields
                        Tank_Name:
                            `Tank -` + `${item.Tank_No} - ${item.Product_Name}`,
                        // Tank_Name:
                        //     `Tank -` + `${item.Tank_No} - ${item.Product_Name}`,
                    }));
                    commit("settanklisttab2", tankList);
                })
                .catch((error) => {
                    commit("setFormLoading", false);
                    reject(error.resolve.data.message);
                })
                .finally(() => {
                    commit("setFormLoading", false);
                    resolve(message);
                });
        });
    },
    setTanktab2({ commit, dispatch }, value) {
        commit("setTanktab2", value);
        commit("setDnotetab2", []); // empty dnote array
        commit("setdnotedata", null);
        commit("setOpenstocktab2", null);
        commit("setnetvoltab2", null);
        commit("setClosestocktab2", null);
        commit("setOpendiptab2", null);
        commit("setClosediptab2", null);
        if (value != null) {
            dispatch("GetDnoteList");
            dispatch("GetTankDipList");
        }
    },
    // GetDnoteList({ commit, state }) {
    //     commit("setloading", true);
    //     let message = "";
    //     return new Promise((resolve, reject) => {
    //         var tank = state.para1.Tank_Nametab2;
    //         var array_tankstring = tank.split("-");
    //         var pro = array_tankstring[2].trim();
    //         let siteId = state.para1.Site_Idtab2 || state.para1.Site_Idtab3;
    //         let params = {
    //             Site_Id: _.cloneDeep(siteId),
    //             Pro_Name: pro,
    //         };
    //         axios
    //             .post("/get/manualdecantation/dnotelist", params)
    //             .then((response) => {
    //                 let details = response.data.dnotelist;
    //                 commit("setdnotetab2", details);
    //             })
    //             .catch((error) => {
    //                 commit("setloading", false);
    //                 reject(error.resolve.data.message);
    //             })
    //             .finally(() => {
    //                 commit("setloading", false);
    //                 resolve(message);
    //             });
    //     });
    // },
    GetDnoteList({ commit, state }) {
        commit("setFormLoading2", true);
        let message = "";
        return new Promise((resolve, reject) => {
            var tank = state.para1.Tank_Nametab2;
            var array_tankstring = tank.split("-");
            var pro = array_tankstring[2].trim();
            let siteId = state.para1.Site_Idtab2 || state.para1.Site_Idtab3;
            let params = {
                Site_Id: _.cloneDeep(siteId),
                Pro_Name: pro,
            };

            // Check if Site_Idtab3 exists
            let url = state.para1.Site_Idtab3
                ? "/get/receiptno/list"
                : "/get/manualdecantation/dnotelist";

            axios
                .post(url, params)
                .then((response) => {
                    let details = response.data.dnotelist;
                    commit("setdnotetab2", details);
                })
                .catch((error) => {
                    commit("setFormLoading2", false);
                    reject(
                        error.response?.data?.message || "Something went wrong"
                    );
                })
                .finally(() => {
                    commit("setFormLoading2", false);
                    resolve(message);
                });
        });
    },
    GetTankDipList({ commit, state }) {
        commit("setFormLoading2", true);
        let message = "";
        return new Promise((resolve, reject) => {
            var tankno = state.para1.Tank_Notab2;
            let sid = state.para1.Sidtab2 || state.para1.Sidtab3;
            let params = {
                Sid: sid,
                Tank_No: tankno,
            };
            axios
                .post("/get/manualdecantation/diplist", params)
                .then((response) => {
                    let details = response.data;
                    commit("setdiplisttab2", details);
                })
                .catch((error) => {
                    commit("setFormLoading2", false);
                    reject(error.resolve.data.message);
                })
                .finally(() => {
                    commit("setFormLoading2", false);
                    resolve(message);
                });
        });
    },
    setDnotetab2({ commit, dispatch }, value) {
        commit("setDnotetab2", value);
        if (value != null) {
            dispatch("GetDnoteData");
        } else {
            commit("setdnotedata", null);
        }
    },
    GetDnoteData({ commit, state }) {
        commit("setloading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let siteId = state.para1.Site_Idtab2 || state.para1.Site_Idtab3;
            let params = {
                Site_Id: _.cloneDeep(siteId),
                Dnote_No: _.cloneDeep(state.para1.Dnote_Notab2),
            };
            axios
                .post("/get/manualdecantation/dnotedata", params)
                .then((response) => {
                    let details = response.data.dnotedata;
                    commit("setdnotedata", details);
                    let previnvoicesum = response.data.previnvoicesum;
                    commit("setprevinvoicesum", previnvoicesum);
                })
                .catch((error) => {
                    commit("setloading", false);
                    reject(error.resolve.data.message);
                })
                .finally(() => {
                    commit("setloading", false);
                    resolve(message);
                });
        });
    },
    setOpendiptab2({ commit, dispatch }, value) {
        commit("setOpendiptab2", value);
        if (value != null && value != "") {
            var isopendip = true;
            return dispatch("gettankvolbyheight", isopendip);
        } else {
            commit("setOpenstocktab2", null);
        }
    },
    setOpenstocktab2({ commit }, value) {
        commit("setOpenstocktab2", value);
    },
    setClosestocktab2({ commit }, value) {
        commit("setClosestocktab2", value);
    },
    setClosediptab2({ commit, dispatch }, value) {
        commit("setClosediptab2", value);
        if (value != null && value != "") {
            var isopendip = false;
            return dispatch("gettankvolbyheight", isopendip);
        } else {
            commit("setClosestocktab2", null);
        }
    },
    gettankvolbyheight({ commit, state }, isopendip) {
        // commit("setloading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let sid = state.para1.Sidtab2 || state.para1.Sidtab3;
            if (isopendip == true) {
                var params = {
                    Sid: _.cloneDeep(sid),
                    Tank_No: _.cloneDeep(state.para1.Tank_Notab2),
                    Tank_Height: _.cloneDeep(state.para1.Opendiptab2),
                };
            } else {
                var params = {
                    Sid: _.cloneDeep(sid),
                    Tank_No: _.cloneDeep(state.para1.Tank_Notab2),
                    Tank_Height: _.cloneDeep(state.para1.Closediptab2),
                };
            }
            axios
                .post("/get/tankvolbyheight", params)
                .then((response) => {
                    if (response.data.length == 0) {
                        // message = "Stock Data Is Not Available For Dip !"; // send error msg when tank chart data is not available for the site
                        message =
                            "Stock Data Is Not Available For " +
                            params.Tank_Height +
                            " Dip !"; // send error msg when tank chart data is not available for the site
                        commit("setnetvoltab2", null);
                        // commit("setOpenstocktab2", null);
                        // commit("setClosestocktab2", null);
                    } else if (response.data.status == 400) {
                        // message = response.data.message;
                        var dip = params.Tank_Height;
                        message =
                            "Stock Data Is Not AvailableFor " + dip + " Dip !";
                    } else {
                        if (isopendip == true) {
                            let details = response.data.volume;
                            commit("setOpenstocktab2", details);
                            var openstock = details;
                            var closestock = state.para1.Closestocktab2;
                            var netvol = (closestock - openstock).toFixed(2);
                            if (netvol <= 0 && closestock != null) {
                                message =
                                    "Close Dip Cannot Be Less Or Equal Than Open Dip"; // send error msg when tank chart data is not available for the site
                                commit("setnetvoltab2", null);
                            } else {
                                commit("setnetvoltab2", netvol);
                            }
                            var max_height = response.data.max_height;
                            commit("setMaxtankheight", max_height);
                            message = "";
                        } else {
                            let details1 = response.data.volume;
                            commit("setClosestocktab2", details1);
                            var openstock = state.para1.Openstocktab2;
                            var closestock = details1;
                            var netvol = (closestock - openstock).toFixed(2);
                            if (netvol < 0 && closestock != null) {
                                message =
                                    "Close Dip Cannot Be Less Than Open Dip"; // send error msg when tank chart data is not available for the site
                                commit("setnetvoltab2", null);
                            } else {
                                commit("setnetvoltab2", netvol);
                            }
                            // var max_height = response.data.max_height;
                            // commit("setMaxtankheight", max_height);
                            message = "";
                        }
                    }
                })
                .catch((error) => {
                    // commit("setloading", false);
                    reject(error.resolve.data.message);
                })
                .finally(() => {
                    // commit("setloading", false);
                    resolve(message);
                });
        });
    },

    // setsupervisortab2({ commit }, value) {
    //     commit("setsupervisortab2", value);
    // },

    getprevmanualdecan({ commit, state }) {
        commit("setTableLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let sid = state.para1.Sidtab2 || state.para1.Sidtab3;

            let params = {
                Sid: _.cloneDeep(sid),
            };
            // let params = {
            //     Sid: _.cloneDeep(state.para1.Sidtab2),
            // };
            axios
                .post("/get/manualdecantation", params)
                .then((response) => {
                    let details = response.data.prevmanualdecanlist;
                    commit("setprevmanualdec", details);

                    let isTankchartAvl = response.data.isTankchartAvl;
                    commit("setIsTankchartAvl", isTankchartAvl);

                    let DivisonId = response.data.divisonid;
                    commit("setDivisonId", DivisonId);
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
    savemanualdecantation({ commit }, params) {
        commit("setFormLoading2", true);
        let message = "";
        return new Promise((resolve, reject) => {
            axios
                .post("/save/manualdecantation", params)
                .then((response) => {
                    // let details = response.data.dnotedata;
                    message = response.data.message;
                })
                .catch((error) => {
                    commit("setFormLoading2", false);
                    reject(error.resolve.data.message);
                })
                .finally(() => {
                    commit("setFormLoading2", false);
                    resolve(message);
                });
        });
    },
    // saveCompartData({ commit, state }, value) {
    //     commit("setloading", true);
    //     let message = "";
    //     return new Promise((resolve, reject) => {
    //         let params = _.cloneDeep(value);
    //         axios
    //             .post("/save/manualdecan/compartment", params)
    //             .then((response) => {
    //                 message = response.data;
    //             })
    //             .catch((error) => {
    //                 reject(error.response.data.message);
    //             })
    //             .finally(() => {
    //                 commit("setloading", false);
    //                 resolve(message);
    //             });
    //     });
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
    setFormLoading2(state, status) {
        state.formLoading2 = status;
    },
    setTableLoading(state, status) {
        state.tableLoading = status;
    },
    setSiteId(state, value) {
        state.para.Site_Id = value;
    },
    setsite(state, items) {
        state.site = items;
        if (state.User !== null) {
            if (state.User.Role_Id == 4 && state.site.length == 1) {
                // state.para.Site_Id = state.site[0].Site_Id;
                state.isManual = state.site[0].isManual;
            }
        }
    },
    setstartdecantation(state, items) {
        state.startdecantationdata = items;
    },
    //MANUAL START
    setsitetab2(state, items) {
        state.sitetab2 = items;
        if (state.User !== null) {
            if (state.User.Role_Id == 4 && state.sitetab2.length == 1) {
                // state.para1.Site_Idtab2 = state.sitetab2[0].Site_Id;
                // state.para1.Sidtab2 = state.sitetab2[0].Sid;
                state.isManual = state.sitetab2[0].isManual;
            }
        }
    },
    setSiteIdtab2(state, value) {
        if (value != null) {
            state.para1.Site_Idtab2 = value.Site_Id;
            state.para1.Sidtab2 = value.Sid;
        } else {
            state.para1.Site_Idtab2 = null;
            state.para1.Sidtab2 = null;
        }
    },
    setSdatetab2(state, value) {
        state.para1.Start_Datetab2 = value;
    },
    setshiftlisttab2(state, list) {
        state.shiftlisttab2 = list;
    },
    setShiftIdtab2(state, value) {
        state.para1.Shift_Idtab2 = value;
    },
    settanklisttab2(state, items) {
        state.tanklisttab2 = items;
    },
    setTanktab2(state, value) {
        if (value != null) {
            state.para1.Tank_Notab2 = value.Tank_No;
            state.para1.Tank_Nametab2 = value.Tank_Name;
            state.para1.Product_Notab2 = value.Product_No;
        } else {
            state.para1.Tank_Notab2 = null;
            state.para1.Tank_Nametab2 = null;
            state.para1.Product_Notab2 = null;
        }
    },
    setdnotetab2(state, items) {
        state.dnotetab2 = items;
    },
    setDnotetab2(state, value) {
        state.para1.Dnote_Notab2 = value;
    },
    setOpendiptab2(state, value) {
        state.para1.Opendiptab2 = value;
    },
    setOpenstocktab2(state, value) {
        state.para1.Openstocktab2 = value;
        var closestock = state.para1.Closestocktab2;
        var openstock = value;
        var netvol = (closestock - openstock).toFixed(2);
        state.para1.Netvoltab2 = netvol;
    },
    setClosediptab2(state, value) {
        state.para1.Closediptab2 = value;
    },
    setClosestocktab2(state, value) {
        state.para1.Closestocktab2 = value;
        var openstock = state.para1.Openstocktab2;
        var closestock = value;
        var netvol = (closestock - openstock).toFixed(2);
        state.para1.Netvoltab2 = netvol;
    },
    setnetvoltab2(state, value) {
        if (
            state.para1.Closestocktab2 == null &&
            state.para1.Closestocktab2 == null
        ) {
            state.para1.Netvoltab2 = null;
        } else {
            state.para1.Netvoltab2 = value;
        }
    },
    //Stock In Site List
    setsitetab3(state, items) {
        state.sitetab3 = items;
    },
    setSiteIdtab3(state, value) {
        if (value != null) {
            state.para1.Site_Idtab3 = value.site_id_to;
            state.para1.Sidtab3 = value.sid_to;
        }
    },
    setdnotedata(state, items) {
        if (items != null) {
            state.para1.Driver_Nametab2 = items[0].Driver_Name;
            state.para1.Truck_Notab2 = items[0].Truck_Number;
            state.para1.Transportertab2 = items[0].Transporter;
            state.para1.Supply_Pointtab2 = items[0].Supply_Point;
        } else {
            state.para1.Driver_Nametab2 = null;
            state.para1.Truck_Notab2 = null;
            state.para1.Transportertab2 = null;
            state.para1.Supply_Pointtab2 = null;
        }
    },
    setprevinvoicesum(state, value) {
        state.para1.PrevInvoiceSum = value;
    },
    setprevmanualdec(state, items) {
        state.prevmanualdecanlist = items;
    },
    setprevinvoicesumtab1(state, value) {
        state.para.PrevInvoiceSumtab1 = value;
    },
    setMaxtankheight(state, value) {
        state.para1.MaxTankHeight = value;
    },
    setIsTankchartAvl(state, value) {
        state.isTankchartAvl = value;
    },
    setDivisonId(state, value) {
        state.DivisonId = value;
    },
    setdiplisttab2(state, items) {
        state.diplisttab2 = items;
    },

    // setsupervisortab2(state, value) {
    //     state.para1.supervisortab2 = value
    // }
};

export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
