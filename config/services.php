<?php

use App\Controller\ProductController;
use App\Driver\IElasticSearchDriver;
use App\Driver\IMySQLDriver;
use App\Service\Cache\FileCache;
use App\Service\Cache\NamespacedCache;
use App\Service\Counter\FileCounter;
use App\Service\Counter\NamespacedCounter;
use App\Service\Product\CachingProductProvider;
use App\Service\Product\CountingProductProvider;
use App\Service\Product\ElasticSearchProductProvider;
use App\Service\Product\IProductProvider;
use App\Service\Product\MySQLProductProvider;

return [

    'cache.raw' => [
        FileCache::class => ['%cache_dir%/product'],
    ],

    'counter.raw' => [
        FileCounter::class => ['%data_dir%/product_counter.csv'],
    ],

    'cache.product' => [
        NamespacedCache::class => ['@cache.raw', 'product'],
    ],

    'counter.product' => [
        NamespacedCounter::class => ['@counter.raw', 'product'],
    ],

    'provider.datasource' => [
        ElasticSearchProductProvider::class => ['@' . IElasticSearchDriver::class],
        // MySQLProductProvider::class => ['@' . IMySQLDriver::class],
    ],

    'provider.cached' => [
        CachingProductProvider::class => ['@cache.product', '@provider.datasource'],
    ],

    'provider.counted' => [
        CountingProductProvider::class => ['@provider.cached', '@counter.product'],
    ],

    IProductProvider::class => '@provider.counted',

    ProductController::class => ['@' . IProductProvider::class],

];
