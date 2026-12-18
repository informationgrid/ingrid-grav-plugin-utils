<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Metadata;

use Grav\Plugin\ElasticsearchHelper;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\DataQuality\Quality\Quality;

class SpatialResolutionScale
{
    public ?int                       $scale;
    public ?int                       $resolution_ground;
    public ?int                       $resolution_scan;

    public function __construct()
    {
    }

    public static function parse (?\stdClass $entry): self|null
    {
        if (isset($entry)) {
            $data_quality = new self();
            $data_quality->scale = ElasticsearchHelper::getValue($entry, 'scale');
            $data_quality->resolution_ground = ElasticsearchHelper::getValue($entry, 'resolution_ground');
            $data_quality->resolution_scan = ElasticsearchHelper::getValue($entry, 'resolution_scan');
            return $data_quality;
        }
        return null;
    }
}