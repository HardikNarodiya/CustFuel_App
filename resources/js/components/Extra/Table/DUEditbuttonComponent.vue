<template>
  <div class="btn-group table_button">
    <router-link :to="{
      name: xprops.editroute,
      params: { DU_No: row.DU_No, Pump_No: row.Pump_No, Sid: row.Sid },
    }" class="btn btn-success btn-sm">
      <i class="fas fa-edit"></i>
    </router-link>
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
    // let t =this.row.DU_No;
  },
  computed: {},
  methods: {},
};
</script>

<style scoped></style>