<template>
  <div class="btn-group table_button w-50">
    <router-link :to="{
      name: xprops.configroute,
      params: { id: this.EncodeValue(row.id) },
    }" class="btn btn-primary btn-sm">
      {{ xprops.configbtnvalue }}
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
  methods: {//Encode the value
    EncodeValue(val) {
      return btoa(val);
    },
  },
};
</script>