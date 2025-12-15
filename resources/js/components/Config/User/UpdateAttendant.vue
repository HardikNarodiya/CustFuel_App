<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <form @submit.prevent="submitform" class="form-horizontal">
                <div class="card-body">
                    <div class="position-relative">
                        <div v-if="formLoading"
                            class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                            style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                            <i class="fa fa-refresh mr-3" :class="{ 'fa-spin': formLoading }"></i>
                            <strong> {{ $t("Please_Wait...") }}</strong>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("Plant_Code") }}</label>
                            <div class="col-md-10">
                                <v-select name="Ro_Name" label="Site_Name" @input="updateroname" :value="para.Ro_Name"
                                    :reduce="Ro_Name => Ro_Name" :options="rolist">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!para.Ro_Name" v-bind="attributes"
                                            v-on="events" />
                                    </template>
                                </v-select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label"><span class="text-danger"></span>
                                {{ $t("First_Name") }}</label>
                            <div class="col-md-10">
                                <input type="text" class="form-control" @input="updatefirstName"
                                    :value="para.firstName" />
                            </div>
                        </div>
                        <div class=" form-group row">
                            <label class="col-sm-2 col-form-label"><span class="text-danger"></span>
                                {{ $t("Last_Name") }}</label>
                            <div class="col-md-10">
                                <input type="text" class="form-control" @input="updatelastName"
                                    :value="para.lastName" />
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label"><span class="text-danger"></span>
                                {{ $t("TAG_ID") }}</label>
                            <div class="col-md-10">
                                <input type="text" class="form-control" @input="updateTAGID" :value="para.TAGID" />
                            </div>
                        </div>

                        <div class=" form-group row">
                            <label class="col-sm-2 col-form-label"><span class="text-danger"></span>
                                {{ $t("User_Role") }}</label>
                            <div class="col-md-10">
                                <input type="text" class="form-control" name="Role_Id" value="Attendant" readonly />
                            </div>
                        </div>
                    </div>
                </div>
                <cardfooter-component :footerprops="footerprops"></cardfooter-component>
            </form>
        </div>
    </div>
</template>
<script>
import { mapGetters, mapActions } from "vuex";
export default {
    data() {
        return {
            page_head: {
                name: this.$t("Update_Attendant")
            },
            headerprops: {
                headername: this.$t("Attendant_-_Update"),
                issummary: false
            },
            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: this.$t("Update"),
                disabled: false
            },
            inputName: {
                label: this.$t("Name"),
                propertyname: "Name",
                placeholder: this.$t("Enter_User_Name.."),
                required: "required"
            },
            inputLoginid: {
                label: this.$t("Login_Id"),
                propertyname: "Login_Id",
                placeholder: this.$t("Enter_Login_Id.."),
                required: "required"
            }
        };
    },
    watch: {
        formLoading(newVal) {
            this.footerprops.disabled = newVal;
        }
    },
    created() {
        this.resetstate();
        this.fetcheditdata(this.DecodeValue(this.$route.params.id));
        this.fetchrocode();
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("AttendantIndex", [
            "loading",
            "formLoading",
            "para",
            "rolelist",
            "rolist",
            "usertypelist"
        ])
    },
    methods: {
        ...mapActions("AttendantIndex", [
            "resetstate",
            "fetcheditdata",
            "setrole",
            "setusertype",
            "updatedata",
            "fetchrole",
            "resetstate",
            "setfirstname",
            "setlastname",
            "settagid",
            "setroname",
            "setusertype",
            "createdata",
            "fetchrocode"
        ]),
        updatefirstName(e) {
            let data = e.target.value;
            let value = data.replace(/[^\x20-\x7E]/g, " ");
            this.setfirstname(value);
        },
        updatelastName(e) {
            this.setlastname(e.target.value);
        },
        updateTAGID(e) {
            this.settagid(e.target.value);
        },
        updateroname(value) {
            this.setroname(value);
        },

        submitform() {
            this.updatedata()
                .then(response => {
                    this.$awn.success(response.message);
                    this.$router.push({ name: "attendant.summary" });
                })
                .catch(error => {
                    this.$awn.warning(error);
                });
        },
        //Decode value
        DecodeValue(val) {
            //Decode the value
            return atob(val);
        },
    }
};
</script>

<style></style>
