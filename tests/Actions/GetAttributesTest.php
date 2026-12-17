<?php

declare(strict_types=1);

namespace JustBetter\MagentoUtilities\Tests\Actions;

use Illuminate\Support\Facades\Http;
use JustBetter\MagentoClient\Client\Magento;
use JustBetter\MagentoUtilities\Actions\GetAttributes;
use JustBetter\MagentoUtilities\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

final class GetAttributesTest extends TestCase
{
    #[Test]
    public function it_can_get_attributes(): void
    {
        Magento::fake();

        $attribute = [
            'attribute_id' => 83,
            'attribute_code' => 'color',
            'frontend_input' => 'select',
            'default_frontend_label' => 'Kleur',
            'options' => [],
        ];

        Http::fake([
            'magento/rest/default/V1/products/attributes?searchCriteria%5BsortOrders%5D%5B0%5D%5Bfield%5D=attribute_id&searchCriteria%5BsortOrders%5D%5B0%5D%5Bdirection%5D=ASC&searchCriteria%5BpageSize%5D=100&searchCriteria%5BcurrentPage%5D=1' => Http::response([
                'items' => [$attribute],
            ]),
        ])->preventStrayRequests();

        $action = app(GetAttributes::class);
        $action->get('default');

        $this->assertSame([$attribute], $action->get('default')->toArray());

        Http::assertSentCount(1);
    }
}
