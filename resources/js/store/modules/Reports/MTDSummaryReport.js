function initialstate() {
    const currentDate = new Date();
    const startDate = new Date(currentDate);
    startDate.setDate(startDate.getDate());
    const StartminDay = `${startDate.getFullYear()}-${("0" + (startDate.getMonth() + 1)).slice(-2)}-${("0" + startDate.getDate()).slice(-2)}`;

    return {
        formLoading: false,
        tableLoading: false,
        reportdata: [],
        excel: [],
        divisionlist: [],
        para: {
            Date: StartminDay,
            Division_Id: null,
        }
    };
}

const getters = {
    formLoading: state => state.formLoading,
    tableLoading: state => state.tableLoading,
    reportdata: state => state.reportdata,
    para: state => state.para,
    excel: state => state.excel,
    divisionlist: state => state.divisionlist,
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
                    let err = error.response.data.message;
                    reject(err);
                })
                .finally(() => {
                    commit("setFormLoading", false);
                    resolve();
                });
        });
    },
    setdate({ commit }, value) {
        commit("mutatedate", value)
    },
    fetchdata({ commit, state }) {
        commit("setTableLoading", true);
        let params = _.cloneDeep(state.para);
        return new Promise((resolve, reject) => {
            axios
                .post("/report/mtdsummary/summary", params)
                .then(response => {
                    let details = response.data;
                    commit("setsummarylist", details);

                    let jsonExcel = [];
                    for (let i = 0; i < details.length; i++) {
                        let val = details[i];

                        let temp = {
                            "Customer No": val["Customer_No"],
                            "Customer Name": val["Customer_Name"],

                            // MTD Sales (ltr)
                            "MTD Petrol (ltr)": val["petrol_volume"],
                            "MTD Diesel (ltr)": val["diesel_volume"],
                            "MTD Total (ltr)": val["total_volume"],

                            // Without VAT
                            "Without VAT Petrol": val["petrol_amount1"],
                            "Without VAT Diesel": val["diesel_amount1"],
                            "Without VAT Total": val["total_amount1"],

                            // With VAT
                            "With VAT Petrol": val["petrol_amount"],
                            "With VAT Diesel": val["diesel_amount"],
                            "With VAT Total": val["total_amount"],

                            // Product Price/Ltr
                            "Petrol Price/Ltr": val["petrol_price"],
                            "Diesel Price/Ltr": val["diesel_price"],

                            // Discount Price/Ltr
                            "Petrol Discount/Ltr": val["petrol_discount"],
                            "Diesel Discount/Ltr": val["diesel_discount"],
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
    setDivisionId({ commit }, value) {
        commit("mutateDivisionId", value);

    },
    resetstate({ commit }) {
        commit("resetstate");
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
    setdivisionlist(state, list) {
        state.divisionlist = list;
    },
    mutateDivisionId(state, value) {
        state.para.Division_Id = value;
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