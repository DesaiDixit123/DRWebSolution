<!-- Logo -->
<div class="flapt-logo">
    <a href="{{ route('admin.dashboard') }}" class="logo-light">
        <img class="desktop-logo" src="{{ asset('AdminCss/img/logo/D&RCODEX.png') }}?v=2" alt="Desktop Logo" />
        <img class="small-logo" src="{{ asset('AdminCss/img/logo/Untitled-1.png') }}?v=2" alt="Mobile Logo" />
    </a>

    <a href="{{ route('admin.dashboard') }}" class="logo-dark">
        <img class="desktop-logo" src="{{ asset('AdminCss/img/logo/D&RCODEX.png') }}?v=2" alt="Desktop Logo" />
        <img class="small-logo" src="{{ asset('AdminCss/img/logo/Untitled-1.png') }}?v=2" alt="Mobile Logo" />
    </a>
</div>

<!-- Side Nav -->
<div class="flapt-sidenav" id="flaptSideNav">
    <!-- Side Menu Area -->
    <div class="side-menu-area">
        <!-- Sidebar Menu -->
        <nav>
            <ul class="sidebar-menu" data-widget="tree">

                <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard') }}"><i class="bx bx-home"></i> <span>Dashboard</span></a>
                </li>

                <li class="treeview {{ request()->routeIs('clients.*') || request()->routeIs('project-history.*') ? 'active' : '' }}">
                    <a href="javascript:void(0)"><i class="bx bx-user"></i><span>Clients</span>
                        <i class="fa fa-angle-right"></i></a>
                    <ul class="treeview-menu">
                        <li class="{{ request()->routeIs('clients.create') ? 'active' : '' }}"><a href="{{ route('clients.create') }}">Add New Client</a></li>
                        <li class="{{ request()->routeIs('clients.index') ? 'active' : '' }}"><a href="{{ route('clients.index') }}">Clients List</a></li>
                    </ul>
                </li>

                <li class="treeview {{ request()->routeIs('services.*') ? 'active' : '' }}">
                    <a href="javascript:void(0)"><i class="bx bx-wrench"></i><span>Services</span>
                        <i class="fa fa-angle-right"></i></a>
                    <ul class="treeview-menu">
                        <li class="{{ request()->routeIs('services.create') ? 'active' : '' }}"><a href="{{ route('services.create') }}">Add New Service</a></li>
                        <li class="{{ request()->routeIs('services.index') ? 'active' : '' }}"><a href="{{ route('services.index') }}">View All Services</a></li>
                    </ul>
                </li>

                <li class="treeview {{ request()->routeIs('subservices.*') ? 'active' : '' }}">
                    <a href="javascript:void(0)"><i class="bx bx-layer"></i><span>Subservices</span>
                        <i class="fa fa-angle-right"></i></a>
                    <ul class="treeview-menu">
                        <li class="{{ request()->routeIs('subservices.create') ? 'active' : '' }}"><a href="{{ route('subservices.create') }}">Add New Subservice</a></li>
                        <li class="{{ request()->routeIs('subservices.index') ? 'active' : '' }}"><a href="{{ route('subservices.index') }}">View All Subservices</a></li>
                    </ul>
                </li>

                <li class="treeview {{ request()->routeIs('projects.*') ? 'active' : '' }}">
                    <a href="javascript:void(0)"><i class="bx bx-briefcase"></i><span>Projects</span>
                        <i class="fa fa-angle-right"></i></a>
                    <ul class="treeview-menu">
                        <li class="{{ request()->routeIs('projects.create') ? 'active' : '' }}"><a href="{{ route('projects.create') }}">Add New Project</a></li>
                        <li class="{{ request()->routeIs('projects.index') ? 'active' : '' }}"><a href="{{ route('projects.index') }}">All Projects</a></li>
                    </ul>
                </li>

                <li class="{{ request()->routeIs('enquiries.*') ? 'active' : '' }}">
                    <a href="{{ route('enquiries.index') }}"><i class="bx bx-help-circle"></i> <span>Enquiries</span></a>
                </li>

                <li class="{{ request()->routeIs('blogs.*') ? 'active' : '' }}">
                    <a href="{{ route('blogs.index') }}"><i class="bx bx-news"></i> <span>Blogs</span></a>
                </li>

                <li class="{{ request()->routeIs('testimonials.*') ? 'active' : '' }}">
                    <a href="{{ route('testimonials.index') }}"><i class="bx bx-chat"></i> <span>Testimonials</span></a>
                </li>

                <li class="{{ request()->routeIs('teams.*') ? 'active' : '' }}">
                    <a href="{{ route('teams.index') }}"><i class="bx bx-group"></i> <span>Team</span></a>
                </li>

                <li class="{{ request()->routeIs('media.*') ? 'active' : '' }}">
                    <a href="#"><i class="bx bx-photo-album"></i> <span>Media</span></a>
                </li>

                <li class="{{ request()->routeIs('notifications.*') ? 'active' : '' }}">
                    <a href="#"><i class="bx bx-bell"></i> <span>Notification</span></a>
                </li>

                <li class="{{ request()->routeIs('media.*') ? 'active' : '' }}">
                    <a href="{{ route('media.index') }}" class="waves-effect">
                        <i class="bx bx-images"></i>
                        <span key="t-media">Media Manager</span>
                    </a>
                </li>

                <li class="{{ request()->routeIs('settings.*') ? 'active' : '' }}">
                    <a href="{{ route('settings.index') }}"><i class="bx bx-cog"></i> <span>Settings</span></a>
                </li>

                <li>
                    <a href="{{ route('admin.logout') }}"><i class="bx bx-log-out"></i> <span>Logout</span></a>
                </li>

            </ul>

        </nav>
    </div>

    <!-- Upgrade Card -->
    <div class="upgrade-card card">
        <div class="card-body">
            <img class="mb-4" src="{{ asset('AdminCss/img/bg-img/1.png') }}" alt="" />
            <p>Upgrade to pro!</p>
            <a class="btn btn-sm btn-warning" href="#">Contact Us</a>
        </div>
    </div>
</div>