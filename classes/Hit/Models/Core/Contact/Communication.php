<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Core\Contact;

use Grav\Plugin\ElasticsearchHelper;

class Communication {

    public function __construct(
        public ?string $type,
        public ?string $value,
    )
    {
    }

    public static function parse (array $entries): array
    {
        $array = [];
        foreach ($entries as $entry) {
            $type = ElasticsearchHelper::getValue($entry, 'type') ?? null;
            $value = ElasticsearchHelper::getValue($entry, 'value') ?? null;
            if (!empty($type) && !empty($value)) {
                $array[] = new self(
                    $type,
                    $value,
                );
            }
        }
        return $array;
    }
}
