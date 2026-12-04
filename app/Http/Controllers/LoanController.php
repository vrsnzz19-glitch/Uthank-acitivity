<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function index(Request $request): View
    {
        $types = Loan::query()
            ->select('type')
            ->distinct()
            ->orderBy('type')
            ->pluck('type')
            ->merge(['daily', 'weekly', 'monthly'])
            ->unique()
            ->sort()
            ->values();

        $selectedType = $request->query('type', '');

        if (! is_string($selectedType) || ! $types->contains($selectedType)) {
            $selectedType = '';
        }

        $loansQuery = Loan::query()
            ->with('debtor:id,fname,lname');

        if ($selectedType !== '') {
            $loansQuery->where('type', $selectedType);
        }

        $loans = $loansQuery
            ->orderByDesc('id')
            ->get();

        return view('loans.index', [
            'loans' => $loans,
            'types' => $types,
            'selectedType' => $selectedType,
        ]);
    }

    public function show(Loan $loan): View
    {
        $loan->load('debtor:id,fname,lname');

        $payments = Payment::query()
            ->select([
                'payments.id',
                'payments.receipt_no',
                'payments.paid_at',
                'payments.payor',
            ])
            ->selectRaw('SUM(paid_payment_schedules.amount) AS loan_amount')
            ->join('paid_payment_schedules', 'paid_payment_schedules.payment_id', '=', 'payments.id')
            ->join('payment_schedules', 'payment_schedules.id', '=', 'paid_payment_schedules.payment_schedule_id')
            ->where('payment_schedules.loan_id', $loan->id)
            ->groupBy([
                'payments.id',
                'payments.receipt_no',
                'payments.paid_at',
                'payments.payor',
            ])
            ->orderByDesc('payments.paid_at')
            ->get();

        return view('loans.show', [
            'loan' => $loan,
            'payments' => $payments,
        ]);
    }
}
