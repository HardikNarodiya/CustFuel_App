function initialstate() {
    const currentDate = new Date().toLocaleString("en-US", {
        timeZone: "Africa/Lusaka",
    });

    // Create a new Date object to avoid mutating the original
    const startDate = new Date(currentDate);

    // Subtract 3 hours and 30 minutes
    startDate.setHours(startDate.getHours());
    startDate.setMinutes(startDate.getMinutes());

    const StartminDay = `${startDate.getFullYear()}-${(
        "0" +
        (startDate.getMonth() + 1)
    ).slice(-2)}-${("0" + startDate.getDate()).slice(-2)} ${(
        "0" + startDate.getHours()
    ).slice(-2)}:${("0" + startDate.getMinutes()).slice(-2)}:${(
        "0" + startDate.getSeconds()
    ).slice(-2)}`;
    return {
        loading: false,
        formLoading: false,
        tableLoading: false,
        isNewShift: false,
        CurentShift: [],
        PumpReading: [],
        TankReading: [],
        attendantlist: [],
        pumptest: false,
        para: {
            IsManual: null,
            Shift_Id: null, //it will be use when we redirect to manual sale after shift reading store
            Site_Id: null,
            Start_Date: StartminDay,
            End_Date: StartminDay,
            Attendant: null,
            Sid: null,
            MaxTankHeight: null,
        },
        isTankchartAvl: null,
        Diplistalltank: [],
    };
}
// this is for to fetch current time of zambia
function GetCurrentDateTime() {
    const currentDate = new Date().toLocaleString("en-US", {
        timeZone: "Africa/Lusaka",
    });
    const startDate = new Date(currentDate);
    const currentDateTime = `${startDate.getFullYear()}-${(
        "0" +
        (startDate.getMonth() + 1)
    ).slice(-2)}-${("0" + startDate.getDate()).slice(-2)} ${(
        "0" + startDate.getHours()
    ).slice(-2)}:${("0" + startDate.getMinutes()).slice(-2)}:${(
        "0" + startDate.getSeconds()
    ).slice(-2)}`;

    return currentDateTime;
}

const getters = {
    loading: (state) => state.loading,
    formLoading: (state) => state.formLoading,
    tableLoading: (state) => state.tableLoading,
    isNewShift: (state) => state.isNewShift,
    para: (state) => state.para,
    CurentShift: (state) => state.CurentShift,
    PumpReading: (state) => state.PumpReading,
    TankReading: (state) => state.TankReading,
    attendantlist: (state) => state.attendantlist,
    pumptest: (state) => state.pumptest,
    isTankchartAvl: (state) => state.isTankchartAvl,
    Diplistalltank: (state) => state.Diplistalltank,
};

const actions = {
    fetchShiftDataById({ commit, state }, items) {
        // commit("setloading", true);
        commit("setTableLoading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            //Fetch Shift Data By RowId
            axios
                .post("/fetch/site-shift/row", items)
                .then((response) => {
                    let details = response.data;
                    let Attendantlist = details.AttendantList;
                    commit("mutateattendantlist", Attendantlist);

                    let isPumpTest = details.PumpTest;
                    commit("setIsPumpTest", isPumpTest);

                    let isTankchartAvl = details.isTankchartAvl;
                    commit("setIsTankchartAvl", isTankchartAvl);

                    let Diplistalltank = details.diplistalltank;
                    commit("setDiplistalltank", Diplistalltank);

                    if ("ShiftRowData" in details) {
                        //this is for automation connected sites
                        let ShiftRowData = details.ShiftRowData;
                        // Extracting the time portion from Open_Time
                        const time = ShiftRowData[0].Open_Time.split(" ")[1];
                        // Setting mod_shift_id in the desired format
                        // **************************************************************************************
                        var currentTime = GetCurrentDateTime(); // this is for to fetch current time of zambia
                        ShiftRowData[0].Close_Time = currentTime; //(Temp Set Default until we get proper solution)(08022025)(Gaurav)
                        ShiftRowData[0].Status = 1; //(Temp Set Default until we get proper solution)(08022025)(Gaurav)(Because it is require to calculate CASH in next Flow page (Manual Sale))
                        // **************************************************************************************
                        const shiftNumber = ShiftRowData[0].Shift_No;
                        const shiftLetter = String.fromCharCode(
                            64 + shiftNumber
                        ); //convert 1,2,3 to A,B,C
                        ShiftRowData[0].Shift_No_Letter = shiftLetter; //and push to current array for show in currentshift table
                        // *************************************************************************************
                        ShiftRowData[0].mod_shift_id = `Shift ${shiftLetter} - ${time}`;

                        const Sid = ShiftRowData[0].Sid;

                        commit("setshift", ShiftRowData);
                        commit("setSid", Sid);
                        //display close time based on shit no and open time ,if shift no ==1 -> open time + 8 hours, shift no == 2 -> open time + 16 hours
                        var shiftno = ShiftRowData[0].Shift_No;
                        var opentime = ShiftRowData[0].Open_Time;
                        var hoursToAdd =
                            shiftno == 1 ? 8 : shiftno == 2 ? 16 : 8;

                        let datenew = new Date(opentime.replace(" ", "T")); // Convert to Date object

                        datenew.setHours(datenew.getHours() + hoursToAdd);

                        // Format the date as 'Y-m-d H:i:s'
                        let year = datenew.getFullYear();
                        let month = String(datenew.getMonth() + 1).padStart(
                            2,
                            "0"
                        ); // Ensure two digits
                        let day = String(datenew.getDate()).padStart(2, "0");
                        let hours = String(datenew.getHours()).padStart(2, "0");
                        let minutes = String(datenew.getMinutes()).padStart(
                            2,
                            "0"
                        );
                        let seconds = String(datenew.getSeconds()).padStart(
                            2,
                            "0"
                        );

                        var newclosetime = `${year}-${month}-${day} ${hours}:${minutes}:${seconds}`;
                        commit("mutateclosetime", newclosetime);
                    } else {
                        //this is for not connected sites manual sites
                        let isManual = details.isManual;
                        let Pumplist = details.Pumplist;
                        let Tanklist = details.Tanklist;
                        let Site_Id = details.Site_Id;
                        let Sid = details.Sid;

                        commit("setSid", Sid);

                        commit("setisnewshift", true);
                        commit("setIsManual", isManual);
                        commit("setNewShiftPumplist", Pumplist); //this is for add pump mode (Electronic and Manual)(08022025)
                        // commit("setpumplist", Pumplist);
                        commit("settanklist", Tanklist);
                        commit("setsiteid", Site_Id);
                    }
                })
                .catch((error) => {
                    // commit("setloading", false);
                    commit("setTableLoading", false);
                    reject(error.resolve.data.message);
                })
                .finally(() => {
                    // commit("setloading", false);
                    commit("setTableLoading", false);
                    resolve(message);
                });
        });
    },
    //it is working as two way (start ,end)
    SaveShiftData({ commit, state }) {
        // commit("setloading", true);
        commit("setFormLoading", true);
        let message = "";
        let PayloadData = _.cloneDeep(state);
        return new Promise((resolve, reject) => {
            let params = "";
            var currentTime = GetCurrentDateTime(); // this is for to fetch current time of zambia
            if (PayloadData.isNewShift) {
                //For New Manual Shift Start Save
                params = {
                    Rowid: 0,
                    Site_Id: PayloadData.para.Site_Id,
                    Open_Time: PayloadData.para.Start_Date,
                    PumpReading: PayloadData.PumpReading,
                    TankReading: PayloadData.TankReading,
                };
            } else {
                //For  Manual Shift End Save
                params = {
                    Rowid: PayloadData.para.Rowid,
                    Close_Time: PayloadData.para.Start_Date,
                    PumpReading: PayloadData.PumpReading,
                    TankReading: PayloadData.TankReading,
                };
            }
            // Save Shift close data details -
            axios
                .post("/save/site-shift/data", params)
                .then((response) => {
                    message = response.data;
                })
                .catch((error) => {
                    message = error.response.data.message;
                    // commit("setloading", false);
                    commit("setFormLoading", false);
                    reject(message);
                })
                .finally(() => {
                    // commit("setloading", false);
                    commit("setFormLoading", false);
                    resolve(message);
                });
        });
    },
    resetstate({ commit }) {
        commit("resetstate");
    },
    setpumpStartTotvalue({ commit }, data) {
        commit("mutatepumpStartTotvalue", data);
    },
    setpumpEndTotvalue({ commit }, data) {
        commit("mutatepumpEndTotvalue", data);
    },
    settankStartVolvalue({ commit }, data) {
        commit("mutatetankStartVolvalue", data);
    },
    settankEndVolvalue({ commit }, data) {
        commit("mutatetankEndVolvalue", data);
    },
    setPumpattendant({ commit }, data) {
        commit("mutatePumpAttendant", data);
    },
    setPumpTestvalue({ commit }, data) {
        commit("mutatePumpTestValue", data);
    },
    setSale({ commit }, data) {
        commit("SetSale", data);
    },
    updatePumpReading({ commit }, value) {
        commit("setpumplist", value);
    },
    //this is for using Tank Open Dip cal. OpenStock (21022025)(Drashti)
    settankOpenDipvalue({ commit, state, dispatch }, data) {
        commit("mutatetankOpenDipvalue", data);
        if (data.value != "" && data.value != null) {
            var isopendip = true;
            var Sid = state.para.Sid;
            var Tank_No = state.TankReading[data.index].Tank_No;
            var Tank_Height = data.value;
            var dipdata = {
                Sid: Sid,
                Tank_No: Tank_No,
                Tank_Height: Tank_Height,
                isopendip: isopendip,
                index: data.index,
            };
            return dispatch("gettankvolbyheight", dipdata);
        } else {
            let data1 = {
                //empty values
                index: data.index,
                value: data.value,
            };
            commit("mutatetankStartVolvalue", data1);
        }
    },
    //this is for using Tank Close Dip cal. CloseStock (21022025)(Drashti)
    settankCloseDipvalue({ commit, state, dispatch }, data) {
        commit("mutatetankCloseDipvalue", data);
        if (data.value != "" && data.value != null) {
            var isopendip = false;
            var Sid = state.para.Sid;
            var Tank_No = state.TankReading[data.index].Tank_No;
            var Tank_Height = data.value;
            var dipdata = {
                Sid: Sid,
                Tank_No: Tank_No,
                Tank_Height: Tank_Height,
                isopendip: isopendip,
                index: data.index,
            };
            return dispatch("gettankvolbyheight", dipdata);
        } else {
            let data1 = {
                //empty values
                index: data.index,
                value: data.value,
            };
            commit("mutatetankEndVolvalue", data1);
        }
    },
    setTankStartVol({ commit }, value) {
        commit("mutatetankStartVolvalue", value);
    },
    setTankEndVol({ commit }, value) {
        commit("mutatetankEndVolvalue", value);
    },
    //fetch Tank vol. by height using chart (21022025)(Drashti)
    gettankvolbyheight({ commit, state }, dipdata) {
        // commit("setloading", true);
        let message = "";
        return new Promise((resolve, reject) => {
            var params = {
                Sid: dipdata.Sid,
                Tank_No: dipdata.Tank_No,
                Tank_Height: dipdata.Tank_Height,
            };
            axios
                .post("/get/tankvolbyheight", params)
                .then((response) => {
                    if (response.data.length == 0) {
                        message =
                            "Stock Data Is Not Available <br>For " +
                            dipdata.Tank_Height +
                            " Dip !"; // send error msg when tank chart data is not available for the site
                    } else if (response.data.status == 400) {
                        message = response.data.message;
                    } else {
                        let volume = response.data.volume;
                        let index = dipdata.index;
                        let data = {
                            index: index,
                            value: volume,
                        };

                        let max_height = response.data.max_height;
                        commit("setMaxtankheight", max_height);
                        message = "";
                        if (dipdata.isopendip == true) {
                            commit("mutatetankStartVolvalue", data);
                        } else {
                            commit("mutatetankEndVolvalue", data);
                        }
                    }
                })
                .catch((error) => {
                    // commit("setloading", false);
                    reject(error.resolve.data.message);
                })
                .finally(() => {
                    // commit("setloading", false);
                    resolve(message);
                });
        });
    },
    setCloseTime({ commit }, value) {
        commit("mutateclosetime", value);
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
    setisnewshift(state, status) {
        state.isNewShift = status;
    },
    // -------------------------------------------------------------------------------------------------------------
    //this is for manual sites
    setIsManual(state, item) {
        state.para.IsManual = item;
    },
    setpumplist(state, list) {
        state.PumpReading = list;
    },
    settanklist(state, list) {
        state.TankReading = list;
        // Sort array by Tank_No in ascending order
        state.TankReading.sort((a, b) => a.Tank_No - b.Tank_No);
        let alldip = state.Diplistalltank;

        state.TankReading = state.TankReading.map((tank) => {
            let matchingDip = alldip.find(
                (dip) => dip.Tank_No === tank.Tank_No
            );

            return {
                ...tank,
                dip_values: matchingDip
                    ? JSON.parse(matchingDip.dip_values)
                    : [], // Parse the dip_values JSON string
            };
        });
    },
    setsiteid(state, item) {
        state.para.Site_Id = item;
        // var index = state.sit.findIndex((x) => x.id === value);
    },
    mutateattendantlist(state, list) {
        state.attendantlist = list;
    },
    // ------------------------------------------------------------------------------------------------------
    // For If New Shift Start add pump mode in list (08022025)
    setNewShiftPumplist(state, item) {
        state.PumpReading = item; // pump JSON
        for (let i = 0; i < state.PumpReading.length; i++) {
            // Ensure Mode and isELCSelected exist, otherwise initialize them
            if (!state.PumpReading[i].hasOwnProperty("Mode")) {
                state.PumpReading[i].Mode = "Electronic";
            }
            if (!state.PumpReading[i].hasOwnProperty("isELCSelected")) {
                state.PumpReading[i].isELCSelected = true;
            }

            // Check for duplicates only for admin users
            if (User.Role_Id === 1 || User.Role_Id === 2) {
                const pump = state.PumpReading[i];
                const isDuplicateExists = state.PumpReading.some(
                    (p, index) =>
                        index !== i && // Exclude the current pump
                        p.Pump_No === pump.Pump_No &&
                        p.DU_No === pump.DU_No &&
                        p.Nozzle_No === pump.Nozzle_No
                );

                if (!isDuplicateExists) {
                    // Create and insert the duplicate only if it doesn't exist
                    const duplicate = {
                        ...pump,
                        Mode: "Manual",
                        isELCSelected: false,
                    };
                    state.PumpReading.splice(i + 1, 0, duplicate);
                    i++; // Skip the newly inserted duplicate in the next iteration
                }
            }
        }
    },
    // =============================================================================================================
    setshift(state, item) {
        state.CurentShift = item;
        state.para.Shift_Id = item[0]; //Shift Id In para for Further Use such as pass data to other page(While Enter Shift End Readings)(08022025)
        if (item != null) {
            state.para.Rowid = item[0].id; // set for row update
            state.para.Site_Id = item[0].Site_Id; // set for row update
            state.TankReading = JSON.parse(item[0].Tank_Json); // tank JSON
            // Sort array by Tank_No in ascending order
            state.TankReading.sort((a, b) => a.Tank_No - b.Tank_No);
            //add dip values for dropdowb in array - TankReading
            let alldip = state.Diplistalltank;

            state.TankReading = state.TankReading.map((tank) => {
                let matchingDip = alldip.find(
                    (dip) => dip.Tank_No === tank.Tank_No
                );

                return {
                    ...tank,
                    dip_values: matchingDip
                        ? JSON.parse(matchingDip.dip_values)
                        : [], // Parse the dip_values JSON string
                };
            });

            state.PumpReading = JSON.parse(item[0].Pump_Json); // pump JSON

            for (let i = 0; i < state.PumpReading.length; i++) {
                // Ensure Mode and isELCSelected exist, otherwise initialize them
                if (!state.PumpReading[i].hasOwnProperty("Mode")) {
                    state.PumpReading[i].Mode = "Electronic";
                }
                if (!state.PumpReading[i].hasOwnProperty("isELCSelected")) {
                    state.PumpReading[i].isELCSelected = true;
                }

                // Check for duplicates only for admin users
                if (User.Role_Id === 1 || User.Role_Id === 2) {
                    const pump = state.PumpReading[i];
                    const isDuplicateExists = state.PumpReading.some(
                        (p, index) =>
                            index !== i && // Exclude the current pump
                            p.Pump_No === pump.Pump_No &&
                            p.DU_No === pump.DU_No &&
                            p.Nozzle_No === pump.Nozzle_No
                    );

                    if (!isDuplicateExists) {
                        // Create and insert the duplicate only if it doesn't exist
                        const duplicate = {
                            ...pump,
                            Mode: "Manual",
                            isELCSelected: false,
                        };
                        state.PumpReading.splice(i + 1, 0, duplicate);
                        i++; // Skip the newly inserted duplicate in the next iteration
                    }
                }
            }
        }
    },
    setshiftlist(state, item) {
        state.ShiftList = item;
    },
    mutatepumpStartTotvalue(state, data) {
        state.PumpReading[data.index].Start_Totalizer = data.value;
    },
    mutatepumpEndTotvalue(state, data) {
        state.PumpReading[data.index].End_Totalizer = data.value;
    },
    mutatetankStartVolvalue(state, data) {
        state.TankReading[data.index].Start_Volume = data.value;
        //Set value in initial vol key in tank array
        state.TankReading[data.index].Ini_Volume = data.value;
    },
    mutatetankEndVolvalue(state, data) {
        state.TankReading[data.index].End_Volume = data.value;
        //Set value in initial vol key in tank array
        state.TankReading[data.index].Ini_Final_Volume = data.value;
    },
    mutatePumpAttendant(state, data) {
        state.PumpReading[data.index].Attendant = data.value.id;
        state.PumpReading[data.index].Attendant_Name = data.value.First_Name;
    },
    setIsPumpTest(state, value) {
        state.pumptest = value;
    },
    mutatePumpTestValue(state, data) {
        state.PumpReading[data.index].PumpTest_Value = data.value;
    },
    SetSale(state, index) {
        // set Difference_Tot new key in PumpReading
        var Start_Totalizer = state.PumpReading[index].Start_Totalizer;
        var End_Totalizer = state.PumpReading[index].End_Totalizer;
        var PumpTest_Value = state.PumpReading[index].PumpTest_Value;
        if (PumpTest_Value == undefined) {
            // no column of Pump Test
            PumpTest_Value = 0.0;
        }
        var Difference_Tot = 0.0;
        if (End_Totalizer != 0 && End_Totalizer != null) {
            Difference_Tot = End_Totalizer - Start_Totalizer - PumpTest_Value;
        }
        state.PumpReading[index].Difference_Tot = Difference_Tot.toFixed(2);
    },
    // set Sid
    setSid(state, value) {
        state.para.Sid = value;
    },

    //this is for using Tank Open Dip cal. OpenStock (21022025)(Drashti)
    mutatetankOpenDipvalue(state, data) {
        state.TankReading[data.index].Open_Dip = data.value;
    },
    //this is for using Tank Close Dip cal. CloseStock (21022025)(Drashti)
    mutatetankCloseDipvalue(state, data) {
        state.TankReading[data.index].Close_Dip = data.value;
    },
    //fetch Tank vol. by height using TankChart (21022025)(Drashti)
    setMaxtankheight(state, value) {
        state.para.MaxTankHeight = value;
    },
    mutateclosetime(state, value) {
        state.para.Start_Date = value;
    },
    setIsTankchartAvl(state, value) {
        state.isTankchartAvl = value;
    },
    setDiplistalltank(state, items) {
        state.Diplistalltank = items;
    },
};

export default {
    namespaced: true,
    state: initialstate,
    getters,
    actions,
    mutations,
};
