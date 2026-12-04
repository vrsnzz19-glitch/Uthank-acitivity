<x-layouts.app title="Loan Details">
    <div class="flex flex-col gap-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <a href="{{ route('loans.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-neutral-600 transition hover:text-black">
                    <span aria-hidden="true">&larr;</span> Back to loans
                </a>
                <h1 class="mt-3 text-3xl font-semibold tracking-tight text-neutral-950">Loan Details</h1>
                <p class="mt-1 text-sm text-neutral-600">
                    #{{ $loan->id }} · {{ ucfirst($loan->type) }} loan for
                    <a href="{{ route('debtors.show', $loan->debtor) }}" class="font-medium text-neutral-900 hover:underline">
                        {{ $loan->debtor->fname }} {{ $loan->debtor->lname }}
                    </a>
                </p>
            </div>
            <div class="rounded-xl border border-neutral-200 bg-white px-5 py-3">
                <p class="text-xs font-medium uppercase tracking-wide text-neutral-500">Principal</p>
                <p class="mt-1 text-lg font-semibold tabular-nums text-neutral-950">₱{{ number_format((float) $loan->principal, 2) }}</p>
            </div>
        </header>

        <section class="overflow-hidden rounded-xl border border-neutral-200 bg-white">
            <div class="border-b border-neutral-200 px-5 py-4">
                <h2 class="font-semibold text-neutral-950">Loan information</h2>
            </div>
            <dl class="grid grid-cols-1 divide-y divide-neutral-100 sm:grid-cols-2 sm:divide-x sm:divide-y-0 lg:grid-cols-3">
                <div>
                    <dt class="px-5 pt-4 text-sm text-neutral-500">Type</dt>
                    <dd class="px-5 pb-4 pt-1 font-medium text-neutral-900">{{ ucfirst($loan->type) }}</dd>
                </div>
                <div>
                    <dt class="px-5 pt-4 text-sm text-neutral-500">Terms</dt>
                    <dd class="px-5 pb-4 pt-1 font-medium tabular-nums text-neutral-900">{{ $loan->terms }}</dd>
                </div>
                <div>
                    <dt class="px-5 pt-4 text-sm text-neutral-500">Interest Rate</dt>
                    <dd class="px-5 pb-4 pt-1 font-medium text-neutral-900">{{ number_format((float) $loan->interest_rate, 2) }}%</dd>
                </div>
                <div>
                    <dt class="px-5 pt-4 text-sm text-neutral-500">Start Date</dt>
                    <dd class="px-5 pb-4 pt-1 font-medium text-neutral-900">{{ $loan->start_date }}</dd>
                </div>
                <div>
                    <dt class="px-5 pt-4 text-sm text-neutral-500">End Date</dt>
                    <dd class="px-5 pb-4 pt-1 font-medium text-neutral-900">{{ $loan->end_date }}</dd>
                </div>
                <div>
                    <dt class="px-5 pt-4 text-sm text-neutral-500">Release Date</dt>
                    <dd class="px-5 pb-4 pt-1 font-medium text-neutral-900">{{ $loan->release_date }}</dd>
                </div>
                <div>
                    <dt class="px-5 pt-4 text-sm text-neutral-500">Status</dt>
                    <dd class="px-5 pb-4 pt-1 font-medium text-neutral-900">{{ ucfirst($loan->status) }}</dd>
                </div>
                @if ($loan->remarks)
                    <div class="sm:col-span-2 lg:col-span-3">
                        <dt class="px-5 pt-4 text-sm text-neutral-500">Remarks</dt>
                        <dd class="px-5 pb-4 pt-1 font-medium text-neutral-900">{{ $loan->remarks }}</dd>
                    </div>
                @endif
            </dl>
        </section>

        <section class="flex flex-col gap-3">
            <div class="flex items-end justify-between gap-4">
                <div>
                    <h2 class="text-lg font-semibold text-neutral-950">Payments</h2>
                    <p class="mt-1 text-sm text-neutral-600">Payments recorded for this loan.</p>
                </div>
                <span class="text-sm text-neutral-500">
                    {{ number_format($payments->count()) }} {{ Str::plural('payment', $payments->count()) }}
                </span>
            </div>
            <div class="overflow-hidden rounded-xl border border-neutral-200 bg-white">
                <div class="overflow-x-auto">
                    <table class="w-full whitespace-nowrap text-left text-sm">
                        <caption class="sr-only">Payments recorded for loan {{ $loan->id }}</caption>
                        <thead class="bg-neutral-100 text-xs font-semibold uppercase tracking-wide text-neutral-600">
                            <tr>
                                <th scope="col" class="px-5 py-3">Date</th>
                                <th scope="col" class="px-5 py-3">OR No</th>
                                <th scope="col" class="px-5 py-3">Payee</th>
                                <th scope="col" class="px-5 py-3 text-right">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-100">
                            @forelse ($payments as $payment)
                                <tr class="transition-colors hover:bg-neutral-50">
                                    <td class="px-5 py-4 text-neutral-600">{{ $payment->paid_at->format('M j, Y') }}</td>
                                    <td class="px-5 py-4 font-mono font-medium tabular-nums text-neutral-950">{{ $payment->receipt_no }}</td>
                                    <td class="px-5 py-4 text-neutral-700">{{ $payment->payor }}</td>
                                    <td class="px-5 py-4 text-right font-medium tabular-nums text-neutral-950">₱{{ number_format((float) $payment->loan_amount, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-12 text-center text-neutral-500">No payments recorded for this loan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
</x-layouts.app>
