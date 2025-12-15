import * as XLSX from "xlsx";

function initialstate() {
    return {
        loading: false,
        tableLoading: false,
        formLoading: false,
        payment: payment,
        Role_Id: null,
        UserRole: [],
        processingorder: [],
        sitelist: [],
        vehicle: [],
        driver: [],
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
            cus: null,
            Site_Id: null,
            Site_Name: null,
            Vehicle_No: null,
            Driver_Name: null,
            Driver_No: null,
            Vehicle_Id: null,
            Product: null,
            Product_No: null,
            Qty: null,
            Reference_No: null,
            custprice: null,
            custamt: null,
            custid: null,
            noofvehicles: null,
            orderno: null,
        },
    };
}
const getters = {
    loading: (state) => state.loading,
    formLoading: (state) => state.formLoading,
    tableLoading: (state) => state.tableLoading,
    processingorder: (state) => state.processingorder,
    para: (state) => state.para,
    sitelist: (state) => state.sitelist,
    Role_Id: (state) => state.Role_Id,
    UserRole: (state) => state.UserRole,
    customer: (state) => state.customer,
    productlist: (state) => state.productlist,
    vehicle: (state) => state.vehicle,
    driver: (state) => state.driver,
};
const actions = {
    fetchdata({ commit }, { custid, page }) {
        commit("setTableLoading", true);
        let params = {
            custid: custid,
        };
        return new Promise((resolve, reject) => {
            axios
                .post(`/order/processing/summary?page=${page}`, { params })
                .then((response) => {
                    let processingorder = response.data.processingorder;
                    commit("setprocessingorder", processingorder);

                    let userrole = response.data.UserRole;
                    commit("setuserrole", userrole);

                    //using js set Customer_Name modified as we want
                    let customerlist = response.data.customer.map((item) => ({
                        ...item,
                        // Create a custom label combining fields
                        Customer_Name: `${item.Customer_No} - ${item.Customer_Name}`,
                    }));
                    commit("setcustomerlist", customerlist);

                    // let jsonExcel = [];
                    // for (let i = 0; i < processingorder; i++) {
                    //     let val = processingorder[i];
                    //     let temp = {
                    //         "Plant Code": val["Site_Id"],
                    //         "Plant Name": val["Site_Name"],
                    //         "Order Number": val["Order_No"],
                    //         "OTP": val["OTP"],
                    //         "Quantity": val["Volume"],
                    //         "Customer Price": val["Cust_Price"],
                    //         "Order Amount": val["Amount"],
                    //         "Product": val["Product_Name"],
                    //         "Vehicle No": val["Vehicle_No"],
                    //         "Driver Name": val["Driver_Name"],
                    //         "Order Date": val["Create_Date"]
                    //     };
                    //     jsonExcel.push(temp);

                    // }
                    // commit("setExcel", jsonExcel);
                })
                .catch((error) => {
                    commit("setTableLoading", false);
                    let err = error.response.data.message;
                    reject(err);
                })
                .finally(() => {
                    commit("setTableLoading", false);
                    resolve();
                });
        });
    },
    //fetch data after cancel button
    fetchdataaftercanceled({ commit }) {
        commit("setTableLoading", true);
        let custoid = null;
        let page = 1;
        let params = {
            custid: custoid,
        };
        return new Promise((resolve, reject) => {
            axios
                // .get("/order/processing/summary/" + custoid)
                .post(`/order/processing/summary?page=${page}`, { params })
                .then((response) => {
                    let processingorder = response.data.processingorder;
                    commit("setprocessingorder", processingorder);

                    let userrole = response.data.UserRole;
                    commit("setuserrole", userrole);

                    let customer = response.data.customer;
                    commit("setcustomerlist", customer);
                })
                .catch((error) => {
                    commit("setTableLoading", false);
                    let err = error.response.data.message;
                    reject(err);
                })
                .finally(() => {
                    commit("setTableLoading", false);
                    resolve();
                });
        });
    },
    setcustomer({ commit }, value) {
        commit("mutatecustomer", value);
    },
    //For Cancel order
    cancelorder({ commit }, value) {
        commit("setTableLoading", true);
        return new Promise((resolve, reject) => {
            let id = value;
            let message = "";
            axios
                .get("/customer/order/cancel/" + id)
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
    fetcheditdata({ commit, dispatch }, value) {
        commit("setFormLoading", true);
        let orderid = value;
        return new Promise((resolve, reject) => {
            axios
                .get("/fetch/order/processing/update/" + orderid)
                .then((response) => {
                    let sitelist = response.data.sitelist;
                    commit("setsitelist", sitelist);

                    let vehiclelist = response.data.vehiclelist;
                    commit("setvehiclelist", vehiclelist);

                    let driverlist = response.data.driverlist;
                    commit("setdriverlist", driverlist);

                    let vehiclecount = response.data.vehiclelist.length;
                    commit("setvehiclecount", vehiclecount);

                    let prevorderdata = response.data.prevorderdata;
                    if (prevorderdata.length > 0) {
                        commit("mutateSite", prevorderdata[0]["Site_Id"]);
                        if (prevorderdata[0]["Site_Id"] != null) {
                            //Dispatch function for product according to Ro
                            dispatch(
                                "fetchproductbysite",
                                prevorderdata[0]["Site_Id"]
                            );
                        }
                        let pro = {
                            Product: prevorderdata[0]["Product_Name"],
                            Product_No: prevorderdata[0]["Product_No"],
                        };
                        commit("mutateproduct", pro);
                        commit("mutateproqty", prevorderdata[0]["Volume"]);
                        commit("mutaterefno", prevorderdata[0]["Reference_No"]);

                        let vehicle = {
                            id: prevorderdata[0]["vehicleid"],
                            Vehicle_No: prevorderdata[0]["Vehicle_No"],
                        };
                        commit("setvehicle", vehicle);
                        commit("mutatename", prevorderdata[0]["Driver_Name"]);
                        commit("mutatemobileno", prevorderdata[0]["Driver_No"]);

                        commit(
                            "mutatecustprice",
                            prevorderdata[0]["Cust_Price"]
                        );

                        commit("mutatecustamt", prevorderdata[0]["Cust_Amt"]);

                        commit("mutatecustid", prevorderdata[0]["Custid"]);

                        commit("mutateorderno", prevorderdata[0]["Order_No"]);
                    }

                    // let userrole = response.data.UserRole;
                    // commit("setuserrole", userrole);

                    // let customer = response.data.customer;
                    // commit("setcustomerlist", customer);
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
    updatedata({ commit, state }, orderid) {
        commit("setFormLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.para);
            params.Orderid = orderid; //add orderid to params
            axios
                .post("/order/processing/update", params)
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

        //reset
        commit("mutateproqty", null);
        commit("mutatecustprice", null);
        commit("mutatecustamt", null);
        commit("mutateproduct", null);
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
    setproduct({ commit, dispatch }, value) {
        // product
        commit("mutateproduct", value);

        //reset
        commit("mutateproqty", null);
        commit("mutatecustprice", null);
        commit("mutatecustamt", null);

        if (value != null) {
            dispatch("fetchcustprice");
        }
    },
    setproqty({ commit, state }, value) {
        //volume
        commit("mutateproqty", value);
        var custprice = state.para.custprice;
        var cusamt = parseFloat(custprice * value).toFixed(2); // custprice * qty
        commit("mutatecustamt", cusamt);
    },
    setrefno({ commit }, value) {
        //reference no
        commit("mutaterefno", value);
    },
    setvehicle({ commit, dispatch }, value) {
        commit("setvehicle", value);
        // dispatch("fetchDriver");
        // dispatch()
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
    fetchcustprice({ commit, state }) {
        commit("setFormLoading", true);
        return new Promise((resolve, reject) => {
            let params = {
                Site_Id: state.para.Site_Id,
                Cust_Id: state.para.custid,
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
                    message = error.response.data.message;
                    commit("setFormLoading", false);
                    resolve(message);
                })
                .finally(() => {
                    commit("setFormLoading", false);
                    resolve(message);
                });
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
    //search order for customer login
    SearchOrderByOrderNo({ commit }, orderno) {
        commit("setFormLoading", true);
        var params = {
            orderno: orderno,
            orderlisttype: "processing",
        };
        return new Promise((resolve, reject) => {
            axios
                //Site lsit with siteid-name
                .post("/get-orderbyorderno", params)
                .then((response) => {
                    let details = response.data.orderdata;
                    commit("setprocessingorder", details);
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
    ExportExcel({ commit, state }) {
        let message = "";
        if (state.para.cus != null) {
            var params = {
                custid: state.para.cus.Cust_Id,
            };
        } else {
            var params = {
                custid: null,
            };
        }
        commit("setTableLoading", true);
        return new Promise((resolve, reject) => {
            axios
                .post("/export/ProcessingOrder", params)
                .then((response) => {
                    const Customer = response.data.processingorder;
                    const wb = XLSX.utils.book_new();
                    const wsCustomer = XLSX.utils.json_to_sheet(Customer);
                    XLSX.utils.book_append_sheet(wb, wsCustomer, "Customer");
                    const filename = `ProcessingOrderList.xlsx`;
                    XLSX.writeFile(wb, filename);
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
    setprocessingorder(state, processingorder) {
        state.processingorder = processingorder;
    },
    setuserrole(state, value) {
        state.UserRole = value;
    },
    setcustomerlist(state, customer) {
        state.customer = customer;
    },
    mutatecustomer(state, value) {
        state.para.cus = value;
    },
    setsitelist(state, list) {
        state.sitelist = list;
    },
    mutateSite(state, value) {
        state.para.Site_Id = value;
        //this is for set new key (RoName) in para
        const index = state.sitelist.findIndex(
            (data) => data.Site_Id === value
        );
        state.para.Site_Name = state.sitelist[index].RoName;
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
    mutatename(state, value) {
        state.para.Driver_Name = value;
    },
    mutatemobileno(state, value) {
        state.para.Driver_No = value;
    },
    setvehiclelist(state, vehicle) {
        state.vehicle = vehicle;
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
    mutatecustprice(state, value) {
        // state.para.custprice = isNaN(value) ? "0.00" : Number(value).toFixed(2);
        const ExchangeRate = parseFloat(state.payment.ExchangeRate);
        const Payment_CurrencyType = state.payment.Payment_CurrencyType;

        state.para.custprice = isNaN(value) ? "0.00" : Number(value).toFixed(2);
        if (ExchangeRate == 0) {
            state.para.Exchangecustprice = isNaN(value)
                ? "0.00"
                : Number(value).toFixed(2);
        } else {
            if (
                ["RWF", "MWK", "MZN"].includes(Payment_CurrencyType) &&
                state.payment.ExchangeRate != 0
            ) {
                state.para.Exchangecustprice = isNaN(value)
                    ? "0.00"
                    : Number(value) * ExchangeRate.toFixed(2);
            } else if (
                Payment_CurrencyType === "USD" &&
                state.payment.ExchangeRate != 0
            ) {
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
    },
    mutatecustid(state, value) {
        state.para.custid = value;
    },
    setvehiclecount(state, value) {
        state.para.noofvehicles = value;
    },
    mutateproductlist(state, list) {
        if (list.length > 0) {
            state.productlist = list;
        }
    },
    setdriverlist(state, driver) {
        state.driver = driver;
    },
    mutateorderno(state, value) {
        state.para.orderno = value;
    },
    setExcel(state, items) {
        state.excel = items;
    },
};
export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
