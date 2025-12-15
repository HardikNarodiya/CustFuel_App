//<!-- TALLY OLD REPORT (Fetch data from Tally data table) -->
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
        formLoading: false,
        tableLoading: false,
        recordlist: [],
        division: [],
        site: [],
        excel: [],
        para: {
            Division_Id: null,
            Site_Id: null,
            Start_Date: StartminDay,
            End_Date: StartminDay,
        },
    };
}

const getters = {
    formLoading: (state) => state.formLoading,
    tableLoading: (state) => state.tableLoading,
    para: (state) => state.para,
    excel: (state) => state.excel,
    division: (state) => state.division,
    site: (state) => state.site,
    recordlist: (state) => state.recordlist,
};

const actions = {
    //working from 06022025 (Work as Country)
    fetchdevisiondata({ commit }) {
        commit("setFormLoading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/fetch/division/tallydata/summary")
                .then((response) => {
                    let details = response.data;
                    commit("setdivision", details); //Set as country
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
    //fetch Ro details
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
    FetchTallySalesData({ commit, state }) {
        commit("setTableLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.para);
            // Fetch Tally sales details -
            axios
                .post("/get/tally-sales/report", params)
                .then((response) => {
                    let details = response.data.TallySalesResult;
                    let jsonExcel = [];
                    for (let i = 0; i < details.length; i++) {
                        let val = details[i];
                        let temp = {
                            "Inv Date": val["Inv_Date"],
                            "Inv No": "",
                            "Reference No&#46;": "",
                            "VOUCHER TYPE": val["Voucher_Type"],
                            "Sales Ledger": val["Sales_Ledger"],
                            "Party Name": val["Party_Name"],
                            "SKU Name": val["SKU_Name"],
                            "Godown ": val["Godown"],
                            "Qty ": val["Qty"],
                            "Base Price": val["Base_Price"],
                            "Amount ": val["Amount"],
                            // Add Discount_amount only if Division_Id == 7(Rwanda)
                            ...(params.Division_Id === 7
                                ? { "Discount Amount": val["Discount_Amt"] }
                                : {}),
                            "VAT ": val["VAT"],
                            "Grand total": val["Grand_total"],
                            "NARRATION ": val["NARRATION"],
                            "PO No": val["PO_No"],
                            "PODate ": val["PODate"],
                            "TruckNo ": val["TruckNo"],
                            Qty: val["Qty"],
                            "Cost Center": val["Cost_Center"],
                            "TSC Payable": val["TSC_Payable"],
                            "CNT ": val["CNT"],
                            "Shift UDF": val["Shift_UDF"],
                            "Currency ": val["Currency"],
                            "Customer Refrence No": val["Customer_Refrence_No"],
                            "D Note No": val["D_Note_No"],
                            //They Required this columns for their use we put values according to their requirement (24032025)
                            "Exchange Rate": 0,
                            Unit: 0,
                            "Payment Type":
                                val["Payment_Type"] == "CREDIT"
                                    ? '="02"'
                                    : '="01"', // this is ( '="value"' ) indicates set column as text in excel
                            "Stock in out": "11",
                            "In Exopmt": "NO",
                            "VAT Code": "A",
                            "VAT Rate": "16",
                            "VAT Amount": val["VAT"],
                            "Taxable Amount ": val["Amount"], //they want two column of "Taxable Amount"
                            "Taxable Amount": val["Amount"],
                            "Actu Q": val["Qty"],
                            Currency: "ZMW",
                        };
                        jsonExcel.push(temp);
                    }
                    commit("setExcel", jsonExcel);
                    commit("setrecordlist", details);
                })
                .catch((error) => {
                    // console.log(error);
                    commit("setTableLoading", false);
                    reject(error.resolve.data.message);
                })
                .finally(() => {
                    commit("setTableLoading", false);
                    resolve(message);
                });
        });
    },
    setDivisionId({ commit, dispatch, state }, value) {
        commit("setrecordlist", []);
        commit("setDivisionId", value);
        if (state.para.Site_Id != null) {
            commit("setSiteId", null);
        }
        commit("setsite", []);
        if (value != null) {
            dispatch("ddlchangedivision", value);
        }
    },
    ddlchangedivision({ commit }, divisionid) {
        // get sites division id-

        commit("setFormLoading", true);
        axios
            .get("/get-sitesbydivision/" + divisionid)
            .then((response) => {
                //using js set site_name modified as we want
                let siteList = response.data.map((item) => ({
                    ...item,
                    // Create a custom label combining fields
                    Site_Name: `${item.Site_Id} - ${item.Site_Name}`,
                }));
                commit("setsite", siteList);
            })
            .catch((error) => {
                let err = error.response.data.message;
                reject(err);
            })
            .finally(() => {
                commit("setFormLoading", false);
            });
    },
    //old Not working(31082024)
    NOTFetchTallySalesData({ commit, state }) {
        commit("setloading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            let params = _.cloneDeep(state.para);
            // Fetch Tally sales details -
            axios
                .post("/get/tally-sales/report", params)
                .then((response) => {
                    let details = response.data.TallySalesResult;
                    let startDate = new Date(state.para.Start_Date);
                    let InvoiceDate =
                        ("0" + startDate.getDate()).slice(-2) +
                        "-" +
                        ("0" + (startDate.getMonth() + 1)).slice(-2) +
                        "-" +
                        startDate.getFullYear();
                    let PoDate =
                        ("0" + startDate.getDate()).slice(-2) +
                        "." +
                        ("0" + (startDate.getMonth() + 1)).slice(-2) +
                        "." +
                        startDate.getFullYear();
                    let jsonExcel = [];
                    for (let i = 0; i < details.length; i++) {
                        let val = details[i];
                        let temp = {
                            "Inv Date": InvoiceDate,
                            "Inv No":
                                val["Transaction_Id"] != undefined
                                    ? val["Transaction_Id"]
                                    : "",
                            "Reference No.": "",
                            // voucher type condition
                            //1. Sales + site name
                            // Set "voucher Type" using
                            ...(() => {
                                let VoucherType;
                                if (val["MOP"] === "CREDIT") {
                                    VoucherType =
                                        "Sales&nbsp;" +
                                        val["ro_name"]
                                            .replace(/[^a-zA-Z0-9 \.,-]/g, "")
                                            .trim();
                                } else if (val["MOP"] === "CASH") {
                                    VoucherType =
                                        "Sales&nbsp;" +
                                        val["Site_Name"]
                                            .replace(/[^a-zA-Z0-9 \.,-]/g, "")
                                            .trim();
                                } else if (val["MOP"] === "CARD") {
                                    VoucherType =
                                        "Sales&nbsp;" +
                                        val["ro_name"]
                                            .replace(/[^a-zA-Z0-9 \.,-]/g, "")
                                            .trim();
                                } else {
                                    VoucherType = ""; // Default case, if needed
                                }

                                return { "Voucher Type": VoucherType };
                            })(),
                            "Sales Ledger": "Fuel Retail Sales",

                            //3 conditions in patyname
                            // (1. Cash =>Party_Name= 'site_name'+Collection)
                            // (2. Credit =>Party_Name= 'Site_Name' =>actual customer_name)
                            // (1. Card =>Party_Name= 'order_no'+'site_name' =>actual cardname+sitename )
                            // "Party Name": val["Site_Name"],

                            // Set "Party Name" using else if conditions
                            ...(() => {
                                let partyName;
                                if (val["MOP"] === "CREDIT") {
                                    partyName = val["site_name"];
                                } else if (val["MOP"] === "CASH") {
                                    partyName =
                                        val["Site_Name"] + " Collection";
                                } else if (val["MOP"] === "CARD") {
                                    partyName =
                                        val["order_no"] + " " + val["ro_name"];
                                } else {
                                    partyName = ""; // Default case, if needed
                                }
                                return { "Party Name": partyName };
                            })(),

                            "SKU Name": val["skuname"].replace(/\s/g, "&nbsp;"),
                            ...(val["ro_name"] == undefined
                                ? { Godown: val["Site_Name"] + " Location" }
                                : { Godown: val["ro_name"] + " Location" }),
                            // "Godown ": "Mazabuka Location",
                            Qty: val["tot_volume"],
                            "Base Price": val["base_price"],
                            "Amount ": val["amount"],
                            "VAT ": val["vat_amount"],
                            "Grand total": val["grand_amount"],
                            "NARRATION ": val["narration"],
                            // "PO No": val["Transaction_Id"],
                            // Set "PO No" using else if conditions
                            ...(() => {
                                let PONo;
                                if (val["MOP"] === "CREDIT") {
                                    PONo = val["order_no"];
                                } else if (val["MOP"] === "CASH") {
                                    PONo = val["shift"] == "Shift A" ? 1 : 2;
                                } else if (val["MOP"] === "CARD") {
                                    PONo = val["Transaction_Id"];
                                } else {
                                    PONo = ""; // Default case, if needed
                                }
                                return { "PO No": PONo };
                            })(),
                            "PODate ": PoDate,
                            //Truck no condition
                            // 1. If Mop cash then fix Cash Sale
                            ...(() => {
                                let TruckNo;
                                if (val["MOP"] === "CREDIT") {
                                    TruckNo = val["Vehicle_No"];
                                } else if (val["MOP"] === "CASH") {
                                    TruckNo = "CASH SALE";
                                } else if (val["MOP"] === "CARD") {
                                    TruckNo =
                                        val["order_no"] + " " + val["ro_name"];
                                } else {
                                    TruckNo = ""; // Default case, if needed
                                }
                                return { "TruckNo ": TruckNo };
                            })(),
                            // ...(val["Vehicle_No"] != undefined
                            //     ? { "TruckNo ": val["Vehicle_No"] }
                            //     : { "TruckNo ": "" }),
                            "Qty ": val["tot_volume"],
                            "Cost Center": val[""],
                            "TSC Payable": val[""],
                            "CNT ": val[""],
                            "Shift UDF": val[""],
                            "Currency ": val[""],
                            "Customer Refrence No": val[""],
                            "D Note No": val[""],
                        };
                        jsonExcel.push(temp);
                    }

                    commit("setExcel", jsonExcel);
                    commit("setrecordlist", details);

                    const worksheet = XLSX.utils.json_to_sheet(jsonExcel);
                    const workbook = XLSX.utils.book_new();
                    XLSX.utils.book_append_sheet(workbook, worksheet, "Report");

                    // Write file (this will be in UTF-8)
                    XLSX.writeFile(workbook, "TallySalesReport.xlsx");

                    // Optionally, convert to CSV and save
                    const csvData = XLSX.utils.sheet_to_csv(worksheet, {
                        FS: ",",
                        RS: "\r\n",
                        forceQuotes: true,
                    });
                })
                .catch((error) => {
                    // console.log(error);
                    commit("setloading", false);
                    reject(error.resolve.data.message);
                })
                .finally(() => {
                    commit("setloading", false);
                    resolve(message);
                });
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
        commit("setrecordlist", []);
        commit("setSiteId", value);
    },
    setDate({ commit }, data) {
        commit("setDate", data);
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
    setdivision(state, list) {
        state.division = list;
    },
    setsite(state, items) {
        state.site = items;
        if (state.User !== null) {
            if (state.User.Role_Id == 4 && state.site.length == 1) {
                state.para.Site_Id = [state.site[0].Site_Id];
            }
        }
        if (items.length > 1) {
            items.unshift({ id: -1, Site_Id: -1, Site_Name: "All Plants" });
        }
    },
    setSiteId(state, value) {
        //set value in array because we set query accordig array
        // state.para.Site_Id = [value];
        state.para.Site_Id = value;

        // if (value.includes(-1)) {
        //     var temp = state.para.Site_Id;
        //     var index = temp.indexOf(-1);
        //     var indexv = value.indexOf(-1);
        //     if (index !== -1 && indexv !== -1) {
        //         // Remove the element at the found index

        //         // if (state.para.Site_Id.length > 1) {
        //         if (state.para.Site_Id.length != 1) {
        //             state.para.Site_Id.splice(index, 1);
        //             value.splice(indexv, 1);
        //             state.para.Site_Id = value;
        //         } else {
        //             state.para.Site_Id.splice(index, 1);
        //             value.splice(indexv, 1);
        //             state.para.Site_Id = value;
        //         }
        //         if (value.length === 0) {
        //             state.para.Site_Id = [-1];
        //         }
        //         // }
        //     } else {
        //         // state.para.Device_Id = value;
        //         state.para.Site_Id = [];
        //         state.para.Site_Id.push(-1);
        //     }
        // } else {
        //     var temp = state.para.Site_Id;
        //     var index = temp.indexOf(value);
        //     if (index !== -1) {
        //         // Remove the element at the found index
        //         state.para.Site_Id.splice(index, 1);
        //     } else {
        //         state.para.Site_Id = value;
        //     }
        // }
    },
    setrecordlist(state, list) {
        state.recordlist = list;
    },
    setDivisionId(state, value) {
        state.para.Division_Id = value;
    },
    setSdate(state, value) {
        state.para.Start_Date = value;
    },
    setEdate(state, value) {
        state.para.End_Date = value;
    },
    setExcel(state, items) {
        state.excel = items;
    },
};

function utf8ToAnsi(str) {
    let encodedStr = unescape(encodeURIComponent(str));
    let ansiStr = "";
    for (let i = 0; i < encodedStr.length; i++) {
        ansiStr += String.fromCharCode(encodedStr.charCodeAt(i) & 0xff);
    }
    return ansiStr;
}
export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
