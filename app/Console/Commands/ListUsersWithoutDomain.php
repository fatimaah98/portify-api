<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class ListUsersWithoutDomain extends Command
{
    protected $signature = 'domains:missing';
    protected $description = 'List the users who registered and are still without a domain';

    public function handle(): int
    {
        /* registration never writes a domain, so every user who signed up on their own lands here */
        $users = User::query()
            ->whereNull("domain")
            ->oldest()
            ->get();
        if ($users->isEmpty()) {
            $this->info("Every user has a domain.");
            return self::SUCCESS;
        }
        $this->table(
            ["registered at", "phone", "name", "email", "assign with"],
            $users->map(fn(User $user) => [
                $user->created_at?->toDateTimeString(),
                $user->phone,
                $user->fullname,
                $user->email,
                /* ready to paste: only the domain itself is left to fill in */
                "domains:assign {$user->phone} ",
            ])->all()
        );
        $this->warn("{$users->count()} of them get a 404 on their portfolio until a domain is set.");
        return self::SUCCESS;
    }
}
