function initialstate() {
    return {
        loading: false,
        reportdata: [],
        excel: [],
    };
}

const getters = {
    loading: (state) => state.loading,
    reportdata: (state) => state.reportdata,
    excel: (state) => state.excel,
};

const actions = {
    fetchdata({ commit, state }) {
        commit("setloading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/productsummary/summary")
                .then((response) => {
                    let details = response.data;
                    commit("setsummarylist", details);
                    let jsonExcel = [];

                    for (let i = 0; i < details.length; i++) {
                        let val = details[i];
                        let temp = {
                            "Plant Code": val["Site_Id"],
                            "Plant Name": val["site_name"],
                            Product: val["Product_Name"],
                            "Last Close Shift": val["last_close_time"],
                            "Card Sale": val["card_sale"],
                            "Credit Sale": val["credit_sale"],
                            "Cash Sale": val["cash_sale"],
                            "Last Stock": val["total_end_volume"],
                            "Accum&#46 Sale": val["accume_sale"],
                            "Accum&#46 Short": val["accume_short"],
                            "Short(%)": val["short"],
                        };
                        jsonExcel.push(temp);
                    }
                    commit("setExcel", jsonExcel);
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
    mutations,
};
