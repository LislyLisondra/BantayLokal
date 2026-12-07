<aside class="bl-sidebar">
    <div class="offcanvas-lg offcanvas-start" tabindex="-1" id="blSidebar" aria-labelledby="blSidebarLabel">
        <div class="offcanvas-header d-lg-none">
            <h2 class="offcanvas-title fs-5" id="blSidebarLabel">BantayLokal</h2>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#blSidebar" aria-label="Close"></button>
        </div>

        <div class="offcanvas-body">
            <a href="{{ route('portal.incidents') }}" class="bl-brand d-none d-lg-flex">
                <i class="bi bi-shield-check" aria-hidden="true"></i> BantayLokal
            </a>

            <nav aria-label="Main navigation">
                <div class="bl-nav-label">Community</div>
                <a class="bl-nav-link {{ request()->routeIs('portal.incidents') ? 'active' : '' }}" href="{{ route('portal.incidents') }}" @if(request()->routeIs('portal.incidents')) aria-current="page" @endif>
                    <i class="bi bi-activity" aria-hidden="true"></i> Incidents Log
                </a>
                <a class="bl-nav-link {{ request()->routeIs('portal.responders') ? 'active' : '' }}" href="{{ route('portal.responders') }}" @if(request()->routeIs('portal.responders')) aria-current="page" @endif>
                    <i class="bi bi-truck" aria-hidden="true"></i> First Responders
                </a>

                <div class="bl-nav-label">Account</div>
                <a class="bl-nav-link {{ request()->routeIs('portal.profile') ? 'active' : '' }}" href="{{ route('portal.profile') }}" @if(request()->routeIs('portal.profile')) aria-current="page" @endif>
                    <i class="bi bi-person-circle" aria-hidden="true"></i> My Account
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