<div class="main-sidebar">
    <aside id="sidebar-wrapper">
        <div class="sidebar-brand">
            <a href="">Admin Panel</a>
        </div>
        <div class="sidebar-brand sidebar-brand-sm">
            <a href=""></a>
        </div>

        <ul class="sidebar-menu">

            <li>
                <a class="nav-link {{ Request::is('admin/dashboard') ? 'active' : '' }}" href="#"
                    data-bs-toggle="tooltip" data-bs-placement="right" data-bs-title="Dashboard">
                    <i class="fas fa-hand-point-right"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li>
                <a class="nav-link {{ Request::is('admin/home') ? 'active' : '' }}" href="#"
                    data-bs-toggle="tooltip" data-bs-placement="right" data-bs-title="Home Page">
                    <i class="fas fa-hand-point-right"></i><span>Home Page</span>
                </a>
            </li>

            <li>
                <a class="nav-link {{ Request::is('admin/blog*') ? 'active' : '' }}"
                    href="{{ route('admin.blog-index') }}" data-bs-toggle="tooltip" data-bs-placement="right"
                    data-bs-title="Blogs">
                    <i class="fas fa-blog"></i>
                    <span>Manage Blogs</span>
                </a>
            </li>

            <li>
                <a class="nav-link {{ Request::is('admin/category*') ? 'active' : '' }}"
                    href="{{ route('admin.category-index') }}" data-bs-toggle="tooltip"
                    data-bs-placement="right" data-bs-title="Categories">
                    <i class="fas fa-tags"></i> <span>Manage Categories</span>
                </a>
            </li>

            <!-- UPDATED TESTIMONIAL LINK -->
            <li>
                <a class="nav-link {{ Request::is('admin/testimonial*') ? 'active' : '' }}"
                    href="{{ route('admin.testimonial-index') }}" data-bs-toggle="tooltip"
                    data-bs-placement="right" data-bs-title="Testimonials">
                    <i class="fas fa-quote-left"></i> <span>Manage Testimonials</span>
                </a>
            </li>

            <li>
                <a class="nav-link {{ Request::is('/applied-candidates*') ? 'active' : '' }}"
                    href="{{ route('admin.applied-candidates') }}" data-bs-toggle="tooltip" data-bs-placement="right"
                    data-bs-title="Careers">
                    <i class="fas fa-quote-left"></i> <span>Manage Careers</span>
                </a>
            </li>

            <li><a class="nav-link {{ Request::is('logout') ? 'active' : '' }}" href="{{ route('admin-logout') }}"
                    data-bs-toggle="tooltip" data-bs-placement="right" data-bs-title="Settings"><i
                        class="fas fa-hand-point-right"></i><span>Logout</span></a></li>
        </ul>
    </aside>
</div>
