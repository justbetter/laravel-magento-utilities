<?php

declare(strict_types=1);

namespace JustBetter\MagentoUtilities\Tests\Data;

use JustBetter\MagentoUtilities\Data\Attribute;
use JustBetter\MagentoUtilities\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

final class AttributeTest extends TestCase
{
    #[Test]
    public function it_has_labels(): void
    {
        $attribute = Attribute::make([
            'attribute_code' => 'color',
            'default_frontend_label' => 'Kleur',
            'options' => [
                ['label' => ' ', 'value' => ''],
                ['label' => ' Rood ', 'value' => '12'],
                ['label' => 'Blauw', 'value' => '13'],
            ],
        ]);

        $withoutLabel = Attribute::make([
            'attribute_code' => 'size',
            'default_frontend_label' => null,
        ]);

        $this->assertSame(
            ['Kleur', ['12' => 'Rood', '13' => 'Blauw'], 'size', []],
            [$attribute->label(), $attribute->optionLabels()->all(), $withoutLabel->label(), $withoutLabel->optionLabels()->all()],
        );
    }
}
