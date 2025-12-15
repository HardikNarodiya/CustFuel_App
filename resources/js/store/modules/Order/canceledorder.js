import * as XLSX from "xlsx";

function initialstate() {
    return {
        loading: false,
        tableLoading: false,
        formLoading: false,
        // Role_Id: null,
        UserRole: [],
        canceledorder: [],
        customer: [],
        para: {
            cus: null,
        },
    };
}
const getters = {
    loading: (state) => state.loading,
    formLoading: (state) => state.formLoading,
    tableLoading: (state) => state.tableLoading,
    canceledorder: (state) => state.canceledorder,
    para: (state) => state.para,
    // Role_Id: (state) => state.Role_Id,
    UserRole: (state) => state.UserRole,
    customer: (state) => state.customer,
};
const actions = {
    fetchdata({ commit }, { custid, page }) {
        commit("setTableLoading", true);
        // let custoid = value;
        let params = {
            custid: custid,
        };
        return new Promise((resolve, reject) => {
            axios
                // .get("/order/canceled/summary/" + custoid)
                .post(`/order/canceled/summary?page=${page}`, { params })
                .then((response) => {
                    let canceledorder = response.data.canceledorder;
                    commit("setcanceledorder", canceledorder);

                    let userrole = response.data.UserRole;
                    commit("setuserrole", userrole);

                    //using js set Customer_Name modified as we want
                    let customerlist = response.data.customer.map((item) => ({
                        ...item,
                        // Create a custom label combining fields
                        Customer_Name: `${item.Customer_No} - ${item.Customer_Name}`,
                    }));
                    commit("setcustomerlist", customerlist);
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
    // canceledordersbycus({ commit }, value) {
    //     commit("setloading", true);
    //     return new Promise((resolve, reject) => {
    //         axios
    //             .get("/order/canceled/summary")
    //             .then((response) => {
    //                 let canceledorder = response.data.canceledorder;
    //                 commit("setcanceledorder", canceledorder);

    //                 let userrole = response.data.UserRole;
    //                 commit("setuserrole", userrole);

    //                 let customer = response.data.customer;
    //                 commit("setcustomerlist", customer);
    //             })
    //             .catch((error) => {
    //                 let err = error.response.data.message;
    //                 reject(err);
    //             })
    //             .finally(() => {
    //                 commit("setloading", false);
    //                 resolve();
    //             });
    //     });
    // },
    //search order for customer login
    SearchOrderByOrderNo({ commit }, orderno) {
        commit("setTableLoading", true);
        var params = {
            orderno: orderno,
            orderlisttype: "canceled",
        };
        return new Promise((resolve, reject) => {
            axios
                //Site lsit with siteid-name
                .post("/get-orderbyorderno", params)
                .then((response) => {
                    let details = response.data.orderdata;
                    commit("setcanceledorder", details);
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
                .post("/export/CanceledOrder", params)
                .then((response) => {
                    const CanceledOrder = response.data.canceledorder;
                    const wb = XLSX.utils.book_new();
                    const wsCanceledOrder =
                        XLSX.utils.json_to_sheet(CanceledOrder);
                    XLSX.utils.book_append_sheet(
                        wb,
                        wsCanceledOrder,
                        "CanceledOrder"
                    );
                    const filename = `CanceledOrderList.xlsx`;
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
    setcanceledorder(state, canceledorder) {
        state.canceledorder = canceledorder;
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
};
export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
