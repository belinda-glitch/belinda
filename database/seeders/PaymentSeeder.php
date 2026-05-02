<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Service;
use App\Models\Subscription;
use App\Models\Payment;
use Carbon\Carbon;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('role', 'client')->first();
        if (!$user) {
            $user = User::factory()->create(['role' => 'client', 'name' => 'Klien Contoh']);
        }

        $service = Service::first();
        if (!$service) {
            $service = Service::create([
                'name' => 'Paket Internet Fiber 50Mbps',
                'description' => 'Internet cepat untuk rumah tangga',
                'price' => 350000
            ]);
        }

        // Buat Langganan
        $sub = Subscription::create([
            'user_id' => $user->id,
            'service_id' => $service->id,
            'plan_type' => 'monthly',
            'status' => 'active',
            'start_date' => Carbon::now()->subMonths(1),
            'due_date' => Carbon::now()->addDays(5),
        ]);

        // Buat Riwayat Pembayaran
        Payment::create([
            'user_id' => $user->id,
            'subscription_id' => $sub->id,
            'amount' => 350000,
            'status' => 'paid',
            'payment_method' => 'bank_transfer',
            'paid_at' => Carbon::now()->subDays(25),
        ]);

        Payment::create([
            'user_id' => $user->id,
            'subscription_id' => $sub->id,
            'amount' => 350000,
            'status' => 'pending',
            'payment_method' => 'e-wallet',
            'paid_at' => null,
        ]);
    }
}
