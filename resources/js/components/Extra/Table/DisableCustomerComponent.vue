<template>
    <div class="btn-group table_button">
        <!-- <a @click="EnableDisableSite(row.id, 'InActive')" v-if="row.Status == 'Active'" class="btn btn-sm"
            :class="xprops.btnclass">
            {{ 'InActive' }}
        </a>
        <a @click="EnableDisableSite(row.id, 'Active')" v-else class="btn btn-sm btn-success">
            {{ 'Active' }}</a> -->

        <!-- If status is Active, show Disable (eye-slash icon) -->
        <a @click="EnableDisableSite(row.id, 'Active')" v-if="row.Status == 'InActive'" class="btn btn-sm"
            :class="xprops.btnclass" title="Enable">
            <i class="fas fa-eye-slash"></i>
        </a>

        <!-- If status is InActive, show Enable (eye icon) -->
        <a @click="EnableDisableSite(row.id, 'InActive')" v-else class="btn btn-sm btn-success" title="Disable">
            <i class="fas fa-eye"></i>
        </a>


    </div>
</template>

<script>
export default {
    props: ["row", "xprops"],
    data() {
        return {
            // Code
        };
    },
    created() {
        // Code
    },
    computed: {},
    methods: {
        EnableDisableSite(id, Status) {
            this.$swal({
                title: (this.row.Status == 'InActive') ? this.xprops.Disabletitle : this.xprops.Enabletitle,
                text: this.row.Customer_No + '-' + this.row.Customer_Name,
                type: this.xprops.type,
                showCancelButton: this.xprops.cancel,
                confirmButtonText: (this.row.Status == 'Active') ? 'InActive' : 'Active',
                confirmButtonColor: (this.row.Status == 'Active') ? this.xprops.btncolor : '#28a745',
                focusCancel: true,
                reverseButtons: true,
            }).then((result) => {
                if (result.value) {
                    //Accepting the condition by client
                    var data = {
                        'id': id,
                        'status': Status
                    }
                    this.$store
                        .dispatch(this.xprops.module + "/" + this.xprops.Disablebtnaction, data) //Calling delete method from stored action
                        .then((result) => {
                            this.$eventHub.$swal({
                                title: result.message,
                                text: this.row.Customer_No + '-' + this.row.Customer_Name,
                                type: this.xprops.success,
                            });
                            this.$store.dispatch(
                                this.xprops.module + "/" + this.xprops.btnbackaction
                            );
                        })
                        .catch((error) => {
                            this.$eventHub.$emit(this.xprops.eventfailed, error);
                        });
                }
            });
        },
    },
};
</script>

<style scoped></style>