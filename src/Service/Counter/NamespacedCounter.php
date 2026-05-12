<?php

namespace App\Service\Counter;

class NamespacedCounter implements ICounter
{
    /**
     * @var ICounter
     */
    private $inner;

    /**
     * @var string
     */
    private $namespace;

    /**
     * @param ICounter $inner
     * @param string $namespace
     */
    public function __construct(ICounter $inner, $namespace)
    {
        $this->inner = $inner;
        $this->namespace = $namespace;
    }

    /**
     * {@inheritDoc}
     */
    public function get($key)
    {
        return $this->inner->get(sprintf('%s:%s', $this->namespace, $key));
    }

    /**
     * {@inheritDoc}
     */
    public function increment($key)
    {
        $this->inner->increment(sprintf('%s:%s', $this->namespace, $key));
    }
}
