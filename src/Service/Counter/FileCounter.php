<?php

namespace App\Service\Counter;

class FileCounter implements ICounter
{
    /**
     * @var string
     */
    private $path;

    /**
     * @var bool
     */
    private $directoryReady = false;

    /**
     * @param string $path
     */
    public function __construct($path)
    {
        $this->path = $path;
    }

    /**
     * {@inheritDoc}
     *
     * @throws \Exception
     */
    public function increment($key)
    {
        $this->ensureDirectory();

        $handle = fopen($this->path, 'c+');

        if (!$handle) {
            throw new \Exception("Unable to open file for incrementing");
        }

        flock($handle, LOCK_EX);

        $counts = $this->read($handle);

        if (!isset($counts[$key])) {
            $counts[$key] = 0;
        }

        ++$counts[$key];

        $this->write($handle, $counts);

        flock($handle, LOCK_UN);
        fclose($handle);
    }

    /**
     * {@inheritDoc}
     */
    public function get($key)
    {
        if (!file_exists($this->path)) {
            return 0;
        }

        $handle = fopen($this->path, 'r');

        if (!$handle) {
            return 0;
        }

        flock($handle, LOCK_SH);
        $counts = $this->read($handle);
        flock($handle, LOCK_UN);
        fclose($handle);

        return isset($counts[$key]) ? $counts[$key] : 0;
    }

    /**
     * @param resource $handle
     * @return array<string, int>
     */
    private function read($handle)
    {
        rewind($handle);

        $counts = [];
        while (($line = fgets($handle)) !== false) {
            $line = rtrim($line, "\r\n");
            $parts = explode(',', $line, 2);
            $counts[$parts[0]] = (int) $parts[1];
        }

        return $counts;
    }

    /**
     * @param resource $handle
     * @param array<string, int> $counts
     */
    private function write($handle, array $counts)
    {
        ftruncate($handle, 0);
        rewind($handle);

        foreach ($counts as $key => $count) {
            fwrite($handle, $key . ',' . $count . "\n");
        }
    }

    private function ensureDirectory()
    {
        if ($this->directoryReady) {
            return;
        }

        $dir = dirname($this->path);

        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $this->directoryReady = true;
    }
}
