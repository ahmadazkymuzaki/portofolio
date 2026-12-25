<?php

namespace App\Console\Commands;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateAdminCommand extends Command
{
    protected $signature = 'cms:create-admin
                            {--name=Ahmad Azky Muzaki : Full name of the admin}
                            {--email=admin@mediatech.local : Login email address}
                            {--password= : Admin password (min 8 chars)}';

    protected $description = 'Create or update an administrator account for the Portfolio CMS';

    public function handle()
    {
        $name = $this->option('name') ?: $this->ask('Admin Name', 'Ahmad Azky Muzaki');
        $email = $this->option('email') ?: $this->ask('Admin Email', 'admin@mediatech.local');
        $password = $this->option('password') ?: $this->secret('Admin Password (minimum 8 characters)');

        $validator = Validator::make(
            ['name' => $name, 'email' => $email, 'password' => $password],
            ['name' => 'required|string|max:120', 'email' => 'required|email|max:180', 'password' => 'required|string|min:8']
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $err) {
                $this->error($err);
            }
            return Command::FAILURE;
        }

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'role' => 'admin',
            ]
        );

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'admin_account_provisioned',
            'module' => 'Account & Security',
            'subject_type' => User::class,
            'subject_id' => $user->id,
            'description' => "Provisioned administrator account ({$user->email}) via Artisan CLI.",
            'ip_address' => '127.0.0.1',
        ]);

        $this->info("Administrator account ready: {$user->email}");
        return Command::SUCCESS;
    }
}
