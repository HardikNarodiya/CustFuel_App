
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
        tableLoading: false,
        reportdata: [],
        excel: [],
        para: {
            Date: StartminDay,
        }
    };
}

const getters = {
    tableLoading: state => state.tableLoading,
    reportdata: state => state.reportdata,
    para: (state) => state.para,
    excel: (state) => state.excel
};

const actions = {

    setdate({ commit }, value) {
        commit("mutatedate", value)
    },
    fetchdata({ commit, state }) {
        commit("setTableLoading", true);
        let params = _.cloneDeep(state.para);
        return new Promise((resolve, reject) => {
            axios
                .post("/report/dailysales/summary", params)
                .then(response => {
                    let details = response.data;
                    commit("setsummarylist", details);

                    let jsonExcel = [];
                    for (let i = 0; i < details.length; i++) {
                        let val = details[i];
                        let totalShort = (parseFloat(val["Petrol_Accumeshort"]) || 0) + (parseFloat(val["Diesel_Accumeshort"]) || 0);
                        let shortPercentage = val["mtd"] && parseFloat(val["mtd"]) !== 0
                            ? ((totalShort / parseFloat(val["mtd"])) * 100).toFixed(2)
                            : "0.00"; // Avoid division by zero
                        let temp = {
                            "Plant Code": val["Site_Id"],
                            "Site Name": val["Site_Name"],
                            "Daily": val["daily"],
                            "MTD": val["mtd"],
                            "Projected": val["projected"],
                            "Target": val["target"],
                            "Achieved(%)": val['achieve'],
                            "Petrol Accume Short": val['Petrol_Accumeshort'],
                            "Petrol Accume Sale": val['Petrol_Accumesale'],
                            "Diesel Accume Short": val['Diesel_Accumeshort'],
                            "Diesel Accume Sale": val['Diesel_Accumesale'],
                            "Total Short": totalShort.toFixed(2),
                            "Short(%)": shortPercentage
                        };
                        jsonExcel.push(temp);
                    }
                    commit("setExcel", jsonExcel);
                })
                .catch(error => {
                    let err = error.response.data.message;
                    reject(err);
                })
                .finally(() => {
                    commit("setTableLoading", false);
                    resolve();
                });
        });
    },
    resetstate({ commit }) {
        commit("resetstate");
    }
};

const mutations = {
    resetstate(state) {
        state = Object.assign(state, initialstate());
    },
    setTableLoading(state, status) {
        state.tableLoading = status;
    },
    mutatedate(state, value) {
        state.para.Date = value;
    },
    setsummarylist(state, list) {
        state.reportdata = list;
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
    mutations
};