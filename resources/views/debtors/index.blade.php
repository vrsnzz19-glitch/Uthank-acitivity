<x-layouts.app title="Debtors">
    <div class="flex flex-col gap-6 sm:gap-8">
        <header class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-3xl font-semibold tracking-tight text-neutral-950">Debtors</h1>
                <p class="mt-1 text-sm text-neutral-600">View debtor contact details and credit limits.</p>
            </div>
            <p class="text-sm text-neutral-600">
                <span class="font-semibold tabular-nums text-neutral-950">{{ number_format($debtors->total()) }}</span>
                {{ Str::plural('debtor', $debtors->total()) }}
            </p>
        </header>

        <section class="overflow-hidden rounded-xl border border-neutral-200 bg-white">
            <div class="overflow-x-auto">
                <table class="w-full whitespace-nowrap text-left text-sm">
                    <caption class="sr-only">Debtor directory</caption>
                    <thead class="bg-neutral-100 text-xs font-semibold uppercase tracking-wide text-neutral-600">
                        <tr>
                            <th scope="col" class="px-5 py-3">ID</th>
                            <th scope="col" class="px-5 py-3">Name</th>
                            <th scope="col" class="px-5 py-3">Address</th>
                            <th scope="col" class="px-5 py-3">Phone</th>
                            <th scope="col" class="px-5 py-3 text-right">Credit Limit</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        @forelse ($debtors as $debtor)
                            <tr class="transition-colors hover:bg-neutral-50">
                                <th scope="row" class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="font-mono text-xs font-medium tabular-nums text-neutral-500">#{{ $debtor->id }}</span>
                                        <a href="{{ route('debtors.show', $debtor) }}" aria-label="View debtor details for {{ $debtor->fname }} {{ $debtor->lname }}" class="inline-flex min-h-8 items-center rounded-md border border-neutral-300 bg-white px-3 py-1 text-xs font-semibold text-neutral-700 transition hover:border-neutral-700 hover:text-neutral-950">
                                            View
                                        </a>
                                    </div>
                                </th>
                                <td class="px-5 py-4 font-medium text-neutral-900">{{ $debtor->fname }} {{ $debtor->lname }}</td>
                                <td class="px-5 py-4 text-neutral-600">{{ $debtor->barangay }}, {{ $debtor->town }}, {{ $debtor->province }}</td>
                                <td class="px-5 py-4 text-neutral-600">{{ $debtor->cell_no }}</td>
                                <td class="px-5 py-4 text-right font-medium tabular-nums text-neutral-950">₱{{ number_format($debtor->credit_limit, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-16 text-center text-neutral-500">No debtors to display.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <div class="rounded-xl border border-neutral-200 bg-white px-4 py-3">
            {{ $debtors->links() }}
        </div>
    </div>
</x-layouts.app>
