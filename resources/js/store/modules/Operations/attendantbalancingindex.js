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
        loading: false,
        tableLoading: false,
        formLoading: false,
        isDisable: true,
        site: [],
        shiftlist: [],
        recordlist: [],
        para: {
            Sid: null, //it will be use in Decandation page when Shift flow goes
            Card_Slip_File: "",
            Deposit_Slip_File: "",
            Site_Id: null,
            Shift_Id: null,
            Start_Date: StartminDay,
            Deposite_Amount: null,
            MobilePay_Amount: null,
            SitePetty_Cash: null,
            Petty_Cash: null,
            Remark: null,
            AuthType: null,
        },
        authorizedlist: [
            {
                AuthType: "Head",
            },
            {
                AuthType: "Manager",
            },
        ],
    };
}

const getters = {
    loading: (state) => state.loading,
    formLoading: (state) => state.formLoading,
    tableLoading: (state) => state.tableLoading,
    isDisable: (state) => state.isDisable,
    para: (state) => state.para,
    site: (state) => state.site,
    shiftlist: (state) => state.shiftlist,
    recordlist: (state) => state.recordlist,
    authorizedlist: (state) => state.authorizedlist,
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
                    commit("setFormLoading", false);
                    let err = error.response.data.message;
                    reject(err);
                })
                .finally(() => {
                    commit("setFormLoading", false);
                    resolve();
                });
        });
    },
    FetchShiftData({ commit, state }) {
        commit("setTableLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.para);
            // Fetch shift details from trx -
            axios
                .post("/get/attendent/shift-trx", params)
                .then((response) => {
                    let details = response.data.ShiftTrxData;
                    commit("setrecordlist", details);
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
    //Get Shift List By open time
    updateShiftOptions({ commit, state }) {
        commit("setFormLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = {
                Site_Id: _.cloneDeep(state.para.Site_Id),
                Start_Date: _.cloneDeep(state.para.Start_Date),
            };
            // Fetch shift details -
            axios
                .post("/get/attendent/shift", params)
                .then((response) => {
                    let details = response.data.Shiftlist;
                    commit("setshiftlist", details);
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
    //save Attendent Balancing (from now using only 1 button for both save (Cash collect & deposite))(20022025)
    SaveBalancing({ commit, state }) {
        commit("setFormLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            const config = {
                headers: { "content-type": "multipart/form-data" },
            };
            let formData = new FormData();
            let params = _.cloneDeep(state);
            let AttendentData = {
                Site_Id: params.para.Site_Id,
                Sid: params.para.Shift_Id.Sid,
                Shift_Id: params.para.Shift_Id.Shift_Id,
                Shift_No: params.para.Shift_Id.Shift_No,
                BalanceData: params.recordlist,
                Deposite_Slip_Amount: params.para.Deposite_Amount,
                MobilePay_Amount: params.para.MobilePay_Amount,
                PettyCash_Amount: params.para.Petty_Cash,
                SitePettyCash_Amount: params.para.SitePetty_Cash,
                PettyCash_Remark: params.para.Remark,
                Dsm_Date: params.para.Start_Date,
                Type: "Card",
            };

            //set for loop because card images might be multiple
            if (
                params.para.Card_Slip_File != null &&
                params.para.Card_Slip_File != ""
            ) {
                for (var i = 0; i < params.para.Card_Slip_File.length; i++) {
                    let file = params.para.Card_Slip_File[i];
                    formData.append("Card_Slip_File[" + i + "]", file);
                }
            } else {
                formData.append("Card_Slip_File", []);
            }
            if (
                params.para.Deposit_Slip_File != null &&
                params.para.Deposit_Slip_File != ""
            ) {
                for (var i = 0; i < params.para.Deposit_Slip_File.length; i++) {
                    let file = params.para.Deposit_Slip_File[i];
                    formData.append("Deposit_Slip_File[" + i + "]", file);
                }
            } else {
                formData.append("Deposit_Slip_File", []);
            }
            formData.append("AttendentData", JSON.stringify(AttendentData));
            // Save Attendent details
            axios
                .post("/save/attendent/balance", formData, config)
                .then((response) => {
                    message = response.data;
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
    // From (20022025) not in use (because using SaveBalancing function save deposite data)
    SaveDepositeBalancing({ commit, state }) {
        commit("setFormLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            const config = {
                headers: { "content-type": "multipart/form-data" },
            };

            let formData = new FormData();
            let params = _.cloneDeep(state);
            let AttendentData = {
                Site_Id: params.para.Site_Id,
                Sid: params.para.Shift_Id.Sid,
                Shift_Id: params.para.Shift_Id.Shift_Id,
                Shift_No: params.para.Shift_Id.Shift_No,
                Deposite_Slip_Amount: params.para.Deposite_Amount,
                MobilePay_Amount: params.para.MobilePay_Amount,
                Dsm_Date: params.para.Start_Date,
                Type: "Deposit",
            };

            //set for loop because card images might be multiple
            if (params.para.Card_Slip_File != null) {
                for (var i = 0; i < params.para.Card_Slip_File.length; i++) {
                    let file = params.para.Card_Slip_File[i];
                    formData.append("Card_Slip_File[" + i + "]", file);
                }
            }
            if (params.para.Deposit_Slip_File != null) {
                for (var i = 0; i < params.para.Deposit_Slip_File.length; i++) {
                    let file = params.para.Deposit_Slip_File[i];
                    formData.append("Deposit_Slip_File[" + i + "]", file);
                }
            }
            formData.append("AttendentData", JSON.stringify(AttendentData));
            // Save Attendent details
            axios
                .post("/save/attendent/balance", formData, config)
                .then((response) => {
                    message = response.data;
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

    resetstate({ commit }) {
        commit("resetstate");
    },
    setSiteId({ commit, dispatch }, value) {
        commit("setrecordlist", []);
        commit("setshiftlist", []);
        commit("setShiftId", null);
        commit("setSiteId", value);
        if (value != null) {
            dispatch("updateShiftOptions");
        }
    },
    setSdate({ commit }, value) {
        commit("setShiftId", null);
        commit("setrecordlist", []);
        commit("setshiftlist", []);
        commit("setSdate", value);
    },
    setShiftId({ commit }, data) {
        commit("setShiftId", data);
    },
    setCashDepovalue({ commit }, data) {
        commit("mutateCashDepovalue", data);
    },
    setCardimagefile({ commit }, payload) {
        commit("mutateCardfile", payload);
    },
    setDepositimagefile({ commit }, payload) {
        commit("mutateDepositfile", payload);
    },
    setdepositeAmount({ commit }, payload) {
        commit("mutatedepositeAmount", payload);
    },
    setMobilePayAmount({ commit }, payload) {
        commit("mutateMobilePayAmount", payload);
    },
    SetSid({ commit }, value) {
        commit("SetSid", value);
    },
    setPettyCash({ commit }, value) {
        commit("setPettyCash", value);
    },
    setRemark({ commit }, value) {
        commit("setRemark", value);
    },
    setAuthorized({ commit }, value) {
        commit("setAuthorized", value);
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
    setSiteId(state, items) {
        if (items != null && items != "" && typeof items !== "object") {
            const matchedSite = state.site.find(
                (item) => item.Site_Id == items
            );
            state.para.Site_Id = matchedSite.Site_Id;
            state.para.SitePetty_Cash = matchedSite.Petty_Cash;
            state.isDisable = true;
        } else {
            state.para.Site_Id = items?.Site_Id ?? null;
            state.para.SitePetty_Cash = items?.Petty_Cash ?? null;
            if (items == null) {
                state.isDisable = true;
            }
        }
        // state.para.Site_Id = value;
    },
    SetSid(state, value) {
        state.para.Sid = value;
    },
    setsite(state, items) {
        state.site = items;
        if (state.User !== null) {
            if (state.User.Role_Id == 4 && state.site.length == 1) {
                state.para.Site_Id = state.site[0].Site_Id;
                state.para.SitePetty_Cash = state.site[0].Petty_Cash;
            }
        }
    },
    setSdate(state, value) {
        state.para.Start_Date = value;
    },
    setshiftlist(state, list) {
        state.shiftlist = list;
    },
    setShiftId(state, value) {
        state.para.Shift_Id = value;
    },
    setrecordlist(state, value) {
        state.recordlist = value;
    },
    // mutateCashDepovalue(state, data) {
    //     state.recordlist[data.index].cash_deposit = isNaN(data.value)
    //         ? 0
    //         : data.value;
    //     // Convert to numeric and handle NaN by setting it to 0
    //     const cashDepo = parseFloat(state.recordlist[data.index].cash_deposit);
    //     const cash = parseFloat(state.recordlist[data.index].cash);
    //     const difference = cashDepo - cash;
    //     // Format the difference to two decimal places
    //     state.recordlist[data.index].difference = difference.toFixed(2);
    //     //set Save Btn Enable
    //     if (parseFloat(cashDepo) != 0 || parseFloat(cashDepo) != "") {
    //         state.isDisable = false;
    //     } else {
    //         state.isDisable = true;
    //     }
    // },

    mutateCashDepovalue(state, data) {
        state.recordlist[data.index].cash_deposit = isNaN(data.value)
            ? 0
            : data.value;
        // Convert to numeric and handle NaN by setting it to 0
        const cashDepo = parseFloat(state.recordlist[data.index].cash_deposit);
        const cash = parseFloat(state.recordlist[data.index].temp_difference);
        const difference = cashDepo + cash;
        // Format the difference to two decimal places
        state.recordlist[data.index].difference = difference.toFixed(2);
        //set Save Btn Enable
        if (parseFloat(cashDepo) != 0 || parseFloat(cashDepo) != "") {
            state.isDisable = false;
        } else {
            state.isDisable = true;
        }
    },

    mutateCardfile(state, file) {
        state.para.Card_Slip_File = file;
    },
    mutateDepositfile(state, file) {
        state.para.Deposit_Slip_File = file;
    },
    mutatedepositeAmount(state, value) {
        state.para.Deposite_Amount = value;
        state.isDisable = false;
    },
    mutateMobilePayAmount(state, value) {
        state.para.MobilePay_Amount = value;
        state.isDisable = false;
    },
    setPettyCash(state, value) {
        state.para.Petty_Cash = value;
    },
    setRemark(state, value) {
        state.para.Remark = value;
    },
    setAuthorized(state, value) {
        state.para.AuthType = value;
    },
};

export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
