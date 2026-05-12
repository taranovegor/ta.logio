<?php

namespace App\Service\Product;

use App\Driver\IElasticSearchDriver;

class ElasticSearchProductProvider implements IProductProvider
{
    /**
     * @var IElasticSearchDriver
     */
    private $driver;

    /**
     * @param IElasticSearchDriver $driver
     */
    public function __construct(IElasticSearchDriver $driver)
    {
        $this->driver = $driver;
    }

    /**
     * {@inheritDoc}
     */
    public function provide($id)
    {
        return $this->driver->findById($id);
    }
}
