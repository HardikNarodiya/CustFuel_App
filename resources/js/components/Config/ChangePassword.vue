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
                            <label class="col-sm-2 col-form-label">{{ $t("Login_Id") }}</label>
                            <div class="col-sm-10">
                                <input name="Login_Id" type="text" class="form-control" :value="para.Login_Id"
                                    @input="updatepassword" disabled />
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>{{
                                $t("Old_Password")
                                }}</label>
                            <div class="col-sm-10">
                                <input name="old_password" type="password" class="form-control"
                                    placeholder="Enter Old Password.." :value="para.old_password"
                                    @input="updateoldpassword" required="required" />
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>{{
                                $t("New_Password")
                                }}</label>
                            <div class="col-sm-10">
                                <input id="New_Pass" name="password" type="password" class="form-control"
                                    placeholder="Enter New Password.." :value="para.password" @input="updatepassword"
                                    required="required" />
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>{{
                                $t("Confirm_Password") }}</label>
                            <div class="col-sm-10">
                                <input id="Conf_Pass" name="Confirm_Password" type="password" class="form-control"
                                    placeholder="Enter Confirm Password.." :value="para.Confirm_Password"
                                    @input="updateconfpass" required="required" />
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
                name: this.$t("Change-Password")
            },
            headerprops: {
                headername: this.$t("Change_Password"),
                issummary: false
            },
            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: this.$t("Update"),
                disabled: false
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
        // this.fetcheditdata(this.$route.params.id);
        this.fetchdata();
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("ChangePasswordIndex", ["loading", "formLoading", "para"])
    },
    methods: {
        ...mapActions("ChangePasswordIndex", [
            "resetstate",
            "fetchdata",
            // "fetcheditdata",
            "setloginid",
            "setoldpassword",
            "setpassword",
            "setconfpass",
            "updatedata"
            // "fetchrole"
        ]),
        updateoldpassword(e) {
            this.setoldpassword(e.target.value);
        },
        updatepassword(e) {
            this.setpassword(e.target.value);
        },
        updateconfpass(e) {
            this.setconfpass(e.target.value);
        },
        submitform() {
            let onOk = () => {
                //Accepting the condition by client
                this.updatedata()
                    .then(response => {
                        this.$awn.success(response.message);
                        this.resetstate();
                        this.fetchdata();
                        // this.$router.push({ name: "customer.detail" });
                    })
                    .catch(error => {
                        this.$awn.warning(error);
                    });
            };

            let onCancel = () => { };
            this.$awn.confirm("Are You Sure?", onOk, onCancel, {
                labels: {
                    confirm: "Update"
                }
            });

            // var Newpass = document.getElementById("New_Pass").value;
            // var ComfPass = document.getElementById("Conf_Pass").value;
            // if (Newpass != ComfPass) {
            //     this.$awn.warning(
            //         "Your New Password and Confirm Password Is Not Matched..."
            //     );
            // } else {
            //     this.updatedata()
            //         .then(response => {
            //             this.$awn.success(response.message);
            //             // this.$router.push({ name: "user.summary" });
            //         })
            //         .catch(error => {
            //             this.$awn.warning(error);
            //         });
            // }
        }
    }
};
</script>

<style></style>
