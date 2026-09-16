<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Core;

use Grav\Plugin\ElasticsearchHelper;

class Keyword {

    public function __construct(
        public ?string $term,
        public ?string $id,
        public ?string $source,
        public ?string $key,
    )
    {
    }

    public static function parse(?array $entries): array
    {
        $array = [];
        if (isset($entries)) {
            foreach ($entries as $entry) {
                $term = ElasticsearchHelper::getValue($entry, 'term') ?? null;
                $id = ElasticsearchHelper::getValue($entry, 'id') ?? null;
                $source = ElasticsearchHelper::getValue($entry, 'source') ?? null;
                $key = ElasticsearchHelper::getValue($entry, 'key') ?? null;
                $array[] = new self(
                    $term,
                    $id,
                    $source,
                    $key,
                );
            }
        }
        return $array;
    }
}
