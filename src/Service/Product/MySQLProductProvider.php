<?php

namespace App\Service\Product;

use App\Driver\IMySQLDriver;

class MySQLProductProvider implements IProductProvider
{
    /**
     * @var IMySQLDriver
     */
    private $driver;

    /**
     * @param IMySQLDriver $driver
     */
    public function __construct(IMySQLDriver $driver)
    {
        $this->driver = $driver;
    }

    /**
     * {@inheritDoc}
     */
    public function provide($id)
    {
        return $this->driver->findProduct($id);
    }
}
