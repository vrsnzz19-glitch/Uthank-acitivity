<?php

namespace App\Http\Controllers;

use App\Models\PaymentSchedule;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportsController extends Controller
{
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
