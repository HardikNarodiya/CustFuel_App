function initialstate() {
    return {
        loading: false,
        tableLoading: false,
        formLoading: false,
        payment: payment,
        customer: [],
        sitelist: [],
        ordlist: [],
        // Role_Id: null,
        // Price: null,
        vehicle: [],
        driver: [],
        UserRole: [],
        productlist: [
            {
                Product: "Diesel",
                Product_No: "1",
            },
            {
                Product: "Petrol",
                Product_No: "2",
            },
        ],
        para: {
            Site_Id: null,
            RoName: null,
            Vehicle_No: null,
            cus: null,
            Driver_Name: null,
            Driver_No: null,
            // Authorized_Person: null,
            Vehicle_Id: null,
            // Vehicle_No: null,
            Product: null,
            Product_No: null,
            Qty: null,
            Reference_No: null,
            orderlimit: null,
            custprice: null,
            custamt: null,
            Exchangecustprice: null,
            Exchangecustamt: null,
        },
    };
}
const getters = {
    loading: (state) => state.loading,
    formLoading: (state) => state.formLoading,
    tableLoading: (state) => state.tableLoading,
    customer: (state) => state.customer,
    sitelist: (state) => state.sitelist,
    ordlist: (state) => state.ordlist,
    vehicle: (state) => state.vehicle,
    productlist: (state) => state.productlist,
    para: (state) => state.para,
    driver: (state) => state.driver,
    UserRole: (state) => state.UserRole,
};
const actions = {
    fetchdata({ commit }) {
        commit("setFormLoading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/order/customer/summary")
                .then((response) => {
                    let sitelist = response.data.sitelist;
                    let orderlist = response.data.orderlist;
                    let userrole = response.data.UserRole;
                    // let customer = response.data.customer;
                    //using js set Customer_Name modified as we want
                    let customerlist = response.data.customer.map((item) => ({
                        ...item,
                        // Create a custom label combining fields
                        Customer_Name: `${item.Customer_No} - ${item.Customer_Name}`,
                    }));
                    commit("setcustomerlist", customerlist);
                    commit("setsitelist", sitelist);
                    commit("setordlist", orderlist);
                    commit("setuserrole", userrole);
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
    //For get orderlist
    fetchorddata({ commit }) {
        commit("setFormLoading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/order/summary")
                .then((response) => {
                    let ordlist = response.data.ordlist;
                    commit("setordlist", ordlist);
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
    createorder({ commit, state }, value) {
        commit("setFormLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(value);
            axios
                .post("/create/order", params)
                .then((response) => {
                    message = response.data;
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
    setSiteId({ commit, dispatch }, value) {
        commit("mutateSite", value);
        commit("mutateproduct", null);
        commit("mutateproqty", null);
        commit("mutatecustprice", null);
        commit("mutatecustamt", null);
        if (value != null) {
            //Dispatch function for product according to Ro
            dispatch("fetchproductbysite", value);
        }
    },
    //Fetch Product by site
    fetchproductbysite({ commit }, SiteId) {
        // fetch order limit
        commit("setFormLoading", true);
        axios
            .get("/order/getproductby/siteid/" + SiteId)
            .then((response) => {
                let productlist = response.data.productlist;
                commit("mutateproductlist", productlist);
            })
            .catch((error) => {
                commit("setFormLoading", false);
                //Display error in sweet alert
            })
            .finally(() => {
                commit("setFormLoading", false);
            });
    },
    setcustomer({ commit, dispatch }, value) {
        commit("mutatecustomer", value);
        commit("setvehicle", null);
        commit("mutateSite", null);
        commit("mutateproduct", null);
        commit("mutateproqty", null);
        commit("mutatecustprice", null);
        commit("mutatecustamt", null);
        commit("mutaterefno", null);
        commit("mutatename", null);
        commit("mutatemobileno", null);
        commit("setvehiclelist", []);
        if (value != null) {
            dispatch("fetchsiteaccesslist", value);
            dispatch("fetchvehicle");
            dispatch("fetchorderlimit");
            dispatch("fetchDriver");
        }
    },
    //fetch site list for customer has access for order
    fetchsiteaccesslist({ commit, state }, value) {
        // fetch order limit
        commit("setFormLoading", true);
        let Cust_Id = value.Cust_Id;
        axios
            .get("/order/getcustomer/sites/" + Cust_Id)
            .then((response) => {
                let sitelist = response.data.sitelist;
                commit("setsitelist", sitelist);
            })
            .catch((error) => {
                commit("setFormLoading", false);
                //Display error in sweet alert
            })
            .finally(() => {
                commit("setFormLoading", false);
            });
    },

    fetchorderlimit({ commit, state }) {
        // fetch order limit
        commit("setFormLoading", true);
        let params = _.cloneDeep(state.para);
        axios
            .post("/order/getorderlimit", params)
            .then((response) => {
                let totallimit = response.data.totallimit;
                commit("mutatelimit", totallimit);
            })
            .catch((error) => {
                commit("setFormLoading", false);
                //Display error in sweet alert
            })
            .finally(() => {
                commit("setFormLoading", false);
            });
    },
    fetchvehicle({ commit, state }) {
        commit("setFormLoading", true);
        let params = _.cloneDeep(state.para);
        let custid = params.cus.Cust_Id;
        axios
            .get("/order/vehicle/list/" + custid)
            .then((response) => {
                let details = response.data;
                commit("setvehiclelist", details.VehicleList);
            })
            .catch((error) => {
                commit("setFormLoading", false);
                //Display error in sweet alert
            })
            .finally(() => {
                commit("setFormLoading", false);
            });
    },
    setvehicle({ commit, dispatch }, value) {
        commit("setvehicle", null);
        commit("mutatename", null);
        commit("mutatemobileno", null);
        if (value != null) {
            commit("setvehicle", value);
            // dispatch("fetchDriver");
        }
    },
    fetchDriver({ commit, state }) {
        commit("setFormLoading", true);
        //logic modified they want all driver list of customer
        let params = {
            Cust_Id: _.cloneDeep(state.para.cus.Cust_Id),
            // Vehicle_Id: _.cloneDeep(state.para.Vehicle_Id),
        };
        axios
            .post("/order/vehicle/driver", params)
            .then((response) => {
                let details = response.data.DriverInfo;
                commit("setdriverlist", details);
                // if (details.length > 0) {
                //     commit("mutatename", details[0].Driver_Name);
                //     commit("mutatemobileno", details[0].Driver_No);
                // }
            })
            .catch((error) => {
                commit("setFormLoading", false);
                //Display error in sweet alert
            })
            .finally(() => {
                commit("setFormLoading", false);
            });
    },
    setdriver({ commit }, value) {
        commit("mutatename", null);
        commit("mutatemobileno", null);
        if (value != null) {
            commit("mutatename", value.Driver_Name);
            commit("mutatemobileno", value.Driver_No);
        }
    },
    setproduct({ commit, dispatch }, value) {
        // product
        commit("mutateproduct", value);
        commit("mutateproqty", null);
        commit("mutatecustprice", null);
        commit("mutatecustamt", null);
        if (value != null) {
            dispatch("fetchcustprice");
        }
    },
    setrefno({ commit }, value) {
        //reference no
        commit("mutaterefno", value);
    },
    setproqty({ commit, state }, value) {        
        //volume
        commit("mutateproqty", value);
        var custprice = state.para.custprice;
        var cusamt = parseFloat(custprice * value).toFixed(2); // custprice * qty
        commit("mutatecustamt", cusamt);
    },
    fetchcustprice({ commit, state }) {
        // commit("setloading", true);
        // commit("setFormLoading", true);
        return new Promise((resolve, reject) => {
            var params = {
                Site_Id: state.para.Site_Id,
                Cust_Id: state.para.cus["Cust_Id"],
                Product: state.para.Product,
                Qty: state.para.Qty,
            };
            let message = "";
            axios
                .post("/order/fetch/custpriceamt", params)
                .then((response) => {
                    let custprice = response.data.customer_price;
                    commit("mutatecustprice", custprice);
                    // let custamt = response.data.custoner_amt;
                    // commit("mutatecustamt", custamt);
                })
                .catch((error) => {
                    // commit("setFormLoading", false);
                    message = error.response.data.message;
                    // commit("setloading", false);
                    resolve(message);
                })
                .finally(() => {
                    // commit("setFormLoading", false);
                    // commit("setloading", false);
                    resolve(message);
                });
        });
    },
    //create multiple orders with file upload
    UploadOrderFile({ commit, state }, orderfiledata) {
        commit("setTableLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            axios
                .post("/create/multi-order/fileupload", orderfiledata)
                .then((response) => {
                    message = response.data;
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
    resetParaFields({ commit }, value) {
        commit("mutateParaFields", value);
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
    setcustomerlist(state, customer) {
        state.customer = customer;
    },
    setsitelist(state, list) {
        state.sitelist = list;
    },
    setordlist(state, ordlist) {
        state.ordlist = ordlist;
    },
    setvehiclelist(state, vehicle) {
        state.vehicle = vehicle;
    },
    setdriverlist(state, driver) {
        state.driver = driver;
    },
    mutateparauser(state, value) {
        state.para = value;
    },
    mutateSite(state, item) {
        if (item != null) {
            state.para.Site_Id = item;
            //this is for set new key (RoName) in para
            const index = state.sitelist.findIndex(
                (data) => data.Site_Id === item
            );
            state.para.RoName = state.sitelist[index].RoName;
        } else {
            state.para.Site_Id = null;
            state.para.RoName = null;
        }
    },
    mutatecustomer(state, value) {
        state.para.cus = value;
    },
    setvehicle(state, value) {
        if (value == null) {
            state.para.Vehicle_Id = null;
            state.para.Vehicle_No = null;
        } else {
            state.para.Vehicle_Id = value.id;
            state.para.Vehicle_No = value.Vehicle_No;
        }
    },
    setusertype(state, value) {
        state.para.User_Type = value;
    },
    mutatename(state, value) {
        state.para.Driver_Name = value;
    },
    mutatemobileno(state, value) {
        state.para.Driver_No = value;
    },
    mutateproduct(state, value) {
        if (value != null) {
            state.para.Product = value.Product;
            state.para.Product_No = value.Product_No;
        } else {
            state.para.Product = null;
            state.para.Product_No = null;
        }
    },
    mutateproqty(state, value) {
        state.para.Qty = value;
    },
    mutaterefno(state, value) {
        state.para.Reference_No = value;
    },
    setuserrole(state, value) {
        state.UserRole = value;
    },
    mutateParaFields(state) {
        state.para.Vehicle_No = null;
        state.para.Driver_Name = null;
        state.para.Driver_No = null;
    },
    mutatelimit(state, value) {
        state.para.orderlimit = value;
    },
    // mutatecustprice(state, value) {
    //     state.para.custprice = value;
    // },
    mutatecustprice(state, value) {
        const ExchangeRate = parseFloat(state.payment.ExchangeRate);
        const Payment_CurrencyType = state.payment.Payment_CurrencyType;

        state.para.custprice = isNaN(value) ? "0.00" : Number(value).toFixed(2);
        if (ExchangeRate == 0) {
            state.para.Exchangecustprice = isNaN(value)
                ? "0.00"
                : Number(value).toFixed(2);
        } else {
            if (["RWF", "MWK", "MZN"].includes(Payment_CurrencyType)) {
                state.para.Exchangecustprice = isNaN(value)
                    ? "0.00"
                    : Number(value) * ExchangeRate.toFixed(2);
            } else if (Payment_CurrencyType === "USD") {
                state.para.Exchangecustprice = isNaN(value)
                    ? "0.00"
                    : Number(value) / ExchangeRate.toFixed(2);
            } else {
                state.para.Exchangecustprice = isNaN(value)
                    ? "0.00"
                    : Number(value).toFixed(2);
            }
        }
        if (
            state.para.custprice != 0 &&
            state.para.Qty != null &&
            state.para.Qty != 0 &&
            state.para.Qty != ""
        ) {
            state.para.custamt = parseFloat(
                state.para.custprice * state.para.Qty
            ).toFixed(2);
        }
    },

    mutatecustamt(state, value) {
        state.para.custamt = value;
        const ExchangeRate = parseFloat(state.payment.ExchangeRate);
        const Payment_CurrencyType = state.payment.Payment_CurrencyType;

        if (
            ["RWF", "MWK", "MZN"].includes(Payment_CurrencyType) &&
            state.payment.ExchangeRate != 0
        ) {
            state.para.Exchangecustamt = value * ExchangeRate.toFixed(2);
        } else if (
            Payment_CurrencyType === "USD" &&
            state.payment.ExchangeRate != 0
        ) {
            state.para.Exchangecustamt = value / ExchangeRate.toFixed(2);
        } else {
            state.para.Exchangecustamt = value;
        }
    },
    mutateproductlist(state, list) {
        if (list.length > 0) {
            state.productlist = list;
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
