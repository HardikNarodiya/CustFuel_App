<template>
    <!-- use in  index-vehicle, create order, customer report(customer ledger), PriceChange -->
    <div :class="row.stclass" style="color: white" v-if="!row.Auto_Order">
        {{ row.Order_Status || row.EntryType || row.Status }}
    </div>
    <div :class="row.stordclass" style="color: white" v-else>
        {{ row.Auto_Order }}
    </div>
</template>
<script>
export default {
    props: ["row"],
};
</script>
<style scoped></style>
