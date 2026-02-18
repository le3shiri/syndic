<?php

namespace Database\Seeders;

use App\Models\Expense;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Residence;
use App\Models\Syndic;
use App\Models\Ticket;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class SyndicDashboardSeeder extends Seeder
{
    public function run(): void
    {
        // Get the Syndic created in DatabaseSeeder
        $syndic = Syndic::first();
        if (!$syndic) {
            $this->command->info('No syndic found, run php artisan migrate:fresh --seed first.');
            return;
        }

        // Get or Create Residence
        $residence = Residence::first();
        if (!$residence) {
            $residence = Residence::create([
                'syndic_id' => $syndic->id,
                'name' => 'Residence Test',
                'address' => 'Test Av',
                'city' => 'Test City',
            ]);
        }

        // Create some expenses
        for ($i = 0; $i < 5; $i++) {
            Expense::create([
                'syndic_id' => $syndic->id,
                'residence_id' => $residence->id,
                'amount' => rand(100, 1000),
                'date' => Carbon::now()->subDays(rand(0, 30)),
                'category' => ['Cleaning', 'Maintenance', 'Electricity', 'Water'][rand(0, 3)],
                'title' => 'Test Expense',
            ]);
        }

        // Create some tickets
        $owner = User::where('email', 'like', 'owner%')->first();
        if ($owner) {
            Ticket::create([
                'syndic_id' => $syndic->id,
                'residence_id' => $residence->id,
                'user_id' => $owner->id,
                'title' => 'Urgent Leak',
                'priority' => 'high',
                'status' => 'open',
                'description' => 'Water leaking in hall',
            ]);
        }

    }
}
