<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\PaymentSchedule;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class ReportsController extends Controller
{
    /**
     * Daily Collection Report: payments received on a single selected date.
     */
    public function dailyCollection(Request $request): View
    {
        $date = $request->query('date');

        if (! is_string($date) || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            $date = Carbon::now()->toDateString();
        }

        $payments = Payment::query()
            ->with([
                'paidPaymentSchedules.paymentSchedule.loan.debtor',
            ])
            ->whereDate('payment_date', $date)
            ->orderBy('payment_date')
            ->get();

        return view('reports.daily-collection', [
            'date' => $date,
            'payments' => $payments,
        ]);
    }

    public function overdue(Request $request): View
    {
        $today = \Carbon\Carbon::now()->toDateString();
        $search = $request->query('search', '');

        if (! is_string($search)) {
            $search = '';
        }

        $search = trim($search);

        $overdueQuery = PaymentSchedule::query()
            ->with([
                'loan.debtor',
                'loan.paymentSchedules' => fn (HasMany $query) => $query->orderBy('date'),
            ])
            ->where('balance', '>', 0)
            ->where('date', '<', $today);

        if ($search !== '') {
            $overdueQuery->where(function (Builder $query) use ($search): void {
                $query
                    ->where('payment_schedules.id', 'like', "%{$search}%")
                    ->orWhereHas('loan', function (Builder $loanQuery) use ($search): void {
                        $loanQuery
                            ->where('loans.id', 'like', "%{$search}%")
                            ->orWhereHas('debtor', function (Builder $debtorQuery) use ($search): void {
                                $debtorQuery
                                    ->where('fname', 'like', "%{$search}%")
                                    ->orWhere('lname', 'like', "%{$search}%");
                            });
                    });
            });
        }

        $overdue = $overdueQuery
            ->orderBy('date', 'asc')
            ->limit(50)
            ->get();

        return view('reports.overdue', [
            'overdue' => $overdue,
            'search' => $search,
        ]);
    }
}
