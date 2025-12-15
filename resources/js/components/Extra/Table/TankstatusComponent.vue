<template>
  <!-- <div class="btn-group table_button w-50">
    <router-link
      :to="{
        name: xprops.configroute,
        params: { id: row.id },
      }"
      class="btn btn-primary btn-sm"
    >
      {{xprops.configbtnvalue}}
    </router-link>
  </div> -->
  <svg style="color: green; width: 96px; height: 96px" viewBox="0 0 100 100" preserveAspectRatio="none">
  <defs>
    <mask id="fillMask" x="0" y="0" width="100" height="100">
      <image xlink:href="https://svgur.com/i/AFM.svg" x="0" y="0" width="100" height="100" src="ppngfallback.png" />
    </mask>
  </defs>
  <rect x="0" y="0" width="100" height="100" style="stroke: none; fill: currentColor" mask="url(&quot;#fillMask&quot;)" />
</svg>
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
  methods: {},
};
</script>

<style scoped>
</style>>