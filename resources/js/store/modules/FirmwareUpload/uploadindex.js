function initialstate() {
    return {
        loading: false,
        para: {
            File: "",
            Type_Id: 1
        },
        typelist: [
            {
                Type_Id: 1,
                Type_Name: "BOS"
            },
            {
                Type_Id: 2,
                Type_Name: "Interface Card"
            },
            {
                Type_Id: 3,
                Type_Name: "Wireless Slave"
            },
            {
                Type_Id: 4,
                Type_Name: "Keypad"
            }
        ]
    };
}
const getters = {
    loading: state => state.loading,
    para: state => state.para,
    typelist:state => state.typelist
};
const actions = {
    fetchdata({ commit, state }, value) {
        commit("setloading", true);
    },
    createdata({ commit, state }) {
        commit("setloading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            const config = {
                headers: { "content-type": "multipart/form-data" }
            };
            let formData = new FormData();
            let params = _.cloneDeep(state.para);
            formData.append("file", params.File);
            formData.append("firmware_type", params.Type_Id);
            axios
                .post("/upload/firmware", formData, config)
                .then(response => {
                    message = response.data.message;
                })
                .catch(error => {
                    reject(error.response.data.message);
                })
                .finally(() => {
                    commit("setloading", false);
                    resolve(message);
                });
        });
    },
    setfile({ commit }, payload) {
        commit("mutatefile", payload);
    },
    settype({commit},value){
        commit("mutatetype", value);
    },
    resetstate({ commit }) {
        commit("resetstate");
    }
};
const mutations = {
    resetstate(state) {
        state = Object.assign(state, initialstate());
    },
    setloading(state, status) {
        state.loading = status;
    },
    mutatefile(state, payload) {
        state.para.File = payload;
    },
    mutatetype(state, value){
        state.para.Type_Id = value;
    }
};
export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations
};
