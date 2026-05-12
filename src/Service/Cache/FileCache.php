<?php

namespace App\Service\Cache;

class FileCache implements ICache
{
    /**
     * @var string
     */
    private $directory;

    /**
     * @var bool
     */
    private $directoryReady = false;

    /**
     * @param string $directory
     */
    public function __construct($directory)
    {
        $this->directory = rtrim($directory, '/');
    }

    /**
     * {@inheritDoc}
     */
    public function get($key)
    {
        if (!$this->has($key)) {
            return null;
        }

        $path = $this->path($key);

        return json_decode(file_get_contents($path), true);
    }

    /**
     * {@inheritDoc}
     */
    public function set($key, $data)
    {
        $this->ensureDirectory();

        $path = $this->path($key);
        $tmp = tempnam($this->directory, 'cache_');

        file_put_contents($tmp, json_encode($data, JSON_UNESCAPED_UNICODE));

        rename($tmp, $path);
    }

    /**
     * @param string $key
     * @return string
     */
    private function path($key)
    {
        return $this->directory . '/' . md5($key) . '.json';
    }

    /**
     * {@inheritDoc}
     */
    public function has($key)
    {
        return file_exists($this->path($key));
    }

    private function ensureDirectory()
    {
        if ($this->directoryReady) {
            return;
        }

        if (!is_dir($this->directory)) {
            mkdir($this->directory, 0755, true);
        }

        $this->directoryReady = true;
    }
}
