<template>
    <div class="btn-group table_button">
        <a @click="
            deleterow({
                DU_No: row.DU_No,
                Pump_No: row.Pump_No,
                Sid: row.Sid
            })
            " class="btn btn-sm" :class="xprops.btnclass"> <i class="fas fa-trash"></i></a>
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
        // Awesome Notification -
        deleterow({ DU_No, Pump_No, Sid }) {
            let onOk = () => {
                //Accepting the condition by client
                this.$store
                    .dispatch(
                        this.xprops.module + "/" + this.xprops.btnaction,
                        { DU_No, Pump_No, Sid }
                    ) //Calling delete method from stored action
                    .then(response => {
                        this.$awn.success(response);
                        this.$store.dispatch(
                            this.xprops.module + "/" + this.xprops.btnbackaction
                        );
                    })
                    .catch(error => {
                        this.$awn.error(error);
                    });
            };
            let onCancel = () => { };

            this.$awn.confirm(this.xprops.title, onOk, onCancel, {
                labels: {
                    confirm: this.xprops.btnvalue
                }
            });
        }
    }
};
</script>

<style scoped></style>>
