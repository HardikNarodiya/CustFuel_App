function initialstate() {
    return {
        loading: false,
        formLoading: false,
        tableLoading: false,
        attendantlist: [],
        shiftlist: [],
        Trxdata: [],
        productlist: [],
        cardtypelist: [],
        para: {
            Site_Id: null,
            Shift_Id: null,
        },
    };
}

const getters = {
    loading: (state) => state.loading,
    formLoading: state => state.formLoading,
    tableLoading: state => state.tableLoading,
    para: (state) => state.para,
    attendantlist: (state) => state.attendantlist,
    Trxdata: (state) => state.Trxdata,
    productlist: (state) => state.productlist,
    cardtypelist: (state) => state.cardtypelist,
    shiftlist: (state) => state.shiftlist,
};

const actions = {
    fetcheditdata({ commit, state }, transid) {
        commit("setFormLoading", true);
        let params = {
            transid: transid,
        };
        return new Promise((resolve, reject) => {
            axios
                .post("/fetch-trx-bytransid", params)
                .then((response) => {
                    let trans_details = response.data.trans_details; //transaction details
                    commit("settrxdata", trans_details);

                    let attendantlist = response.data.attendantlist; // dsm ddl
                    commit("setattendantlist", attendantlist);

                    let productlist = response.data.productlist; // product dropdown
                    commit("setproductlist", productlist);

                    let shiftlist = response.data.shiftlist; // shift dropdown
                    commit("setshiftlist", shiftlist);

                    let cardtypelist = response.data.cardtypelist; // cardtype dropdown
                    commit("setcardtypelist", cardtypelist);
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
    resetstate({ commit }) {
        commit("resetstate");
    },
    setvolume({ commit }, value) {
        commit("setnewvolume", value);
    },
    setremark({ commit }, value) {
        commit("setremark", value);
    },
    setattendant({ commit }, list) {
        commit("setattendantdetails", list);
    },
    setproduct({ commit }, value) {
        commit("setproduct", value);
    },
    setshiftid({ commit }, value) {
        commit("setshiftid", value);
    },
    setmachinetype({ commit }, data) {
        commit("setmachinetype", data);
    },
    updateTrxdata({ commit, state }, value) {
        commit("setTableLoading", true);
        let params = value;
        let message = "";
        return new Promise((resolve, reject) => {
            axios
                .post("/update/transaction", params)
                .then((response) => {
                    message = response.data;
                })
                .catch((error) => {
                    let err = error.response.data.message;
                    reject(err);
                })
                .finally(() => {
                    commit("setTableLoading", false);
                    resolve(message);
                });
        });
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
    setnewvolume(state, value) {
        state.Trxdata.Volume = value;
        var unitprice = state.Trxdata.Unit_Price;
        var newamt = value * unitprice;
        state.Trxdata.Amount = newamt; // set new amout for new volume
    },
    settrxdata(state, list) {
        state.Trxdata = list;
    },
    setattendantlist(state, list) {
        state.attendantlist = list;
    },
    setremark(state, value) {
        state.Trxdata.Remark = value;
    },
    setattendantdetails(state, list) {
        state.Trxdata.Route_Id2 = list.First_Name;
        state.Trxdata.DSM_No = list.id;
    },
    setproductlist(state, list) {
        state.productlist = list;
    },
    setproduct(state, value) {
        state.Trxdata.Product_Name = value.Product_Name;
        state.Trxdata.New_ProPrice = value.Price;
        state.Trxdata.Product_No = value.Product_No;
    },
    setshiftlist(state, items) {
        state.shiftlist = items;
    },
    setshiftid(state, value) {
        state.Trxdata.Shift_Id = value;
    },
    setcardtypelist(state, list) {
        state.cardtypelist = list;
    },
    setmachinetype(state, value) {
        state.Trxdata.Depo_No = value;
    },
};

export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
