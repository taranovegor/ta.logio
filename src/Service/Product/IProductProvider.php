<?php

namespace App\Service\Product;

interface IProductProvider
{
    /**
     * @param string $id
     * @return array
     */
    public function provide($id);
}
