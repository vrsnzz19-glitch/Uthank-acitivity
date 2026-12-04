<x-layouts.app title="Debtor Details">
    <div class="flex flex-col gap-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <a href="{{ route('debtors.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-neutral-600 transition hover:text-black">
            <span aria-hidden="true">&larr;</span> Back to debtors
                </a>
                <h1 class="mt-3 text-3xl font-semibold tracking-tight text-neutral-950">Debtor details</h1>
                <p class="mt-1 text-sm text-neutral-600">{{ $debtor->fname }} {{ $debtor->lname }} · #{{ $debtor->id }}</p>
            </div>
            <div class="rounded-xl border border-neutral-200 bg-white px-5 py-3">
                <p class="text-xs font-medium uppercase tracking-wide text-neutral-500">Credit limit</p>
                <p class="mt-1 text-lg font-semibold tabular-nums text-neutral-950">₱{{ number_format((float) $debtor->credit_limit, 2) }}</p>
            </div>
        </header>

        <section class="overflow-hidden rounded-xl border border-neutral-200 bg-white">
            <div class="border-b border-neutral-200 px-5 py-4 sm:px-6">
                <h2 class="font-semibold text-neutral-950">Contact details</h2>
            </div>
            <dl class="grid grid-cols-1 divide-y divide-neutral-100 sm:grid-cols-2 sm:divide-x sm:divide-y-0">
                <div class="px-5 py-4 sm:px-6">
                    <dt class="text-sm text-neutral-500">Address</dt>
                    <dd class="mt-1 font-medium leading-6 text-neutral-900">{{ $debtor->barangay }}, {{ $debtor->town }}, {{ $debtor->province }}</dd>
                </div>
                <div class="px-5 py-4 sm:px-6">
                    <dt class="text-sm text-neutral-500">Phone</dt>
                    <dd class="mt-1 font-medium text-neutral-900">{{ $debtor->cell_no }}</dd>
                </div>
                <div class="px-5 py-4 sm:px-6">
                    <dt class="text-sm text-neutral-500">Email</dt>
                    <dd class="mt-1 break-all font-medium text-neutral-900">{{ $debtor->email }}</dd>
                </div>
                <div class="px-5 py-4 sm:px-6">
                    <dt class="text-sm text-neutral-500">Occupation</dt>
                    <dd class="mt-1 font-medium text-neutral-900">{{ $debtor->occupation }}</dd>
                </div>
            </dl>
        </section>

        <section class="flex flex-col gap-3">
            <div class="flex items-end justify-between gap-4">
                <div>
                    <h2 class="text-lg font-semibold text-neutral-950">Loans</h2>
                    <p class="mt-1 text-sm text-neutral-600">Loans belonging to this debtor.</p>
                </div>
                <span class="text-sm text-neutral-500">
                    {{ number_format($debtor->loans->count()) }} {{ Str::plural('loan', $debtor->loans->count()) }}
                </span>
            </div>
            <div class="overflow-hidden rounded-xl border border-neutral-200 bg-white">
                <div class="overflow-x-auto">
                    <table class="w-full whitespace-nowrap text-left text-sm">
                        <caption class="sr-only">Loans for {{ $debtor->fname }} {{ $debtor->lname }}</caption>
                        <thead class="bg-neutral-100 text-xs font-semibold uppercase tracking-wide text-neutral-600">
                            <tr>
                                <th scope="col" class="px-5 py-3">ID</th>
                                <th scope="col" class="px-5 py-3">Type</th>
                                <th scope="col" class="px-5 py-3">Terms</th>
                                <th scope="col" class="px-5 py-3 text-right">Principal</th>
                                <th scope="col" class="px-5 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-100">
                            @forelse ($debtor->loans as $loan)
                                <tr class="transition-colors hover:bg-neutral-50">
                                    <th scope="row" class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <span class="font-mono text-xs font-medium tabular-nums text-neutral-500">#{{ $loan->id }}</span>
                                            <a href="{{ route('loans.show', $loan) }}" aria-label="View loan details for loan #{{ $loan->id }}" class="inline-flex min-h-8 items-center rounded-md border border-neutral-300 bg-white px-3 py-1 text-xs font-semibold text-neutral-700 transition hover:border-neutral-700 hover:text-neutral-950">
                                                View
                                            </a>
                                        </div>
                                    </th>
                                    <td class="px-5 py-4">
                                        <span class="inline-flex rounded-full bg-neutral-100 px-3 py-1 text-xs font-medium text-neutral-700">{{ ucfirst($loan->type) }}</span>
                                    </td>
                                    <td class="px-5 py-4 tabular-nums text-neutral-600">{{ $loan->terms }}</td>
                                    <td class="px-5 py-4 text-right font-medium tabular-nums text-neutral-950">₱{{ number_format((float) $loan->principal, 2) }}</td>
                                    <td class="px-5 py-4 text-neutral-600">{{ ucfirst($loan->status) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-12 text-center text-neutral-500">No loans for this debtor.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
</x-layouts.app>
