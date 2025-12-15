<template>
    <div :class="row.stclass" v-if="!row.Role_Id">
        <a @click="changestatus(row.id)" style="color:white" class="pointer">{{ row.Flag }}</a>
    </div>
    <div :class="row.stclass" v-else>
        <a style="color:white">{{ row.Flag }}</a>
    </div>
</template>
<script>
export default {
    props: ["row", "xprops"],
    computed: {},
    methods: {
        // Awesome Notification -

        changestatus(id) {
            let onOk = () => {
                //Accepting the condition by client
                this.$store
                    .dispatch(
                        this.xprops.module + "/" + this.xprops.btnaction,
                        id
                    ) //Calling delete method from stored action
                    .then(response => {
                        this.$awn.success(response);
                        this.$store.dispatch(
                            this.xprops.module + "/" + this.xprops.btnbackaction
                        );
                    })
                    .catch(error => {
                        this.$awn.warning(error);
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
<style scoped>
.pointer {
    cursor: pointer;
}
</style>
