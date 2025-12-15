<!-- <template>
  <div class="btn-group table_button">
    <router-link :to="{
      name: xprops.editroute,
      params: { id: this.EncodeValue(row.id) },
    }" class="btn btn-success btn-sm">
      Edit
    </router-link>
  </div>
</template> -->

<template>
  <div class="btn-group table_button">
    <router-link :to="{
      name: xprops.editroute,
      params: { id: this.EncodeValue(row.id) },
    }" class="btn btn-success btn-sm" title="Edit">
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
  },
  computed: {},
  methods: {
    //Encode the value
    EncodeValue(val) {
      return btoa(val);
    },
  },
};
</script>

<style scoped></style>
