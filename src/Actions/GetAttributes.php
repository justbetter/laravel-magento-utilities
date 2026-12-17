<?php

declare(strict_types=1);

namespace JustBetter\MagentoUtilities\Actions;

use JustBetter\MagentoClient\Client\Magento;
use JustBetter\MagentoUtilities\Collections\AttributeCollection;
use JustBetter\MagentoUtilities\Contracts\CachesResult;
use JustBetter\MagentoUtilities\Contracts\GetsAttributes;
use JustBetter\MagentoUtilities\Data\Attribute;

class GetAttributes implements GetsAttributes
{
    /**
     * @param  CachesResult<array>  $cache
     */
    public function __construct(
        protected Magento $magento,
        protected CachesResult $cache
    ) {}

    public function get(?string $store = null): AttributeCollection
    {
        $data = $this->cache->remember('products/attributes:'.($store ?? 'all'), fn (): array => $this->magento
            ->store($store)
            ->lazy('products/attributes', [
                'searchCriteria[sortOrders][0][field]' => 'attribute_id',
                'searchCriteria[sortOrders][0][direction]' => 'ASC',
            ])
            ->values()
            ->all());

        return collect($data)
            ->mapInto(Attribute::class)
            ->pipeInto(AttributeCollection::class);
    }

    public static function bind(): void
    {
        app()->singleton(GetsAttributes::class, static::class);
    }
}
