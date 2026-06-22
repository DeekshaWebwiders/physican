<aside class="sidebar">

    <button type="button" class="sidebar-close-btn">
        <iconify-icon icon="radix-icons:cross-2"></iconify-icon>
    </button>

    {{-- LOGO --}}
    <div class="sidebar-logo-wrapper text-center py-3">

        <a href="{{ route('admin.dashboard') }}"
           class="sidebar-logo d-flex align-items-center justify-content-center">

            <img src="{{ asset(env('LOGO_PATH')) }}"
                 alt="Site Logo"
                 class="sidebar-main-logo">

        </a>

    </div>

    <div class="sidebar-menu-area">

        <ul class="sidebar-menu" id="sidebar-menu">

            {{-- DASHBOARD --}}
            <li class="{{ request()->routeIs('admin.dashboard') ? 'active-page' : '' }}">

                <a href="{{ route('admin.dashboard') }}">

                    <iconify-icon icon="solar:home-smile-angle-outline"
                                  class="menu-icon"></iconify-icon>

                    <span>Dashboard</span>

                </a>

            </li>


            {{-- CONTENT MANAGEMENT --}}
            <li class="mt-2 {{ request()->routeIs('admin.home.cms') ? 'active-page' : '' }}">

                <a href="{{ route('admin.home.cms') }}">

                    <iconify-icon icon="ri:file-text-line"
                                  class="menu-icon"></iconify-icon>

                    <span>Content Management</span>

                </a>

            </li>


            {{-- TEAM MANAGEMENT --}}
            <li class="mt-2 {{ request()->routeIs('admin.team.*') ? 'active-page' : '' }}">

                <a href="{{ route('admin.team.index') }}">

                    <iconify-icon icon="mdi:account-group-outline"
                                  class="menu-icon"></iconify-icon>

                    <span>Team Management</span>

                </a>

            </li>


            {{-- SERVICE MANAGEMENT --}}
            <li class="mt-2 {{ request()->routeIs('admin.service.*') ? 'active-page' : '' }}">

                <a href="{{ route('admin.service.index') }}">

                    <iconify-icon icon="hugeicons:customer-service-01"
                                  class="menu-icon"></iconify-icon>

                    <span>Service Management</span>

                </a>

            </li>


            {{-- NEWS MANAGEMENT --}}
            <li class="mt-2 {{ request()->routeIs('admin.news.*') ? 'active-page' : '' }}">

                <a href="{{ route('admin.news.index') }}">

                    <iconify-icon icon="mdi:newspaper-variant-outline"
                                  class="menu-icon"></iconify-icon>

                    <span>News Management</span>

                </a>

            </li>


            {{-- CONTACT US MANAGEMENT --}}
            <li class="mt-2 {{ request()->routeIs('admin.contact.us.*') ? 'active-page' : '' }}">

                <a href="{{ route('admin.contact.us.index') }}">

                    <iconify-icon icon="mdi:message-text-outline"
                                  class="menu-icon"></iconify-icon>

                    <span>Contact Us Management</span>

                </a>

            </li>

        </ul>

    </div>

</aside>