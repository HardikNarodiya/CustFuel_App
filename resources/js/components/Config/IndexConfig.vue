<template>
    <div class="container-fluid">
        <main-header :page_header="page_head.name" />
        <div class="card">
            <!-- Header of the page Apply cardprops details -->
            <!-- <cardheader-component
                :headerprops="headerprops"
            ></cardheader-component> -->
            <div class="card-body">
                <!-- Full screen loader -->
                <!-- <loadingoverlay-component
                    v-if="loading"
                ></loadingoverlay-component> -->
                <nav>
                    <div class="nav nav-tabs" id="nav-tab" role="tablist">
                        <a class="nav-item nav-link active" id="nav-tank-tab" data-toggle="tab" href="#nav-tank"
                            role="tab" aria-controls="nav-tank" aria-selected="true">{{ $t("Tank") }}</a>
                        <a class="nav-item nav-link" id="nav-du-tab" data-toggle="tab" href="#nav-du" role="tab"
                            aria-controls="nav-du" aria-selected="false">{{ $t("Dispenser") }}</a>
                    </div>
                </nav>
                <div class="tab-content mt-4" id="nav-tabContent">
                    <div class="tab-pane fade show active" id="nav-tank" role="tabpanel" aria-labelledby="nav-tank-tab">
                        <tank-index></tank-index>
                    </div>
                    <div class="tab-pane fade" id="nav-du" role="tabpanel" aria-labelledby="nav-du-tab">
                        <dispenser-index></dispenser-index>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
// import { mapGetters, mapActions } from "vuex";
export default {
    data() {
        return {
            page_head: {
                name: this.$t("Plant_Config")
            }
        };
    },
    created() {
        // let test = this.$router.history;
        // this.fetchdata();
    },
    destroyed() {
        // this.resetstate();
    },
    // computed: {
    //     ...mapGetters("ConfigIndex", ["loading"])
    // },
    //methods: {
    // ...mapActions("ConfigIndex", ["resetstate"])
    // }
};
</script>
<style scoped></style>
