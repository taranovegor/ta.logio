<?php

namespace App\Service\Cache;

class NamespacedCache implements ICache
{
    /**
     * @var ICache
     */
    private $inner;

    /**
     * @var string
     */
    private $namespace;

    /**
     * @param ICache $inner
     * @param string $namespace
     */
    public function __construct(ICache $inner, $namespace)
    {
        $this->inner = $inner;
        $this->namespace = $namespace;
    }

    public function get($key)
    {
        return $this->inner->get(sprintf('%s:%s', $this->namespace, $key));
    }

    public function set($key, $data)
    {
        $this->inner->set(sprintf('%s:%s', $this->namespace, $key), $data);
    }

    public function has($key)
    {
        return $this->inner->has(sprintf('%s:%s', $this->namespace, $key));
    }
}
