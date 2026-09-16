<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\InGrid;

use Grav\Plugin\ElasticsearchHelper;
use Grav\Plugin\InGridGravUtils\Hit\Models\Core\Temporal;
use Grav\Plugin\InGridGravUtils\Hit\Models\InGrid\Temporal\MaintenanceFrequency;
use Grav\Plugin\InGridGravUtils\Hit\Models\InGrid\Temporal\Status;

class TemporalInGrid extends Temporal {

    public function __construct(
    )
    {
    }

    public static function parse (?\stdClass $entry): Temporal|null
    {
        if (isset($entry)) {
            $temporal = parent::parse($entry);
            $temporalInGrid = new self();
            $temporalInGrid->data_temportal = $temporal->data_temportal ?? [];
            $temporalInGrid->status = Status::parse(ElasticsearchHelper::getValue($entry, 'status')) ?? null;
            $temporalInGrid->maintenance_frequency = MaintenanceFrequency::parse(ElasticsearchHelper::getValue($entry, 'maintenance_frequency')) ?? null;
            $temporalInGrid->maintenance_frequency_text = ElasticsearchHelper::getValue($entry, 'maintenance_frequency_text') ?? null;
            return $temporalInGrid;
        }
        return null;
    }
}
