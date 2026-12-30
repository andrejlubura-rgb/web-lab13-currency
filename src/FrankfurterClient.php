<?php
namespace App;

/** The only class that talks to the public API. Frankfurter needs no API key. */
class FrankfurterClient
{
    private const URL = 'https://api.frankfurter.dev/v1/latest';

    public function latest(string $from, string $to): array
    {
        $url = self::URL . '?' . http_build_query(['base' => $from, 'symbols' => $to]);
        $context = stream_context_create(['http' => ['timeout' => 8, 'ignore_errors' => true]]);
        $body = @file_get_contents($url, false, $context);
        if ($body === false) {
            throw new \RuntimeException('The exchange rate API cannot be reached.');
        }
        $data = json_decode($body, true);
        if (!is_array($data)) {
            throw new \RuntimeException('The exchange rate API sent no JSON.');
        }
        return $data;
    }
}
