<?php

namespace App\Services\V1\General\Sms;

use Exception;
use Illuminate\Support\Facades\Log;

class SendSmsService
{
    /**
     * Sends one message. Adding a real panel means one more arm in the match below.
     *
     * @throws Exception
     */
    public function execute(string $phone, string $message): void
    {
        $driver = config("services.sms.driver");
        match ($driver) {
            "log" => $this->log($phone, $message),
            default => throw new Exception("The sms driver [$driver] is not implemented."),
        };
    }

    /**
     * No sms panel is connected yet, so the message is written to the log and the flow stays testable.
     * The number is masked because telescope is reachable on production.
     */
    private function log(string $phone, string $message): void
    {
        Log::info("sms to " . substr_replace($phone, "****", 4, 4) . ": $message");
    }
}
