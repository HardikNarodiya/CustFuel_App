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
                        <inputtext-component :inputprops="inputRoleName" :value="para.Role_Name"
                            :action="updaterolename"></inputtext-component>
                        <inputtext-component :inputprops="inputDiscription" :value="para.Discription"
                            :action="updatediscription"></inputtext-component>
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
                name: this.$t("Update_Role")
            },
            headerprops: {
                headername: this.$t("Role_-_Update"),
                issummary: false
            },
            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: this.$t("Update"),
                disabled: false
            },
            inputRoleName: {
                label: this.$t("Role_Name"),
                propertyname: "Role_Name",
                placeholder: this.$t("enter_role_name.."),
                required: "required"
            },
            inputDiscription: {
                label: this.$t("Description"),
                propertyname: "Discription",
                placeholder: this.$t("enter_description.."),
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
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("UserroleIndex", [
            "loading",
            "formLoading",
            "para"
        ])
    },
    methods: {
        ...mapActions("UserroleIndex", [
            "resetstate",
            "fetcheditdata",
            "setrolename",
            "setdiscription",
            "updatedata"
        ]),
        updaterolename(e) {
            this.setrolename(e.target.value);
        },
        updatediscription(e) {
            this.setdiscription(e.target.value);
        },
        submitform() {
            // aws notification -
            this.updatedata()
                .then(response => {
                    this.$awn.success(response.message);
                    this.$router.push({ name: "userrole.summary" });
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
