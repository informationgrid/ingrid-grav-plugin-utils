<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Core;

use Grav\Plugin\ElasticsearchHelper;
use Grav\Plugin\InGridGravUtils\Hit\Models\Core\Reference\Type;

class Reference {

    public function __construct(
        public ?string $url,
        public ?Type $type,
        public ?string $title,
        public ?string $explanation,
    )
    {
    }

    public static function parse (?array $entries): array {
        $array = [];
        foreach ($entries as $entry) {
            $url = ElasticsearchHelper::getValue($entry, 'url') ?? null;
            $type = Type::parse(ElasticsearchHelper::getValue($entry, 'type')) ?? null;
            $title = ElasticsearchHelper::getValue($entry, 'title') ?? null;
            $explanation = ElasticsearchHelper::getValue($entry, 'explanation') ?? null;
            $array[] = new self(
                $url,
                $type,
                $title,
                $explanation,
            );
        }
        return $array;
    }
}
