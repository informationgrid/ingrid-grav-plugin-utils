<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Core;

use Grav\Plugin\ElasticsearchHelper;
use Grav\Plugin\InGridGravUtils\Hit\Models\Core\Temporal\DataTemporal;

class Temporal {
    /** @var DataTemporal[] $data_temportal */
    public ?array $data_temportal;

    public function __construct()
    {
    }

    public static function parse (?\stdClass $entry): self|null
    {
        if (isset($entry)) {
            $data_temportal = DataTemporal::parse(ElasticsearchHelper::getValueArray($entry, 'data_temporal')) ?? null;
            if ($data_temportal) {
                $temporal = new self();
                $temporal->data_temportal = $data_temportal;
                return $temporal;
            }
        }
        return null;
    }
}
