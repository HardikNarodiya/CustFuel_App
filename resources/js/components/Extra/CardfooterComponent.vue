<template>
  <div class="card-footer" v-if="footerprops.isfooter">
    <div class="row">
      <div class="offset-md-10 col-md-2">
        <button type="submit" :class="footerprops.submitclass" :disabled="footerprops.disabled">
          {{ footerprops.submitname }}
        </button>
      </div>
    </div>
  </div>
</template>
<script>
export default {
  props: ["footerprops"],
};
</script>

<style>
</style>
