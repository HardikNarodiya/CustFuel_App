<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <div class="card-body">
                <!-- Full screen loader -->
                <loadingoverlay-component v-if="loading"></loadingoverlay-component>
                <!-- Simple loader -->
                <!-- <loadingtable-component v-if="loading"></loadingtable-component> -->
                <!-- Site Summary Here -->
                <div class="table-responsive">
                    <datatable v-if="!loading" v-bind="$data" :data="tabledata" />
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { mapGetters, mapActions } from "vuex";
import Editbutton from "../../Extra/Table/EditbuttonComponent.vue";

export default {
    data() {
        return {
            page_head: {
                name: "Page Detail"
            },
            tblClass: "table-bordered",
            tblStyle: "color:#194894",
            columns: [
                {
                    title: this.$t("Edit"),
                    tdComp: Editbutton,
                    visible: true,
                    thClass: "text-center",
                    tdClass: "text-center"
                }, ,
                { title: this.$t("Access_Name"), field: "Permission_Name" },
                { title: this.$t("Route_/_Path Name"), field: "Path_Name" },
                { title: this.$t("Menu_Name"), field: "Menu_Name" },
                { title: this.$t("Page_Description"), field: "Page_Description" }
            ],
            total: 0,
            summary: {},
            query: {},
            Pagination: false,
            HeaderSettings: false,
            xprops: {
                module: "PageIndex",
                title: this.$t("Are_you_sure?"),
                button: "Delete",
                btnvalue: "Delete",
                btnclass: "btn-danger",
                btnaction: "deletedata",
                btnbackaction: "fetchdata",
                editroute: "page.edit"
            },
            headerprops: {
                headername: this.$t("Page_Detail"),
                issummary: true,
                isadd_icon: true,
                add_icon: "fa fa-plus",
                add_route: "page.create",
                add_title: this.$t("Add_Page"),
                isrestore_icon: false
            }
        };
    },
    created() {
        this.fetchdata()
            .then(() => { })
            .catch(error => {
                this.$awn.warning(error);
                this.$router.push({ name: "unauthorize" });
            });
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("PageIndex", ["loading", "tabledata"])
    },
    methods: {
        ...mapActions("PageIndex", ["resetstate", "fetchdata"])
    }
};
</script>
<style scoped></style>
