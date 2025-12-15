<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <form @submit.prevent="submitform" class="form-horizontal">
                <div class="card-body">
                    <!-- Full screen loader -->
                    <loadingoverlay-component v-if="loading"></loadingoverlay-component>
                    <!-- Simple loader -->
                    <!-- <loadingtable-component v-if="loading"></loadingtable-component> -->
                    <!-- Simple type text input form -->
                    <inputtext-component :inputprops="inputPermission" :value="para.Permission_Name"
                        :action="updatepermissionname"></inputtext-component>
                    <inputtext-component :inputprops="inputPath" :value="para.Path_Name"
                        :action="updatepathname"></inputtext-component>
                    <inputtext-component :inputprops="inputMenu" :value="para.Menu_Name"
                        :action="updatemenuname"></inputtext-component>
                    <inputtext-component :inputprops="inputDiscription" :value="para.Page_Description"
                        :action="updatediscription"></inputtext-component>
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
                name: this.$t("Create_Page")
            },
            headerprops: {
                headername: this.$t("User_-_Page"),
                issummary: false
            },
            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: "Save"
            },
            inputPermission: {
                label: this.$t("Permission_Name"),
                propertyname: "Permission_Name",
                placeholder: this.$t("enter_permission_name.."),
                required: "required"
            },
            inputPath: {
                label: this.$t("Path_Name"),
                propertyname: "Path_Name",
                placeholder: this.$t("enter_path_name.."),
                required: "required"
            },
            inputMenu: {
                label: this.$t("Menu_Name"),
                propertyname: "Menu_Name",
                placeholder: this.$t("enter_menu_name.."),
                required: "required"
            },
            inputDiscription: {
                label: this.$t("Page_Discription"),
                propertyname: "Page_Discription",
                placeholder: this.$t("enter_page_discription_name.."),
                required: "required"
            }
        };
    },
    created() {
        // this.fetchrole();
        this.resetstate();
        this.fetcheditdata(this.DecodeValue(this.$route.params.id));
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("PageIndex", [
            "loading",
            "para",
            "rolelist",
            "usertypelist"
        ])
    },
    methods: {
        ...mapActions("PageIndex", [
            "resetstate",
            "fetcheditdata",
            "setpermissionname",
            "setpathname",
            "setmenuname",
            "setdiscription",
            "updatedata"
            // "fetchrole"
        ]),
        updatepermissionname(e) {
            this.setpermissionname(e.target.value);
        },
        updatepathname(e) {
            this.setpathname(e.target.value);
        },
        updatemenuname(e) {
            this.setmenuname(e.target.value);
        },
        updatediscription(e) {
            this.setdiscription(e.target.value);
        },
        submitform() {
            this.updatedata()
                .then(response => {
                    this.$awn.success(response.message);
                    this.$router.push({ name: "page.summary" });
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
