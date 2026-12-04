<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LoanControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guests_can_browse_loans_with_debtor_names(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $loanId = DB::table('loans')->insertGetId([
            'debtor_id' => $debtorId,
            'type' => 'monthly',
            'principal' => 15000,
            'terms' => 12,
            'interest_rate' => 15,
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-01',
            'status' => 'approved',
            'release_date' => '2026-01-01',
        ]);
        DB::table('payment_schedules')->insert([
            'loan_id' => $loanId,
            'date' => '2026-02-01',
            'payable' => 300,
            'principal' => 250,
            'interest' => 50,
            'balance' => 275.50,
        ]);

        $response = $this->get(route('loans.index'));

        $response->assertOk()
            ->assertViewIs('loans.index')
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('₱15,000.00')
            ->assertSeeText('Filter by type')
            ->assertSee('href="'.route('loans.index', ['type' => 'monthly']).'"', false)
            ->assertSeeText('ID')
            ->assertSeeText('Debtor Name')
            ->assertSeeText('Type')
            ->assertSeeText('Terms')
            ->assertSeeText('Principal')
            ->assertSee('aria-label="View loan details for loan #'.$loanId.'"', false)
            ->assertSee(route('loans.show', $loanId));
    }

    public function test_a_type_filter_only_shows_matching_loans(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $monthlyLoanId = $this->insertLoan($debtorId);
        $dailyLoanId = DB::table('loans')->insertGetId([
            'debtor_id' => $debtorId,
            'type' => 'daily',
            'principal' => 5000,
            'terms' => 30,
            'interest_rate' => 15,
            'start_date' => '2026-01-01',
            'end_date' => '2026-01-30',
            'status' => 'approved',
            'release_date' => '2026-01-01',
        ]);

        $this->get(route('loans.index', ['type' => 'monthly']))
            ->assertOk()
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('#'.$monthlyLoanId)
            ->assertDontSeeText('#'.$dailyLoanId)
            ->assertSeeText('Monthly loans')
            ->assertSeeText('1 result');

        $this->get(route('loans.index', ['type' => 'daily']))
            ->assertOk()
            ->assertSeeText('#'.$dailyLoanId)
            ->assertDontSeeText('#'.$monthlyLoanId);
    }

    public function test_guests_see_an_empty_state_when_there_are_no_loans(): void
    {
        $this->withoutVite();

        $this->get(route('loans.index'))
            ->assertOk()
            ->assertSeeText('No loans to display.')
            ->assertSeeText('Daily')
            ->assertSeeText('Weekly')
            ->assertSeeText('Monthly');
    }

    public function test_guests_can_view_a_loan_and_its_recorded_payments(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $loanId = $this->insertLoan($debtorId);
        $paymentId = DB::table('payments')->insertGetId([
            'receipt_no' => 42,
            'paid_at' => '2026-02-01 10:30:00',
            'method' => 'cash',
            'amount' => 300,
            'payor' => 'Ana Reyes',
        ]);
        $otherLoanId = $this->insertLoan($debtorId);
        $otherPaymentId = DB::table('payments')->insertGetId([
            'receipt_no' => 43,
            'paid_at' => '2026-02-02 10:30:00',
            'method' => 'cash',
            'amount' => 100,
            'payor' => 'Ana Reyes',
        ]);
        $otherScheduleId = DB::table('payment_schedules')->insertGetId([
            'loan_id' => $otherLoanId,
            'date' => '2026-02-01',
            'payable' => 100,
            'principal' => 80,
            'interest' => 20,
            'balance' => 100,
        ]);
        DB::table('paid_payment_schedules')->insert([
            'payment_id' => $otherPaymentId,
            'payment_schedule_id' => $otherScheduleId,
            'amount' => 100,
            'principal' => 80,
            'interest' => 20,
        ]);
        $scheduleIds = [];

        foreach (['2026-02-01', '2026-03-01'] as $date) {
            $scheduleIds[] = DB::table('payment_schedules')->insertGetId([
                'loan_id' => $loanId,
                'date' => $date,
                'payable' => 150,
                'principal' => 125,
                'interest' => 25,
                'balance' => 100,
            ]);
        }

        foreach ($scheduleIds as $index => $scheduleId) {
            DB::table('paid_payment_schedules')->insert([
                'payment_id' => $paymentId,
                'payment_schedule_id' => $scheduleId,
                'amount' => $index === 0 ? 125 : 75,
                'principal' => $index === 0 ? 100 : 60,
                'interest' => $index === 0 ? 25 : 15,
            ]);
        }

        $this->get(route('loans.show', $loanId))
            ->assertOk()
            ->assertViewIs('loans.show')
            ->assertSeeText('Loan Details')
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('Payments')
            ->assertSeeText('Feb 1, 2026')
            ->assertSeeText('42')
            ->assertSeeText('₱200.00')
            ->assertDontSeeText('43')
            ->assertSeeText('OR No')
            ->assertSeeText('Payee')
            ->assertSeeText('Amount');
    }

    public function test_the_loan_detail_returns_not_found_for_a_missing_loan(): void
    {
        $this->get(route('loans.show', 1))->assertNotFound();
    }

    private function insertDebtor(): int
    {
        return DB::table('debtors')->insertGetId([
            'fname' => 'Ana',
            'lname' => 'Reyes',
            'barangay' => 'Poblacion',
            'town' => 'Dauis',
            'province' => 'Bohol',
            'email' => 'ana@example.test',
            'cell_no' => '09000000001',
            'reference' => 'Leo Reyes',
            'reference_no' => '09000000002',
            'occupation' => 'Teacher',
            'credit_limit' => 30000,
        ]);
    }

    private function insertLoan(int $debtorId): int
    {
        return DB::table('loans')->insertGetId([
            'debtor_id' => $debtorId,
            'type' => 'monthly',
            'principal' => 15000,
            'terms' => 12,
            'interest_rate' => 15,
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-01',
            'status' => 'approved',
            'release_date' => '2026-01-01',
        ]);
    }
}
