<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Core\Spatial;

use Grav\Plugin\ElasticsearchHelper;

class Administrative {

    public function __construct(
        public ?array $state,
        public ?string $regional_key,
    )
    {
    }

    public static function parse(?\stdClass $entry): self|null
    {
        if (isset($entry)) {
            $state = ElasticsearchHelper::getValue($entry, 'state') ?? null;
            $regional_key = ElasticsearchHelper::getValue($entry,'regional_key') ?? null;
            return new self(
                state: $state,
                regional_key: $regional_key,
            );
        }
        return null;
    }
}
