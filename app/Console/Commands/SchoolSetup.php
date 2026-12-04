<?php

namespace App\Console\Commands;

use App\Enums\Role as RoleName;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;

#[Signature('school:setup
    {--email= : Administrator email address, defaults to SCHOOL_ADMIN_EMAIL}
    {--password= : Administrator password, defaults to SCHOOL_ADMIN_PASSWORD}
    {--name= : Administrator name, defaults to SCHOOL_ADMIN_NAME}')]
#[Description('Prepare a fresh deployment with core data and the first administrator account')]
class SchoolSetup extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->seedCoreData();

        return $this->createAdministrator();
    }

    /**
     * Seed the roles, permissions and default settings on a fresh database.
     */
    private function seedCoreData(): void
    {
        if (Role::query()->exists()) {
            return;
        }

        $this->components->info('Seeding roles, permissions and default settings.');

        $this->call('db:seed', ['--force' => true]);
    }

    /**
     * Create the first administrator from the deployment environment.
     */
    private function createAdministrator(): int
    {
        $email = (string) ($this->option('email') ?: config('school.admin.email'));
        $password = (string) ($this->option('password') ?: config('school.admin.password'));
        $name = (string) ($this->option('name') ?: config('school.admin.name'));

        if ($email === '' || $password === '') {
            $this->components->warn('No administrator credentials provided. Set SCHOOL_ADMIN_EMAIL and SCHOOL_ADMIN_PASSWORD, or pass --email and --password.');

            return self::SUCCESS;
        }

        $validator = Validator::make(
            ['email' => $email, 'password' => $password],
            [
                'email' => ['required', 'email'],
                'password' => ['required', 'string', 'min:8'],
            ],
        );

        if ($validator->fails()) {
            $this->components->error($validator->errors()->first());

            return self::FAILURE;
        }

        if (User::query()->where('email', $email)->exists()) {
            $this->components->info("An account for {$email} already exists, leaving it unchanged.");

            return self::SUCCESS;
        }

        $administrator = User::query()->create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'email_verified_at' => now(),
        ]);

        $administrator->assignRole(RoleName::Administrator->value);

        $this->components->info("Administrator {$email} created.");

        return self::SUCCESS;
    }
}
