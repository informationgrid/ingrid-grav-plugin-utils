<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Opendata;

use Grav\Plugin\ElasticsearchHelper;
use Grav\Plugin\InGridGravUtils\Hit\Models\Core\Temporal;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\TemporalMetadata;

class TemporalOpendata extends TemporalMetadata {

    public ?string $accrual_periodicity;
    public ?string $accrual_periodicity_ref_uri;

    public function __construct(
    )
    {
    }

    public static function parse (?\stdClass $entry): Temporal|null
    {
        if (isset($entry)) {
            $temporal = parent::parse($entry);
            $temporalOpendata = new self();
            $temporalOpendata->data_temportal = $temporal->data_temportal ?? null;
            $temporalOpendata->status = $temporal->status ?? null;
            $temporalOpendata->status_ref_uri = $temporal->status_ref_uri ?? null;
            $temporalOpendata->maintenance_frequency = $temporal->maintenance_frequency ?? null;
            $temporalOpendata->maintenance_frequency_ref_uri = $temporal->maintenance_frequency_ref_uri ?? null;
            $temporalOpendata->user_defined_maintenance_frequency_in_sec = $temporal->user_defined_maintenance_frequency_in_sec ?? null;
            $temporalOpendata->accrual_periodicity = ElasticsearchHelper::getValue($entry, 'accrual_periodicity') ?? null;
            $temporalOpendata->accrual_periodicity_ref_uri = ElasticsearchHelper::getValue($entry, 'accrual_periodicity_ref_uri') ?? null;
            return $temporalOpendata;
        }
        return null;
    }
}
