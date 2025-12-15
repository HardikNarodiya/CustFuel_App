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
        recordlist: [],
        site: [],
        excel: [],
        para: {
            Site_Id: null,
            Start_Date: StartminDay,
            End_Date: StartminDay,
        },
    };
}

const getters = {
    formLoading: state => state.formLoading,
    tableLoading: state => state.tableLoading,
    para: (state) => state.para,
    excel: (state) => state.excel,
    site: (state) => state.site,
    recordlist: (state) => state.recordlist,
};

const actions = {
    fetchsitedata({ commit }) {
        commit("setFormLoading", true);
        return new Promise((resolve, reject) => {
            axios
                //Site lsit with siteid-name
                .get("/get-sitesforddl")
                .then((response) => {
                    let details = response.data;

                    //   Add "Select All" option as the first item
                    details.unshift({
                        Sid: -1,
                        Site_Id: -1,
                        Site_Name: "All Ro",
                    });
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
    FetchGoodsReceiptData({ commit, state }) {
        commit("setTableLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.para);
            // Fetch Tally sales details -
            axios
                .post("/get/goods-receipt/report", params)
                .then((response) => {
                    let details = response.data.GoodsReceiptData;
                    commit("setrecordlist", details);

                    let jsonExcel = [];
                    for (let i = 0; i < details.length; i++) {
                        let val = details[i];
                        let temp = {
                            "Plant Code": val["Site_Id"],
                            Dnote_No: val["Dnote_No"],
                            Product_Name: val["Product_Name"],
                            Dnote_Qty: val["Product_Quantity"],
                            Transporter: val["Transporter"],
                            Driver_Name: val["Driver_Name"],
                            Truck_Number: val["Truck_Number"],
                            Invoice_Date: val["Invoice_Date"],
                            Meter_Qty: val["meter_qty"],
                            Received_qty: val["net_qty"],
                            Offloading_qty: val["dip_qty"],
                            Shortage: val["net_qty"] - val["dip_qty"],
                            ...(val["FCC_Ack"] == 0 && {
                                Status: "Pending",
                            }),
                            ...(val["FCC_Ack"] == 0 && {
                                Status: "Pending",
                            }),
                            ...(val["FCC_Ack"] == 1 && {
                                Status: "Used",
                            }),
                        };
                        jsonExcel.push(temp);
                    }
                    commit("setExcel", jsonExcel);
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
    resetstate({ commit }) {
        commit("resetstate");
    },
    setSdate({ commit }, value) {
        commit("setSdate", value);
    },
    setEdate({ commit }, value) {
        commit("setEdate", value);
    },
    setSiteId({ commit, dispatch }, value) {
        commit("setSiteId", value);
    }
};

const mutations = {
    resetstate(state) {
        state = Object.assign(state, initialstate());
    },
    setFormLoading(state, status) {
        state.formLoading = status;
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
                state.para.Site_Id = state.site[0].Site_Id;
            }
        }
    },
    setrecordlist(state, list) {
        state.recordlist = list;
    },
    setSdate(state, value) {
        state.para.Start_Date = value;
    },
    setEdate(state, value) {
        state.para.End_Date = value;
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
