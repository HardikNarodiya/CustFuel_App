// import * as XLSX from "xlsx";
import axios from "axios";

axios.defaults.headers.common["Authorization"] = `Bearer ${token}`;
function initialstate() {
    //this page working as both sides (create, update)
    return {
        loading: false,
        tableLoading: false,
        formLoading: false,
        mdulist: [],
        countrylist: [],
        para: {
            Mdu_No: null,
            Country_Id: null,
            Country: null,
            Product_No: null,
            Product_Name: null,
            Capacity: null,
            Netvolume: null,
            Unitprice: null,
            DName: null,
            DEmail: null,
            DMobileNo: null,
            Latitude: null,
            Longitude: null,
        },
        productlist: [
            { Product_No: 1, Product_Name: "Diesel" },
            { Product_No: 2, Product_Name: "Petrol" },
        ],
    };
}
// let searchCancelToken;
const getters = {
    loading: (state) => state.loading,
    formLoading: (state) => state.formLoading,
    tableLoading: (state) => state.tableLoading,
    mdulist: (state) => state.mdulist,
    countrylist: (state) => state.countrylist,
    productlist: (state) => state.productlist,
    para: (state) => state.para,
};
const actions = {
    //index page data get
    fetchdata({ commit }, page) {
        commit("setTableLoading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/relcon-tech/mdu-web/mdu/summary?page=" + page)
                .then((response) => {
                    let details = response.data;
                    commit("setmdudatalist", details.MduDataList);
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

    //Fetch division list as (country) (That's how we can map sites with country(division))
    fetchCountry({ commit }) {
        commit("setFormLoading", true);
        return new Promise((resolve, reject) => {
            axios
                // Division Work as Country
                .get("/relcon-tech/mdu-web/mdu/country/summary")
                .then((response) => {
                    let details = response.data;
                    commit("setcountrylist", details.CountryList);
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

    //Create MDU Data
    createmdudata({ commit, state }) {
        commit("setFormLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.para);
            axios
                .post("/relcon-tech/mdu-web/mdu/summary/create", params)
                .then((response) => {
                    message = response.data;
                })
                .catch((error) => {
                    commit("setFormLoading", false);
                    reject(error.response.data.message);
                })
                .finally(() => {
                    commit("setFormLoading", true);
                    resolve(message);
                });
        });
    },

    // Fetch MDU For Update by PrimaryId
    fetcheditdata({ commit }, value) {
        let message = "";
        commit("setFormLoading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/relcon-tech/mdu-web/mdu/summary/getbyid/" + value)
                .then((response) => {
                    let details = response.data.MDURow;
                    commit("mutatemdurow", details);
                })
                .catch((error) => {
                    commit("setFormLoading", false);
                    reject(error.response.data.message);
                    //Display error in sweet alert
                })
                .finally(() => {
                    commit("setFormLoading", false);
                    resolve(message);
                });
        });
    },
    // Update MDU
    updatemdudata({ commit, state }) {
        commit("setFormLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.para);
            axios
                .post("/relcon-tech/mdu-web/mdu/summary/update", params)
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
    //Delete MDU
    deletemdu({ commit }, RowId) {
        commit("setTableLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            axios
                .get("/relcon-tech/mdu-web/mdu/summary/delete/" + RowId)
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
    setMduno({ commit }, value) {
        commit("setMduno", value);
    },
    setCountryId({ commit }, value) {
        commit("setCountryId", value);
    },
    setProductId({ commit }, value) {
        commit("setProductId", value);
    },
    setCapacity({ commit }, value) {
        commit("setCapacity", value);
    },
    setNetvolume({ commit }, value) {
        commit("setNetvolume", value);
    },
    setUnitprice({ commit }, value) {
        commit("setUnitprice", value);
    },
    setDriverName({ commit }, value) {
        commit("setDriverName", value);
    },
    setDriverEmail({ commit }, value) {
        commit("setDriverEmail", value);
    },
    setDriverNo({ commit }, value) {
        commit("setDriverNo", value);
    },
    setLatitude({ commit }, value) {
        commit("setLatitude", value);
    },
    setLongitude({ commit }, value) {
        commit("setLongitude", value);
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
    setmdudatalist(state, list) {
        if (list.length == 0) {
            state.mdulist.data = list;
        } else {
            state.mdulist = list;
        }
    },
    setcountrylist(state, list) {
        state.countrylist = list;
    },
    setMduno(state, value) {
        state.para.Mdu_No = value;
    },
    setCountryId(state, list) {
        state.para.Country_Id = list?.id;
        state.para.Country = list?.Division_Name;
    },
    setProductId(state, list) {
        state.para.Product_No = list?.Product_No;
        state.para.Product_Name = list?.Product_Name;
    },
    setCapacity(state, value) {
        state.para.Capacity = value;
    },
    setNetvolume(state, value) {
        state.para.Netvolume = value;
    },
    setUnitprice(state, value) {
        state.para.Unitprice = value;
    },
    setDriverName(state, value) {
        state.para.DName = value;
    },
    setDriverEmail(state, value) {
        state.para.DEmail = value;
    },
    setDriverNo(state, value) {
        state.para.DMobileNo = value;
    },
    setLatitude(state, value) {
        state.para.Latitude = value;
    },
    setLongitude(state, value) {
        state.para.Longitude = value;
    },
    mutatemdurow(state, items) {
        state.para.rowid = items.id;
        state.para.Mdu_No = items.Mdu_No;
        state.para.Country_Id = items.Country_Id;
        state.para.Country = items.Country;
        state.para.Product_No = items.Product_No;
        state.para.Product_Name = items.Product_Name;
        state.para.Capacity = items.Capacity;
        state.para.Netvolume = items.Netvolume;
        state.para.Unitprice = items.Unitprice;
        state.para.DName = items.DName;
        state.para.DEmail = items.DEmail;
        state.para.DMobileNo = items.DMobileNo;
        state.para.Latitude = items.Latitude;
        state.para.Longitude = items.Longitude;
    },
};
export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
