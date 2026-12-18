<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Core;

use Grav\Plugin\ElasticsearchHelper;
use Grav\Plugin\InGridGravUtils\Hit\Models\Core\Contact\Communication;
use stdClass;

class Contact
{

    public function __construct(
        public ?string                        $id,
        public ?string                        $role,
        public ?string                        $name,
        /** @var Communication[] $communications */
        public ?array                         $communications,
        public ?string                        $street,
        public ?string                        $code,
        public ?string                        $pocode,
        public ?string                        $pobox,
        public ?string                        $locality,
        public ?string                        $country,
        public ?string                        $administrative_area,
        public ?string                        $uuid,
    )
    {
    }

    public static function parse (array $entries): array
    {
        $array = [];
        foreach ($entries as $entry) {
            $id = ElasticsearchHelper::getValue($entry, 'id') ?? null;
            $role = ElasticsearchHelper::getValue($entry, 'role') ?? null;
            $name = ElasticsearchHelper::getValue($entry, 'name') ?? null;
            $communications = Communication::parse(ElasticsearchHelper::getValueArray($entry, 'communications'));
            $street = ElasticsearchHelper::getValue($entry, 'street') ?? null;
            $code = ElasticsearchHelper::getValue($entry, 'code') ?? null;
            $pocode = ElasticsearchHelper::getValue($entry, 'pocode') ?? null;
            $pobox = ElasticsearchHelper::getValue($entry, 'pobox') ?? null;
            $locality = ElasticsearchHelper::getValue($entry, 'locality') ?? null;
            $country = ElasticsearchHelper::getValue($entry, 'country') ?? null;
            $administrative_area = ElasticsearchHelper::getValue($entry, 'administrative_area') ?? null;
            $uuid = ElasticsearchHelper::getValue($entry, 'uuid') ?? null;
            $array[] = new self(
                $id,
                $role,
                $name,
                $communications,
                $street,
                $code,
                $pocode,
                $pobox,
                $locality,
                $country,
                $administrative_area,
                $uuid,
            );
        }
        return $array;
    }
}