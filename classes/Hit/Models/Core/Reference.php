<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Core;

use Grav\Plugin\ElasticsearchHelper;

class Reference {

    public function __construct(
        public ?bool $internal,
        public ?string $url,
        public ?string $type,
        public ?string $type_ref_uri,
        public ?string $content_type,
        public ?string $title,
        public ?string $explanation,
    )
    {
    }

    public static function parse (?array $entries): array {
        $array = [];
        foreach ($entries as $entry) {
            $internal = ElasticsearchHelper::getValue($entry, 'internal') ?? null;
            $url = ElasticsearchHelper::getValue($entry, 'url') ?? null;
            $type = ElasticsearchHelper::getValue($entry, 'type') ?? null;
            $type_ref_uri = ElasticsearchHelper::getValue($entry, 'type_ref_uri') ?? null;
            $title = ElasticsearchHelper::getValue($entry, 'title') ?? null;
            $explanation = ElasticsearchHelper::getValue($entry, 'explanation') ?? null;
            $content_type = ElasticsearchHelper::getValue($entry, 'content_type') ?? null;
            $array[] = new self(
                $internal,
                $url,
                $type,
                $type_ref_uri,
                $content_type,
                $title,
                $explanation,
            );
        }
        return $array;
    }
}
