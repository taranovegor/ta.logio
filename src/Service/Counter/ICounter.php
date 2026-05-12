<?php

namespace App\Service\Counter;

interface ICounter
{
    /**
     * @param string $key
     * @return void
     */
    public function increment($key);

    /**
     * @param string $key
     * @return int
     */
    public function get($key);
}
