<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <form @submit.prevent="submitform" enctype="multipart/form-data" class="form-horizontal">
                <div class="card-body">
                    <!-- Full screen loader -->
                    <loadingoverlay-component v-if="loading"></loadingoverlay-component>
                    <!-- Simple loader -->
                    <!-- <loadingtable-component v-if="loading"></loadingtable-component> -->
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>{{ $t("Firmware_Type")
                        }}</label>
                        <div class="col-md-10">
                            <v-select name="Type" label="Type_Name" @input="updatetype" :value="para.Type_Id"
                                :reduce="Type => Type.Type_Id" :options="typelist">
                                <template #search="{ attributes, events }">
                                    <input class="vs__search" :required="!para.Type_Id" v-bind="attributes" v-on="events" />
                                </template>
                            </v-select>
                        </div>
                    </div>
                    <!-- Simple type text input form -->
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label"><span class="text-danger">*</span>{{ $t("Select_File")
                        }}</label>
                        <div class="col-sm-10">
                            <input name="File" type="file" @input="updatefile" class="form-control" required="required" />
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
                name: this.$t("Firmware_Upload")
            },
            headerprops: {
                headername: this.$t("Upload_-_Firmware"),
                issummary: false
            },
            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: "Upload"
            },

        };
    },
    created() {
        // this.fetchproduct();
    },
    destroyed() {
        this.resetstate();
    },
    computed: {
        ...mapGetters("UploadFirmwareIndex", [
            "loading",
            "para",
            "typelist"
        ])
    },
    methods: {
        ...mapActions("UploadFirmwareIndex", [
            "resetstate",
            "setfile",
            "settype",
            "createdata"
        ]),
        updatefile(e) {
            let file = e.target.files[0];
            this.setfile(file);
        },
        updatetype(value) {
            this.settype(value);
        },
        submitform() {
            this.createdata()
                .then(response => {
                    this.$awn.success(response);
                    // this.$router.push({ name: "config.summary" });
                    // this.$router.go(-1);
                })
                .catch(error => {
                    this.$awn.warning(error);
                });
        }
    }
};
</script>

<style></style>
