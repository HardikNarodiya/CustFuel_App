function initialstate() {
    return {
        loading: false,
        tableLoading: false,
        formLoading: false,
        Ro_Name: [],
        firstName: "",
        lastName: "",
        TAGID: "",
        Role_Id: "Attendant",
        user: [],
        rolist: [],
        usertypelist: [
            {
                User_Type: 1,
                Type_Name: "ALL SITE ACCESS",
            },
            {
                User_Type: 2,
                Type_Name: "CORPORATION USER",
            },
            {
                User_Type: 3,
                Type_Name: "DIVISION USER",
            },
            {
                User_Type: 4,
                Type_Name: "DEALER",
            },
        ],
        para: {
            Sid: null,
            Ro_Name: null,
            firstName: null,
            lastName: null,
            TAGID: null,
        },
    };
}
const getters = {
    loading: (state) => state.loading,
    formLoading: (state) => state.formLoading,
    tableLoading: (state) => state.tableLoading,
    user: (state) => state.user,
    rolist: (state) => state.rolist,
    usertypelist: (state) => state.usertypelist,
    para: (state) => state.para,
};
const actions = {
    fetchdata({ commit }) {
        commit("setTableLoading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/Attendant/summary")
                .then((response) => {
                    let details = response.data;
                    commit("setuser", details);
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
    deleteAttendant({ commit }, RowId) {
        commit("setTableLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            axios
                .get("/Attendant/summary/delete/" + RowId)
                .then((response) => {
                    message = response.data.message;
                })
                .catch((error) => {
                    commit("setTableLoading", false);
                    message = error.response.data.message;
                    reject(message);
                })
                .finally(() => {
                    commit("setTableLoading", false);
                    resolve(message);
                });
        });
    },
    // fetchrole({ commit }) {
    //     commit("setloading", true);
    //     axios
    //         .get("/Attendantrole/summary")
    //         .then(response => {
    //             let details = response.data;
    //             details.splice(0, 1);
    //             commit("setuserrolelist", details);
    //         })
    //         .catch(error => {
    //             //Display error in sweet alert
    //         })
    //         .finally(() => {
    //             commit("setloading", false);
    //         });
    // },
    fetchrocode({ commit }) {
        commit("setFormLoading", true);
        axios
            .get("/get-sitesforddl")
            .then((response) => {
                let details = response.data;
                // details.splice(0, 1);
                commit("setrolist", details);
            })
            .catch((error) => {
                commit("setFormLoading", false);
                //Display error in sweet alert
            })
            .finally(() => {
                commit("setFormLoading", false);
            });
    },

    createdata({ commit, state }) {
        commit("setFormLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.para);
            axios
                .post("/Attendant/summary/create", params)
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

    fetcheditdata({ commit, dispatch }, value) {
        commit("setFormLoading", true);
        axios
            .get("/Attendant/summary/get/" + value)
            .then((response) => {
                let details = response.data;
                commit("mutateparauser", details);
                dispatch("filterusertype");
            })
            .catch((error) => {
                commit("setFormLoading", false);
                //Display error in sweet alert
            })
            .finally(() => {
                commit("setFormLoading", false);
            });
    },
    updatedata({ commit, state }) {
        commit("setFormLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.para);
            axios
                .post("/Attendant/summary/update", params)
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
    setname({ commit }, value) {
        commit("setname", value);
    },
    setloginid({ commit }, value) {
        commit("setloginid", value);
    },
    setpassword({ commit }, value) {
        commit("setpassword", value);
    },
    setconfpass({ commit }, value) {
        commit("setconfpass", value);
    },
    setrole({ commit, dispatch }, value) {
        commit("setrole", value);
        commit("setusertype", "");
        dispatch("filterusertype");
    },
    filterusertype({ commit, state }) {
        commit("setFormLoading", true);
        let params = _.cloneDeep(state.para);
        let roleid = params.Role_Id;
        let typelist = [];
        if (roleid == 1) {
            typelist = [
                {
                    User_Type: 1,
                    Type_Name: "ALL SITE ACCESS",
                },
                {
                    User_Type: 2,
                    Type_Name: "CORPORATION USER",
                },
                {
                    User_Type: 3,
                    Type_Name: "DIVISION USER",
                },
                {
                    User_Type: 4,
                    Type_Name: "DEALER",
                },
            ];
        } else if (roleid == 4) {
            typelist = [
                {
                    User_Type: 2,
                    Type_Name: "CORPORATION USER",
                },
                {
                    User_Type: 3,
                    Type_Name: "DIVISION USER",
                },
                {
                    User_Type: 4,
                    Type_Name: "DEALER",
                },
            ];
        } else {
            typelist = [
                {
                    User_Type: 1,
                    Type_Name: "ALL SITE ACCESS",
                },
            ];
        }
        commit("setusertypelist", typelist);
        commit("setFormLoading", false);
    },
    setusertype({ commit }, value) {
        commit("setusertype", value);
    },
    setroname({ commit }, value) {
        commit("setroname", value);
    },
    setfirstname({ commit }, value) {
        commit("setfirstname", value);
    },
    setlastname({ commit }, value) {
        commit("setlastname", value);
    },
    settagid({ commit }, value) {
        commit("settagid", value);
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
    setuser(state, user) {
        state.user = user;
    },
    setrolist(state, userrole) {
        state.rolist = userrole;
    },
    setusertypelist(state, list) {
        state.usertypelist = list;
    },
    mutateparauser(state, value) {
        (state.para.id = value.id),
            (state.para.Sid = value.Sid),
            (state.para.Ro_Name = value.Site_Id),
            (state.para.firstName = value.First_Name),
            (state.para.lastName = value.Last_Name),
            (state.para.TAGID = value.Tag_Id);
    },
    setname(state, value) {
        state.para.Name = value;
    },
    setloginid(state, value) {
        state.para.Login_Id = value;
    },
    setpassword(state, value) {
        state.para.password = value;
    },
    setconfpass(state, value) {
        state.para.Confirm_Password = value;
    },
    setrole(state, value) {
        state.para.Role_Id = value;
    },
    setusertype(state, value) {
        state.para.User_Type = value;
    },
    setroname(state, value) {
        state.para.Ro_Name = value;
    },
    setfirstname(state, value) {
        state.para.firstName = value;
    },
    setlastname(state, value) {
        state.para.lastName = value;
    },
    settagid(state, value) {
        state.para.TAGID = value;
    },
};
export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
