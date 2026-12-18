<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Metadata;

use Grav\Plugin\ElasticsearchHelper;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\License\License;

class Licenses {

    public ?string $type;
    /** @var License[] $items */
    public ?array $items;

    public function __construct(
    )
    {
    }

    public static function parse(?array $entries): array
    {
        $array = [];
        if (isset($entries)) {
            foreach ($entries as $entry) {
                $licenses = new self();
                $licenses->type = ElasticsearchHelper::getValue($entry, 'type') ?? null;
                $licenses->items = License::parse(ElasticsearchHelper::getValueArray($entry, 'items')) ?? null;
                $array[] = $licenses;
            }
        }
        return $array;
    }
}
