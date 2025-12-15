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
        tableLoading: false,
        isDisable: true,
        site: [],
        shiftlist: [],
        recordlist: [],
        trxlist: [],
        FilteredAttendant: [],
        para: {
            Sid: null, //it will be use in Decandation page when Shift flow goes
            Site_Id: null,
            Shift_Id: null,
            Start_Date: StartminDay,
            Isorderbyapi: null,
        },
        // if you add new value  in TrxData array please
        // set it in mutation also for reset value
        TrxData: {
            Site_Id: null,
            Product: null,
            Price: null,
            Volume: null,
            Amount: null,
            MOP: "CARD", //default set
            Attendant: null,
            Order_No: null,
            Receipt: null,
            Machine_Type: null,
            MobilePay_Machine_Type: null,
            OTP: null,
            Odometer: null,
            Shift_Id: null,
            IsOrderVerify: 0,
            OrderDetails: [],
            Order_Qty: null,
            Vehicle_No: null,
            Driver_Name: null,
            Attendant_Name: null,
            Kazan_Machine_Type: null,
            Cust_Price: null, // it is for only for order trx (for calculate amount)
        },
        // OrderDetails: [],
        TrxDifflist: [],
        productlist: [],
        attendantlist: [],
        shiftdatelist: [],
        MOPlist: [
            {
                Mop_Type: "CREDIT",
            },
            {
                Mop_Type: "CARD",
            },
            {
                Mop_Type: "MOBILEPAY",
            },
            {
                Mop_Type: "KAZANG",
            },
            // {
            //     Mop_Type: "CASH",
            // },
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
                Machine_Type: "BOK",
            },
            {
                Machine_Type: "BCI",
            },
            {
                Machine_Type: "BIM",
            },
            {
                Machine_Type: "ABSA",
            },
            {
                Machine_Type: "ZANACO",
            },
        ],
        MobilepayMachinelist: [
            {
                MobilePayMachine_Type: "MTN MOMO",
            },
        ],
        KazanMachinelist: [
            {
                KazanMachine_Type: "CASH",
            },
            {
                KazanMachine_Type: "CARD",
            },
        ],
    };
}

const getters = {
    loading: (state) => state.loading,
    formLoading: (state) => state.formLoading,
    tableLoading: (state) => state.tableLoading,
    isDisable: (state) => state.isDisable,
    para: (state) => state.para,
    site: (state) => state.site,
    shiftlist: (state) => state.shiftlist,
    recordlist: (state) => state.recordlist,
    trxlist: (state) => state.trxlist,
    productlist: (state) => state.productlist,
    attendantlist: (state) => state.attendantlist,
    shiftdatelist: (state) => state.shiftdatelist,
    MOPlist: (state) => state.MOPlist,
    Machinelist: (state) => state.Machinelist,
    MobilepayMachinelist: (state) => state.MobilepayMachinelist,
    KazanMachinelist: (state) => state.KazanMachinelist,
    TrxData: (state) => state.TrxData,
    // OrderDetails: (state) => state.OrderDetails,
    TrxDifflist: (state) => state.TrxDifflist,
    FilteredAttendant: (state) => state.FilteredAttendant,
};

const actions = {
    fetchsitedata({ state, commit, dispatch }) {
        commit("setFormLoading", true);
        var details = "";
        return new Promise((resolve, reject) => {
            axios
                //only manual Site list with siteid-name
                .get("/get-manual-sitesforddl")
                .then((response) => {
                    details = response.data;
                    commit("setsite", details);
                    if (state.User.Role_Id == 4 && state.site.length == 1) {
                        dispatch("fetchRequiredDetails", state.para);
                        dispatch("updateShiftOptions"); //New added Because of Site user colud not get current shift automatically(14052025)
                    }
                })
                .catch((error) => {
                    let err = error.response.data.message;
                    reject(err);
                })
                .finally(() => {
                    commit("setFormLoading", false);
                    resolve(details);
                });
        });
    },
    //fetch product and attendant list(after select site)
    fetchRequiredDetails({ commit }, params) {
        commit("setloading", true);
        return new Promise((resolve, reject) => {
            axios
                //only manual Site list with siteid-name
                .post("/get/manual-sale/required-list", params)
                .then((response) => {
                    let Productlist = response.data.ProductList;
                    let Attendantlist = response.data.AttendantList;
                    let FilteredAttendant = response.data.FilteredAttendant;
                    commit("mutateproductlist", Productlist);
                    commit("mutatefilterattandant", FilteredAttendant);
                    commit("mutateattendantlist", Attendantlist);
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
    //this function is working but we are just disable table but details are working on its length..(Not in use)from(22102024)
    FetchManualShiftData({ commit, state }) {
        commit("setloading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.para);
            // Fetch shift details from trx -
            axios
                .post("/get/manual-sale/shift-details", params)
                .then((response) => {
                    let details = response.data.ShiftRow;
                    commit("setrecordlist", details);
                    //set isverify 0 when fetch new record
                    commit("setIsOrderVerify", 0);
                    if (state.para.Shift_Id != null) {
                        if (state.para.Shift_Id.Status === 1) {
                            //Call This Funtion When Shift is Closed(Get Trx Difference Of Card and Credit For Cash Vol save)
                            // dispatch("FetchTrxDifferenceForCash", params);
                        }
                    }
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
    //Call This Funtion When Shift is Closed(Get Trx Difference Of Card and Credit For Cash Vol save)
    FetchTrxDifferenceForCash({ commit, state }) {
        commit("setloading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.para);
            // Fetch shift details from trx -
            axios
                .post("/get/manual-sale/trx-difference", params)
                .then((response) => {
                    let TrxDiff = response.data.TrxCashDiff;
                    commit("setTrxDifflist", TrxDiff);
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
    //Get Shift List By open time/close time
    updateShiftOptions({ commit, state }) {
        commit("setFormLoading", true);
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
                    let details = response.data;
                    commit("setshiftlist", details.Shiftlist);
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
    //verify order no
    VerifyOrderNo({ commit, state }) {
        commit("setTableLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.TrxData);
            // Fetch shift details -
            axios
                .post("/get/manual-trx/verify-orderno", params)
                .then((response) => {
                    message = response;
                    let details = response.data.isOrderVerify;
                    //get oreder array from get api of KaranLive
                    let orderdetails = response.data.GetOrder;
                    commit("setIsOrder", orderdetails);
                    commit("setIsOrderVerify", details);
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
    //save manual-trx
    SaveTrxRecord({ commit, state }) {
        commit("setTableLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.TrxData);
            // Save manual-trx
            axios
                .post("/save/manual-trx", params)
                .then((response) => {
                    //for send response to vue page
                    message = response;
                    // let details = response.data.Shiftlist;
                    // commit("setshiftlist", details);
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
    resetstate({ commit }) {
        commit("resetstate");
    },
    resetTrxData({ commit }) {
        commit("resetTrxData");
    },
    setSiteId({ commit, dispatch }, value) {
        commit("setTrxDifflist", []);
        commit("setrecordlist", []);
        commit("setshiftlist", []);
        commit("mutatetrxlist", []);
        commit("mutateproductlist", []);
        commit("mutateattendantlist", []);
        commit("resetTrxData");
        commit("setShiftId", null);
        commit("setSiteId", value);
        if (value != null) {
            dispatch("updateShiftOptions");
            //fetch product,attedant list (Temp close)(20022025) (because we need to filter attandant according to selected in shift)
            // dispatch("fetchRequiredDetails", value);
        }
    },
    setSdate({ commit, state }, value) {
        commit("setShiftId", null);
        commit("setrecordlist", []);
        commit("setshiftlist", []);
        commit("mutatetrxlist", []);
        //user can not select any dates which is not allow to them so validate this
        const disableDate = state.shiftdatelist.includes(value);
        if (disableDate) {
            commit("setSdate", value);
        }
    },
    setShiftId({ commit, state, dispatch }, data) {
        commit("setTrxDifflist", []);
        commit("setShiftId", data);
        commit("setrecordlist", []);
        commit("mutatetrxlist", []);
        commit("resetTrxData");
        //set isverify 0 when fetch new record
        commit("setIsOrderVerify", 0);
        if (state.para.Shift_Id != null) {
            //For fetch selective attendant who is selected for shift
            dispatch("fetchRequiredDetails", state.para);

            var SetMOP = state.para.Shift_Id.Status !== 1 ? "CARD" : "CARD";
            commit("setmop", SetMOP);
        }
        if (data != null) {
            dispatch("ddlfetchtrnsactionlist");
        }
    },
    //fetch trx list which have been done between selected Shift
    ddlfetchtrnsactionlist({ commit, state }) {
        let message = "";
        commit("setTableLoading", true);
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.para);
            axios
                //only manual site shift trx list fetch
                .post("/get/manual-sale/trx-list", params)
                .then((response) => {
                    let Trxlist = response.data.Trxlist;
                    commit("mutatetrxlist", Trxlist);
                })
                .catch((error) => {
                    let err = error.response.data.message;
                    reject(err);
                })
                .finally(() => {
                    commit("setTableLoading", false);
                    resolve(message);
                });
        });
    },
    //find selected Sites shift Dates
    FindShiftDates({ commit, state }, Rocode) {
        let ShiftDateList = "";
        commit("setloading", true);
        return new Promise((resolve, reject) => {
            axios
                //only manual Site list with siteid-name
                .get("/get/manual-sale/shiftdates-list/" + Rocode)
                .then((response) => {
                    ShiftDateList = response.data.ShiftDateList;
                    commit("mutateshiftdatelist", ShiftDateList);
                })
                .catch((error) => {
                    let err = error.response.data.message;
                    reject(err);
                })
                .finally(() => {
                    commit("setloading", false);
                    resolve(ShiftDateList);
                });
        });
    },

    setproduct({ commit }, data) {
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
    setmop({ commit, state }, data) {
        commit("setmop", data);
        commit("setproduct", null);
        commit("setvolume", null);
        commit("setprice", null);
        commit("setamount", null);

        //set isverify 0 when change new MOP
        commit("setIsOrderVerify", 0);
        if (data == null) {
            //set default MOP after shift change
            if (state.para.Shift_Id != null) {
                var SetMOP = state.para.Shift_Id.Status === 1 ? "CARD" : "CARD";
                commit("setmop", SetMOP);
            }
        }
    },
    setattendant({ commit }, data) {
        commit("setattendant", data);
    },
    setorderno({ commit }, data) {
        commit("setorderno", data);
    },
    setmachinetype({ commit }, data) {
        commit("setmachinetype", data);
    },
    setmobliepaymachinetype({ commit }, data) {
        commit("setmobliepaymachinetype", data);
    },
    setkazanmachinetype({ commit }, data) {
        commit("setkazanmachinetype", data);
    },
    setotp({ commit }, data) {
        commit("setotp", data);
    },
    setodometer({ commit }, value) {
        commit("setodometer", value);
    },
    setreceipt({ commit }, value) {
        commit("setreceipt", value);
    },
    SetSid({ commit }, value) {
        commit("SetSid", value);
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
    setmoptypelist(state, list) {
        //Modified MOP list according to shift close/open
        state.MOPlist = list;
    },
    mutateproductlist(state, list) {
        state.productlist = list;
    },
    mutateattendantlist(state, items) {
        //if Shift is open then we need all attendant
        if (!state.FilteredAttendant || state.FilteredAttendant.length === 0) {
            state.attendantlist = items;
        } else {
            //we need filtered attendant when shift is closed.
            const filteredIds = state.FilteredAttendant.map((a) => a.Attendant);
            // Filter the attendant array from close selected shift
            const finalresult = items.filter((a) => filteredIds.includes(a.id));
            state.attendantlist = finalresult;
        }
    },
    mutateshiftdatelist(state, list) {
        state.shiftdatelist = list;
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
    SetSid(state, value) {
        state.para.Sid = value;
    },
    setshiftlist(state, list) {
        state.shiftlist = list;
    },
    setShiftId(state, value) {
        state.para.Shift_Id = value;
        //set into trx data array because of generate trx date
        state.TrxData.Shift_Id = value;
    },
    setrecordlist(state, value) {
        state.recordlist = value;
        //set into trx data array because of verify site data
        state.TrxData.Site_Id = state.para.Site_Id;
    },
    //Transaction Data
    setproduct(state, value) {
        state.TrxData.Product = value != null ? value.Product_Name : null;
        state.TrxData.Price = value != null ? value.Price : null;
        // set user amount when MOP is CARD (Calculate Volume according)
        if (state.TrxData.MOP != null && state.TrxData.MOP == "CARD") {
            state.TrxData.Volume = null;
            if (value != 0 && value != null && state.TrxData.Price != 0) {
                //set Volume calculate when amount value get
                var Volume = state.TrxData.Amount / state.TrxData.Price;
                state.TrxData.Volume = Volume.toFixed(2);
            }
        } else if (state.TrxData.MOP != null && state.TrxData.MOP == "CREDIT") {
            // set user amount when MOP is CREDIT (Calculate Amount according)
            state.TrxData.Amount = null;
            if (
                value != 0 &&
                value != null &&
                state.TrxData.Price != 0 &&
                state.TrxData.Cust_Price != 0
            ) {
                var Amount = state.TrxData.Volume * state.TrxData.Cust_Price;
                state.TrxData.Amount = Amount.toFixed(2);
            }
        } else if (
            state.TrxData.MOP != null &&
            state.TrxData.MOP == "MOBILEPAY"
        ) {
            state.TrxData.Volume = null;
            if (value != 0 && value != null && state.TrxData.Price != 0) {
                //set Volume calculate when amount value get
                var Volume = state.TrxData.Amount / state.TrxData.Price;
                state.TrxData.Volume = Volume.toFixed(2);
            }
        }
    },
    setvolume(state, value) {
        state.TrxData.Volume = value;
        // set user amount when MOP is CREDIT (Calculate Amount according Cust_Price)
        state.TrxData.Amount = null;
        if (
            value != 0 &&
            value != null &&
            state.TrxData.Cust_Price != 0 &&
            state.TrxData.Cust_Price != null
        ) {
            var Amount = state.TrxData.Volume * state.TrxData.Cust_Price;
            state.TrxData.Amount = Amount.toFixed(2);
            // state.TrxData.Amount = state.TrxData.Volume * state.TrxData.Price;
        }
    },
    setprice(state, value) {
        state.TrxData.Price = value;

        // state.TrxData.Amount = 0;
        // if (value != 0 && state.TrxData.Volume != 0) {
        //     state.TrxData.Amount = state.TrxData.Volume * state.TrxData.Price;
        // }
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
        } else {
            state.TrxData.Volume = "0.00";
        }
    },
    setmop(state, value) {
        state.TrxData.MOP = value;
    },
    setattendant(state, value) {
        state.TrxData.Attendant = value.id;
        state.TrxData.Attendant_Name = value.First_Name;
    },
    setorderno(state, value) {
        state.TrxData.Order_No = value;
    },
    setmachinetype(state, value) {
        state.TrxData.Machine_Type = value;
    },
    setmobliepaymachinetype(state, value) {
        state.TrxData.MobilePay_Machine_Type = value;
    },
    setkazanmachinetype(state, value) {
        state.TrxData.Kazan_Machine_Type = value;
    },
    setotp(state, value) {
        state.TrxData.OTP = value;
    },
    setodometer(state, value) {
        if (value != null) {
            let val = value.toString().replace(".", "");
            state.TrxData.Odometer = val;
        } else {
            state.TrxData.Odometer = "0"; // or any default
        }
    },

    setreceipt(state, value) {
        state.TrxData.Receipt = value;
    },
    setIsOrderVerify(state, value) {
        //set is order verify value
        state.TrxData.IsOrderVerify = value;
    },
    setIsOrder(state, value) {
        //set is order verify value
        state.TrxData.OrderDetails = value;
        // set in required values push to TrxData array
        // state.OrderDetails = value;
        state.TrxData.Product = value.product;
        state.TrxData.Order_Qty = value.qty;
        state.TrxData.Vehicle_No = value.vehicle_no;
        state.TrxData.Driver_Name = value.driver_name;
        state.TrxData.Product = value.product;
        state.TrxData.Volume =
            value.Create_By != "Order By API" ? value.qty : null; //this is for qty auto store or manual in box(16072025) //set ord_qty same as actual qty default (28022025)
        state.TrxData.Cust_Price = value.unit_price; //for amount calculate only for order Trx
        state.TrxData.Cust_Name = value.customer_name;
        state.para.Isorderbyapi = value.Create_By; //this is for enable/disable qty text box.
    },
    //set reset trx data after save
    resetTrxData(state) {
        // state.TrxData.Site_Id = null;
        state.TrxData.Product = null;
        state.TrxData.Price = null;
        state.TrxData.Volume = null;
        state.TrxData.Amount = null;
        //Always MOP Dropdown should be filled
        if (state.para.Shift_Id != null) {
            if (state.para.Shift_Id.Status == 1) {
                state.TrxData.MOP = "CARD";
            } else {
                state.TrxData.MOP = "CARD";
            }
        }
        // state.TrxData.MOP = null;
        state.TrxData.Attendant = null;
        state.TrxData.Attendant_Name = null;
        state.TrxData.Order_No = null;
        state.TrxData.Machine_Type = null;
        state.TrxData.MobilePay_Machine_Type = null;
        state.TrxData.Kazan_Machine_Type = null;
        state.TrxData.OTP = null;
        state.TrxData.Odometer = null;
        state.TrxData.Receipt = null;
        // state.TrxData.Shift_Id = null;
        state.TrxData.IsOrderVerify = 0;
        state.TrxData.OrderDetails = [];
        // set in array object  nullfor show in table
        state.OrderDetails = [];
    },
    //Trx Diff list array
    setTrxDifflist(state, value) {
        state.TrxDifflist = value;
    },
    mutatetrxlist(state, list) {
        state.trxlist = list;
    },
    mutatefilterattandant(state, item) {
        state.FilteredAttendant = item;
    },
};

export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
