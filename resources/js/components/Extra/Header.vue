<template>
  <div>
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-md-2">
            <button class="btn btn-block btn-default" @click="routerBack">
              {{ $t("Back") }}
            </button>
          </div>
          <div class="col-md-5"></div>
          <div class="col-md-5">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item">
                <router-link :to="dashboardLink">{{ $t("Dashboard") }}</router-link>
              </li>
              <li class="breadcrumb-item active">{{ page_header }}</li>
            </ol>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>

<script>
export default {
  props: ["page_header"],
  data() {
    return {
      UserRole: User.Role_Id,
    };
  },
  computed: {
    dashboardLink() {
      switch (this.UserRole) {
        case 1: // SuperUser
        case 2: // Administrator
          return { name: "maindashboard.detail" };
        case 3: // Maintenance
        case 4: // Other
        case 6: // Attendant
        case 7: // Authorised
          return { name: "authorised.detail" };
        case 5: // Customer
          return { name: "customer.detail" };
        default: // Fallback
          return { name: "dashboard.detail" };
      }
    },
  },
  methods: {
    routerBack() {
      this.$router.go(-1);
    },
  },
};
</script>

<style>
/* Add your styles here */
</style>
