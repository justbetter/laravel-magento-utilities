<?php

declare(strict_types=1);

namespace JustBetter\MagentoUtilities\Data;

use Illuminate\Support\Collection;

/**
 * @property int $attribute_id
 * @property string $attribute_code
 * @property string $frontend_input
 * @property ?string $default_frontend_label
 * @property array<int, array{label: string, value: string}> $options
 *
 * @extends Data<string, mixed>
 */
class Attribute extends Data
{
    public function label(): string
    {
        return $this->default_frontend_label ?? $this->attribute_code;
    }

    /** @return Collection<string, string> */
    public function optionLabels(): Collection
    {
        return collect($this->options ?? [])
            ->reject(fn (array $option): bool => $option['value'] === '')
            ->mapWithKeys(fn (array $option): array => [$option['value'] => trim($option['label'])]);
    }
}
