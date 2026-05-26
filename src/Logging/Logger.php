<?php

namespace App\Logging;

class Logger
{
    public function __construct(
        private string $logFilePath
    ) {
    }

    public function warning(string $message): void
    {
        $this->write('WARNING', $message);
    }

    public function error(string $message): void
    {
        $this->write('ERROR', $message);
    }

    private function write(string $level, string $message): void
    {
        $timestamp = date('Y-m-d H:i:s');

        $formattedMessage = "[{$timestamp}] [{$level}] {$message}" . PHP_EOL;

        file_put_contents(
            $this->logFilePath,
            $formattedMessage,
            FILE_APPEND
        );
    }
}