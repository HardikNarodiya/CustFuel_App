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
                        <inputtext-component :inputprops="inputName" :value="para.Name"
                            :action="updatename"></inputtext-component>
                        <inputtext-component :inputprops="inputLoginid" :value="para.Login_Id"
                            :action="updateloginid"></inputtext-component>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("Password") }}
                            </label>
                            <div class="col-sm-10">
                                <input name="password" type="password" class="form-control" :value="para.password"
                                    @input="updatepassword" required="required" />
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("Confirm_Password") }}</label>
                            <div class="col-sm-10">
                                <input name="Confirm_Password" type="password" class="form-control"
                                    :value="para.Confirm_Password" @input="updateconfpass" required="required" />
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("User_Role") }}
                            </label>
                            <div class="col-md-10">
                                <v-select name="Role_Id" label="Role_Name" @input="updaterole" :value="para.Role_Id"
                                    :reduce="Role_Id => Role_Id.Role_Id" :options="rolelist">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!para.Role_Id" v-bind="attributes"
                                            v-on="events" />
                                    </template>
                                </v-select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>
                                {{ $t("User_Type") }}
                            </label>
                            <div class="col-md-10">
                                <v-select name="Type" label="Type_Name" @input="updateusertype" :value="para.User_Type"
                                    :reduce="Type => Type.User_Type" :options="usertypelist">
                                    <template #search="{ attributes, events }">
                                        <input class="vs__search" :required="!para.User_Type" v-bind="attributes"
                                            v-on="events" />
                                    </template>
                                </v-select>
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
                name: this.$t("Update_User")
            },
            headerprops: {
                headername: this.$t("User_-_Update"),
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
                placeholder: "Enter User Name..",
                required: "required"
            },
            inputLoginid: {
                label: this.$t("Login_Id"),
                propertyname: "Login_Id",
                placeholder: "Enter Login Id..",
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
        this.fetchrole();
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("UserIndex", [
            "loading",
            "formLoading",
            "para",
            "rolelist",
            "usertypelist"
        ])
    },
    methods: {
        ...mapActions("UserIndex", [
            "resetstate",
            "fetcheditdata",
            "setname",
            "setloginid",
            "setpassword",
            "setconfpass",
            "setrole",
            "setusertype",
            "updatedata",
            "fetchrole"
        ]),
        updatename(e) {
            this.setname(e.target.value);
        },
        updateloginid(e) {
            this.setloginid(e.target.value);
        },
        updatepassword(e) {
            this.setpassword(e.target.value);
        },
        updateconfpass(e) {
            this.setconfpass(e.target.value);
        },
        updaterole(value) {
            this.setrole(value);
        },
        updateusertype(value) {
            this.setusertype(value);
        },
        submitform() {
            this.updatedata()
                .then(response => {
                    this.$awn.success(response.message);
                    this.$router.push({ name: "user.summary" });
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
