import * as XLSX from "xlsx";
function initialstate() {
    //this page working as both sides (create, update)
    return {
        loading: false,
        tableLoading: false,
        formLoading: false,
        customer: [],
        Customerno: [],
        divisionlist: [],
        sitelist: [],
        rolist: [],
        productlist: [],
                Currency: [],
        para: {
            Customer_No: null,
            Customer_Name: null,
            Address: null,
            Mobile_No: null,
            Email: null,
            Discount_Json: null,
            OPbalance: null,
            ComRegisterNo: null,
            Customer_Type: null,
            Division_Id: null, // save as country
            Site_Id: [],
            Sid: null,
            CreditAmount: null,
            Site_Id_Sid: [],
            Payment_Currency: null,
        },
        custtypelist: [
            // { Type: "Bulk" },
            { Type: "Credit" },
            { Type: "Advance" },
            // { Type: "Discount" },
        ],
    };
}
let searchCancelToken;
const getters = {
    loading: (state) => state.loading,
    formLoading: (state) => state.formLoading,
    tableLoading: (state) => state.tableLoading,
    customer: (state) => state.customer,
    Customerno: (state) => state.Customerno,
    para: (state) => state.para,
    rolist: (state) => state.rolist,
    custtypelist: (state) => state.custtypelist,
    divisionlist: (state) => state.divisionlist,
    sitelist: (state) => state.sitelist,
    productlist: (state) => state.productlist,
        Currency: (state) => state.Currency,
};
const actions = {
    //Fetch division list as (country) (That's how we can map sites with country(division))
    fetchCountry({ commit }) {
        commit("setFormLoading", true);
        return new Promise((resolve, reject) => {
            axios
                // Division Work as Country
                .get("/customer/division/summary")
                .then((response) => {
                    let details = response.data;
                    commit("setdivisionlist", details.DivisionList);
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
    fetchcustomerno({ commit }) {
        commit("setFormLoading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/customerno/summary")
                .then((response) => {
                    let details = response.data;
                    commit("setcustomerno", details.Customerno);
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
    //Fetch Unique products from product list table
    fetchAllproductlist({ commit }) {
        commit("setFormLoading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/allproductlist")
                .then((response) => {
                    let details = response.data;
                    commit("setproductlist", details);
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
    //index page data get
    fetchdata({ commit }, page) {
        commit("setTableLoading", true);
        return new Promise((resolve, reject) => {
            axios
                // .get("/customer/summary")
                .get("/customer/summary?page=" + page)
                .then((response) => {
                    let details = response.data;
                    commit("setcustomer", details.CustomerList);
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
    //create customer data (By Gk)
    createdata({ commit, state }, items) {
        commit("setFormLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.para);
            axios
                .post("/customer/summary/create", items)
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
    //Fetch primary user data for update
    // fetcheditdata({ commit, dispatch }, value) {
    //     let message = "";
    //     return new Promise((resolve, reject) => {
    //         commit("setloading", true);
    //         axios
    //             .get("/customer/summary/get/" + value)
    //             .then((response) => {
    //                 let details = response.data;
    //                 dispatch("setDivisionId", details.CustomerRow.Country).then(
    //                     (response) => {
    //                         if (response) {
    //                             commit(
    //                                 "mutateparacustomer",
    //                                 details.CustomerRow
    //                             );
    //                         }
    //                     }
    //                 );
    //             })
    //             .catch((error) => {
    //                 reject(error.response.data.message);
    //                 //Display error in sweet alert
    //             })
    //             .finally(() => {
    //                 commit("setloading", false);
    //                 resolve(message);
    //             });
    //     });
    // },

    //For Get UpdateDate Fetch and fill it into vue page
    async fetcheditdata({ commit, dispatch }, value) {
        let message = "";
        try {
            commit("setFormLoading", true);
            const response = await axios.get("/customer/summary/get/" + value);
            const details = response.data;
            //****** Here Now swap values in data base in columns(22032025) ******
            //multiply Opening Balance with (-1) and store it into Customer_Amount column
            //store credit limit into Opening_Balance
            //As stored with swapping when fetch it again reverse it
            if (details.CustomerRow.Customer_Type === "Credit") {
                var customeramt = -1 * details.CustomerRow.Customer_Amount;
                var opening_balance = details.CustomerRow.Opening_Balance;
            }
            if (details.CustomerRow.Customer_Type === "Advance") {
                var customeramt = details.CustomerRow.Customer_Amount;
                var opening_balance = details.CustomerRow.Opening_Balance;
            }

            details.CustomerRow.Opening_Balance = customeramt;
            details.CustomerRow.Customer_Amount = opening_balance;
            // Wait for ddlchangedivision dispatch
            // const sitesResponse = await //  dispatch(
            //     "ddlchangedivision",
            //     details.CustomerRow.Country
            // );
            // );
            const sitesResponse = await response.data.sites.map((item) => ({
                ...item,
                // Create a custom label combining fields
                Sid: item.id,
                Site_Name: `${item.Site_Id} - ${item.Site_Name}`,
            }));

            commit("setrolist", sitesResponse);
            // Wait for ddlchangedivision response
            if (sitesResponse) {
                commit("mutateparacustomer", details.CustomerRow);
            }
            return message;
        } catch (error) {
            commit("setFormLoading", false);
            message = error.response?.data?.message || "An error occurred";
            throw new Error(message);
        } finally {
            commit("setFormLoading", false);
        }
    },
    //upadte customer data (By Gaurav)
    updatedata({ commit, state }, updateArray) {
        commit("setFormLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            //add row id for update
            updateArray["rowid"] = _.cloneDeep(state.para.rowid);
            updateArray["Customer_No"] = _.cloneDeep(state.para.Customer_No);
            // let params = _.cloneDeep(state.para);
            axios
                .post("/customer/summary/update", updateArray)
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
    //delete customer
    deletecustomer({ commit }, RowId) {
        commit("setTableLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            axios
                .get("/user/summary/delete/" + RowId)
                .then((response) => {
                    message = response.data.message;
                })
                .catch((error) => {
                    commit("setTableLoading", false);
                    message = error.response.data.message;
                    reject(message);
                })
                .finally(() => {
                    commit("setTableLoading", false);
                    resolve(message);
                });
        });
    },
    CustomerEnableDisable({ commit }, value) {
        commit("setTableLoading", true);
        return new Promise((resolve, reject) => {
            let id = value;
            let message = "";
            axios
                .get("/Customer-enable-disable", { params: value })
                .then((response) => {
                    message = response.data;
                    console.log(message);
                })
                .catch((error) => {
                    commit("setTableLoading", false);
                    reject(error.response.data);
                })
                .finally(() => {
                    commit("setTableLoading", false);
                    resolve(message);
                });
        });
    },
    //Search Customer
    CustomerSearchdata({ commit }, value) {
        commit("setTableLoading", true);

        // Cancel previous request if it exists
        if (searchCancelToken) {
            searchCancelToken.cancel("Previous search canceled");
        }

        // Create new cancel token
        searchCancelToken = axios.CancelToken.source();

        axios
            .get("/get/customer-detail/search/" + value, {
                cancelToken: searchCancelToken.token, // Pass cancel token to request
            })
            .then((response) => {
                let detail = response.data;
                commit("setcustomer", detail.CustomerList);
            })
            .catch((error) => {
                if (!axios.isCancel(error)) {
                    commit("setTableLoading", false);
                }
            })
            .finally(() => {
                commit("setTableLoading", false);
            });
    },
    setcustno({ commit }, value) {
        commit("mutatecustno", value);
    },
    setname({ commit }, value) {
        commit("mutatename", value);
    },
    setmobileno({ commit }, value) {
        commit("mutatemobileno", value);
    },
    setAddress({ commit }, value) {
        commit("mutateAddress", value);
    },
    setemail({ commit }, value) {
        commit("mutateemail", value);
    },
    setdiscount({ commit }, value) {
        commit("mutatediscount", value);
    },
    setOPbalance({ commit }, value) {
        commit("mutateOPbalance", value);
    },
    setcurrency({ commit }, value) {
        commit("mutatecurrency", value);
    },
    setComRegisterNo({ commit }, value) {
        commit("mutateComRegisterNo", value);
    },
    setCustType({ commit }, value) {
        commit("mutateCustType", value);
    },
    setDivisionId({ commit, dispatch }, value) {
        commit("mutateDivisionId", value);
        commit("setsiteSid", []);
        commit("setrolist", []);
        if (value != null) {
            dispatch("ddlchangedivision", value);
        }
    },
    //After select Division(Country) fetch sitelist according to division
    ddlchangedivision({ commit }, divisionid) {
        let message = "";
        // get sites division id-
        commit("setFormLoading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/get/customer-sitesbydivision/" + divisionid)
                .then((response) => {
                    message = response.data;
                    //using js set site_name modified as we want
                    let siteList = response.data.map((item) => ({
                        ...item,
                        // Create a custom label combining fields
                        Sid: item.id,
                        Site_Name: `${item.Site_Id} - ${item.Site_Name}`,
                    }));
                    commit("setrolist", siteList);
                })
                .catch((error) => {
                    commit("setFormLoading", false);
                    reject(error.response.data.message);
                    //Display error in sweet alert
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
    setsite({ commit }, value) {
        commit("setsite", value);
    },
    setsiteSid({ commit }, value) {
        commit("setsiteSid", value);
    },
    setCreditAmount({ commit }, value) {
        commit("mutateCreditAmount", value);
    },
    setAdvanceAmount({ commit }, value) {
        commit("mutateAdvanceAmount", value);
    },

    //get xlsx file of all customer
    ExportCustomerAll({ commit }) {
        let message = "";
        commit("setTableLoading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/export/AllCustomer")
                .then((response) => {
                    const Customer = response.data;
                    const wb = XLSX.utils.book_new();
                    const wsCustomer = XLSX.utils.json_to_sheet(Customer);
                    XLSX.utils.book_append_sheet(wb, wsCustomer, "Customer");
                    const filename = `AllCustomerList.xlsx`;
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
    fetchcurrency({ commit }) {
        commit("setFormLoading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/get-currency")
                .then((response) => {
                    let details = response.data;
                    commit("setcurrency", details);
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
};
const mutations = {
    resetstate(state) {
        state = Object.assign(state, initialstate());
    },
    resetdata(state) {
        state.para.Site_Id = null;
    },
    setrolist(state, items) {
        if (items.length > 1) {
            items.unshift({ Sid: -1, Site_Id: "All Ro", Site_Name: "All Ro" });
        }
        state.rolist = items;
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
    setcustomer(state, customer) {
        state.customer = customer;
    },
    setcustomerno(state, Customerno) {
        state.Customerno = Customerno;
    },
    setdivisionlist(state, list) {
        state.divisionlist = list;
    },
    mutateparacustomer(state, items) {
        let DiscountSites = [];
        let Rolist = state.rolist;
        // set modified array according to required
        // ==================================================================
        var modifiedArray = Rolist.filter((item) =>
            items.Sid.split(",").map(Number).includes(item.Sid)
        ).map((item) => ({ Sid: item.Sid, Site_Id: item.Site_Id }));
        // ===================================================================
        DiscountSites = modifiedArray;
        // console.log(modifiedArray);
        const filteredRolist = Rolist.slice(1); // Creates a new array excluding the first element
        // Check lengths of modifiedArray and filteredRolist
        if (modifiedArray.length === filteredRolist.length) {
            DiscountSites = Rolist;
            modifiedArray = [{ Sid: -1, Site_Id: "All Ro" }];
        }
        state.para.rowid = items.id;
        state.para.Site_Id_Sid = modifiedArray;
        // state.para.Site_Id_Sid = [{ Sid: parseFloat(items.Sid), Site_Id: items.Site_Id }];
        state.para.Customer_No = items.Customer_No;
        state.para.Customer_Name = items.Customer_Name;
        state.para.Mobile_No = items.Mobile_No;
        state.para.Email = items.Email;
        state.para.Discount = items.Discount_Jsonb;
        state.para.OPbalance = items.Opening_Balance;
        state.para.ComRegisterNo = items.Company_Register_No;
        state.para.Customer_Type = items.Customer_Type;
        state.para.Division_Id = items.Country;
        state.para.Address = items.Address;
        // state.para.CreditAmount = items.Customer_Amount * -1;
        state.para.CreditAmount = items.Customer_Amount;
        state.para.Payment_Currency = parseInt(items.Payment_Currency);
        state.para.DiscountSites = DiscountSites; //For Discount dropdown;
        state.para.Discount = JSON.parse(items.Discount_Jsonb); //For Discount table;
    },
    mutatecustno(state, value) {
        state.para.Customer_No = value;
    },
    mutatename(state, value) {
        state.para.Customer_Name = value;
    },
    mutatemobileno(state, value) {
        state.para.Mobile_No = value;
    },
    mutateAddress(state, value) {
        state.para.Address = value;
    },
    mutateemail(state, value) {
        state.para.Email = value;
    },
    mutatediscount(state, value) {
        state.para.Discount = value;
    },
    mutateOPbalance(state, value) {
        state.para.OPbalance = value;
    },
    mutatecurrency(state, value) {
        state.para.Payment_Currency = value;
    },
    mutateComRegisterNo(state, value) {
        state.para.ComRegisterNo = value;
    },
    mutateCreditAmount(state, value) {
        state.para.CreditAmount = value;
    },
    mutateAdvanceAmount(state, value) {
        state.para.AdvanceAmount = value;
    },
    mutateCustType(state, value) {
        state.para.Customer_Type = value;
    },
    mutateDivisionId(state, value) {
        state.para.Division_Id = value;
    },
    setsitelist(state, items) {
        state.sitelist = items;
    },
    setsite(state, value) {
        // Check if value contains an object with Sid: -1
        var indexv = value.findIndex((item) => item.Sid === -1);
        if (indexv !== -1) {
            // Find if state.para.Site_Id already contains Sid: -1
            var temp = state.para.Site_Id;
            var index = temp.findIndex((item) => item.Sid === -1);

            if (index !== -1) {
                // Remove the element with Sid: -1
                state.para.Site_Id.splice(index, 1);
                // Remove from value as well
                value.splice(indexv, 1);
                // If value is not empty, set Site_Id, otherwise reset to [-1]
                state.para.Site_Id =
                    value.length > 0 ? value : [{ Sid: -1, Site_Id: "All Ro" }];
            } else {
                // If not found, set Site_Id to [-1]
                state.para.Site_Id = [{ Sid: -1, Site_Id: "All Ro" }];
            }
        } else {
            // For normal objects, check if already exists in Site_Id
            var temp = state.para.Site_Id;
            var index = temp.findIndex((item) => item.Sid === value.Sid);
            if (index !== -1) {
                // Remove the existing object
                state.para.Site_Id.splice(index, 1);
            } else {
                // Update with the new value
                state.para.Site_Id = value;
            }
        }
    },
    setsiteSid(state, value) {
        var indexv = value.findIndex((item) => item.Sid === -1);
        if (indexv !== -1) {
            var temp = state.para.Site_Id_Sid;
            var index = temp.findIndex((item) => item.Sid === -1);

            if (index !== -1) {
                state.para.Site_Id_Sid.splice(index, 1);
                value.splice(indexv, 1);
                state.para.Site_Id_Sid =
                    value.length > 0 ? value : [{ Sid: -1, Site_Id: "All Ro" }];
            } else {
                state.para.Site_Id_Sid = [{ Sid: -1, Site_Id: "All Ro" }];
            }
        } else {
            var temp = state.para.Site_Id_Sid;
            var index = temp.findIndex((item) => item.Sid === value.Sid);
            if (index !== -1) {
                state.para.Site_Id_Sid.splice(index, 1);
            } else {
                state.para.Site_Id_Sid = value;
            }
        }
    },
    setproductlist(state, items) {
        state.productlist = items;
    },
     setcurrency(state, items) {
        state.Currency = items;
    },
};
export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
