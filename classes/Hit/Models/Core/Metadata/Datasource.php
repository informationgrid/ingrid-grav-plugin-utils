<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Core\Metadata;

use Grav\Plugin\ElasticsearchHelper;

class Datasource {

    public function __construct(
        public ?string $id,
        public ?string $name,
        public ?string $type,
    )
    {
    }

    public static function parse(?\stdClass $entry): self|null
    {
        if (isset($entry)) {
            $id = ElasticsearchHelper::getValue($entry, 'id') ?? null;
            $name = ElasticsearchHelper::getValue($entry, 'name') ?? null;
            $type = ElasticsearchHelper::getValue($entry, 'type') ?? null;
            return new self(
                $id,
                $name,
                $type,
            );
        }
        return null;
    }
}
