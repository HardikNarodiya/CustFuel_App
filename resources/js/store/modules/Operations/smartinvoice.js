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
        formLoading: false,
        tableLoading: false,
        site: [],
        shiftlist: [],
        recordlist: [],
        trxlist: [],
        InvoiceQr: [],
        para: {
            Sid: null, //it will be use in Decandation page when Shift flow goes
            Site_Id: null,
            Shift_Id: null,
            Start_Date: StartminDay,
        },
        // if you add new value  in TrxData array please
        // set it in mutation also for reset value
        TrxData: {
            Site_Id: null,
            Cusmtpin: null,
            Product: null,
            Price: null,
            Volume: null,
            Amount: null,
            MOP: "CASH", //default set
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
            Cust_Price: null, // it is for only for order trx (for calculate amount)
        },
        attendantlist: [],
        productlist: [],
        shiftdatelist: [],
        MOPlist: [
            // {
            //     Mop_Type: "CREDIT",
            // },
            // {
            //     Mop_Type: "CARD",
            // },
            // {
            //     Mop_Type: "MOBILEPAY",
            // },
            {
                Mop_Type: "CASH",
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
        ],
        MobilepayMachinelist: [
            {
                MobilePayMachine_Type: "MTN MOMO",
            },
        ],
    };
}

const getters = {
    formLoading: (state) => state.formLoading,
    tableLoading: (state) => state.tableLoading,
    para: (state) => state.para,
    site: (state) => state.site,
    shiftlist: (state) => state.shiftlist,
    productlist: (state) => state.productlist,
    shiftdatelist: (state) => state.shiftdatelist,
    attendantlist: (state) => state.attendantlist,
    MOPlist: (state) => state.MOPlist,
    Machinelist: (state) => state.Machinelist,
    MobilepayMachinelist: (state) => state.MobilepayMachinelist,
    TrxData: (state) => state.TrxData,
    InvoiceQr: (state) => state.InvoiceQr,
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
    setSiteId({ commit, dispatch }, value) {
        commit("setShiftId", null);
        commit("setshiftlist", []);
        commit("resetTrxData");
        commit("setSiteId", value);
        if (value != null) {
            // dispatch("updateShiftOptions");
            dispatch("fetchRequiredDetails");
        }
    },
    //fetch product and attendant list(after select site)
    fetchRequiredDetails({ commit, state }) {
        commit("setFormLoading", true);
        let params = {
            Site_Id: _.cloneDeep(state.para.Site_Id.Site_Id),
            // Start_Date: _.cloneDeep(state.para.Start_Date),
        };
        return new Promise((resolve, reject) => {
            axios
                //only manual Site list with siteid-name
                .post("/get/smart-invoice/plant/required-list", params)
                .then((response) => {
                    let Productlist = response.data.ProductList;
                    let Attendantlist = response.data.AttendantList;
                    // let FilteredAttendant = response.data.FilteredAttendant;
                    commit("mutateproductlist", Productlist);
                    // commit("mutatefilterattandant", FilteredAttendant);
                    commit("mutateattendantlist", Attendantlist);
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
    //Get Shift List By open time/close time
    updateShiftOptions({ commit, state }) {
        commit("setFormLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = {
                Site_Id: _.cloneDeep(state.para.Site_Id.Site_Id),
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
    //Save Smart Invoice
    SaveSmartInvoice({ commit, state }) {
        commit("setTableLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.TrxData);
            // save Smart invoice details -
            axios
                .post("/save/smart-invoice/details", params)
                .then((response) => {
                    let details = response.data;
                    commit("SetInvoiceQr", details);
                    resolve(details);
                })
                .catch((error) => {
                    commit("setTableLoading", false);
                    reject(error.response.data.message);
                    reject(
                        error.response?.data?.message || "Something went wrong"
                    );
                })
                .finally(() => {
                    commit("setTableLoading", false);
                });
        });
    },

    setSdate({ commit, state }, value) {
        commit("setShiftId", null);
        commit("setshiftlist", []);
        commit("setSdate", value);
    },
    setShiftId({ commit, state, dispatch }, data) {
        commit("setShiftId", data);
    },

    setprice({ commit }, value) {
        commit("setprice", value);
    },
    setamount({ commit }, value) {
        commit("setamount", value);
    },
    setmop({ commit }, value) {
        if (value == null) {
            value = "CARD";
        }
        commit("setmop", value);
        commit("setproduct", null);
        commit("setvolume", null);
        commit("setprice", null);
        commit("setamount", null);
    },
    setproduct({ commit }, value) {
        commit("setproduct", value);
    },
    setvolume({ commit }, value) {
        commit("setvolume", value);
    },
    setCusmtpin({ commit }, value) {
        commit("setCusmtpin", value);
    },
    setmachinetype({ commit }, value) {
        commit("setmachinetype", value);
    },
    setattendant({ commit }, value) {
        commit("setattendant", value);
    },
    resetTrxData({ commit }) {
        commit("resetTrxData");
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
    setmoptypelist(state, list) {
        //Modified MOP list according to shift close/open
        state.MOPlist = list;
    },
    mutateproductlist(state, list) {
        state.productlist = list;
    },
    mutateattendantlist(state, items) {
        state.attendantlist = items;
    },
    setsite(state, items) {
        state.site = items;
        if (state.User !== null) {
            if (state.User.Role_Id == 4 && state.site.length == 1) {
                state.para.Site_Id = state.site[0].Site_Id;
                state.TrxData.Site_Id = state.site[0].Site_Id;
            }
        }
    },
    setshiftlist(state, list) {
        state.shiftlist = list;
    },
    SetInvoiceQr(state, value) {
        state.InvoiceQr = value.data;
    },
    setSiteId(state, value) {
        state.para.Site_Id = value;
        state.TrxData.Site_Id = value;
    },
    setShiftId(state, value) {
        state.para.Shift_Id = value;
    },
    mutateshiftdatelist(state, list) {
        state.shiftdatelist = list;
    },
    setSdate(state, value) {
        state.para.Start_Date = value;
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
        } else {
            state.TrxData.Volume = "0.00";
        }
    },
    setmop(state, value) {
        state.TrxData.MOP = value;
    },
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
        } else if (state.TrxData.MOP != null && state.TrxData.MOP == "CASH") {
            state.TrxData.Volume = null;
            if (value != 0 && value != null && state.TrxData.Price != 0) {
                //set Volume calculate when amount value get
                // var Volume = state.TrxData.Amount / state.TrxData.Price;
                state.TrxData.Volume = "";
            }
        }
    },
    setvolume(state, value) {
        state.TrxData.Volume = value;
        state.TrxData.Amount = null;
        if (
            value != 0 &&
            value != null &&
            state.TrxData.Price != 0 &&
            state.TrxData.Price != null
        ) {
            var Amount = state.TrxData.Volume * state.TrxData.Price;
            state.TrxData.Amount = Amount.toFixed(2);
        }
    },
    setmachinetype(state, value) {
        state.TrxData.Machine_Type = value;
    },
    setattendant(state, value) {
        state.TrxData.Attendant = value.id;
        state.TrxData.Attendant_Name = value.First_Name;
    },
    setCusmtpin(state, value) {
        state.TrxData.Cusmtpin = value;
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
        state.TrxData.OTP = null;
        state.TrxData.Odometer = null;
        state.TrxData.Receipt = null;
        // state.TrxData.Shift_Id = null;
        state.TrxData.IsOrderVerify = 0;
        state.TrxData.OrderDetails = [];
        // set in array object  nullfor show in table
        state.OrderDetails = [];
    },
};

export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
