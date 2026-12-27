<x-layouts::app :title="$shop->name">
    @php
        $cover = $shop->photos->first()?->url;
        $rating = $shop->latestRating?->rating;
        $input = 'w-full rounded-lg border border-zinc-300 px-3 py-2.5 dark:border-white/15 dark:bg-[#0A120E]';
        $tabLabels = [
            'overview' => 'Overview',
            'usage' => 'Usage',
            'page-setup' => 'Page Setup',
            'utilities' => 'Utilities',
            'customers' => 'Customers',
            'reviews' => 'Reviews',
            'analytics' => 'Analytics',
            'settings' => 'Settings',
        ];
        $subscriptionLabel = $isTrial ? '14-day trial' : ($subscription?->plan?->name ?? 'Current plan');
        $countdownEnd = $subscriptionEnd?->timestamp;
    @endphp

    <div class="flex w-full flex-col gap-5">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <div class="mt-2 flex items-center gap-3">
                    <h1 class="text-3xl font-bold">{{ $shop->name }}</h1>
                    <span class="rounded-full bg-emerald-500/15 px-2.5 py-1 text-xs font-semibold text-emerald-500">{{ ucfirst($shop->status) }}</span>
                </div>
                <p class="mt-1 text-sm text-zinc-500">{{ $shop->category?->name }} · {{ $shop->city?->name ?: 'Location not set' }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('dashboard.shops.edit', $shop) }}" class="rounded-lg border border-zinc-300 px-4 py-2 text-sm font-semibold dark:border-white/15">Edit Shop</a>
                @if(! $shop->canPublish())
                    <flux:badge color="amber">Payment needed</flux:badge>
                    <a href="{{ route('dashboard.shops.billing', $shop) }}" class="rounded-lg bg-amber-600 px-4 py-2 text-sm font-semibold text-white">Billing</a>
                @elseif($shop->status === 'active')
                    <span class="rounded-lg border border-emerald-500/40 px-4 py-2 text-sm font-semibold text-emerald-500">Published</span>
                @else
                    <form method="POST" action="{{ route('dashboard.shops.publish', $shop) }}">
                        @csrf
                        <flux:button type="submit" variant="primary">{{ $shop->subscription ? 'Publish' : 'Start 14-day trial and publish' }}</flux:button>
                    </form>
                @endif
                @if($shop->status === 'active')
                    <a href="{{ route('shops.show', $shop) }}" target="_blank" class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white">View Public Page</a>
                @endif
            </div>
        </div>

        <nav class="flex gap-1 overflow-x-auto border-b border-zinc-200 dark:border-white/10" aria-label="Shop sections">
            @foreach($tabLabels as $tabKey => $tabLabel)
                <a
                    href="{{ route('dashboard.shops.client', ['shop' => $shop, 'tab' => $tabKey]) }}"
                    class="whitespace-nowrap border-b-2 px-4 py-3 text-sm font-semibold {{ $tab === $tabKey ? 'border-emerald-500 text-emerald-500' : 'border-transparent text-zinc-500 hover:text-zinc-900 dark:hover:text-white' }}"
                >
                    {{ $tabLabel }}
                </a>
            @endforeach
        </nav>

        @if($tab === 'overview')
            @include('shops.partials.subscription-summary', [
                'subscription' => $subscription,
                'subscriptionEnd' => $subscriptionEnd,
                'subscriptionLabel' => $subscriptionLabel,
                'countdownEnd' => $countdownEnd,
            ])
            <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                @foreach(['Profile views' => $stats['views'], 'QR scans' => $stats['scans'], 'Review redirects' => $stats['redirects'], 'Reviews' => $stats['reviews']] as $label => $value)
                    <div class="rounded-xl border border-zinc-200 bg-white p-4 dark:border-white/10 dark:bg-[#0E241B]">
                        <p class="text-sm text-zinc-500">{{ $label }}</p><p class="mt-2 text-3xl font-bold">{{ $value }}</p>
                    </div>
                @endforeach
            </div>
            <div class="grid gap-5 xl:grid-cols-[minmax(0,1fr)_320px]">
                <section class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-white/10 dark:bg-[#0E241B]">
                    <div class="flex items-center justify-between"><h2 class="text-lg font-bold">Recent Review Activities</h2><a href="{{ route('dashboard.shops.client', ['shop' => $shop, 'tab' => 'reviews']) }}" class="text-sm text-emerald-500">View All Reviews</a></div>
                    <div class="mt-4 space-y-3">
                        @forelse($shop->reviews as $review)
                            <div class="rounded-xl border border-zinc-200 p-4 dark:border-white/10">
                                <p class="text-sm font-semibold">{{ $review->author_name }} <span class="text-amber-400">{{ str_repeat('★', (int) $review->rating) }}</span></p>
                                <p class="mt-1 text-sm text-zinc-500">{{ $review->body ?: 'No review text.' }}</p>
                            </div>
                        @empty
                            <p class="rounded-xl bg-zinc-50 p-5 text-sm text-zinc-500 dark:bg-[#09130f]">No review activity yet.</p>
                        @endforelse
                    </div>
                </section>
                <div class="space-y-5">
                    <section class="rounded-2xl border border-zinc-200 bg-white p-5 text-center dark:border-white/10 dark:bg-[#0E241B]">
                        <h2 class="text-lg font-bold">Customer QR Code</h2>
                        <div class="mx-auto mt-4 max-w-[220px] [&_svg]:h-auto [&_svg]:w-full">{!! $qrSvg !!}</div>
                        <p class="mt-3 text-sm text-zinc-500">{{ $stats['scans'] }} scans</p>
                        <a href="{{ route('dashboard.shops.qr.download', $shop) }}" class="mt-4 block rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white">Download PNG</a>
                    </section>
                    <section class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-white/10 dark:bg-[#0E241B]">
                        <h2 class="text-lg font-bold">Quick Actions</h2>
                        <div class="mt-4 space-y-2">
                            <a href="{{ route('dashboard.shops.edit', $shop) }}" class="block rounded-lg border border-zinc-200 px-3 py-2 text-sm dark:border-white/10">Edit Shop</a>
                            <a href="{{ route('dashboard.shops.edit', $shop) }}#location" class="block rounded-lg border border-zinc-200 px-3 py-2 text-sm dark:border-white/10">Manage Location</a>
                            @if($shop->status === 'active')<a href="{{ route('shops.show', $shop) }}" target="_blank" class="block rounded-lg border border-zinc-200 px-3 py-2 text-sm dark:border-white/10">Open Public Page</a>@endif
                        </div>
                    </section>
                </div>
            </div>
        @elseif($tab === 'usage')
            @include('shops.partials.subscription-summary', [
                'subscription' => $subscription,
                'subscriptionEnd' => $subscriptionEnd,
                'subscriptionLabel' => $subscriptionLabel,
                'countdownEnd' => $countdownEnd,
                'detailed' => true,
            ])
            <div class="grid gap-3 sm:grid-cols-3">
                <div class="rounded-2xl border border-zinc-200 p-5 dark:border-white/10"><p class="text-sm text-zinc-500">Profile views</p><p class="mt-2 text-3xl font-bold">{{ $stats['views'] }}</p></div>
                <div class="rounded-2xl border border-zinc-200 p-5 dark:border-white/10"><p class="text-sm text-zinc-500">QR scans</p><p class="mt-2 text-3xl font-bold">{{ $stats['scans'] }}</p></div>
                <div class="rounded-2xl border border-zinc-200 p-5 dark:border-white/10"><p class="text-sm text-zinc-500">Review redirects</p><p class="mt-2 text-3xl font-bold">{{ $stats['redirects'] }}</p></div>
            </div>
        @elseif($tab === 'page-setup')
            <div class="grid gap-5 lg:grid-cols-[minmax(0,1fr)_320px]">
                <form method="POST" action="{{ route('dashboard.shops.update', $shop) }}" class="space-y-4 rounded-2xl border border-zinc-200 bg-white p-5 dark:border-white/10 dark:bg-[#0E241B]">
                    @csrf @method('PUT')
                    <h2 class="text-xl font-bold">Public page details</h2>
                    <label class="block text-sm font-medium">Shop name<input name="name" required value="{{ old('name', $shop->name) }}" class="{{ $input }} mt-1"></label>
                    <label class="block text-sm font-medium">Category<select name="category_id" required class="{{ $input }} mt-1">@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id', $shop->category_id) == $category->id)>{{ $category->name }}</option>@endforeach</select></label>
                    <label class="block text-sm font-medium">Description<textarea name="description" rows="4" class="{{ $input }} mt-1">{{ old('description', $shop->description) }}</textarea></label>
                    <label class="block text-sm font-medium">Google review link<input name="google_review_url" value="{{ old('google_review_url', $shop->google_review_url) }}" class="{{ $input }} mt-1"></label>
                    <button class="rounded-lg bg-emerald-700 px-4 py-2.5 font-semibold text-white">Save page setup</button>
                </form>
                <aside class="space-y-3">
                    <div class="rounded-2xl border border-zinc-200 p-5 dark:border-white/10"><p class="font-semibold">Location</p><p class="mt-2 text-sm text-zinc-500">{{ $shop->formatted_address ?: 'Not set' }}</p><a href="{{ route('dashboard.shops.edit', $shop) }}" class="mt-3 inline-block text-sm text-emerald-500">Manage location</a></div>
                    <div class="rounded-2xl border border-zinc-200 p-5 dark:border-white/10"><p class="font-semibold">Photos, Items, Offers & Hours</p><p class="mt-2 text-sm text-zinc-500">Manage these from the shop editor.</p><a href="{{ route('dashboard.shops.edit', $shop) }}" class="mt-3 inline-block text-sm text-emerald-500">Open shop editor</a></div>
                </aside>
            </div>
        @elseif($tab === 'utilities')
            <div class="grid gap-5 md:grid-cols-2">
                <section class="rounded-2xl border border-zinc-200 p-5 dark:border-white/10"><h2 class="text-xl font-bold">QR utilities</h2><p class="mt-2 text-sm text-zinc-500">Download or print the current customer QR code.</p><div class="mx-auto mt-4 max-w-[180px] [&_svg]:w-full">{!! $qrSvg !!}</div><a href="{{ route('dashboard.shops.qr.download', $shop) }}" class="mt-4 block rounded-lg bg-emerald-700 px-4 py-2.5 text-center text-sm font-semibold text-white">Download PNG</a></section>
                <section class="rounded-2xl border border-zinc-200 p-5 dark:border-white/10"><h2 class="text-xl font-bold">Shareable link</h2><p class="mt-2 text-sm text-zinc-500">Copy this shop's public page link.</p><input id="share-link" readonly value="{{ route('shops.show', $shop) }}" class="{{ $input }} mt-4"><button type="button" onclick="navigator.clipboard.writeText(document.getElementById('share-link').value)" class="mt-3 rounded-lg border border-zinc-300 px-4 py-2 text-sm font-semibold dark:border-white/15">Copy link</button></section>
            </div>
        @elseif($tab === 'customers')
            @if(! $canAccessCustomers)
                <section class="rounded-2xl border border-amber-500/30 bg-amber-500/10 p-8"><h2 class="text-xl font-bold">Customers feature unavailable</h2><p class="mt-2 text-sm text-zinc-500">Upgrade this shop's plan to unlock personalized customer links and reach tracking.</p><a href="{{ route('dashboard.shops.billing', $shop) }}" class="mt-4 inline-block rounded-lg bg-amber-600 px-4 py-2 font-semibold text-white">View plans</a></section>
            @else
            <section class="overflow-hidden rounded-2xl border border-zinc-200 bg-white dark:border-white/10 dark:bg-[#0E241B]">
                <div class="flex items-center justify-between gap-4 border-b border-zinc-200 p-5 dark:border-white/10">
                    <div>
                        <h2 class="text-xl font-bold">Customers</h2>
                        <p class="mt-1 text-sm text-zinc-500">Personalized links track reach, not confirmed Google review submission.</p>
                    </div>
                    <button type="button" onclick="document.getElementById('add-customer-modal').showModal()" class="shrink-0 rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-emerald-600">
                        <span class="mr-1 text-lg leading-none">+</span> Add Customer
                    </button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[860px] text-sm">
                        <thead class="bg-zinc-50 text-xs uppercase tracking-wide text-zinc-500 dark:bg-[#09130f]"><tr><th class="px-5 py-3 text-left">Customer</th><th class="px-3 py-3 text-left">Phone</th><th class="px-3 py-3 text-left">Email</th><th class="px-3 py-3 text-left">Status</th><th class="px-3 py-3 text-left">Link / QR</th><th class="px-5 py-3 text-right">Send</th></tr></thead>
                        <tbody>
                            @forelse($shop->customers as $customer)
                                @php($customerLink = route('review.redirect', ['token' => $shop->qr_token, 'customerToken' => $customer->link_token]))
                                @php($customerQrSvg = app(\App\Actions\Shop\GenerateShopQr::class)->svg($customerLink))
                                <tr class="border-t border-zinc-200 transition-colors hover:bg-zinc-50/70 dark:border-white/10 dark:hover:bg-white/[0.03]">
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-emerald-500/15 text-sm font-bold text-emerald-500">{{ strtoupper(substr($customer->name, 0, 1)) }}</span>
                                            <span class="font-semibold">{{ $customer->name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-3 py-4 text-zinc-500">{{ $customer->phone ?: '—' }}</td>
                                    <td class="px-3 py-4 text-zinc-500">{{ $customer->email ?: '—' }}</td>
                                    <td class="px-3 py-4">
                                        @if($customer->redirected_at)
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/15 px-2.5 py-1 text-xs font-semibold text-emerald-500"><span class="size-1.5 rounded-full bg-emerald-500"></span>Reached</span>
                                        @elseif($customer->sent_at)
                                            <span title="Sent/delivery status is manually tracked until email delivery integration is confirmed" class="inline-flex items-center gap-1.5 rounded-full bg-amber-500/15 px-2.5 py-1 text-xs font-semibold text-amber-500"><span class="size-1.5 rounded-full bg-amber-500"></span>Marked sent, not opened</span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-zinc-500/15 px-2.5 py-1 text-xs font-semibold text-zinc-500"><span class="size-1.5 rounded-full bg-zinc-400"></span>Not sent</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-4">
                                        <div class="flex items-center gap-1.5">
                                            <button type="button" onclick="copyCustomerLink(@js($customerLink), this)" title="Copy personalized link" class="inline-flex items-center gap-1.5 rounded-lg border border-zinc-300 px-2.5 py-1.5 text-xs font-semibold hover:border-emerald-500 hover:text-emerald-500 dark:border-white/15">
                                                <flux:icon icon="link" class="size-3.5" /> Copy
                                            </button>
                                            <button type="button" onclick="document.getElementById('qr-modal-{{ $customer->id }}').showModal()" title="Show QR" class="inline-flex items-center gap-1.5 rounded-lg border border-zinc-300 px-2.5 py-1.5 text-xs font-semibold hover:border-emerald-500 hover:text-emerald-500 dark:border-white/15">
                                                <flux:icon icon="qr-code" class="size-3.5" /> Show QR
                                            </button>
                                            <a href="{{ route('dashboard.shops.customers.qr', [$shop, $customer]) }}" title="Download QR" class="inline-flex items-center gap-1.5 rounded-lg border border-zinc-300 px-2.5 py-1.5 text-xs font-semibold hover:border-emerald-500 hover:text-emerald-500 dark:border-white/15">
                                                <flux:icon icon="arrow-down-tray" class="size-3.5" /> Download QR
                                            </a>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <form method="POST" action="{{ route('dashboard.shops.customers.send', [$shop, $customer]) }}">
                                            @csrf
                                            <button @disabled(! $customer->email) title="{{ $customer->email ? 'Send personalized link by email' : 'Customer email is required' }}" class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-700 px-3 py-2 text-xs font-semibold text-white hover:bg-emerald-600 disabled:cursor-not-allowed disabled:opacity-50">
                                                <flux:icon icon="paper-airplane" class="size-3.5" /> {{ $customer->sent_at ? 'Send email again' : 'Send email' }}
                                            </button>
                                        </form>
                                        @if($customer->sent_at)
                                            <p class="mt-1.5 text-xs text-zinc-500">
                                                Last sent {{ $customer->sent_at->copy()->timezone(config('app.timezone'))->format('M j, Y g:i A') }}
                                            </p>
                                        @endif
                                    </td>
                                </tr>

                                <dialog id="qr-modal-{{ $customer->id }}" class="w-full max-w-sm rounded-2xl border border-zinc-200 bg-white p-6 text-zinc-900 backdrop:bg-black/70 dark:border-white/10 dark:bg-[#0E241B] dark:text-zinc-100">
                                    <div class="text-center">
                                        <p class="text-lg font-bold">{{ $customer->name }}'s personalized QR</p>
                                        <p class="mt-1 text-xs text-zinc-500">Scans are tracked for this customer.</p>
                                        <div class="mx-auto mt-5 max-w-[220px] rounded-xl bg-white p-3 [&_svg]:h-auto [&_svg]:w-full">{!! $customerQrSvg !!}</div>
                                        <button type="button" onclick="this.closest('dialog').close()" class="mt-5 rounded-lg border border-zinc-300 px-4 py-2 text-sm font-semibold dark:border-white/15">Close</button>
                                    </div>
                                </dialog>
                            @empty
                                <tr><td colspan="6" class="py-12 text-center text-zinc-500">No customers added yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <script>
                function copyCustomerLink(link, button) {
                    navigator.clipboard.writeText(link).then(() => {
                        const original = button.innerHTML;
                        button.innerHTML = 'Copied!';
                        window.setTimeout(() => { button.innerHTML = original; }, 1500);
                    });
                }
            </script>

            <dialog id="add-customer-modal" class="w-full max-w-md rounded-2xl border border-zinc-200 bg-white p-0 text-zinc-900 backdrop:bg-black/60 dark:border-white/10 dark:bg-[#0E241B] dark:text-zinc-100">
                <form method="POST" action="{{ route('dashboard.shops.customers.store', $shop) }}" class="space-y-4 p-5">
                    @csrf
                    <div class="flex items-center justify-between"><h3 class="text-xl font-bold">Add Customer</h3><button type="button" onclick="this.closest('dialog').close()" class="text-zinc-500">Close</button></div>
                    <label class="block text-sm font-medium">Name<input name="name" required class="{{ $input }} mt-1"></label>
                    <label class="block text-sm font-medium">Phone<input name="phone" class="{{ $input }} mt-1"></label>
                    <label class="block text-sm font-medium">Email<input name="email" type="email" class="{{ $input }} mt-1"></label>
                    <button class="w-full rounded-lg bg-emerald-700 px-4 py-2.5 font-semibold text-white">Add customer</button>
                </form>
            </dialog>
            @endif
        @elseif($tab === 'reviews')
            @if(! $canAccessReviews)
                <section class="rounded-2xl border border-amber-500/30 bg-amber-500/10 p-8"><h2 class="text-xl font-bold">Reviews feature unavailable</h2><p class="mt-2 text-sm text-zinc-500">Upgrade this shop's plan to unlock review tools and insights.</p><a href="{{ route('dashboard.shops.billing', $shop) }}" class="mt-4 inline-block rounded-lg bg-amber-600 px-4 py-2 font-semibold text-white">View plans</a></section>
            @else
                <section class="rounded-2xl border border-zinc-200 p-5 dark:border-white/10"><h2 class="text-xl font-bold">Reviews</h2><div class="mt-4 space-y-3">@forelse($shop->reviews as $review)<div class="rounded-xl border border-zinc-200 p-4 dark:border-white/10"><p class="font-semibold">{{ $review->author_name }} · {{ $review->rating }} ★</p><p class="mt-1 text-sm text-zinc-500">{{ $review->body }}</p></div>@empty<p class="text-sm text-zinc-500">No reviews yet.</p>@endforelse</div></section>
            @endif
        @elseif($tab === 'analytics')
            @if(! $canAccessAnalytics)
                <section class="rounded-2xl border border-amber-500/30 bg-amber-500/10 p-8"><h2 class="text-xl font-bold">Analytics feature unavailable</h2><p class="mt-2 text-sm text-zinc-500">Upgrade this shop's plan to unlock traffic sources, trends, and rating analytics.</p><a href="{{ route('dashboard.shops.billing', $shop) }}" class="mt-4 inline-block rounded-lg bg-amber-600 px-4 py-2 font-semibold text-white">View plans</a></section>
            @else
                <section class="rounded-2xl border border-zinc-200 p-5 dark:border-white/10"><h2 class="text-xl font-bold">Analytics</h2><div class="mt-4 grid gap-3 sm:grid-cols-3">@foreach(['Profile views' => $stats['views'], 'QR scans' => $stats['scans'], 'Redirects' => $stats['redirects']] as $label => $value)<div class="rounded-xl bg-zinc-50 p-4 dark:bg-[#09130f]"><p class="text-sm text-zinc-500">{{ $label }}</p><p class="mt-1 text-2xl font-bold">{{ $value }}</p></div>@endforeach</div></section>
            @endif
        @elseif($tab === 'settings')
            <div class="grid gap-5 md:grid-cols-2">
                <section class="rounded-2xl border border-zinc-200 p-5 dark:border-white/10"><h2 class="text-xl font-bold">Billing & subscription</h2><p class="mt-2 text-sm text-zinc-500">{{ $subscriptionLabel }} · {{ $subscriptionEnd?->toDayDateTimeString() ?? 'No end date' }}</p><a href="{{ route('dashboard.shops.billing', $shop) }}" class="mt-4 inline-block rounded-lg bg-emerald-700 px-4 py-2 font-semibold text-white">Manage billing</a></section>
                <section class="rounded-2xl border border-zinc-200 p-5 dark:border-white/10"><h2 class="text-xl font-bold">Publish status</h2><p class="mt-2 text-sm text-zinc-500">Current status: {{ ucfirst($shop->status) }}</p><a href="{{ route('dashboard.shops.edit', $shop) }}" class="mt-4 inline-block rounded-lg border border-zinc-300 px-4 py-2 text-sm font-semibold dark:border-white/15">Change in shop editor</a></section>
            </div>
        @endif
    </div>

    @if($subscription && $subscriptionEnd)
        <script>
            (() => {
                const countdown = document.getElementById('subscription-countdown');
                if (!countdown) return;
                const end = Number(countdown.dataset.end) * 1000;
                const fields = { days: document.getElementById('countdown-days'), hours: document.getElementById('countdown-hours'), minutes: document.getElementById('countdown-minutes'), seconds: document.getElementById('countdown-seconds') };
                function updateCountdown() {
                    let remaining = Math.max(0, end - Date.now());
                    const days = Math.floor(remaining / 86400000); remaining %= 86400000;
                    const hours = Math.floor(remaining / 3600000); remaining %= 3600000;
                    const minutes = Math.floor(remaining / 60000);
                    const seconds = Math.floor((remaining % 60000) / 1000);
                    fields.days.textContent = days; fields.hours.textContent = String(hours).padStart(2, '0'); fields.minutes.textContent = String(minutes).padStart(2, '0'); fields.seconds.textContent = String(seconds).padStart(2, '0');

                    if (end - Date.now() <= 0) {
                        const panel = document.getElementById('subscription-summary-panel');
                        const label = document.getElementById('subscription-status-label');
                        const statusClasses = ['border-emerald-500/30', 'bg-emerald-500/10', 'border-amber-500/40', 'bg-amber-500/10'];
                        const textClasses = ['text-emerald-500', 'text-amber-500'];

                        panel?.classList.remove(...statusClasses);
                        panel?.classList.add('border-red-500/40', 'bg-red-500/10');

                        if (label) {
                            label.classList.remove(...textClasses);
                            label.classList.add('text-red-500');
                            label.textContent = 'Subscription ended';
                            label.dataset.status = 'expired';
                        }

                        document.querySelectorAll('.subscription-countdown-cell').forEach((cell) => {
                            cell.classList.remove(...statusClasses, 'border-emerald-500/30', 'border-amber-500/40');
                            cell.classList.add('border-red-500/40');
                        });
                    }
                }
                updateCountdown(); window.setInterval(updateCountdown, 1000);
            })();
        </script>
    @endif
</x-layouts::app>
