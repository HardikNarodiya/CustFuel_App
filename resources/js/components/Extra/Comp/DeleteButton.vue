<!-- <template>
  <div class="btn-group table_button">
    <a @click="deleterow(row.id)" class="btn btn-sm" :class="xprops.deletebtnclass">{{ xprops.deletebtnvalue }}</a>
  </div>
</template> -->
<template>
  <div class="btn-group table_button">
    <a @click="deleterow(row.id)" class="btn btn-sm" :class="xprops.deletebtnclass" title="Delete">
      <i class="fas fa-trash"></i>
    </a>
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
    deleterow(id) {
      let onOk = () => {
        //Accepting the condition by client
        this.$store
          .dispatch(
            this.xprops.module + "/" + this.xprops.deleteaction,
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

      this.$awn.confirm(this.xprops.deletetitle, onOk, onCancel, {
        labels: {
          confirm: this.xprops.btnvalue
        }
      });
    }
  }
};
</script>

<style scoped></style>
