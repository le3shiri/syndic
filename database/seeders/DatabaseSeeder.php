<?php

namespace Database\Seeders;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\Residence;
use App\Models\Subscription;
use App\Models\Syndic;
use App\Models\Unit;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Plans
        $basicPlan = Plan::create([
            'name' => 'Basic Plan',
            'price' => 29.99,
            'duration' => 'monthly',
            'max_residences' => 1,
            'max_users' => 3,
        ]);

        $proPlan = Plan::create([
            'name' => 'Pro Plan',
            'price' => 99.99,
            'duration' => 'monthly',
            'max_residences' => 10,
            'max_users' => 10,
        ]);

        // 2. Create Roles
        $superAdminRole = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        $syndicAdminRole = Role::firstOrCreate(['name' => 'Syndic Admin', 'guard_name' => 'web']);
        $ownerRole = Role::firstOrCreate(['name' => 'Owner', 'guard_name' => 'web']);

        // 3. Create Super Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@syndic.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $admin->assignRole($superAdminRole);

        // 4. Create Syndic Company
        $syndic = Syndic::create([
            'name' => 'Syndic Demo',
            'slug' => 'syndic-demo',
            'is_active' => true,
        ]);

        // 5. Create Subscription
        Subscription::create([
            'syndic_id' => $syndic->id,
            'plan_id' => $proPlan->id,
            'start_date' => now(),
            'end_date' => now()->addMonth(),
            'status' => 'active',
        ]);

        // 6. Create Syndic Admin User
        $syndicUser = User::create([
            'name' => 'Syndic Manager',
            'email' => 'manager@demo.com',
            'password' => Hash::make('password'),
            'syndic_id' => $syndic->id,
            'email_verified_at' => now(),
        ]);
        $syndicUser->assignRole($syndicAdminRole);

        // 7. Create Residence
        $residence = Residence::create([
            'syndic_id' => $syndic->id,
            'name' => 'Residence Les Fleurs',
            'address' => '123 Flower St',
            'city' => 'Casablanca',
            'zip_code' => '20000',
        ]);

        // 8. Create Units & Owners
        for ($i = 1; $i <= 5; $i++) {
            $owner = User::create([
                'name' => "Owner Unit $i",
                'email' => "owner$i@demo.com",
                'password' => Hash::make('password'),
                // 'syndic_id' => $syndic->id, // Owners might not be syndic staff, but users. We don't attach syndic_id unless they are staff? 
                // Wait, User model needs syndic_id for scoping? Or Owner portal?
                // If Owner is just a user, they might belong to multiple syndics if they own multiple units?
                // For MVP simplicity, let's say User belongs to one syndic scope? 
                // Actually, User spec says syndic_id nullable. If Owner, maybe null?
                // But for scoping, easier if associated. Let's leave null for now and use unit relation.
            ]);
            $owner->assignRole($ownerRole);

            $unit = Unit::create([
                'residence_id' => $residence->id,
                'owner_id' => $owner->id,
                'unit_number' => "A$i",
                'floor' => 1,
                'type' => 'Apartment',
                'tantiemes' => 100, // 100/1000
            ]);

            // 9. Create Invoices
            $invoice = Invoice::create([
                'syndic_id' => $syndic->id,
                'residence_id' => $residence->id,
                'unit_id' => $unit->id,
                'user_id' => $owner->id,
                'number' => 'INV-' . now()->format('Y') . '-00' . $i,
                'amount' => 500.00,
                'due_date' => now()->addDays(15),
                'status' => 'unpaid',
                'description' => 'Monthly Fees',
            ]);

            // 10. Create Payment (Partial)
            if ($i % 2 == 0) {
                Payment::create([
                    'syndic_id' => $syndic->id,
                    'invoice_id' => $invoice->id,
                    'amount' => 500.00,
                    'paid_at' => now(),
                    'method' => 'bank_transfer',
                    'status' => 'validated',
                ]);
                $invoice->update(['status' => 'paid']);
            }
        }
    }
}
