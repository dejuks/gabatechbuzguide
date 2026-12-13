<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class MakeAdmin extends Command
{
    protected $signature = 'gabacloud:make-admin {email : Email of the administrator}';

    protected $description = 'Create an administrator, or promote an existing user';

    public function handle(): int
    {
        $email = $this->argument('email');
        $user = User::where('email', $email)->first();

        if (! $user) {
            $name = $this->ask('Name');
            $password = (string) $this->secret('Password (at least 8 characters)');

            if (! $name || strlen($password) < 8) {
                $this->error('A name and a password of at least 8 characters are required.');

                return self::FAILURE;
            }
            $user = new User(['name' => $name, 'email' => $email, 'password' => $password]);
        }

        $user->forceFill(['role' => 'admin', 'is_active' => true])->save();
        $this->info("{$email} is now an administrator.");

        return self::SUCCESS;
    }
}
