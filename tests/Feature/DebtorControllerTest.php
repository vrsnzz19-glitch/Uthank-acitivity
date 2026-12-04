<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DebtorControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guests_can_browse_debtors_and_find_the_view_link(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();

        $response = $this->get(route('debtors.index'));

        $response->assertOk()
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('ID')
            ->assertSeeText('Name')
            ->assertSeeText('Address')
            ->assertSeeText('Phone')
            ->assertSeeText('Credit Limit')
            ->assertSee('aria-label="View debtor details for Ana Reyes"', false)
            ->assertSeeText('Poblacion, Dauis, Bohol')
            ->assertSeeText('09000000001')
            ->assertSee(route('debtors.show', $debtorId))
            ->assertSee('/debtor', false);
    }

    public function test_guests_see_an_empty_state_when_there_are_no_debtors(): void
    {
        $this->withoutVite();

        $this->get(route('debtors.index'))
            ->assertOk()
            ->assertSeeText('No debtors to display.');
    }

    public function test_guests_can_view_a_debtor_and_their_loans(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $loanId = $this->insertLoan($debtorId);

        $response = $this->get(route('debtors.show', $debtorId));

        $response->assertOk()
            ->assertViewIs('debtors.show')
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('Poblacion, Dauis, Bohol')
            ->assertSeeText('09000000001')
            ->assertSeeText('₱30,000.00')
            ->assertSeeText('Loans')
            ->assertSeeText('Monthly')
            ->assertSeeText('₱15,000.00')
            ->assertSee('aria-label="View loan details for loan #'.$loanId.'"', false)
            ->assertSee(route('loans.show', $loanId));
    }

    public function test_debtor_list_is_paginated(): void
    {
        $this->withoutVite();

        for ($index = 1; $index <= 26; $index++) {
            $this->insertDebtor($index);
        }

        $this->get(route('debtors.index', ['page' => 2]))
            ->assertOk()
            ->assertSeeText('Ana 26 Reyes 26')
            ->assertDontSeeText('Ana 01 Reyes 01');
    }

    public function test_the_view_page_returns_not_found_for_a_missing_debtor(): void
    {
        $this->get(route('debtors.show', 1))->assertNotFound();
    }

    private function insertDebtor(int $index = 0): int
    {
        $firstName = $index === 0 ? 'Ana' : sprintf('Ana %02d', $index);
        $lastName = $index === 0 ? 'Reyes' : sprintf('Reyes %02d', $index);

        return DB::table('debtors')->insertGetId([
            'fname' => $firstName,
            'lname' => $lastName,
            'barangay' => 'Poblacion',
            'town' => 'Dauis',
            'province' => 'Bohol',
            'email' => sprintf('ana%s@example.test', $index === 0 ? '' : $index),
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
