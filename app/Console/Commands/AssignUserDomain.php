<?php

namespace App\Console\Commands;

use App\Models\User;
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
        if ($user->domain && !$this->option("force")) {
            $this->error("This user already has a domain. Pass --force to overwrite it.");
            return self::FAILURE;
        }
        $domain = $this->normalize($this->argument("domain"));
        if ($domain === "") {
            $this->error("Nothing is left of that domain once it is cleaned up.");
            return self::FAILURE;
        }
        /* the column is unique and the middleware finds the user by this exact host, so the row that
           already carries it is named instead of failing on a database error */
        $taken = User::where("domain", $domain)->whereKeyNot($user->id)->first();
        if ($taken) {
            $this->error("[{$domain}] already belongs to {$taken->fullname} ({$taken->phone}).");
            return self::FAILURE;
        }
        $user->update(["domain" => $domain]);
        $this->info("Saved: {$user->fullname} is now on [{$domain}].");
        return self::SUCCESS;
    }

    /**
     * The argument is typed by hand on the server, so a pasted url or a capital letter is cleaned up
     * into the bare host the browser sends and the middleware compares against.
     */
    private function normalize(string $domain): string
    {
        $domain = strtolower(trim($domain));
        $domain = preg_replace('~^https?://~', '', $domain);
        /* a pasted link keeps its path */
        $domain = explode('/', $domain)[0];
        return trim($domain, '.');
    }
}
