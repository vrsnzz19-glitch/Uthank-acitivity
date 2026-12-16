<x-layouts.app title="Daily Collection Report">
    <div class="flex flex-col gap-6">
        <header>
            <h1 class="text-3xl font-semibold tracking-tight text-neutral-950">Daily Collection Report</h1>
            <p class="mt-1 text-sm text-neutral-600">Pick a date then generate the report to see the payments received that day.</p>
        </header>

        <form action="{{ route('reports.daily-collection') }}" method="GET" class="flex flex-col gap-3 sm:flex-row sm:items-end">
            <div class="flex flex-col gap-1">
                <label for="collection-date" class="text-sm font-medium text-neutral-700">Date</label>
                <input
                    id="collection-date"
                    type="date"
                    name="date"
                    value="{{ $date }}"
                    required
                    class="min-h-10 rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm text-neutral-900 focus:border-neutral-700 focus:outline-none focus:ring-2 focus:ring-neutral-200"
                >
            </div>
            <button type="submit" class="inline-flex min-h-10 items-center justify-center rounded-lg bg-neutral-950 px-5 py-2 text-sm font-semibold text-white transition hover:bg-neutral-800">
                Generate Report
            </button>
        </form>

        <section class="overflow-hidden border border-neutral-300 bg-white">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[700px] border-collapse text-left text-sm">
                    <caption class="sr-only">Payments received on {{ $date }}</caption>
                    <thead class="bg-white font-semibold text-neutral-800">
                        <tr>
                            <th scope="col" class="border border-neutral-300 px-3 py-2">Time</th>
                            <th scope="col" class="border border-neutral-300 px-3 py-2">Debtor Name</th>
                            <th scope="col" class="border border-neutral-300 px-3 py-2 text-right">Amount</th>
                            <th scope="col" class="border border-neutral-300 px-3 py-2">Payment Allocation</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($payments as $payment)
                            @php
                                $debtor = $payment->paidPaymentSchedules
                                    ->map(fn ($paidSchedule) => $paidSchedule->paymentSchedule?->loan?->debtor)
                                    ->filter()
                                    ->unique('id')
                                    ->first();
                                $debtorName = $debtor
                                    ? strtoupper(trim(($debtor->fname ?? '').' '.($debtor->lname ?? '')))
                                    : strtoupper($payment->debtor?->fname.' '.$payment->debtor?->lname);
                            @endphp
                            <tr class="align-top">
                                <td class="whitespace-nowrap border border-neutral-300 px-3 py-2 font-mono tabular-nums text-neutral-600">
                                    {{ $payment->created_at?->format('g:i A') ?? '—' }}
                                </td>
                                <td class="whitespace-nowrap border border-neutral-300 px-3 py-2 font-medium text-neutral-900">
                                    {{ trim($debtorName) !== '' ? $debtorName : '—' }}
                                </td>
                                <td class="whitespace-nowrap border border-neutral-300 px-3 py-2 text-right font-medium tabular-nums text-neutral-950">
                                    {{ number_format((float) $payment->total_amount, 2) }}
                                </td>
                                <td class="border border-neutral-300 px-3 py-2">
                                    <ul class="flex flex-col gap-1">
                                        @forelse ($payment->paidPaymentSchedules as $paidSchedule)
                                            @php
                                                $schedule = $paidSchedule->paymentSchedule;
                                            @endphp
                                            <li class="flex flex-wrap items-baseline gap-x-3 gap-y-1">
                                                <span class="text-neutral-700">{{ $schedule?->date?->format('M Y') ?? '—' }}</span>
                                                <span class="font-medium tabular-nums text-neutral-900">{{ number_format((float) $paidSchedule->amount, 2) }}</span>
                                                <span class="text-xs tabular-nums text-neutral-600">
                                                    Bal: {{ number_format((float) ($schedule->balance ?? 0), 2) }}
                                                </span>
                                            </li>
                                        @empty
                                            <li class="text-neutral-500">No allocation recorded.</li>
                                        @endforelse
                                    </ul>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="border border-neutral-300 px-3 py-10 text-center text-neutral-500">No payments received on this date.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-layouts.app>
