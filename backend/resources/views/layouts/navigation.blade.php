<header class="app-header">
    <div class="app-header-brand">
        <x-application-logo class="app-header-logo" />
        <div class="app-header-copy">
            <h1>YeaTra Explore · Invoice Generator</h1>
            <p>Create invoices and keep customer and payment details in your history.</p>
        </div>
        <nav class="app-header-nav" aria-label="Main navigation">
            <a href="{{ route('invoices.index') }}" @if (request()->routeIs('invoices.*')) aria-current="page" @endif>Invoice history</a>
            <a href="{{ route('customers.index') }}" @if (request()->routeIs('customers.*')) aria-current="page" @endif>Customers</a>
        </nav>
        <details class="app-header-user">
            <summary class="app-header-user-toggle" aria-label="Show user information" title="User information">
                <svg aria-hidden="true" viewBox="0 0 24 24">
                    <circle cx="12" cy="8" r="4" />
                    <path d="M4.5 20a7.5 7.5 0 0 1 15 0" />
                </svg>
            </summary>
            <div class="app-header-user-menu">
                <p class="app-header-user-label">Signed in as</p>
                <strong class="app-header-user-name">{{ Auth::user()->name }}</strong>
                <span class="app-header-user-username">{{ Auth::user()->username }}</span>
                <a class="app-header-user-profile" href="{{ route('profile.edit') }}">Profile settings</a>
                <form class="app-header-user-logout-form" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="app-header-user-logout" type="submit">Log out</button>
                </form>
            </div>
        </details>
    </div>
</header>
