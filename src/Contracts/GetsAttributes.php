<?php

declare(strict_types=1);

namespace JustBetter\MagentoUtilities\Contracts;

use JustBetter\MagentoUtilities\Collections\AttributeCollection;

interface GetsAttributes
{
    public function get(?string $store = null): AttributeCollection;
}
