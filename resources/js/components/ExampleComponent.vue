<template> </template>

<script>
export default {
    props: {
        app_name: {
            type: String,
            default: null
        }
    },
    created() {
        const lastRoute = localStorage.getItem('lastRoute');
        // console.log(lastRoute);
        if (lastRoute == 'false' || lastRoute == null) {
            this.redirectDashboard();
        } else {
            this.$router.push({ path: lastRoute }).catch(() => { });
        }
        // this.redirectDashboard();
        // 
    },
    methods: {
        redirectDashboard() {
            var UserRole = User.Role_Id;
            //SuperUser
            if (UserRole === 1) {
                this.$router.push({ name: "maindashboard.detail" }).catch(() => { });
            }
            //Administrator
            else if (UserRole === 2) {
                this.$router.push({ name: "maindashboard.detail" }).catch(() => { });
            }
            //Maintainance
            else if (UserRole === 3) {
                this.$router.push({ name: "dashboard.detail" }).catch(() => { });
            }
            //Other
            else if (UserRole === 4) {
                this.$router.push({ name: "dashboard.detail" }).catch(() => { });
            }
            //Customer
            else if (UserRole === 5) {
                this.$router.push({ name: "customer.detail" }).catch(() => { });
            }
            //Attendant
            else if (UserRole === 6) {
                this.$router.push({ name: "dashboard.detail" }).catch(() => { });
            }
            //Authorised
            else if (UserRole === 7) {
                this.$router.push({ name: "authorised.detail" }).catch(() => { });
            }
            //Register Formm
            else if (UserRole === 9) {
                this.$router.push({ name: "formcustomer.detail" }).catch(() => { });
            }
            //other then UserRole_Id
            else {
                this.$router.push({ name: "dashboard.detail" }).catch(() => { });
            }
            
        }
    }
};
</script>
