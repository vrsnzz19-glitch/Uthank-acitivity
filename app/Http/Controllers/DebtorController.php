<?php

namespace App\Http\Controllers;

use App\Models\Debtor;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\View\View;

class DebtorController extends Controller
{
    public function index(): View
    {
        $debtors = Debtor::query()
            ->select(['id', 'fname', 'lname', 'barangay', 'town', 'province', 'cell_no', 'credit_limit'])
            ->orderBy('lname')
            ->orderBy('fname')
            ->orderBy('id')
            ->paginate(25);

        return view('debtors.index', ['debtors' => $debtors]);
    }

    public function show(Debtor $debtor): View
    {
        $debtor->load(['loans' => fn (HasMany $query) => $query->orderByDesc('id')]);

        return view('debtors.show', ['debtor' => $debtor]);
    }
}
