<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\InGrid\Spatial;

use Grav\Plugin\ElasticsearchHelper;
use Grav\Plugin\InGridGravUtils\Hit\Models\InGrid\Spatial\VerticalExtent\Unit;
use Grav\Plugin\InGridGravUtils\Hit\Models\InGrid\Spatial\VerticalExtent\VDatum;

class VerticalExtent
{
    public ?float               $mininum;
    public ?float               $maximum;
    public ?Unit          $unit;
    public ?VDatum        $vdatum;

    public function __construct()
    {
    }

    public static function parse(?\stdClass $entry): self|null {
        if (isset($entry)) {
            $vertical_extent = new self();
            $vertical_extent->mininum = ElasticsearchHelper::getValue($entry, 'mininum') ?? null;
            $vertical_extent->maximum = ElasticsearchHelper::getValue($entry, 'maximum') ?? null;
            $vertical_extent->unit = Unit::parse(ElasticsearchHelper::getValue($entry, 'unit')) ?? null;
            $vertical_extent->vdatum = VDatum::parse(ElasticsearchHelper::getValue($entry, 'vdatum')) ?? null;
            return $vertical_extent;
        }
        return null;
    }
}