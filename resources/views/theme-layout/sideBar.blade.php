<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
      <a href="{{ route('dashboard') }}" class="app-brand-link">
        <span class="app-brand-logo demo">
          <img src="" alt="">
        </span>
        <span class="app-brand-text demo menu-text fw-bold ms-2">Fams | ERP </span>
      </a>

      <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
        <i class="bx bx-chevron-left bx-sm d-flex align-items-center justify-content-center"></i>
      </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
      <li class="menu-item {{ Route::is('dashboard') ? 'active' : '' }}">
        <a href="{{ route('dashboard') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-home-smile"></i>
            <div class="text-truncate" data-i18n="Dashboards">Dashboard</div>
        </a>
      </li> 
      <li class="menu-item">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
          <i class="menu-icon tf-icons bx bx-home-smile"></i>
          <div class="text-truncate" data-i18n="Dashboards">Academic Operations</div>
        </a>
        <ul class="menu-sub">
          <li class="menu-item {{ Route::is('users.index') ? 'active' : '' }}">
            <a href="{{ route('users.index') }}" class="menu-link">
              <div class="text-truncate" data-i18n="Analytics">Rooms</div>
            </a>
          </li>
          
        </ul>
      </li>
    

    

      
      <li class="menu-item {{ Route::is('users.index')  || Route::is('roles.index') || Route::is('permissions.index') ? 'open' : '' }}">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
          <i class="menu-icon tf-icons bx bx-home-smile"></i>
          <div class="text-truncate" data-i18n="Dashboards">User Management</div>
        </a>
        <ul class="menu-sub">
          @can('View Users')
          <li class="menu-item {{ Route::is('users.index') ? 'active' : '' }}">
            <a href="{{ route('users.index') }}" class="menu-link">
              <div class="text-truncate" data-i18n="Analytics">Users</div>
            </a>
          </li>
          @endcan
          @can('View Roles')
          <li class="menu-item {{ Route::is('roles.index') ? 'active' : '' }}">
            <a href="{{ route('roles.index') }}" class="menu-link">
              <div class="text-truncate" data-i18n="Analytics">Roles</div>
            </a>
          </li>
          @endcan
          
          <li class="menu-item {{ Route::is('permissions.index') ? 'active' : '' }}">
            <a href="{{ route('permissions.index') }}" class="menu-link">
              <div class="text-truncate" data-i18n="Analytics">Permissions</div>
            </a>
          </li>
         
          
          
        </ul>
      </li>   
    </ul>
  </aside>