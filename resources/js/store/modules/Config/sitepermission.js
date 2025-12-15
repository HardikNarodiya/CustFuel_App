function initialstate() {
    return {
        loading: false,
        tableLoading: false,
        formLoading: false,
        sitelist: [],
        divisionlist: [],
        subdivisionlist: [],
        siteaccess: [],
        divisionaccess: [],
        allselected: false,
        usertype: null,
        userid: null,
        user: [],
    };
}
const getters = {
    loading: (state) => state.loading,
    formLoading: (state) => state.formLoading,
    tableLoading: (state) => state.tableLoading,
    sitelist: (state) => state.sitelist,
    divisionlist: (state) => state.divisionlist,
    subdivisionlist: (state) => state.subdivisionlist,
    siteaccess: (state) => state.siteaccess,
    divisionaccess: (state) => state.divisionaccess,
    allselected: (state) => state.allselected,
    usertype: (state) => state.usertype,
    user: (state) => state.user,
};
const actions = {
    fetchdata({ commit, state }, value) {
        commit("setTableLoading", true);
        commit("setuserid", value);
        axios
            .get("/sitepermissiondata/summary/" + value)
            .then((response) => {
                let details = response.data;
                commit("setsitelist", details.site);
                commit("setusertype", details.usertype);
                commit("setdivision", details.division);
                commit("setsubdivision", details.subdivision);
                commit("setsiteaccess", details.usersiteaccess);
                commit("setdivisionaccess", details.divisionsiteaccess);
                commit("mutateuser", details.user);

                let totalsitelength = details.site.length;
                let siteaccesslength = details.usersiteaccess.length;
                if (details.usertype == 2) {
                    totalsitelength = details.division.length;
                    siteaccesslength = details.divisionsiteaccess.length;
                }
                if (totalsitelength == siteaccesslength) {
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
    updateusersitepermissiondata({ commit, state }) {
        commit("setFormLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state);
            let data = {
                User_Id: params.userid,
                User_Type: params.usertype,
                SiteList: params.siteaccess,
            };
            if (params.usertype == 2) {
                data = {
                    User_Id: params.userid,
                    User_Type: params.usertype,
                    DivisionList: params.divisionaccess,
                };
            }
            if (params.usertype == 3) {
                // OPERATIONS DATA COORDINATOR
                data = {
                    User_Id: params.userid,
                    User_Type: params.usertype,
                    DivisionList: params.divisionaccess,
                };
            }
            axios
                .post("/siteaccess/summary/update", data)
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
    setaccess({ commit }, data) {
        commit("mutateselectall", false);
        commit("mutateaccess", data);
    },
    setselectall({ commit }, value) {
        commit("setsiteaccess", []);
        commit("setdivisionaccess", []);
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
    setsitelist(state, sitelist) {
        state.sitelist = sitelist;
    },
    setusertype(state, usertype) {
        state.usertype = usertype;
    },
    setdivision(state, list) {
        state.divisionlist = list;
    },
    setsubdivision(state, list) {
        state.subdivisionlist = list;
    },
    setsiteaccess(state, siteaccess) {
        state.siteaccess = siteaccess;
    },
    setdivisionaccess(state, divisionaccess) {
        state.divisionaccess = divisionaccess;
    },
    setuserid(state, userid) {
        state.userid = userid;
    },
    mutateaccess(state, data) {
        if (state.usertype == 1 || state.usertype == 4) {
            if (data.ischecked == 1) {
                var index = state.siteaccess.indexOf(data.value); // The indexOf() function returns the index of the given value, and if it’s not present in the array, the function will return -1.
                if (index == -1) {
                    state.siteaccess.push(data.value); // Push value on array if not already present
                }
            } else {
                var index = state.siteaccess.indexOf(data.value); // find index by value
                if (index !== -1) {
                    state.siteaccess.splice(index, 1); // remove 1 element from array if present by index
                }
            }
            let totalsitelength = state.sitelist.length;
            let siteaccesslength = state.siteaccess.length;
            if (totalsitelength == siteaccesslength) {
                state.allselected = true;
            }
        } else {
            if (data.ischecked == 1) {
                var index = state.divisionaccess.indexOf(data.value); // The indexOf() function returns the index of the given value, and if it’s not present in the array, the function will return -1.
                if (index == -1) {
                    state.divisionaccess.push(data.value); // Push value on array if not already present
                }
            } else {
                var index = state.divisionaccess.indexOf(data.value); // find index by value
                if (index !== -1) {
                    state.divisionaccess.splice(index, 1); // remove 1 element from array if present by index
                }
            }
            let totaldivisionlength = state.divisionlist.length; //division
            // if (state.usertype == 3) {
            //     //subdivision
            //     totaldivisionlength = state.subdivisionlist.length;
            // }
            let divisionaccesslength = state.divisionaccess.length;
            if (totaldivisionlength == divisionaccesslength) {
                state.allselected = true;
            }
        }
    },
    mutateselectall(state, value) {
        state.allselected = value;
        if (state.allselected) {
            if (state.usertype == 2 || state.usertype == 3) {
                //division
                for (var div in state.divisionlist) {
                    state.divisionaccess.push(
                        state.divisionlist[div].id.toString()
                    );
                }
            }
            // else if (state.usertype == 3) {
            //     //subdivision
            //     for (var div in state.subdivisionlist) {
            //         state.divisionaccess.push(
            //             state.subdivisionlist[div].id.toString()
            //         );
            //     }
            // }
            else {
                //site
                for (var site in state.sitelist) {
                    state.siteaccess.push(state.sitelist[site].id.toString());
                }
            }
        }
    },
    mutateuser(state, item) {
        state.user = item;
    },
};
export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
