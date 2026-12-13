<?php

namespace Database\Seeders;

use App\Models\Shop;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Test accounts for your own computer. It refuses to run anywhere else.
 * The password is SEED_PASSWORD from .env, or a random one printed once.
 *
 *     php artisan db:seed --class=DemoUsersSeeder
 */
class DemoUsersSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            $this->command?->error('Demo users are only created when APP_ENV=local.');

            return;
        }

        $password = config('gabacloud.seed_password') ?: Str::password(14, symbols: false);

        $accounts = [
            'admin' => ['Demo Admin', 'admin'],
            'editor' => ['Demo Editor', 'editor'],
            'writer' => ['Demo Writer', 'writer'],
            'seller' => ['Demo Seller', 'customer'],
            'customer' => ['Demo Customer', 'customer'],
        ];

        $rows = [];
        foreach ($accounts as $handle => [$name, $role]) {
            $email = "{$handle}@gabacloud.test";
            $user = User::firstOrNew(['email' => $email]);
            $user->fill(['name' => $name, 'password' => $password]);
            $user->forceFill(['role' => $role, 'is_active' => true])->save();
            $rows[] = [$email, $handle];

            if ($handle === 'seller' && ! $user->shop()->exists()) {
                $shop = new Shop(['name' => 'Demo Shop', 'phone' => '0900000000']);
                $shop->user()->associate($user);
                $shop->slug = Shop::uniqueSlug('Demo Shop');
                $shop->forceFill(['status' => 'approved'])->save();
            }
        }

        $this->command?->table(['Email', 'Account'], $rows);
        $this->command?->warn("Password for all of them: {$password}");
    }
}
