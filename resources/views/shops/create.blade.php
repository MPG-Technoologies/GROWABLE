<x-layouts::app :title="__('Add Shop')">
    @php($input = 'w-full rounded-lg border border-zinc-300 px-3 py-2.5 outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 dark:border-white/15 dark:bg-[#0A120E]')

    <div class="mx-auto w-full max-w-5xl">
        <a href="{{ route('dashboard.shops') }}" class="text-sm text-zinc-500 hover:text-zinc-800 dark:hover:text-white">← Back to My Shops</a>

        <div class="mt-3 flex items-end justify-between">
            <div>
                <h1 class="text-3xl font-bold">Add a new shop</h1>
                <p class="mt-1 text-sm text-zinc-500">Set up the basics now. You can add location and more details afterward.</p>
            </div>
        </div>

        @if($errors->any())
            <div class="mt-5 rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
        @endif

        <div class="mt-6 grid gap-3 sm:grid-cols-3" aria-label="Setup progress">
            @foreach(['Shop basics', 'Review link', 'Review & create'] as $index => $label)
                <button type="button" data-step-button="{{ $index + 1 }}" class="step-button rounded-xl border border-zinc-200 px-4 py-3 text-left dark:border-white/10">
                    <span class="text-xs text-zinc-500">Step {{ $index + 1 }}</span>
                    <span class="block font-semibold">{{ $label }}</span>
                </button>
            @endforeach
        </div>

        <form method="POST" action="{{ route('dashboard.shops.store') }}" class="mt-5">
            @csrf

            <section data-step="1" class="setup-step grid gap-6 rounded-2xl border border-zinc-200 bg-white p-5 lg:grid-cols-[1fr_280px] dark:border-white/10 dark:bg-[#0E241B]">
                <div class="space-y-5">
                    <div>
                        <h2 class="text-xl font-bold">Tell us about your shop</h2>
                        <p class="mt-1 text-sm text-zinc-500">This information will appear in your shop profile.</p>
                    </div>
                    <label class="block text-sm font-medium">Shop name
                        <input id="name" name="name" required value="{{ old('name') }}" class="{{ $input }} mt-1" placeholder="Your shop name">
                    </label>
                    <label class="block text-sm font-medium">Category
                        <select id="category_id" name="category_id" required class="{{ $input }} mt-1">
                            <option value="">Choose category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="block text-sm font-medium">Description
                        <textarea id="description" name="description" rows="5" maxlength="1000" class="{{ $input }} mt-1" placeholder="A short description of your shop">{{ old('description') }}</textarea>
                    </label>
                </div>
                <aside class="rounded-xl bg-zinc-50 p-4 dark:bg-[#09130f]">
                    <p class="text-xs font-semibold uppercase tracking-wide text-emerald-500">Getting started</p>
                    <p class="mt-2 text-sm text-zinc-500">Add a clear name and category. You can refine the public profile from the shop edit page.</p>
                </aside>
            </section>

            <section data-step="2" class="setup-step hidden rounded-2xl border border-zinc-200 bg-white p-5 dark:border-white/10 dark:bg-[#0E241B]">
                <div class="max-w-2xl space-y-5">
                    <div>
                        <h2 class="text-xl font-bold">Connect Google Reviews</h2>
                        <p class="mt-1 text-sm text-zinc-500">Paste the review link customers should use after their visit. This is optional for now.</p>
                    </div>
                    <label class="block text-sm font-medium">Google review link
                        <input id="google_review_url" name="google_review_url" type="url" value="{{ old('google_review_url') }}" class="{{ $input }} mt-1" placeholder="https://g.page/...">
                    </label>
                    <div class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 p-4 text-sm text-zinc-600 dark:text-zinc-300">
                        You can also add or change this link later from the shop Details tab.
                    </div>
                </div>
            </section>

            <section data-step="3" class="setup-step hidden rounded-2xl border border-zinc-200 bg-white p-5 dark:border-white/10 dark:bg-[#0E241B]">
                <div class="grid gap-6 lg:grid-cols-[1fr_280px]">
                    <div>
                        <h2 class="text-xl font-bold">Ready to create</h2>
                        <p class="mt-1 text-sm text-zinc-500">Confirm the basics, then continue to the shop editor to add location and publish.</p>
                        <dl class="mt-5 space-y-3">
                            <div class="rounded-xl border border-zinc-200 p-4 dark:border-white/10">
                                <dt class="text-xs uppercase text-zinc-500">Shop name</dt>
                                <dd id="summary-name" class="mt-1 font-semibold">Not set</dd>
                            </div>
                            <div class="rounded-xl border border-zinc-200 p-4 dark:border-white/10">
                                <dt class="text-xs uppercase text-zinc-500">Category</dt>
                                <dd id="summary-category" class="mt-1 font-semibold">Not set</dd>
                            </div>
                        </dl>
                    </div>
                    <aside class="rounded-xl bg-emerald-700 p-5 text-white">
                        <p class="text-sm font-semibold">What happens next</p>
                        <ol class="mt-3 list-decimal space-y-2 pl-4 text-sm text-emerald-50">
                            <li>Your shop is created as a draft.</li>
                            <li>Add location and profile details.</li>
                            <li>Publish when everything is ready.</li>
                        </ol>
                    </aside>
                </div>
            </section>

            <div class="mt-5 flex items-center justify-between">
                <button type="button" id="previous-step" class="rounded-lg border border-zinc-300 px-4 py-2.5 font-semibold dark:border-white/15">Previous</button>
                <button type="button" id="next-step" class="rounded-lg bg-emerald-700 px-5 py-2.5 font-semibold text-white hover:bg-emerald-600">Continue</button>
                <button type="submit" id="create-shop" class="hidden rounded-lg bg-emerald-700 px-5 py-2.5 font-semibold text-white hover:bg-emerald-600">Create shop</button>
            </div>
        </form>
    </div>

    <script>
        const stepButtons = document.querySelectorAll('[data-step-button]');
        const steps = document.querySelectorAll('[data-step]');
        const previous = document.getElementById('previous-step');
        const next = document.getElementById('next-step');
        const create = document.getElementById('create-shop');
        let currentStep = 1;

        function showStep(step) {
            currentStep = step;
            steps.forEach(panel => panel.classList.toggle('hidden', Number(panel.dataset.step) !== step));
            stepButtons.forEach(button => {
                const active = Number(button.dataset.stepButton) === step;
                button.classList.toggle('border-emerald-500', active);
                button.classList.toggle('bg-emerald-500/10', active);
            });
            previous.classList.toggle('invisible', step === 1);
            next.classList.toggle('hidden', step === 3);
            create.classList.toggle('hidden', step !== 3);

            document.getElementById('summary-name').textContent = document.getElementById('name').value || 'Not set';
            const category = document.getElementById('category_id');
            document.getElementById('summary-category').textContent = category.options[category.selectedIndex]?.text || 'Not set';
        }

        stepButtons.forEach(button => button.addEventListener('click', () => showStep(Number(button.dataset.stepButton))));
        previous.addEventListener('click', () => showStep(Math.max(1, currentStep - 1)));
        next.addEventListener('click', () => {
            if (currentStep === 1) {
                const name = document.getElementById('name');
                const category = document.getElementById('category_id');
                if (!name.reportValidity() || !category.reportValidity()) return;
            }
            showStep(Math.min(3, currentStep + 1));
        });
        showStep(1);
    </script>
</x-layouts::app>
