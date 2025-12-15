<template>
    <div class="btn-group table_button">
        <input
            type="checkbox"
            :value="xprops.chkvalue"
            @input="xprops.chkaction"
            :checked="xprops.checked"
        />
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
    methods: {}
};
</script>

<style scoped></style>
