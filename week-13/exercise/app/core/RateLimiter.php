<?php
// Hold the per-IP lock through verification so simultaneous requests share the limit.
final class RateLimiter
{
    private $file;
    private array $failures;

    public function __construct(string $ip)
    {
        $path = ROOT . '/storage/ratelimit/' . hash('sha256', $ip) . '.json';
        $this->file = fopen($path, 'c+');
        if (!$this->file || !flock($this->file, LOCK_EX)) {
            throw new RuntimeException('Rate limit storage unavailable.');
        }
        $times = json_decode(stream_get_contents($this->file) ?: '[]', true, 512, JSON_THROW_ON_ERROR);
        $this->failures = array_values(array_filter($times, fn($t) => $t > time()-900));
    }

    public function waitMinutes(): int
    {
        return count($this->failures) < 5 ? 0 : max(1, (int)ceil(($this->failures[0]+900-time())/60));
    }

    public function record(bool $success): void
    {
        $times = $success ? [] : [...$this->failures, time()];
        rewind($this->file);
        if (!ftruncate($this->file, 0) || !fwrite($this->file, json_encode($times))) {
            throw new RuntimeException('Cannot save login counter.');
        }
        fflush($this->file);
    }

    public function __destruct()
    {
        fclose($this->file);
    }
}
