<aside class="bl-sidebar">
    <div class="offcanvas-lg offcanvas-start" tabindex="-1" id="blSidebar" aria-labelledby="blSidebarLabel">
        <div class="offcanvas-header d-lg-none">
            <h2 class="offcanvas-title fs-5" id="blSidebarLabel">BantayLokal</h2>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#blSidebar" aria-label="Close"></button>
        </div>

        <div class="offcanvas-body">
            <a href="{{ route('dashboard') }}" class="bl-brand d-none d-lg-flex">
                <i class="bi bi-shield-check" aria-hidden="true"></i> BantayLokal
            </a>

            <nav aria-label="Main navigation">
                <div class="bl-nav-label">Administration</div>
                <a class="bl-nav-link {{ request()->routeIs('accounts.*') ? 'active' : '' }}" href="{{ route('accounts.index') }}" @if(request()->routeIs('accounts.*')) aria-current="page" @endif>
                    <i class="bi bi-person-plus" aria-hidden="true"></i> Register Accounts
                </a>
                <div class="bl-nav-label">Main Operations</div>
                <a class="bl-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif>
                    <i class="bi bi-grid-1x2" aria-hidden="true"></i> Overview
                </a>
                <a class="bl-nav-link {{ request()->routeIs('map.*') ? 'active' : '' }}" href="{{ route('map.index') }}" @if(request()->routeIs('map.*')) aria-current="page" @endif>
                    <i class="bi bi-map" aria-hidden="true"></i> Live Incident Map
                </a>

                <div class="bl-nav-label">Community</div>
                <a class="bl-nav-link {{ request()->routeIs('directory.*') ? 'active' : '' }}" href="{{ route('directory.index') }}" @if(request()->routeIs('directory.*')) aria-current="page" @endif>
                    <i class="bi bi-people" aria-hidden="true"></i> Residents &amp; Households
                </a>

                <div class="bl-nav-label">Disaster</div>
                <a class="bl-nav-link {{ request()->routeIs('incidents.*') ? 'active' : '' }}" href="{{ route('incidents.index') }}" @if(request()->routeIs('incidents.*')) aria-current="page" @endif>
                    <i class="bi bi-activity" aria-hidden="true"></i> Incidents Log
                </a>

                <div class="bl-nav-label">Response</div>
                <a class="bl-nav-link {{ request()->routeIs('resources.*') ? 'active' : '' }}" href="{{ route('resources.index') }}" @if(request()->routeIs('resources.*')) aria-current="page" @endif>
                    <i class="bi bi-archive" aria-hidden="true"></i> Resources
                </a>
                <a class="bl-nav-link {{ request()->routeIs('responders.*') ? 'active' : '' }}" href="{{ route('responders.index') }}" @if(request()->routeIs('responders.*')) aria-current="page" @endif>
                    <i class="bi bi-truck" aria-hidden="true"></i> First Responders
                </a>
            </nav>

            <div class="bl-nav-divider"></div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="bl-nav-link">
                    <i class="bi bi-box-arrow-right" aria-hidden="true"></i> Log out
                </button>
            </form>
        </div>
    </div>
</aside>