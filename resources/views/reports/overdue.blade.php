<x-layouts.app title="Overdue Report">
    <div class="flex flex-col gap-6">
        <header>
            <h1 class="text-3xl font-semibold tracking-tight text-neutral-950">Overdue Report</h1>
            <p class="mt-1 text-sm text-neutral-600">Outstanding payment schedules past their due date.</p>
        </header>

        <form action="{{ route('reports.overdue') }}" method="GET" role="search" class="flex flex-col gap-3 sm:flex-row">
            <label for="overdue-search" class="sr-only">Search overdue records</label>
            <input
                id="overdue-search"
                type="search"
                name="search"
                value="{{ $search }}"
                placeholder="Loan ID, schedule ID, or debtor"
                class="min-h-10 flex-1 rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm text-neutral-900 placeholder:text-neutral-500 focus:border-neutral-700 focus:outline-none focus:ring-2 focus:ring-neutral-200"
            >
            <button type="submit" class="inline-flex min-h-10 items-center justify-center rounded-lg bg-neutral-950 px-5 py-2 text-sm font-semibold text-white transition hover:bg-neutral-800">
                Go
            </button>
        </form>

        <section class="overflow-hidden border border-neutral-300 bg-white">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[800px] border-collapse text-left text-sm">
                    <caption class="sr-only">Overdue payment schedules</caption>
                    <thead class="bg-white font-semibold text-neutral-800">
                        <tr>
                            <th scope="col" class="border border-neutral-300 px-3 py-2">Time</th>
                            <th scope="col" class="border border-neutral-300 px-3 py-2">Loan ID</th>
                            <th scope="col" class="border border-neutral-300 px-3 py-2">Debtor</th>
                            <th scope="col" class="border border-neutral-300 px-3 py-2 text-right">Amount</th>
                            <th scope="col" class="border border-neutral-300 px-3 py-2">Payment Allocation</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($overdue->unique('loan_id') as $overdueSchedule)
                            <tr class="align-top">
                                <td class="whitespace-nowrap border border-neutral-300 px-3 py-2 font-mono tabular-nums text-neutral-600">
                                    {{ $overdueSchedule->created_at?->format('g:i:s') ?? '—' }}
                                </td>
                                <td class="whitespace-nowrap border border-neutral-300 px-3 py-2 font-mono font-medium tabular-nums text-neutral-950">
                                    @if ($overdueSchedule->loan)
                                        <a href="{{ route('loans.show', $overdueSchedule->loan) }}" class="hover:underline">
                                            #{{ $overdueSchedule->loan->id }}
                                        </a>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="whitespace-nowrap border border-neutral-300 px-3 py-2 font-medium text-neutral-900">
                                    {{ trim(($overdueSchedule->loan?->debtor?->fname ?? '').' '.($overdueSchedule->loan?->debtor?->lname ?? '')) ?: '—' }}
                                </td>
                                <td class="whitespace-nowrap border border-neutral-300 px-3 py-2 text-right font-medium tabular-nums text-neutral-950">
                                    @if ($overdueSchedule->loan)
                                        ₱{{ number_format((float) $overdueSchedule->loan->principal, 2) }}
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="border border-neutral-300 px-3 py-2">
                                    <ul class="flex min-w-[380px] flex-col gap-2">
                                        @forelse ($overdueSchedule->loan?->paymentSchedules ?? collect() as $allocationSchedule)
                                            <li class="flex flex-wrap items-baseline gap-x-3 gap-y-1">
                                                <span class="font-mono text-xs font-semibold tabular-nums text-neutral-800">#{{ $allocationSchedule->id }}</span>
                                                <span class="text-neutral-700">{{ $allocationSchedule->date?->format('F j, Y') ?? '—' }}</span>
                                                <span class="font-medium tabular-nums text-neutral-900">₱{{ number_format((float) $allocationSchedule->payable, 2) }}</span>
                                                <span class="text-xs tabular-nums text-neutral-600">
                                                    Balance
                                                    @if ($allocationSchedule->balance === null)
                                                        —
                                                    @else
                                                        ₱{{ number_format((float) $allocationSchedule->balance, 2) }}
                                                    @endif
                                                </span>
                                            </li>
                                        @empty
                                            <li class="text-neutral-500">No payment schedules available.</li>
                                        @endforelse
                                    </ul>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="border border-neutral-300 px-3 py-10 text-center text-neutral-500">No overdue payments to display.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-layouts.app>
