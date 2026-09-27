<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\UserDomainService;
use DomainException;
use Illuminate\Console\Command;

class AssignUserDomain extends Command
{
    protected $signature = 'domains:assign {phone : The phone number the user registered with} {domain : The host to write into users.domain} {--force : Overwrite a domain the user already has}';
    protected $description = 'Set the domain of one user, found by phone number';

    public function handle(): int
    {
        $user = User::firstWhere("phone", $this->argument("phone"));
        if (!$user) {
            $this->error("No user has this phone number.");
            return self::FAILURE;
        }
        $this->line("{$user->fullname} — {$user->phone}" . ($user->domain ? " — now on [{$user->domain}]" : " — no domain yet"));

        try {
            $user = app(UserDomainService::class)->assign(
                $user,
                $this->argument("domain"),
                (bool) $this->option("force")
            );
        } catch (DomainException $exception) {
            $this->error($exception->getMessage());
            return self::FAILURE;
        }

        $this->info("Saved: {$user->fullname} is now on [{$user->domain}].");
        return self::SUCCESS;
    }
}
