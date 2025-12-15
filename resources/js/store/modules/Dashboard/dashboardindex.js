function initialState() {
    return {
        loading: false,
        Stock: [],
        para: {
            totalsite: 0,
            online: 0,
            offline: 0,
            totalsale: 0,
            Path_Name: null,
            Site_Id: null,
            Incorporationimage: null,
            Identificationimage: null,
            Addressimage: null,
            Activitiesimage: null,
            Bankimage: null,
        },
        lastweektxns: [],
        lastweekorder: [],
        nozzletankcount: [],
        todaytransaction: [],
        topSites: [],
        OrderNotifications: [],
        totalsell: [],
        depomastercount: [],
        buckettxncount: [],
        monthwisesale: [],
        pagelist: [],
        pagelistcheck: [],
        Myfavpage: [],
        TotalorderCount: {},
        vehiclebyorder: {},
        monthbyorder: {},
        accumsales: [],
        site: [],
        reportdata: [],
        CustomerData: {
            Total_Order: 0,
            Complete_Amount: 0,
            Pending_Amount: 0,
            CustAvaBal: 0,
        },
        AuthorisedData: {
            Total_Order: 0,
            Complete_Amount: 0,
            Pending_Amount: 0,
            CustAvaBal: 0,
        },
        colorArray: [
            "#63b598",
            "#ce7d78",
            "#ea9e70",
            "#a48a9e",
            "#c6e1e8",
            "#648177",
            "#0d5ac1",
            "#f205e6",
            "#1c0365",
            "#14a9ad",
            "#4ca2f9",
            "#a4e43f",
            "#d298e2",
            "#6119d0",
            "#d2737d",
            "#c0a43c",
            "#f2510e",
            "#651be6",
            "#79806e",
            "#61da5e",
            "#cd2f00",
            "#9348af",
            "#01ac53",
            "#c5a4fb",
            "#996635",
            "#b11573",
            "#4bb473",
            "#75d89e",
            "#2f3f94",
            "#2f7b99",
            "#da967d",
            "#34891f",
            "#b0d87b",
            "#ca4751",
            "#7e50a8",
            "#c4d647",
            "#e0eeb8",
            "#11dec1",
            "#289812",
            "#566ca0",
            "#ffdbe1",
            "#2f1179",
            "#935b6d",
            "#916988",
            "#513d98",
            "#aead3a",
            "#9e6d71",
            "#4b5bdc",
            "#0cd36d",
            "#250662",
            "#cb5bea",
            "#228916",
            "#ac3e1b",
            "#df514a",
            "#539397",
            "#880977",
            "#f697c1",
            "#ba96ce",
            "#679c9d",
            "#c6c42c",
            "#5d2c52",
            "#48b41b",
            "#e1cf3b",
            "#5be4f0",
            "#57c4d8",
            "#a4d17a",
            "#225b8",
            "#be608b",
            "#96b00c",
            "#088baf",
            "#f158bf",
            "#e145ba",
            "#ee91e3",
            "#05d371",
            "#5426e0",
            "#4834d0",
            "#802234",
            "#6749e8",
            "#0971f0",
            "#8fb413",
            "#b2b4f0",
            "#c3c89d",
            "#c9a941",
            "#41d158",
            "#fb21a3",
            "#51aed9",
            "#5bb32d",
            "#807fb",
            "#21538e",
            "#89d534",
            "#d36647",
            "#7fb411",
            "#0023b8",
            "#3b8c2a",
            "#986b53",
            "#f50422",
            "#983f7a",
            "#ea24a3",
            "#79352c",
            "#521250",
            "#c79ed2",
            "#d6dd92",
            "#e33e52",
            "#b2be57",
            "#fa06ec",
            "#1bb699",
            "#6b2e5f",
            "#64820f",
            "#1c271",
            "#21538e",
            "#89d534",
            "#d36647",
            "#7fb411",
            "#0023b8",
            "#3b8c2a",
            "#986b53",
            "#f50422",
            "#983f7a",
            "#ea24a3",
            "#79352c",
            "#521250",
            "#c79ed2",
            "#d6dd92",
            "#e33e52",
            "#b2be57",
            "#fa06ec",
            "#1bb699",
            "#6b2e5f",
            "#64820f",
            "#1c271",
            "#9cb64a",
            "#996c48",
            "#9ab9b7",
            "#06e052",
            "#e3a481",
            "#0eb621",
            "#fc458e",
            "#b2db15",
            "#aa226d",
            "#792ed8",
            "#73872a",
            "#520d3a",
            "#cefcb8",
            "#a5b3d9",
            "#7d1d85",
            "#c4fd57",
            "#f1ae16",
            "#8fe22a",
            "#ef6e3c",
            "#243eeb",
            "#1dc18",
            "#dd93fd",
            "#3f8473",
            "#e7dbce",
            "#421f79",
            "#7a3d93",
            "#635f6d",
            "#93f2d7",
            "#9b5c2a",
            "#15b9ee",
            "#0f5997",
            "#409188",
            "#911e20",
            "#1350ce",
            "#10e5b1",
            "#fff4d7",
            "#cb2582",
            "#ce00be",
            "#32d5d6",
            "#17232",
            "#608572",
            "#c79bc2",
            "#00f87c",
            "#77772a",
            "#6995ba",
            "#fc6b57",
            "#f07815",
            "#8fd883",
            "#060e27",
            "#96e591",
            "#21d52e",
            "#d00043",
            "#b47162",
            "#1ec227",
            "#4f0f6f",
            "#1d1d58",
            "#947002",
            "#bde052",
            "#e08c56",
            "#28fcfd",
            "#bb09b",
            "#36486a",
            "#d02e29",
            "#1ae6db",
            "#3e464c",
            "#a84a8f",
            "#911e7e",
            "#3f16d9",
            "#0f525f",
            "#ac7c0a",
            "#b4c086",
            "#c9d730",
            "#30cc49",
            "#3d6751",
            "#fb4c03",
            "#640fc1",
            "#62c03e",
            "#d3493a",
            "#88aa0b",
            "#406df9",
            "#615af0",
            "#4be47",
            "#2a3434",
            "#4a543f",
            "#79bca0",
            "#a8b8d4",
            "#00efd4",
            "#7ad236",
            "#7260d8",
            "#1deaa7",
            "#06f43a",
            "#823c59",
            "#e3d94c",
            "#dc1c06",
            "#f53b2a",
            "#b46238",
            "#2dfff6",
            "#a82b89",
            "#1a8011",
            "#436a9f",
            "#1a806a",
            "#4cf09d",
            "#c188a2",
            "#67eb4b",
            "#b308d3",
            "#fc7e41",
            "#af3101",
            "#ff065",
            "#71b1f4",
            "#a2f8a5",
            "#e23dd0",
            "#d3486d",
            "#00f7f9",
            "#474893",
            "#3cec35",
            "#1c65cb",
            "#5d1d0c",
            "#2d7d2a",
            "#ff3420",
            "#5cdd87",
            "#a259a4",
            "#e4ac44",
            "#1bede6",
            "#8798a4",
            "#d7790f",
            "#b2c24f",
            "#de73c2",
            "#d70a9c",
            "#25b67",
            "#88e9b8",
            "#c2b0e2",
            "#86e98f",
            "#ae90e2",
            "#1a806b",
            "#436a9e",
            "#0ec0ff",
            "#f812b3",
            "#b17fc9",
            "#8d6c2f",
            "#d3277a",
            "#2ca1ae",
            "#9685eb",
            "#8a96c6",
            "#dba2e6",
            "#76fc1b",
            "#608fa4",
            "#20f6ba",
            "#07d7f6",
            "#dce77a",
            "#77ecca",
        ],
    };
}
const getters = {
    loading: (state) => state.loading,
    colorArray: (state) => state.colorArray,
    Stock: (state) => state.Stock,
    para: (state) => state.para,
    lastweektxns: (state) => state.lastweektxns,
    lastweekorder: (state) => state.lastweekorder,
    nozzletankcount: (state) => state.nozzletankcount,
    TotalorderCount: (state) => state.TotalorderCount,
    vehiclebyorder: (state) => state.vehiclebyorder,
    monthbyorder: (state) => state.monthbyorder,
    todaytransaction: (state) => state.todaytransaction,
    topSites: (state) => state.topSites,
    OrderNotifications: (state) => state.OrderNotifications,
    totalsell: (state) => state.totalsell,
    pagelist: (state) => state.pagelist,
    Myfavpage: (state) => state.Myfavpage,
    depomastercount: (state) => state.depomastercount,
    buckettxncount: (state) => state.buckettxncount,
    monthwisesale: (state) => state.monthwisesale,
    CustomerData: (state) => state.CustomerData,
    AuthorisedData: (state) => state.AuthorisedData,
    accumsales: (state) => state.accumsales,
    site: (state) => state.site,
    reportdata: (state) => state.reportdata,
};

const actions = {
    fetchsitedata({ commit }) {
        commit("setloading", true);
        return new Promise((resolve, reject) => {
            axios
                //Site lsit with siteid-name
                .get("/get-sitesforddl")
                .then((response) => {
                    let details = response.data;
                    commit("Setsite", details);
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

    fatchData({ commit }) {
        return new Promise((resolve, reject) => {
            axios
                .get("/analytics/summary")
                .then((response) => {
                    let details = response.data;
                    commit("SetOnline", details.countdata.online);
                    commit("SetOffline", details.countdata.offline);
                    commit("SetTotalSite", details.countdata.totalsite);
                    commit("SetTransactionSum", details.countdata.totalsale);
                    commit("SetlastdayStock", details.lastdaystock);
                    commit("SetLastWeektrns", details.lastweektxns);
                    commit("SetLastWeekOrder", details.lastweekorder);
                    commit("Setnozzletankcount", details.nozzletankcount);
                    commit("Setdepomastercount", details.depomasterarray);
                    commit("Setbuckettxncount", details.bucketTxns);
                    commit("Setmonthwisesale", details.monthwisesale);
                    commit("Setcustordercount", details.CustOrderCount);
                    commit(
                        "SetAuthorisedOrderCount",
                        details.AuthorisedOrderCount
                    );
                    commit("SetPageList", details.pagelist);
                    const Myfavpage = details.Myfavpage;
                    if (typeof Myfavpage.fav_page === "string") {
                        Myfavpage.fav_page = JSON.parse(Myfavpage.fav_page);
                    }
                    commit("SetMyfavpage", Myfavpage);
                    // todaytransaction Chart
                    commit("Settodaytrans", details.todaytransaction);
                    commit("SettopSites", details.topSites);
                    commit("SetOrderNotifications", details.OrderNotifications);
                    commit("Settotalsell", details.totalsell);
                    // TotalorderCount Chart
                    commit("SetTotalorderCount", details.TotalorderCount);
                    commit("Setvehiclebyorder", details.vehiclebyorder);
                    commit("Setmonthbyorder", details.monthbyorder);
                    commit("Setaccumsales", details.accumsales);
                })
                .catch((error) => {
                    if (error.response && error.response.status == 401) {
                        // session timed out | not authenticated
                        window.location.href = "/login"; // redirect to login page
                    } else {
                        reject(error);
                    }
                })
                .finally(() => {
                    resolve();
                });
        });
    },
    txnbargraph({ state }) {
        let interval = [];
        let data = [];
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.lastweektxns);
            // if (params.length > 0) {
            if (params.Volume.length > 0) {
                for (var index in params.Volume) {
                    data.push(params.Volume[index]);
                }
            }
            if (params.Date.length > 0) {
                for (var index in params.Date) {
                    interval.push(params.Date[index]);
                }
            }
            // }
            let color = "#a48a9e";
            let details = {
                interval,
                data,
                color,
            };
            resolve(details);
        });
    },
    orderbargraph({ state }) {
        return new Promise((resolve, reject) => {
            const params = _.cloneDeep(state.lastweekorder);
            const datesSet = new Set();
            const dieselDataMap = {};
            const petrolDataMap = {};

            params.forEach((item) => {
                const date = item.date;
                const product = item.Product_Name;
                const volume = parseFloat(item.TotalVolume);
                const amount = parseFloat(item.TotalAmount);
                datesSet.add(date);

                if (product === "Diesel") {
                    dieselDataMap[date] = { volume, amount };
                } else if (product === "Petrol") {
                    petrolDataMap[date] = { volume, amount };
                }
            });

            const sortedDates = Array.from(datesSet).sort();
            const dieselData = sortedDates.map(
                (date) => dieselDataMap[date] || { volume: 0, amount: 0 }
            );
            const petrolData = sortedDates.map(
                (date) => petrolDataMap[date] || { volume: 0, amount: 0 }
            );

            resolve({
                labels: sortedDates,
                diesel: dieselData,
                petrol: petrolData,
            });
        });
    },
    stockgraph({ state }) {
        let interval = [];
        let data = [];
        let lable = [];
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.Stock);
            Object.keys(params).forEach((key) => {
                lable = params[key];
                interval.push(key);
                data.push(params[key]);
            });
            let color = _.cloneDeep(state.colorArray);
            color = color.splice(data.length);
            let details = {
                interval,
                data,
                color,
            };
            resolve(details);
        });
    },
    nozzletankcountgraph({ state }) {
        let interval = [];
        let data = [];
        let lable = [];
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.nozzletankcount);
            Object.keys(params).forEach((key) => {
                lable = params[key];
                interval.push(key);
                data.push(params[key]);
            });
            let color = _.cloneDeep(state.colorArray);
            color = color.splice(data.length);
            let details = {
                interval,
                data,
                color,
            };
            resolve(details);
        });
    },
    depomastercountgraph({ state }) {
        let interval = [];
        let data = [];
        let lable = [];
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.depomastercount);
            Object.keys(params).forEach((key) => {
                lable = params[key];
                interval.push(key);
                data.push(params[key]);
            });
            let color = _.cloneDeep(state.colorArray);
            color = color.splice(data.length);
            let details = {
                interval,
                data,
                color,
            };
            resolve(details);
        });
    },
    transactionbucket({ state }) {
        let interval = [];
        let data = [];
        let lable = [];
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.buckettxncount);
            Object.keys(params).forEach((key) => {
                lable = params[key];
                interval.push(key);
                data.push(params[key]);
            });
            let color = _.cloneDeep(state.colorArray);
            color = color.splice(data.length);
            let details = {
                interval,
                data,
                color,
            };
            resolve(details);
        });
    },
    monthwisesalebargraph({ state }) {
        let interval = [];
        let data = [];
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.monthwisesale);
            // if (params.length > 0) {
            if (Array.isArray(params.Volume) && params.Volume.length > 0) {
                for (var index in params.Volume) {
                    data.push(params.Volume[index]);
                }
            }
            if (Array.isArray(params.Month) && params.Month.length > 0) {
                for (var index in params.Month) {
                    interval.push(params.Month[index]);
                }
            }
            // }
            let color = "#c6e1e8";
            let details = {
                interval,
                data,
                color,
            };
            resolve(details);
        });
    },
    Vehiclebyordergraph({ state }) {
        return new Promise((resolve, reject) => {
            try {
                let interval = []; // X-axis labels (Vehicle_No)
                let dieselData = []; // Data for Diesel
                let petrolData = []; // Data for Petrol
                let params = _.cloneDeep(state.vehiclebyorder);

                if (Array.isArray(params) && params.length > 0) {
                    // Group data by Vehicle_No
                    let groupedData = {};
                    params.forEach((item) => {
                        if (!groupedData[item.Vehicle_No]) {
                            groupedData[item.Vehicle_No] = {
                                Diesel: 0,
                                Petrol: 0,
                            };
                        }
                        if (item.Product_Name === "Diesel") {
                            groupedData[item.Vehicle_No].Diesel = parseFloat(
                                item.TotalVolume
                            );
                        } else if (item.Product_Name === "Petrol") {
                            groupedData[item.Vehicle_No].Petrol = parseFloat(
                                item.TotalVolume
                            );
                        }
                    });

                    // Populate interval and data arrays
                    for (let vehicleNo in groupedData) {
                        interval.push(vehicleNo);
                        dieselData.push(groupedData[vehicleNo].Diesel);
                        petrolData.push(groupedData[vehicleNo].Petrol);
                    }
                }

                let details = {
                    labels: interval, // X-axis labels (Vehicle_No)
                    datasets: [
                        {
                            label: "Diesel",
                            backgroundColor: "#42A5F5",
                            data: dieselData, // Data for Diesel
                        },
                        {
                            label: "Petrol",
                            backgroundColor: "#FFA726",
                            data: petrolData, // Data for Petrol
                        },
                    ],
                };

                resolve(details);
            } catch (error) {
                reject(error);
            }
        });
    },
    Monthbyordergraph({ state }) {
        return new Promise((resolve, reject) => {
            try {
                let interval = []; // X-axis labels (MonthYear)
                let dieselData = []; // Data for Diesel
                let petrolData = []; // Data for Petrol
                let params = _.cloneDeep(state.monthbyorder);

                if (Array.isArray(params) && params.length > 0) {
                    // Group data by MonthYear
                    let groupedData = {};
                    params.forEach((item) => {
                        const monthYear = item.MonthYear || "Unknown Month"; // Fallback for missing MonthYear
                        if (!groupedData[monthYear]) {
                            groupedData[monthYear] = {
                                Diesel: 0,
                                Petrol: 0,
                            };
                        }
                        // Accumulate data for Diesel or Petrol
                        if (item.Product_Name === "Diesel") {
                            groupedData[monthYear].Diesel =
                                parseFloat(item.TotalVolume) || 0;
                        } else if (item.Product_Name === "Petrol") {
                            groupedData[monthYear].Petrol =
                                parseFloat(item.TotalVolume) || 0;
                        }
                    });

                    // Populate interval and data arrays
                    for (let monthYear in groupedData) {
                        interval.push(monthYear); // X-axis labels
                        dieselData.push(groupedData[monthYear].Diesel); // Diesel volumes
                        petrolData.push(groupedData[monthYear].Petrol); // Petrol volumes
                    }
                }

                let details = {
                    labels: interval, // X-axis labels (MonthYear)
                    datasets: [
                        {
                            label: "Diesel Volume",
                            backgroundColor: "#21888b", // Color for Diesel
                            data: dieselData, // Data for Diesel
                        },
                        {
                            label: "Petrol Volume",
                            backgroundColor: "#efbf05", // Color for Petrol
                            data: petrolData, // Data for Petrol
                        },
                    ],
                };

                resolve(details);
            } catch (error) {
                reject(error);
            }
        });
    },

    //create fav_page
    createdata({ commit, state }, items) {
        commit("setloading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.para);
            axios
                .post("/fav/page/create", items)
                .then((response) => {
                    const Myfavpage = response.data.Myfavpage;
                    if (typeof Myfavpage.fav_page === "string") {
                        Myfavpage.fav_page = JSON.parse(Myfavpage.fav_page);
                    }
                    commit("SetMyfavpage", Myfavpage);
                    message = response.data;
                })
                .catch((error) => {
                    reject(error.response.data.message);
                })
                .finally(() => {
                    commit("setloading", false);
                    resolve(message);
                });
        });
    },
    deletefav({ commit }, params) {
        commit("setloading", true);
        let data = "";
        return new Promise((resolve, reject) => {
            axios
                .post("/fav/page/delete", params.fev)
                .then((response) => {
                    commit("removeFavPage", params.index);
                    data = response.data;
                })
                .catch((error) => {
                    let err = response.data.message;
                    reject(err);
                })
                .finally(() => {
                    commit("setloading", false);
                    resolve(data);
                });
        });
    },
    Disableoption({ commit }, temp) {
        const { page, fav } = temp;
        if (!page) {
            console.error("Page is undefined", { page });
            return;
        }
        // If `fav` is null, set all `pageItem.disabled` to `false`
        if (!fav || fav.length === 0) {
            page.forEach((pageItem) => {
                pageItem.disabled = true;
            });
            return;
        }
        // Otherwise, proceed with the comparison logic
        page.forEach((pageItem) => {
            const isDisabled = fav.some(
                (favItem) => favItem.category.Menu_Name === pageItem.Menu_Name
            );
            pageItem.disabled = !isDisabled; // Set `disabled` based on the comparison
        });
    },
    setpagepath({ commit }, value) {
        commit("mutatepagePath", value);
    },
    setSiteId({ commit, dispatch }, value) {
        commit("Setsite_Id", value);
        dispatch("ddlchangeshift");
    },
    ddlchangeshift({ commit, state }) {
        // get Shift data by Date and site_id-
        commit("setloading", true);
        let params = _.cloneDeep(state.para);
        var data = {
            Site_Id: params.Site_Id,
        };
        axios
            .post("/productsummary/summarydata/", data)
            .then((response) => {
                let details = response.data;
                commit("setsummarylist", details);
                let jsonExcel = [];
            })
            .catch((error) => {})
            .finally(() => {
                commit("setloading", false);
            });
    },
    setIncorporationimage({ commit }, value) {
        commit("setIncorporationimage", value);
    },
    setIdentificationimage({ commit }, value) {
        commit("setIdentificationimage", value);
    },
    setAddressimage({ commit }, value) {
        commit("setAddressimage", value);
    },
    setActivitiesimage({ commit }, value) {
        commit("setActivitiesimage", value);
    },
    setBankimage({ commit }, value) {
        commit("setBankimage", value);
    },

    uploaddocument({ commit, state }) {
        commit("setloading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            const config = {
                headers: { "content-type": "multipart/form-data" },
            };
            let formData = new FormData();
            const params = _.cloneDeep(state.para);

            if (params.Incorporationimage) {
                Array.from(params.Incorporationimage).forEach((file, i) => {
                    formData.append(`Incorporationimage[${i}]`, file);
                });
            }
            if (params.Identificationimage) {
                Array.from(params.Identificationimage).forEach((file, i) => {
                    formData.append(`Identificationimage[${i}]`, file);
                });
            }
            if (params.Addressimage) {
                Array.from(params.Addressimage).forEach((file, i) => {
                    formData.append(`Addressimage[${i}]`, file);
                });
            }
            if (params.Activitiesimage) {
                Array.from(params.Activitiesimage).forEach((file, i) => {
                    formData.append(`Activitiesimage[${i}]`, file);
                });
            }
            if (params.Bankimage) {
                Array.from(params.Bankimage).forEach((file, i) => {
                    formData.append(`Bankimage[${i}]`, file);
                });
            }

            axios
                .post("/registration/upload/document", formData, config)
                .then((response) => {
                    message = response.data;
                })
                .catch((error) => {
                    reject(error.response.data.message);
                })
                .finally(() => {
                    commit("setloading", false);
                    resolve(message);
                });
        });
    },
    resetState() {},
};

const mutations = {
    resetState(state) {
        state = Object.assign(state, initialState());
    },
    setloading(state, status) {
        state.loading = status;
    },
    removeFavPage(state, index) {
        state.Myfavpage.fav_page.splice(index, 1);
    },
    SetTotalSite(state, values) {
        state.para.totalsite = values;
    },
    SetOnline(state, values) {
        state.para.online = values;
    },
    SetOffline(state, values) {
        state.para.offline = values;
    },
    SetTransactionSum(state, value) {
        state.para.totalsale = value;
    },
    SetlastdayStock(state, items) {
        state.Stock = items;
    },
    SetLastWeektrns(state, items) {
        state.lastweektxns = items;
    },
    SetLastWeekOrder(state, items) {
        state.lastweekorder = items;
    },
    Setnozzletankcount(state, items) {
        state.nozzletankcount = items;
    },
    SetTotalorderCount(state, items) {
        state.TotalorderCount = items;
    },
    Setvehiclebyorder(state, items) {
        state.vehiclebyorder = items;
    },
    Setmonthbyorder(state, items) {
        state.monthbyorder = items;
    },
    Settodaytrans(state, items) {
        state.todaytransaction = items;
    },
    SettopSites(state, items) {
        state.topSites = items;
    },
    SetOrderNotifications(state, items) {
        state.OrderNotifications = items;
    },
    Settotalsell(state, items) {
        state.totalsell = items;
    },
    SetPageList(state, items) {
        state.pagelist = items;
        state.pagelistcheck = items;
    },
    SetMyfavpage(state, items) {
        state.Myfavpage = items;
    },
    Setdepomastercount(state, items) {
        state.depomastercount = items;
    },
    Setbuckettxncount(state, items) {
        state.buckettxncount = items;
    },
    Setmonthwisesale(state, items) {
        state.monthwisesale = items;
    },
    Setcustordercount(state, items) {
        state.CustomerData.Total_Order = items.Total_Order;
        state.CustomerData.Complete_Amount = items.Complete_Amount;
        state.CustomerData.Pending_Amount = items.Pending_Amount;
        state.CustomerData.CustAvaBal = items.CustAvaBal;
        state.CustomerData.CustPaycur = items.CustPaycur;
    },
    SetAuthorisedOrderCount(state, items) {
        state.AuthorisedData.Total_Order = items.Total_Order;
        state.AuthorisedData.Complete_Amount = items.Complete_Amount;
        state.AuthorisedData.Pending_Amount = items.Pending_Amount;
        state.AuthorisedData.CustAvaBal = items.CustAvaBal;
    },
    mutatepagePath(state, value) {
        state.para.Path_Name = value;
    },
    Setsite(state, items) {
        state.site = items;
    },
    Setsite_Id(state, items) {
        state.para.Site_Id = items;
    },
    Setaccumsales(state, items) {
        const header = {
            Site_Id: "\u00A0",
            accume_sale_diesel: "Diesel",
            accume_sale_petrol: "Petrol",
            total_sales: "Total Sales",
        };
        items.unshift(header);
        state.accumsales = items;
    },
    setsummarylist(state, list) {
        const header = {
            Data: "\u00A0",
            Petrol: "Petrol",
            Diesel: "Diesel",
        };
        list.unshift(header);
        state.reportdata = list;
    },
    setIncorporationimage(state, value) {
        state.para.Incorporationimage = value;
    },
    setIdentificationimage(state, value) {
        state.para.Identificationimage = value;
    },
    setAddressimage(state, value) {
        state.para.Addressimage = value;
    },
    setActivitiesimage(state, value) {
        state.para.Activitiesimage = value;
    },
    setBankimage(state, value) {
        state.para.Bankimage = value;
    },
};
export default {
    namespaced: true,
    state: initialState,
    getters,
    actions,
    mutations,
};
