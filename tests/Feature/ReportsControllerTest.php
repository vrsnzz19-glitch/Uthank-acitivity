<?php

namespace Tests\Feature;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ReportsControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_overdue_report_shows_the_oldest_50_past_due_schedules(): void
    {
        $this->withoutVite();
        $this->travelTo(Carbon::parse('2026-09-10 12:00:00'));

        $debtorId = $this->insertDebtor();
        $loanId = $this->insertLoan($debtorId);
        $scheduleIds = [];

        for ($index = 0; $index < 51; $index++) {
            $date = Carbon::parse('2026-01-01')->addDays($index)->toDateString();
            $scheduleIds[] = $this->insertPaymentSchedule($loanId, $date, 100, 1001 + $index);
        }

        $this->insertPaymentSchedule($loanId, '2026-09-01', 0, 2000);
        $this->insertPaymentSchedule($loanId, '2026-09-10', 100, 2001);
        $this->insertPaymentSchedule($loanId, '2026-09-11', 100, 2002);

        $response = $this->get(route('reports.overdue'));

        $response->assertOk()
            ->assertViewIs('reports.overdue')
            ->assertViewHas('overdue', fn (Collection $overdue): bool => $overdue->modelKeys() === array_slice($scheduleIds, 0, 50))
            ->assertSeeText('Time')
            ->assertSeeText('Loan ID')
            ->assertSeeText('Debtor')
            ->assertSeeText('Amount')
            ->assertSeeText('Payment Allocation')
            ->assertSee('name="search"', false)
            ->assertSeeText('Go');
    }

    public function test_overdue_report_displays_loan_and_installment_allocation_details(): void
    {
        $this->withoutVite();
        $this->travelTo(Carbon::parse('2026-09-10 12:00:00'));

        $debtorId = $this->insertDebtor();
        $loanId = $this->insertLoan($debtorId);
        $this->insertPaymentSchedule($loanId, '2026-06-05', 0, 3345);
        $this->insertPaymentSchedule($loanId, '2026-07-05', 0, 3346);
        $overdueScheduleId = $this->insertPaymentSchedule(
            $loanId,
            '2026-08-05',
            1300,
            3347,
            '2026-08-05 09:05:55',
        );

        $response = $this->get(route('reports.overdue'));

        $response->assertOk()
            ->assertSeeText('9:05:55')
            ->assertSeeText('#'.$loanId)
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('₱5,000.00')
            ->assertSeeText('#3345')
            ->assertSeeText('June 5, 2026')
            ->assertSeeText('Balance ₱0.00')
            ->assertSeeText('#3346')
            ->assertSeeText('July 5, 2026')
            ->assertSeeText('#3347')
            ->assertSeeText('August 5, 2026')
            ->assertSeeText('Balance ₱1,300.00')
            ->assertViewHas('overdue', fn (Collection $overdue): bool => $overdue->modelKeys() === [$overdueScheduleId]);
    }

    public function test_search_filters_overdue_schedules_by_debtor_name(): void
    {
        $this->withoutVite();
        $this->travelTo(Carbon::parse('2026-09-10 12:00:00'));

        $matchingDebtorId = $this->insertDebtor();
        $matchingLoanId = $this->insertLoan($matchingDebtorId);
        $this->insertPaymentSchedule($matchingLoanId, '2026-08-01', 100);

        $otherDebtorId = $this->insertDebtor('Bruno', 'Santos');
        $otherLoanId = $this->insertLoan($otherDebtorId);
        $this->insertPaymentSchedule($otherLoanId, '2026-08-01', 100);

        $this->get(route('reports.overdue', ['search' => 'Ana']))
            ->assertOk()
            ->assertSeeText('Ana Reyes')
            ->assertDontSeeText('Bruno Santos')
            ->assertSee('value="Ana"', false);
    }

    private function insertDebtor(string $firstName = 'Ana', string $lastName = 'Reyes'): int
    {
        return DB::table('debtors')->insertGetId([
            'fname' => $firstName,
            'lname' => $lastName,
            'barangay' => 'Poblacion',
            'town' => 'Dauis',
            'province' => 'Bohol',
            'email' => strtolower($firstName.'.'.$lastName).'@example.test',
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
            'principal' => 5000,
            'terms' => 12,
            'interest_rate' => 15,
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-01',
            'status' => 'approved',
            'release_date' => '2026-01-01',
        ]);
    }

    private function insertPaymentSchedule(
        int $loanId,
        string $date,
        float $balance,
        ?int $id = null,
        ?string $createdAt = null,
    ): int {
        $schedule = [
            'loan_id' => $loanId,
            'date' => $date,
            'payable' => 2100,
            'principal' => 1800,
            'interest' => 300,
            'balance' => $balance,
            'created_at' => $createdAt ?? '2026-08-01 08:00:00',
            'updated_at' => $createdAt ?? '2026-08-01 08:00:00',
        ];

        if ($id !== null) {
            $schedule['id'] = $id;
        }

        return DB::table('payment_schedules')->insertGetId($schedule);
    }
}
