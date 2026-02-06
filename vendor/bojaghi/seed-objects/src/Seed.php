<?php

namespace Chwnam\ThreadsToPosts\Vendor\Bojaghi\SeedObjects;

use Chwnam\ThreadsToPosts\Vendor\Bojaghi\Helper\Helper;

abstract class Seed
{
    protected array $items;

    /**
     * @param string|array $config Path to seed comments array or comments array itself.
     */
    public function __construct(string|array $config)
    {
        $this->items = Helper::loadConfig($config);
    }

    abstract public function add(): void;

    abstract public function remove(): void;
}
