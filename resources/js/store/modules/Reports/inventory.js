function initialstate() {
    return {
        formLoading: false,
        tableLoading: false,
        inventory: [],
        para: {
            Site_Id: null,
            Start_Date: new Date(),
            End_Date: new Date(),
            Tank: null,
        },
        site: [],
        tanklist: [],
        excel: []
    };
}

const getters = {
    formLoading: state => state.formLoading,
    tableLoading: state => state.tableLoading,
    inventory: (state) => state.inventory,
    para: (state) => state.para,
    site: (state) => state.site,
    tanklist: (state) => state.tanklist,
    excel: (state) => state.excel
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
    fetchdata({ commit, state, dispatch }) {
        commit("setTableLoading", true);
        let params = _.cloneDeep(state.para);
        axios
            .post("/get-inventory", params)
            .then((response) => {
                let details = response.data;
                let jsonExcel = [];
                for (let i = 0; i < details.length; i++) {
                    let val = details[i];
                    let temp = {
                        "Inventory Id": val["Inventory_Id"],
                        "Inventory Date": val["Inventory_Date"],
                        "Tank No": val["Tank_No"],
                        "Product Name": val["Product_Name"],
                        "Volume": val["Volume"],
                        "Ullage": val["Ullage"],
                        "Height": val["Height"],
                        "Temperature": val["Temperature"],
                        "Water": val["Water"],
                        "Water Height": val["Water_Height"],
                        "DensityStatus": val["Density_Status"],
                        "DensityActual": val["DensityActual"],
                        "DensityAt15Deg": val["DensityAt15Deg"],
                        "HOS Received Date": val["Received_Date"],
                    };
                    jsonExcel.push(temp);
                }
                commit("setExcel", jsonExcel);
                commit("setinventory", details);
            })
            .catch((error) => {
                console.log(error);
            })
            .finally(() => {
                commit("setTableLoading", false);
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
        if (value != null) {
            dispatch("GetTankData");
        }
    },

    GetTankData({ commit, state }) {
        commit("setFormLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = {
                Site_Id: _.cloneDeep(state.para.Site_Id),
            };
            axios
                .post("/get/manualdecantation/tankdata", params)
                .then((response) => {
                    let details = response.data.tanklist;
                    let tankList = details.map((item) => ({
                        ...item,
                        // Create a custom label combining fields
                        Tank_Name:
                            `Tank -` + `${item.Tank_No} - ${item.Product_Name}`,
                    }));
                    commit("settanklist", tankList);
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
    setTank({ commit }, value) {
        commit("setTank", value);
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
    setSdate(state, value) {
        state.para.Start_Date = value;
    },
    setEdate(state, value) {
        state.para.End_Date = value;
    },
    setSiteId(state, value) {
        state.para.Site_Id = value;
    },
    setTank(state, value) {
        state.para.Tank = value;
    },
    setinventory(state, inventory) {
        state.inventory = inventory;
    },
    setsite(state, value) {
        state.site = value;
    },
    settanklist(state, items) {
        state.tanklist = items;
    },
    setExcel(state, items) {
        state.excel = items;
    }
};

export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
