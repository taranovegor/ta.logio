<?php

namespace App\Service\Cache;

interface ICache
{
    /**
     * @param string $key
     * @return array|null
     */
    public function get($key);

    /**
     * @param string $key
     * @param array $data
     * @return void
     */
    public function set($key, $data);

    /**
     * @param string $key
     * @return bool
     */
    public function has($key);
}
