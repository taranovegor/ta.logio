<?php

namespace App\Service\Product;

use App\Service\Cache\ICache;

class CachingProductProvider implements IProductProvider
{
    /**
     * @var ICache
     */
    private $cache;

    /**
     * @var IProductProvider
     */
    private $inner;

    public function __construct(ICache $cache, IProductProvider $inner)
    {
        $this->cache = $cache;
        $this->inner = $inner;
    }

    /**
     * {@inheritDoc}
     */
    public function provide($id)
    {
        if ($this->cache->has($id)) {
            return $this->cache->get($id);
        }

        $product = $this->inner->provide($id);
        $this->cache->set($id, $product);

        return $product;
    }
}
