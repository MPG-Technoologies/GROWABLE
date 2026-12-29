<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">
        @php
            $sidebarShops = auth()->check()
                ? auth()->user()->shops()->latest()->get(['id', 'name'])
                : collect();
            $sidebarUnreadNotifications = auth()->check()
                ? \App\Models\AppNotification::where('user_id', auth()->id())->where('is_read', false)->count()
                : 0;

            $breadcrumbs = [['label' => 'Dashboard', 'href' => request()->routeIs('dashboard') ? null : route('dashboard')]];

            if (request()->routeIs('dashboard.shops*')) {
                $breadcrumbs[] = ['label' => 'My Shops', 'href' => request()->routeIs('dashboard.shops') ? null : route('dashboard.shops')];
                if (request()->routeIs('dashboard.shops.create')) {
                    $breadcrumbs[] = ['label' => 'Add Shop', 'href' => null];
                }
            } elseif (request()->routeIs('dashboard.reviews')) {
                $breadcrumbs[] = ['label' => 'Reviews', 'href' => null];
            } elseif (request()->routeIs('dashboard.analytics')) {
                $breadcrumbs[] = ['label' => 'Analytics', 'href' => null];
            }

            if (request()->routeIs('dashboard.shops.edit')) {
                $breadcrumbs[] = ['label' => $shop->name ?? 'Edit shop', 'href' => null];
            }

            if (request()->routeIs('dashboard') && count($breadcrumbs) === 1) {
                $breadcrumbs[0]['href'] = null;
            }
        @endphp
        @persist('sidebar')
        <flux:sidebar sticky collapsible class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.header>
                <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" wire:navigate.hover />
                <flux:sidebar.collapse class="in-data-flux-sidebar-on-desktop:not-in-data-flux-sidebar-collapsed-desktop:-mr-2" />
            </flux:sidebar.header>

            <flux:sidebar.nav>
                <flux:sidebar.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate.hover>
                    {{ __('Dashboard') }}
                </flux:sidebar.item>
                <flux:sidebar.item
                    icon="envelope"
                    :href="route('dashboard.inbox')"
                    :current="request()->routeIs('dashboard.inbox*')"
                    :badge="$sidebarUnreadNotifications ?: null"
                    wire:navigate.hover
                >
                    Inbox
                </flux:sidebar.item>
                <flux:sidebar.group expandable :expanded="false" icon="building-storefront" heading="My Shops" class="grid">
                    @foreach($sidebarShops as $sidebarShop)
                        <flux:sidebar.item
                            :href="route('dashboard.shops.client', $sidebarShop)"
                            :current="(request()->routeIs('dashboard.shops.client') || request()->routeIs('dashboard.shops.edit')) && (int) request()->route('shop')?->getKey() === $sidebarShop->getKey()"
                            data-shop-id="{{ $sidebarShop->getKey() }}"
                            wire:navigate.hover
                        >
                            {{ $sidebarShop->name }}
                        </flux:sidebar.item>
                    @endforeach

                    <a
                        href="{{ route('dashboard.shops.create') }}"
                        wire:navigate.hover
                        class="mt-2 flex w-full items-center justify-center rounded-lg bg-[#1dc26c]/20 border border-[#1dc26c] px-3 py-1 text-sm font-semibold text-white hover:bg-emerald-600"
                    >
                        + Add Shop
                    </a>
                </flux:sidebar.group>


                <flux:sidebar.item icon="credit-card" :href="route('dashboard.billing')" :current="request()->routeIs('dashboard.billing')" wire:navigate.hover>
                    Billing &amp; Pricing
                </flux:sidebar.item>
                <flux:sidebar.item icon="lifebuoy" :href="route('dashboard.help')" :current="request()->routeIs('dashboard.help')" wire:navigate.hover>
                    Help &amp; Support
                </flux:sidebar.item>

                @if(auth()->user()->role === 'admin')
                        <div class="mt-3 rounded-lg bg-amber-400/20 ring-1 ring-inset ring-amber-500 shadow-[0_0_5px_rgba(245,158,11,0.35)] dark:bg-amber-400/15 dark:ring-amber-400 dark:shadow-[0_0_5px_rgba(251,191,36,0.4)]">                        <flux:sidebar.group
                            expandable
                            icon="shield-check"
                            heading="Admin"
                            class="grid"
                        >
                            <flux:sidebar.item :href="route('admin.dashboard')" :current="request()->routeIs('admin.dashboard')" wire:navigate.hover>
                                Dashboard
                            </flux:sidebar.item>
                            <flux:sidebar.item :href="route('admin.analytics')" :current="request()->routeIs('admin.analytics')" wire:navigate.hover>
                                Analytics
                            </flux:sidebar.item>
                            <flux:sidebar.item :href="route('admin.audit-log')" :current="request()->routeIs('admin.audit-log')" wire:navigate.hover>
                                Audit Log
                            </flux:sidebar.item>
                            <flux:sidebar.item :href="route('admin.settings')" :current="request()->routeIs('admin.settings')" wire:navigate.hover>
                                Settings
                            </flux:sidebar.item>
                            <flux:sidebar.item :href="route('admin.plans')" :current="request()->routeIs('admin.plans')" wire:navigate.hover>
                                Plans
                            </flux:sidebar.item>
                            <flux:sidebar.item :href="route('admin.subscriptions')" :current="request()->routeIs('admin.subscriptions')" wire:navigate.hover>
                                Subscriptions
                            </flux:sidebar.item>
                            <flux:sidebar.item :href="route('admin.payments')" :current="request()->routeIs('admin.payments')" wire:navigate.hover>
                                Payments
                            </flux:sidebar.item>
                            <flux:sidebar.item :href="route('admin.shops')" :current="request()->routeIs('admin.shops')" wire:navigate.hover>
                                All Shops
                            </flux:sidebar.item>
                        </flux:sidebar.group>
                    </div>
                @endif
            </flux:sidebar.nav>

            <flux:spacer />

            <div class="mb-2 flex min-h-12 flex-col items-center justify-center px-2 text-center">
                <div
                    id="sidebar-utc-clock"
                    class="origin-center whitespace-nowrap font-mono text-sm font-semibold tabular-nums text-zinc-700 in-data-flux-sidebar-collapsed-desktop:my-8 in-data-flux-sidebar-collapsed-desktop:-rotate-90 dark:text-zinc-200"
                >--:--:-- UTC</div>
                <div id="sidebar-utc-date" class="mt-0.5 text-xs text-zinc-500 in-data-flux-sidebar-collapsed-desktop:hidden">Loading UTC...</div>
            </div>

            <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
        </flux:sidebar>
        @endpersist

        <!-- App Header -->
        <flux:header class=" bg-transparent h-[20px]">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:breadcrumbs class="max-w-full">
                @foreach($breadcrumbs as $breadcrumb)
                    <flux:breadcrumbs.item :href="$breadcrumb['href']">{{ $breadcrumb['label'] }}</flux:breadcrumbs.item>
                @endforeach
            </flux:breadcrumbs>

            <flux:spacer />

            <flux:dropdown position="top" align="end" class="lg:hidden">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <flux:avatar
                                    :name="auth()->user()->name"
                                    :initials="auth()->user()->initials()"
                                />

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                                    <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate.hover>
                            {{ __('Settings') }}
                        </flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full cursor-pointer"
                            data-test="logout-button"
                        >
                            {{ __('Log out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        <script>
            (() => {
                const syncSidebarCurrentState = () => {
                    const sidebar = document.querySelector('[data-flux-sidebar]');
                    if (!sidebar) return;

                    const currentPath = window.location.pathname.replace(/\/+$/, '') || '/';
                    const shopMatch = currentPath.match(/^\/dashboard\/shops\/(\d+)(?:\/(client|edit))?$/);
                    const activeShopId = shopMatch ? shopMatch[1] : null;

                    sidebar.querySelectorAll('[data-flux-sidebar-item][href]').forEach((item) => {
                        let targetPath;
                        try {
                            targetPath = new URL(item.getAttribute('href'), window.location.origin).pathname.replace(/\/+$/, '') || '/';
                        } catch {
                            return;
                        }

                        const itemShopId = item.getAttribute('data-shop-id');
                        const isActive = itemShopId
                            ? activeShopId === itemShopId
                            : currentPath === targetPath || (targetPath === '/dashboard/inbox' && currentPath.startsWith('/dashboard/inbox/'));

                        if (isActive) {
                            item.setAttribute('data-current', '');
                            item.setAttribute('aria-current', 'page');
                        } else {
                            item.removeAttribute('data-current');
                            item.removeAttribute('aria-current');
                        }
                    });
                };

                if (!window.__growableSidebarNavBound) {
                    window.__growableSidebarNavBound = true;
                    document.addEventListener('livewire:navigated', syncSidebarCurrentState);
                }
                syncSidebarCurrentState();

                const clock = document.getElementById('sidebar-utc-clock');
                const date = document.getElementById('sidebar-utc-date');
                if (!clock || !date || window.__growableUtcClockStarted) return;
                window.__growableUtcClockStarted = true;

                function updateUtcClock() {
                    const now = new Date();
                    clock.textContent = `${String(now.getUTCHours()).padStart(2, '0')}:${String(now.getUTCMinutes()).padStart(2, '0')}:${String(now.getUTCSeconds()).padStart(2, '0')} UTC`;
                    date.textContent = now.toLocaleDateString(undefined, {
                        timeZone: 'UTC',
                        weekday: 'short',
                        year: 'numeric',
                        month: 'short',
                        day: 'numeric',
                    });
                }

                updateUtcClock();
                window.setInterval(updateUtcClock, 1000);
            })();
        </script>

        @fluxScripts
    </body>
</html>
