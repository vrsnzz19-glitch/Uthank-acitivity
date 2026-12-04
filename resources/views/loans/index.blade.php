<x-layouts.app title="Loans">
    <div class="flex flex-col gap-6">
        <header class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-3xl font-semibold tracking-tight text-neutral-950">Loans</h1>
                <p class="mt-1 text-sm text-neutral-600">Browse all loan records or filter by schedule.</p>
            </div>
            <p class="text-sm text-neutral-600">
                <span class="font-semibold tabular-nums text-neutral-950">{{ number_format($loans->count()) }}</span>
                {{ Str::plural('loan', $loans->count()) }}
            </p>
        </header>

        <section aria-label="Filter loans by type" class="flex flex-col gap-4 rounded-xl border border-neutral-200 bg-white px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="text-sm font-semibold text-neutral-800">Filter by type</h2>
            <nav aria-label="Loan types" class="flex flex-wrap gap-2">
                <a href="{{ route('loans.index') }}"
                    @if ($selectedType === '') aria-current="page" @endif
                    @class([
                        'inline-flex min-h-9 items-center rounded-full border px-4 py-1.5 text-sm font-medium transition-colors',
                        'border-neutral-950 bg-neutral-950 text-white' => $selectedType === '',
                        'border-neutral-300 bg-white text-neutral-700 hover:border-neutral-700 hover:text-neutral-950' => $selectedType !== '',
                    ])>
                    All
                </a>
                @foreach ($types as $type)
                    <a href="{{ route('loans.index', ['type' => $type]) }}"
                        @if ($selectedType === $type) aria-current="page" @endif
                        @class([
                            'inline-flex min-h-9 items-center rounded-full border px-4 py-1.5 text-sm font-medium transition-colors',
                            'border-neutral-950 bg-neutral-950 text-white' => $selectedType === $type,
                            'border-neutral-300 bg-white text-neutral-700 hover:border-neutral-700 hover:text-neutral-950' => $selectedType !== $type,
                        ])>
                        {{ ucfirst($type) }}
                    </a>
                @endforeach
            </nav>
        </section>

        <section class="overflow-hidden rounded-xl border border-neutral-200 bg-white">
            <div class="flex items-center justify-between gap-3 border-b border-neutral-200 px-5 py-4">
                <h2 class="font-semibold text-neutral-950">
                    {{ $selectedType === '' ? 'All loans' : ucfirst($selectedType).' loans' }}
                </h2>
                <span class="text-sm text-neutral-500">
                    {{ number_format($loans->count()) }} {{ Str::plural('result', $loans->count()) }}
                </span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full whitespace-nowrap text-left text-sm">
                    <caption class="sr-only">Loan records</caption>
                    <thead class="bg-neutral-100 text-xs font-semibold uppercase tracking-wide text-neutral-600">
                        <tr>
                            <th scope="col" class="px-5 py-3">ID</th>
                            <th scope="col" class="px-5 py-3">Debtor Name</th>
                            <th scope="col" class="px-5 py-3">Type</th>
                            <th scope="col" class="px-5 py-3">Terms</th>
                            <th scope="col" class="px-5 py-3 text-right">Principal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        @forelse ($loans as $loan)
                            <tr class="transition-colors hover:bg-neutral-50">
                                <th scope="row" class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="font-mono text-xs font-medium tabular-nums text-neutral-500">#{{ $loan->id }}</span>
                                        <a href="{{ route('loans.show', $loan) }}" aria-label="View loan details for loan #{{ $loan->id }}" class="inline-flex min-h-8 items-center rounded-md border border-neutral-300 bg-white px-3 py-1 text-xs font-semibold text-neutral-700 transition hover:border-neutral-700 hover:text-neutral-950">
                                            View
                                        </a>
                                    </div>
                                </th>
                                <td class="px-5 py-4 font-medium text-neutral-900">{{ $loan->debtor->fname }} {{ $loan->debtor->lname }}</td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex rounded-full bg-neutral-100 px-3 py-1 text-xs font-medium text-neutral-700">
                                        {{ ucfirst($loan->type) }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 tabular-nums text-neutral-600">{{ $loan->terms }}</td>
                                <td class="px-5 py-4 text-right font-medium tabular-nums text-neutral-950">₱{{ number_format((float) $loan->principal, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-12 text-center">
                                    <p class="font-medium text-neutral-800">
                                        {{ $selectedType === '' ? 'No loans to display.' : 'No '.ucfirst($selectedType).' loans found.' }}
                                    </p>
                                    <p class="mt-1 text-sm text-neutral-500">Choose another type to see more results.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-layouts.app>
