<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\Spatial;

use Grav\Plugin\ElasticsearchHelper;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\Spatial\VerticalExtent\Unit;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\Spatial\VerticalExtent\VDatum;

class VerticalExtent
{
    public ?float               $minimum;
    public ?float               $maximum;
    public ?string              $unit;
    public ?string              $vdatum;

    public function __construct()
    {
    }

    public static function parse(?\stdClass $entry): self|null {
        if (isset($entry)) {
            $vertical_extent = new self();
            $vertical_extent->minimum = ElasticsearchHelper::getValue($entry, 'minimum') ?? null;
            $vertical_extent->maximum = ElasticsearchHelper::getValue($entry, 'maximum') ?? null;
            $vertical_extent->unit = ElasticsearchHelper::getValue($entry, 'unit');
            $vertical_extent->vdatum = ElasticsearchHelper::getValue($entry, 'vdatum');
            return $vertical_extent;
        }
        return null;
    }
}