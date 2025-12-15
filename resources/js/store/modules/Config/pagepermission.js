function initialstate() {
    return {
        loading: false,
        tableLoading: false,
        formLoading: false,
        pagelist: [],
        roleaccess: [],
        allselected: false,
        para: {
            id: null,
        },
    };
}
const getters = {
    loading: (state) => state.loading,
    formLoading: (state) => state.formLoading,
    tableLoading: (state) => state.tableLoading,
    pagelist: (state) => state.pagelist,
    roleaccess: (state) => state.roleaccess,
    allselected: (state) => state.allselected,
    para: (state) => state.para,
};
const actions = {
    fetchdata({ commit, state }, value) {
        commit("setTableLoading", true);
        commit("setroleid", value);
        axios
            .get("/pagelist/summary/" + value)
            .then((response) => {
                let details = response.data;
                commit("setpagelist", details.pagelist);
                commit("setroleaccess", details.rolepageaccess);
                let totalpagelength = details.pagelist.length;
                let roleaccesslength = details.rolepageaccess.length;
                if (totalpagelength == roleaccesslength) {
                    state.allselected = true;
                }
            })
            .catch((error) => {
                commit("setTableLoading", false);
                //Display error in sweet alert
            })
            .finally(() => {
                commit("setTableLoading", false);
            });
    },
    updateroledata({ commit, state }) {
        commit("setTableLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.para);
            let pageaccess = state.roleaccess.toString();
            let data = {
                id: params.id,
                Page_Access: pageaccess,
            };
            axios
                .post("/userrole/summary/update", data)
                .then((response) => {
                    message = response.data;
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
    setaccess({ commit }, data) {
        commit("mutateselectall", false);
        commit("mutateaccess", data);
    },
    setselectall({ commit }, value) {
        commit("setroleaccess", []);
        commit("mutateselectall", value);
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
    setpagelist(state, pagelist) {
        state.pagelist = pagelist;
    },
    setroleaccess(state, roleaccess) {
        state.roleaccess = roleaccess;
    },
    setroleid(state, id) {
        state.para.id = id;
    },
    mutatepara(state, value) {
        state.para = value;
    },
    mutateaccess(state, data) {
        if (data.ischecked == 1) {
            var index = state.roleaccess.indexOf(data.value); // The indexOf() function returns the index of the given value, and if it’s not present in the array, the function will return -1.
            if (index == -1) {
                state.roleaccess.push(data.value); // Push value on array if not already present
            }
        } else {
            var index = state.roleaccess.indexOf(data.value); // find index by value
            if (index !== -1) {
                state.roleaccess.splice(index, 1); // remove 1 element from array if present by index
            }
        }
        let totalpagelength = state.pagelist.length;
        let roleaccesslength = state.roleaccess.length;
        if (totalpagelength == roleaccesslength) {
            state.allselected = true;
        }
    },
    mutateselectall(state, value) {
        state.allselected = value;
        if (state.allselected) {
            for (var page in state.pagelist) {
                state.roleaccess.push(
                    state.pagelist[page].Permission_Name.toString()
                );
            }
        }
    },
};
export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
