<?php

namespace App\Service\Product;

use App\Service\Counter\ICounter;

class CountingProductProvider implements IProductProvider
{
    /**
     * @var IProductProvider
     */
    private $provider;
    /**
     * @var ICounter
     */
    private $counter;

    /**
     * @param IProductProvider $provider
     * @param ICounter $counter
     */
    public function __construct(IProductProvider $provider, ICounter $counter)
    {
        $this->provider = $provider;
        $this->counter = $counter;
    }

    /**
     * {@inheritDoc}
     */
    public function provide($id)
    {
        $provided = $this->provider->provide($id);
        $this->counter->increment($id);

        return $provided;
    }
}
