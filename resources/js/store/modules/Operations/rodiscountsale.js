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
        site: [],
        shiftlist: [],
        para: {
            Site_Id: null,
            Shift_Id: null,
            Start_Date: StartminDay,
        },
        // if you add new value  in TrxData array please
        // set it in mutation also for reset value
        TrxData: {
            Site_Id: null,
            Product: null,
            Price: null,
            Volume: null,
            Amount: null,
            Attendant: null,
            Shift_Id: null,
            Attendant_Name: null,
            Customer: null,
            Vehicle: null,
            DiscountSlipNo: null,
        },
        productdata: [],
        customerlist: [],
        vehiclelist: [],
        attendantlist: [],
    };
}

const getters = {
    loading: (state) => state.loading,
    isDisable: (state) => state.isDisable,
    para: (state) => state.para,
    site: (state) => state.site,
    shiftlist: (state) => state.shiftlist,
    productdata: (state) => state.productdata,
    attendantlist: (state) => state.attendantlist,
    TrxData: (state) => state.TrxData,
    customerlist: (state) => state.customerlist,
    vehiclelist: (state) => state.vehiclelist,
};

const actions = {
    fetchsitedata({ state, commit, dispatch }) {
        commit("setloading", true);
        return new Promise((resolve, reject) => {
            axios
                //only manual Site list with siteid-name
                .get("/get-manual-sitesforddl")
                .then((response) => {
                    let details = response.data;
                    commit("setsite", details);
                    dispatch("fetchcustomerdata");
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
    //Get Shift List By open time/close time
    updateShiftOptions({ commit, state }) {
        commit("setloading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = {
                Site_Id: _.cloneDeep(state.para.Site_Id),
                Start_Date: _.cloneDeep(state.para.Start_Date),
            };
            // Fetch shift details -
            axios
                .post("/fetch/manual-site/shift", params)
                .then((response) => {
                    let details = response.data.Shiftlist;
                    commit("setshiftlist", details);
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
    //fetch customer(execute this list after sitelist set)
    fetchcustomerdata({ commit, state }) {
        commit("setloading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/get-customerlist")
                .then((response) => {
                    let details = response.data;
                    commit("mutatecustomerlist", details.customerlist);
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
    //fetch product and attendant list(after select customer)
    fetchRequiredDetails({ commit, state }) {
        commit("setloading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            axios
                //only manual Site list with siteid-name
                .get("/get/discount-sale/required-list", {
                    params: {
                        Rocode: state.TrxData.Site_Id,
                        Customerid: state.TrxData.Customer,
                    },
                })
                .then((response) => {
                    let ProductData = response.data.ProductData;
                    let Attendantlist = response.data.AttendantList;
                    commit("mutateproductdata", ProductData);
                    commit("mutateattendantlist", Attendantlist);
                })
                .catch((error) => {
                    message = error.response.data.message;
                    reject(message);
                })
                .finally(() => {
                    commit("setloading", false);
                    resolve(message);
                });
        });
    },
    //save discount manual-trx
    SaveDiscountTrxRecord({ commit, state }) {
        commit("setloading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.TrxData);
            // Save manual-trx
            axios
                .post("/save/discount-manual-trx", params)
                .then((response) => {
                    //for send response to vue page
                    message = response;
                    // let details = response.data.Shiftlist;
                    // commit("setshiftlist", details);
                })
                .catch((error) => {
                    message = error.response;
                    commit("setloading", false);
                    reject(message);
                })
                .finally(() => {
                    commit("setloading", false);
                    resolve(message);
                });
        });
    },
    resetstate({ commit }) {
        commit("resetstate");
    },
    resetTrxData({ commit }) {
        commit("resetTrxData");
    },
    setSiteId({ commit, dispatch }, value) {
        commit("setshiftlist", []);
        commit("resetTrxData");
        commit("setShiftId", null);
        commit("mutatecustomer", null);
        commit("setSiteId", value);
        if (value != null) {
            dispatch("updateShiftOptions");
        }
    },
    setSdate({ commit }, value) {
        commit("setShiftId", null);
        commit("setshiftlist", []);
        commit("setSdate", value);
    },
    setShiftId({ commit }, data) {
        commit("setShiftId", data);
        // commit("resetTrxData");
    },
    //transaciton data
    setproduct({ commit }, data) {
        commit("setprice", null);
        commit("setproduct", data);
    },
    setvolume({ commit }, data) {
        commit("setvolume", data);
    },
    setprice({ commit }, data) {
        commit("setprice", data);
    },
    setamount({ commit }, data) {
        commit("setamount", data);
    },
    setattendant({ commit }, data) {
        commit("setattendant", data);
    },
    setcustomer({ commit, dispatch }, value) {
        commit("mutatevehiclelist", []);
        commit("mutateproductdata", []);
        commit("setprice", null);
        commit("setvolume", null);
        commit("setamount", null);
        commit("mutatevehicle", null);
        commit("setproduct", null);
        commit("mutatecustomer", value);
        if (value != null) {
            dispatch("FetchVehicleByCustomer", value);
            //fetch product,attedant list
            return new Promise((resolve, reject) => {
                dispatch("fetchRequiredDetails")
                    .then((response) => {})
                    .catch((error) => {
                        reject(error);
                    });
            });
        }
    },
    //Get Vehicle by customer
    FetchVehicleByCustomer({ commit }, CustId) {
        commit("setloading", true);
        return new Promise((resolve, reject) => {
            axios
                //fetch vehicle by customer
                .get("/get/vehiclebycustomer/" + CustId)
                .then((response) => {
                    let Vehiclelist = response.data.VehicleList;
                    commit("mutatevehiclelist", Vehiclelist);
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
    setvehicle({ commit }, value) {
        commit("mutatevehicle", value);
    },
    setdiscountslipno({ commit }, value) {
        commit("mutatediscountslipno", value);
    },
};

const mutations = {
    resetstate(state) {
        state = Object.assign(state, initialstate());
    },
    setloading(state, status) {
        state.loading = status;
    },
    mutateproductdata(state, list) {
        state.productdata = list;
    },
    mutateattendantlist(state, list) {
        state.attendantlist = list;
    },
    mutatecustomerlist(state, list) {
        state.customerlist = list;
    },
    mutatevehiclelist(state, list) {
        state.vehiclelist = list;
    },
    setSiteId(state, value) {
        state.para.Site_Id = value;
        //set into trx data array because of vewrify site data
        state.TrxData.Site_Id = value;
    },
    setsite(state, items) {
        state.site = items;
        if (state.User !== null) {
            if (state.User.Role_Id == 4 && state.site.length == 1) {
                state.para.Site_Id = state.site[0].Site_Id;
            }
        }
    },
    setSdate(state, value) {
        state.para.Start_Date = value;
    },
    setshiftlist(state, list) {
        state.shiftlist = list;
    },
    setShiftId(state, value) {
        state.para.Shift_Id = value;
        //set into trx data array because of generate trx date
        state.TrxData.Shift_Id = value;
    },
    setproduct(state, value) {
        if (value == null) {
            state.TrxData.Product = null;
            state.TrxData.Price = null;
        } else {
            // (Calculate Amount according if Volume exist)
            state.TrxData.Product = value.product;
            state.TrxData.Price = value.cust_price;
            if (
                state.TrxData.Volume != null ||
                state.TrxData.Volume != 0 ||
                state.TrxData.Volume != undefined
            ) {
                state.TrxData.Amount =
                    state.TrxData.Volume * state.TrxData.Price;
            }
        }
        // state.TrxData.Price = value != null ? value.Price : null;
        // // set user amount when MOP is CARD (Calculate Volume according)
        // // set user amount (Calculate Amount according)
        // state.TrxData.Amount = null;
        // if (value != 0 && value != null && state.TrxData.Price != 0) {
        //     var Amount = state.TrxData.Volume * state.TrxData.Price;
        //     state.TrxData.Amount = Amount.toFixed(2);
        // }
        // {
        //     state.TrxData.Volume = null;
        //     if (value != 0 && value != null && state.TrxData.Price != 0) {
        //         //set Volume calculate when amount value get
        //         var Volume = state.TrxData.Amount / state.TrxData.Price;
        //         state.TrxData.Volume = Volume.toFixed(2);
        //     }
        // }
    },
    setvolume(state, value) {
        state.TrxData.Volume = value;
        // set user amount when MOP is CREDIT (Calculate Amount according)
        state.TrxData.Amount = null;
        if (
            value != 0 &&
            value != null &&
            state.TrxData.Price != 0 &&
            state.TrxData.Price != null
        ) {
            var Amount = state.TrxData.Volume * state.TrxData.Price;
            state.TrxData.Amount = Amount.toFixed(2);
            // state.TrxData.Amount = state.TrxData.Volume * state.TrxData.Price;
        }
    },
    setprice(state, value) {
        state.TrxData.Price = value;
    },
    setamount(state, value) {
        state.TrxData.Amount = value;
        // set user amount when MOP is CARD and MOBILEPAY (Calculate Volume according)
        if (
            value != 0 &&
            value != null &&
            state.TrxData.Price != 0 &&
            state.TrxData.Price != null
        ) {
            //set Volume calculate when amount value get
            var Volume = value / state.TrxData.Price;
            state.TrxData.Volume = Volume.toFixed(2);
        }
    },
    setattendant(state, value) {
        state.TrxData.Attendant = value.id;
        state.TrxData.Attendant_Name = value.First_Name;
    },
    mutatecustomer(state, value) {
        state.TrxData.Customer = value;
        // state.TrxData.Attendant_Name = value.First_Name;
    },
    mutatevehicle(state, value) {
        state.TrxData.Vehicle = value;
        // state.TrxData.Attendant_Name = value.First_Name;
    },
    mutatediscountslipno(state, value) {
        state.TrxData.DiscountSlipNo = value;
        // state.TrxData.Attendant_Name = value.First_Name;
    },
    //set reset trx data after save
    resetTrxData(state) {
        // state.TrxData.Site_Id = null;
        state.TrxData.Product = null;
        state.TrxData.Price = null;
        state.TrxData.Volume = null;
        state.TrxData.Amount = null;
        state.TrxData.Attendant = null;
        state.TrxData.Attendant_Name = null;
        // state.TrxData.Shift_Id = null;
        state.TrxData.Customer = null;
        state.TrxData.Vehicle = null;
        state.TrxData.DiscountSlipNo = null;
    },
};

export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
