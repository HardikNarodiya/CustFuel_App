function formatDateTime(date) {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, "0");
    const day = String(date.getDate()).padStart(2, "0");
    const hours = String(date.getHours()).padStart(2, "0");
    const minutes = String(date.getMinutes()).padStart(2, "0");
    return `${year}/${month}/${day}`;
}
function initialstate() {
    const currentDate = new Date();
    currentDate.setDate(currentDate.getDate() - 1); // Subtract one day

    // Create a new Date object for End_Date with the same date as currentDate and time 5 minutes ahead
    const endDateTime = new Date();
    endDateTime.setHours(currentDate.getHours());
    endDateTime.setMinutes(currentDate.getMinutes() + 5);
    return {
        User: User,
        formLoading: false,
        tableLoading: false,
        Role_Id: null,
        para: {
            Cust_Id: null,
            Customer_Name: null,
            Start_Date: formatDateTime(currentDate),
            End_Date: formatDateTime(endDateTime),
        },
        customer: [],
        customerdata: [], //this is for Excel and Pdf header data
        reportdata: [],
        excel: [],
        user: [],
        ExcelHeader: [],
    };
}

const getters = {
    formLoading: (state) => state.formLoading,
    tableLoading: (state) => state.tableLoading,
    para: (state) => state.para,
    customer: (state) => state.customer,
    customerdata: (state) => state.customerdata,
    Role_Id: (state) => state.Role_Id,
    reportdata: (state) => state.reportdata,
    excel: (state) => state.excel,
    user: (state) => state.user,
    ExcelHeader: (state) => state.ExcelHeader,
};

const actions = {
    //For Get Customer list
    fetchcustomer({ commit }) {
        commit("setFormLoading", true);
        return new Promise((resolve, reject) => {
            axios
                .get("/customer/summary/report")
                .then((response) => {
                    let details = response.data;
                    //using js set Customer_Name modified as we want
                    let customerlist = details.customerlist.map((item) => ({
                        ...item,
                        // Create a custom label combining fields
                        Customer_Name: `${item.Customer_No} - ${item.Customer_Name}`,
                    }));
                    commit("setcustomerlist", customerlist);
                    commit("setuser", details.user);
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

        return new Promise((resolve, reject) => {
            const response = axios
                .post("/customer/reportdata", params)
                .then((response) => {
                    let jsonExcel = [];
                    let details = response.data.custreport;
                    let Customerdetails = response.data.Customer;
                    let imagePath = response.data.imagePath;
                    commit("setcustomerdata", details);
                    commit("mutatecustomerdata", Customerdetails);

                    // Excel Data
                    for (let i = 0; i < details.length; i++) {
                        let val = details[i];
                        jsonExcel.push({
                            Index: i + 1,
                            Station: val["Site_Id"],
                            StationName: val["Site_Name"],
                            Date: val["DateTime"],
                            "Order No": val["Order_No"],
                            "Reference No": val["OrderRefNo"],
                            "Truck No&#46;": val["Vehicle_No"],
                            Product: val["Product_Name"],
                            Quantity: val["Volume"],
                            "Unit Price": val["unit_price"],
                            Amount: val["FuelAmount"],
                            EntryType: val["EntryType"],
                            Cumulative: val["cumulative"],
                        });
                    }
                    commit("setExcel", jsonExcel);
                    const ReportDates =
                        params.Start_Date + " - " + params.End_Date;
                    const Currency =
                        Customerdetails.Payment_Currency == 1
                            ? "ZMW"
                            : Customerdetails.Payment_Currency == 2
                            ? "USD"
                            : Customerdetails.Payment_Currency == 3
                            ? "RWF"
                            : "";

                    //Set country wise modified office address (7= Rwanda)
                    const OfficeAddress =
                        Customerdetails.Country == 7
                            ? "Karan Kimironko Station,  Kimironko, Kigalim Rwanda"
                            : "P.O.BOX 31874, SUB 3/N1/609, OFF. ZAMBEZI ROAD, ROMA, LUSAKA - ZAMBIA";

                    // Excel Headers
                    let HeaderRows = [
                        `<table style="width: 100%; border-collapse: collapse; margin-bottom: 5px;">
                            <tr style="vertical-align: middle;">
                                <td style="text-align: left; font-weight: bold; font-size: 20px;">
                                        Karan Group
                                </td>
                                <td colspan="9"></td>
                                <td style="text-align: right; width: 120px; height: 50px;">
                                    <img src="${imagePath}" 
                                        alt="Logo" style="width: 100%; height: 100%; object-fit: contain; display: block;">
                                </td>    
                            </tr>                            
                            <tr>
                                <td colspan="5" style="text-align: left; font-weight: bold; border: 1px solid black; font-size: 15px;">
                                    ${OfficeAddress}
                                </td>
                            </tr>
                            <tr></tr>
                            <tr>
                                <td style="text-align: left; font-weight: bold; font-size: 15px;">Bill To :</td>
                                <td></td>
                                <td colspan="8" style="text-align: right; font-weight: bold; font-size: 15px;">Credit Days :-</td>
                                <td style="text-align: right; font-size: 15px;">0</td>
                            </tr>
                            <tr> 
                                <td style="text-align: left; font-weight: bold; font-size: 15px;">Customer Name :-</td>
                                <td style="text-align: left; font-size: 15px;"><strong>${Customerdetails.Customer_Name}</strong></td>
                                <td colspan="8" style="text-align: right; font-weight: bold; font-size: 15px;">Credit Limit :-</td>
                                <td style="text-align: right; font-size: 15px;"><strong>${Customerdetails.Opening_Balance}</strong></td>
                            </tr>
                            <tr>
                                <td  style="text-align:left; font-weight: bold; font-size: 15px;">Address :-</td>
                                <td style="text-align: left; font-size: 15px;"><strong>${Customerdetails.Address}</strong></td>
                                <td colspan="8"style="text-align: right; font-weight: bold; font-size: 15px;">Statement Period :-</td>
                                <td style="text-align: right; font-size: 15px;"><strong>${ReportDates}</strong></td>                               
                            </tr>                            
                            <tr>
                                <td style="text-align:left; font-weight: bold; font-size: 15px;">TPIN :-</td>
                                <td style="text-align: left; font-size: 15px;"><strong>${Customerdetails.Company_Register_No}</strong></td>
                                <td colspan="8"style="text-align: right; font-weight: bold; font-size: 15px;">Previous Balance :-</td>
                                <td style="text-align: right; font-size: 15px;"><strong>${Customerdetails.Previous_bal}  </strong></td>    
                            </tr>
                            <tr>
                                <td style="text-align:left; font-weight: bold; font-size: 15px;">Phone No :-</td>
                                <td style="text-align: left; font-size: 15px;"><strong>${Customerdetails.Mobile_No}</strong></td>
                                <td colspan="8"style="text-align: right; font-weight: bold; font-size: 15px;">Total Credit :-</td>
                                <td style="text-align: right; font-size: 15px;"><strong> ${Customerdetails.Total_Credit} </strong></td>    
                            </tr>                           
                            <tr>
                                <td style="text-align: left; font-weight: bold; font-size: 15px;">Currency :-</td>
                                <td style="text-align: left; font-size: 15px;"><strong>${Currency}</strong></td>
                                <td colspan="8" style="text-align: right; font-weight: bold; font-size: 15px;">Total Debit :-</td>
                                <td style="text-align: right; font-size: 15px;"><strong>${Customerdetails.Total_Debit}</strong></td>
                            </tr>
                            <tr>
                                <td></td>
                                <td></td>
                                <td colspan="8" style="text-align: right; font-weight: bold; font-size: 15px;">Total Due :-</td>
                                <td style="text-align: right; font-size: 15px;"><strong>${Customerdetails.Total_Due}</strong></td>
                            </tr>
                           
                            <tr></tr>
                        </table>`,
                    ];

                    // console.log(HeaderRows);
                    commit("setExcelHeader", HeaderRows);
                    resolve();
                })
                .catch((error) => {
                    reject(
                        error.response?.data?.message || "An error occurred"
                    );
                })
                .finally(() => {
                    commit("setTableLoading", false);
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
    setcustomer({ commit }, value) {
        commit("setcustomerdata", []);
        commit("setcustomer", value);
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
    setrollid(state, items) {
        state.Role_Id = items.Role_Id;
    },
    setcustomerlist(state, customer) {
        state.customer = customer;
        if (state.User != null && state.User.Role_Id === 5) {
            var index = state.customer.findIndex(
                (item) => item.Cust_Id === state.User.Custid
            );
            if (index !== -1) {
                state.para.Cust_Id = state.customer[index].Cust_Id;
            } else {
                console.log("Customer not found");
            }
        }
    },
    setcustomerdata(state, items) {
        state.reportdata = items;
    },
    setcustomer(state, value) {
        state.para.Cust_Id = value;
        var index = state.customer.findIndex((item) => item.Cust_Id === value);
        if (index !== -1) {
            state.para.Customer_Name = state.customer[index].Customer_Name;
        }
    },
    setExcel(state, items) {
        state.excel = items;
    },
    setuser(state, items) {
        state.user = items;
    },
    setExcelHeader(state, items) {
        state.ExcelHeader = items;
    },
    //this is for excel and pdf customer data put
    mutatecustomerdata(state, list) {
        state.customerdata = list;
    },
};

export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
