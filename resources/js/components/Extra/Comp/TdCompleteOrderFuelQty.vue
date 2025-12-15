<template>
    <div>
        {{ calculatedQty }}
    </div>
</template>

<script>
export default {
    props: ["row"],
    computed: {
        calculatedQty() {
            if (this.row.FuelQty != null) {
                return parseFloat(this.row.FuelQty).toFixed(2);
            } else if (this.row.FuelAmount && this.row.Cust_Price) {
                if (this.row.Cust_Price !== 0) {
                    return parseFloat((this.row.FuelAmount / this.row.Cust_Price).toFixed(2));
                }
            }
            return 0.00;


            // if (this.row.FuelAmount != 0 || this.row.Cust_Price != 0) {
            //     return (this.row.FuelAmount / this.row.Cust_Price).toFixed(2);
            // } else {
            //     return "0.00";
            // }
        }
    }
};
</script>

<style scoped></style>
