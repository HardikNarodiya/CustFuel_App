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
        isTankchartAvl: null,
    };
}

const getters = {
    formLoading: (state) => state.formLoading,
    tableLoading: (state) => state.tableLoading,
    para: (state) => state.para,
    excel: (state) => state.excel,
    site: (state) => state.site,
    recordlist: (state) => state.recordlist,
    isTankchartAvl: (state) => state.isTankchartAvl,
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
    FetchOffloadingData({ commit, state }) {
        commit("setTableLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.para);
            // Fetch OffloadingData report
            axios
                .post("/get/Offloading/report", params)
                .then((response) => {
                    let isTankchartAvl = response.data.isTankchartAvl;
                    commit("setIsTankchartAvl", isTankchartAvl);

                    let details = response.data.OffloadingData;
                    commit("setrecordlist", details);

                    let jsonExcel = [];
                    for (let i = 0; i < details.length; i++) {
                        let val = details[i];

                        let received_qty = parseFloat(val["received_qty"]) || 0;
                        let offloading_qty =
                            parseFloat(val["offloading_qty"]) || 0;
                        let meter_offloaded_qty =
                            parseFloat(val["Meter_Offloaded_Qty"]) || 0;

                        let dip_short = (received_qty - offloading_qty).toFixed(
                            2
                        );
                        let meter_short = (
                            received_qty - meter_offloaded_qty
                        ).toFixed(2);
                        let diff_meter_and_dip = (
                            meter_short - dip_short
                        ).toFixed(2);

                        let temp = {
                            PlantCode: val["Site_Id"] || "",
                            Delivery_Id: val["Delivery_Id"] || "",
                            Invoice_No: val["Invoice_No"] || "",
                            Shift_Id: val["Shift_Id"] || "",
                            Shift_No: val["Shift_No"] || "",
                            Tank_No: val["Tank_No"] || "",
                            Product_No: val["Product_No"] || "",
                            Product_Name: val["Product_Name"] || "",
                            Receive_Date: val["Sys_Gen_Time"] || "",
                            // Open_Dip: parseFloat(val["Start_Height"]) || 0,
                            ...(isTankchartAvl == 1 && {
                                Open_Dip: parseFloat(val["Start_Height"]) || 0,
                            }),
                            Open_Stock: parseFloat(val["Start_Volume"]) || 0,
                            // Close_Dip: parseFloat(val["End_Height"]) || 0,
                            ...(isTankchartAvl == 1 && {
                                Close_Dip: parseFloat(val["End_Height"]) || 0,
                            }),
                            Close_Stock: parseFloat(val["End_Volume"]) || 0,
                            Received_qty: received_qty,
                            Offloading_qty: offloading_qty,
                            Dip_Short: isNaN(dip_short) ? 0 : dip_short,
                            Meter_Receive_Qty: meter_offloaded_qty,
                            Meter_Short: isNaN(meter_short) ? 0 : meter_short,
                            Diff_Meter_And_Dip: isNaN(diff_meter_and_dip)
                                ? 0
                                : diff_meter_and_dip,
                            Loaded_From: val["loaded_from"] || "",
                            Driver_Name: val["Driver_Name"] || "",
                            Transporter_Name: val["Transaporter_Name"] || "",
                            Truck_No: val["Truck_No"] || "",
                            Allowance: "",
                            Deduction: "",
                            Supervisor_Name: val["Supervisor_Name"],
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
    },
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
        if (items.length > 1) {
            // Add "All" option at the beginning
            items.unshift({
                Site_Id: -1,
                Site_Name: "All Plants",
                Sid: -1,
            });
        }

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
    setIsTankchartAvl(state, value) {
        state.isTankchartAvl = value;
    },
};

export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
