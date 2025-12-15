<template>
    <!-- Begin Page Content -->
    <div class="container-fluid">
        <!-- 403 Error Text -->
        <div style="height: 30px;"></div>
        <div class="text-center">
            <div class="error mx-auto" data-text="403">403</div>
            <p class="lead text-gray-800 mb-5">Forbidden!</p>
            <p class="text-gray-500 mb-0">
                Sorry, you don't have access to this page!
            </p>
            <router-link :to="dashboardLink">Back to Dashboard</router-link>
        </div>
    </div>
    <!-- /.container-fluid -->
</template>

<script>
export default {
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
};
</script>

<style>
/* Add your styles here */
</style>
