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
        <flux:sidebar sticky collapsible class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.header>
                <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" wire:navigate />
                <flux:sidebar.collapse class="in-data-flux-sidebar-on-desktop:not-in-data-flux-sidebar-collapsed-desktop:-mr-2" />
            </flux:sidebar.header>

            <flux:sidebar.nav>
                <flux:sidebar.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>
                    {{ __('Dashboard') }}
                </flux:sidebar.item>
                <flux:sidebar.group expandable icon="building-storefront" heading="My Shops" class="grid">
                    @foreach($sidebarShops as $sidebarShop)
                        <flux:sidebar.item
                            :href="route('dashboard.shops.client', $sidebarShop)"
                            :current="(request()->routeIs('dashboard.shops.client') || request()->routeIs('dashboard.shops.edit')) && (int) request()->route('shop')?->getKey() === $sidebarShop->getKey()"
                            wire:navigate
                        >
                            {{ $sidebarShop->name }}
                        </flux:sidebar.item>
                    @endforeach

                    <a
                        href="{{ route('dashboard.shops.create') }}"
                        class="mt-2 flex w-full items-center justify-center rounded-lg bg-[#1dc26c]/20 border border-[#1dc26c] px-3 py-1 text-sm font-semibold text-white hover:bg-emerald-600"
                    >
                        + Add Shop
                    </a>
                </flux:sidebar.group>
                <flux:sidebar.item icon="star" :href="route('dashboard.reviews')" :current="request()->routeIs('dashboard.reviews')" wire:navigate>
                    {{ __('Reviews') }}
                </flux:sidebar.item>
                <flux:sidebar.item icon="chart-bar" :href="route('dashboard.analytics')" :current="request()->routeIs('dashboard.analytics')" wire:navigate>
                    {{ __('Analytics') }}
                </flux:sidebar.item>
                <flux:sidebar.group expandable icon="star" heading="Favorites" class="grid">
                    <flux:sidebar.item href="#">Marketing site</flux:sidebar.item>
                    <flux:sidebar.item href="#">Android app</flux:sidebar.item>
                    <flux:sidebar.item href="#">Brand guidelines</flux:sidebar.item>
                </flux:sidebar.group>
            </flux:sidebar.nav>

            <flux:spacer />

            <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
        </flux:sidebar>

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
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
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

        @fluxScripts
    </body>
</html>
