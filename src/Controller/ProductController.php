<?php

namespace App\Controller;

use App\Service\Product\IProductProvider;

class ProductController
{
    /**
     * @var IProductProvider
     */
    private $provider;

    /**
     * @param IProductProvider $provider
     */
    public function __construct(IProductProvider $provider)
    {
        $this->provider = $provider;
    }

    /**
     * @param string $id
     * @return string
     */
    public function detail($id)
    {
        $products = $this->provider->provide($id);

        return json_encode($products);
    }
}
