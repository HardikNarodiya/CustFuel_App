<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <cardheader-component :headerprops="headerprops"></cardheader-component>
            <div class="card-body">
                <form @submit.prevent="submitForm" class="form-horizontal">
                    <div class="card-body">
                        <div class="form-group row position-relative">
                            <!-- 🔄 Spinner Overlay -->
                            <div v-if="formLoading"
                                class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center"
                                style="background: rgba(255, 255, 255, 0.8); z-index: 10; top: 0; left: 0;">
                                <i class="fa fa-refresh mr-3" :class="{ 'fa-spin': formLoading }"></i>
                                <strong> {{ $t("Please_Wait...") }}</strong>
                            </div>
                            <div class="form-group row w-100">
                                <label class="col-sm-2 col-form-label">{{ $t("Plant_Code") }}</label>
                                <div class="col-md-3">
                                    <v-select name="Site_Id" label="Site_Name" @input="updateSite" :value="para.Site_Id"
                                        :reduce="Site_Id => Site_Id.Site_Id" :options="site">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!para.Site_Id" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                                <label class="col-sm-1 col-form-label">{{ $t("Date") }}</label>
                                <div class="col-md-3">
                                    <date-picker id="Start_Date" :value="para.Start_Date" @input="updateSdate"
                                        :config="options" required autocomplete="off"></date-picker>
                                </div>
                            </div>
                            <div class="form-group row w-100">
                                <label class="col-sm-2 col-form-label">{{ $t("Shift") }}</label>
                                <div class="col-md-3">
                                    <v-select name="Shift_Id" label="mod_shift_id" :value="para.Shift_Id"
                                        @input="updateshift" :reduce="Shift_Id => Shift_Id" :options="shiftlist">
                                        <template #search="{ attributes, events }">
                                            <input class="vs__search" :required="!para.Shift_Id" v-bind="attributes"
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                </div>
                                <div class="col-md-1"></div>
                                <div class="col-md-1">
                                    <vue-button-spinner class="btn btn-primary btn-block btn-sm"
                                        :isLoading="tableLoading" :disabled="tableLoading">
                                        <template v-if="!tableLoading">{{ $t("Go") }}</template>
                                        <template v-if="tableLoading">{{ $t("Wait...") }}</template>
                                    </vue-button-spinner>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

                <div class="table-responsive ">
                    <table id="table1"
                        class="table table-bordered datatable_fake_class text-center table-striped table-hover table-sm"
                        style="color: #194894">
                        <thead>
                            <tr>
                                <th>{{ $t("DSM_Name") }}</th>
                                <th>{{ $t("Shift_No") }}</th>
                                <th>{{ $t("Cash_Deposit") }}</th>
                                <th>{{ $t("Cash") }}</th>
                                <th>{{ $t("Credit") }}</th>
                                <th>{{ $t("Online") }}</th>
                                <th>{{ $t("Card") }}</th>
                                <th>{{ $t("Difference") }}</th>
                                <th>{{ $t("Action") }}</th>
                            </tr>
                        </thead>
                        <tbody>

                            <tr v-if="tableLoading">
                                <td colspan="15"><strong>{{ $t("Loading_data...") }} </strong></td>
                            </tr>
                            <tr v-else-if="recordlist.length == 0">
                                <td colspan="26" align="center" style="background-color: #efefef;"> ({{ $t("No_Data")
                                }}) </td>
                            </tr>
                            <tr v-else v-for="(data, index) in recordlist" :key="data.id">
                                <td>{{ data.User_Name }}</td>
                                <td>{{ data.Shift_No_Letter }}</td>
                                <td>{{ Number(data.Deposit_Amount).toLocaleString() }}</td>
                                <td>{{ Number(data.Cash_Amount).toLocaleString() }}</td>
                                <td>{{ Number(data.Credit_Amount).toLocaleString() }}</td>
                                <td>{{ Number(data.Online_Amount).toLocaleString() }}</td>
                                <td>{{ Number(data.Card_Amount).toLocaleString() }}</td>
                                <td>{{ Number(data.Difference).toLocaleString() }}</td> <!-- Difference -->
                                <td><button class="btn btn-sm bg-success" style="color: white;"
                                        @click="ViewImagePopup()">
                                        View Detail</button></td>

                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="modal fade" data-backdrop="static" data-keyboard="false" id="viewimage" tabindex="-1"
                    role="dialog" aria-labelledby="viewimageLabel" aria-hidden="true">
                    <loadingoverlay-component v-if="tableLoading"></loadingoverlay-component>
                    <div class="modal-dialog modal-xl" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title text-uppercase" id="exampleModalLabel">
                                    <i class="fa fa-image"></i> &nbsp;<span class="text-danger">
                                        View Images</span>
                                    &nbsp;
                                </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                                    @click="HideImagePopup()">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <h5 class="text-uppercase text-success" v-if="card_image.length > 0">
                                    Card Slip Photo:
                                </h5>
                                <div class="row form-group">

                                    <div v-for="(image, index) in card_image" :key="index">
                                        <a :href="'/public/relcon-tech/' + image" target="_blank"
                                            :title="'Image' + (index + 1)">
                                            <img :src="getImageSrc(image)" class="imagesize" @error="handleImageError"
                                                :alt="'Image' + (index + 1)" />
                                        </a>
                                    </div>
                                </div>

                                <div class="row form-group">
                                    <div v-for="(image, index) in deposit_image" :key="index">
                                        <h5 class="text-uppercase text-success">
                                            Deposit Slip Photo:
                                        </h5>
                                        <a :href="'/public/relcon-tech/' + image" target="_blank"
                                            :title="'Image' + (index + 1)">
                                            <img :src="getImageSrc(image)" class="imagesize" @error="handleImageError"
                                                :alt="'Image' + (index + 1)" />
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal"
                                    @click="HideImagePopup()">
                                    Close
                                </button>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import { mapGetters, mapActions } from "vuex";

export default {
    data() {
        return {
            options: {
                format: "YYYY-MM-DD", // 24hours
                useCurrent: true
                // format: "YYYY-MM-DD hh:mm", // 12hours
            },

            page_head: {
                name: "Shift Data Report"
            },
            headerprops: {
                headername: "Shift Data Report",
                issummary: false
            },

            footerprops: {
                isfooter: true,
                submitclass: "btn btn-success btn-block",
                submitname: "Set"
            }
        };
    },
    watch: {
        'para.Start_Date'(newDate) {
            this.updateShiftOptions();
        },
    },
    created() {
        // this.fetchdevisiondata()
        this.fetchsitedata()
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
        ...mapGetters("ShiftDataIndex", [
            "formLoading",
            "tableLoading",
            "para",
            "site",
            "excel",
            "shiftlist",
            "card_image",
            "deposit_image",
            "recordlist"
        ])
    },
    methods: {
        ...mapActions("ShiftDataIndex", [
            "resetstate",
            "fetchsitedata",
            "updateShiftOptions",
            "FetchShiftData",
            "setSiteId",
            "setSdate",
            "setShiftId"
        ]),
        updateSite(value) {
            this.setSiteId(value);
        },
        updateshift(value) {
            this.setShiftId(value);
        },
        updateSdate(value) {
            this.setSdate(value);
        },
        submitForm() {
            this.FetchShiftData().then(() => {
            });
        },
        ViewImagePopup() {
            // Show the modal
            $('#viewimage').modal('show');
        },
        handleImageError(event) {
            event.target.src = '/images/No_Image.jpg';
        },
        HideImagePopup() {
            // Hide the modal
            $('#viewimage').modal('hide');
        },
        getImageSrc(file) {
            const extension = file.split('.').pop().toLowerCase();

            // Set the default source based on the extension
            if (extension === 'jpeg' || extension === 'jpg' || extension === 'png') {
                return `/relcon-tech/${file}`;
            } else if (extension === 'pdf') {
                return `/public/images/pdf.svg`; // Fallback icon for PDF files
            }
            return '/public/images/No_Image.jpg'; // Default image if file type is unsupported
        },
    }
};
</script>
<style>
.imagesize {
    margin: 0 12px 12px 0;
    float: left;
    height: 150px;
    width: 200px;
}
</style>