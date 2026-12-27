<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head', ['title' => 'Forbidden'])
    </head>
    <body class="min-h-screen bg-zinc-50 text-zinc-900 antialiased dark:bg-[#0A120E] dark:text-zinc-100">
        <main class="flex min-h-screen items-center justify-center px-6 py-12">
            <section class="w-full max-w-lg text-center">
                <div class="mx-auto flex size-16 items-center justify-center rounded-2xl bg-red-500/10 text-red-500">
                    <flux:icon icon="lock-closed" class="size-8" />
                </div>
                <p class="mt-6 text-sm font-semibold uppercase tracking-[0.2em] text-emerald-600 dark:text-emerald-400">403 Forbidden</p>
                <h1 class="mt-2 text-3xl font-bold">You don't have access to this page</h1>
                <p class="mt-3 text-sm leading-6 text-zinc-500 dark:text-zinc-400">
                    This area is restricted. If you believe you should have access, contact an administrator.
                </p>

                <div class="mt-7 flex flex-wrap justify-center gap-3">
                    <a href="{{ url()->previous() }}" class="rounded-lg border border-zinc-300 px-4 py-2.5 text-sm font-semibold hover:bg-zinc-100 dark:border-white/15 dark:hover:bg-white/5">
                        Go back
                    </a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-lg bg-[#19312a] px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="rounded-lg bg-[#19312a] px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800">
                            Sign in
                        </a>
                    @endauth
                </div>
            </section>
        </main>
        @fluxScripts
    </body>
</html>
