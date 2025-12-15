<!-- Super user SideBar -->
@if (Auth::guard('admin')->user()->Role_Id == 1 )
@include('layouts.sidebars.superusersidebar')
@endif
<!-- Admin SideBar -->
@if (Auth::guard('admin')->user()->Role_Id == 2 )
@include('layouts.sidebars.adminsidebar')
@endif
<!-- Site Wise User SideBar -->
@if (Auth::guard('admin')->user()->Role_Id == 4 )
@include('layouts.sidebars.siteusersidebar')
@endif
<!-- Customer User SideBar -->
@if (Auth::guard('admin')->user()->Role_Id == 5 )
@include('layouts.sidebars.customersidebar')
@endif
<!-- Attendant User SideBar -->
@if (Auth::guard('admin')->user()->Role_Id == 6 )
@include('layouts.sidebars.attendantsidebar')
@endif
<!-- Authorised User SideBar -->
@if (Auth::guard('admin')->user()->Role_Id == 7 )
@include('layouts.sidebars.authorisedsidebar')
@endif
<!-- Register Form New Customer User SideBar -->
@if (Auth::guard('admin')->user()->Role_Id == 9 )
@include('layouts.sidebars.customersidebar')
@endif