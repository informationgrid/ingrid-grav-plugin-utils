<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Parsers;

use Grav\Plugin\InGridGravUtils\Hit\Models\Core\Contact;
use Grav\Plugin\InGridGravUtils\Hit\Models\Core\Keyword;
use Grav\Plugin\InGridGravUtils\Hit\Models\Core\Metadata;
use Grav\Plugin\InGridGravUtils\Hit\Models\Core\Reference;
use Grav\Plugin\InGridGravUtils\Hit\Models\Core\Spatial;
use Grav\Plugin\InGridGravUtils\Hit\Models\Core\Temporal;
use Grav\Plugin\InGridGravUtils\Hit\Models\Core\Exports;
use Grav\Plugin\InGridGravUtils\Hit\Models\Hit;
use Grav\Plugin\ElasticsearchHelper;

class HitParser
{

    public static function parseHits(\stdClass $esHit, string $lang): Hit
    {
        $id = ElasticsearchHelper::getValue($esHit, 'id');

        $hit = new Hit($id);
        $hit->schema = ElasticsearchHelper::getValue($esHit, '$schema');
        $hit->metadata = Metadata::parse(ElasticsearchHelper::getValue($esHit, 'metadata'));
        $hit->sort_uuid = ElasticsearchHelper::getValue($esHit, 'sort_uuid');
        $hit->title = ElasticsearchHelper::getValue($esHit, 'title');
        $hit->description = ElasticsearchHelper::getValue($esHit, 'description');
        $hit->language = ElasticsearchHelper::getValue($esHit, 'language');
        $hit->contacts = Contact::parse(ElasticsearchHelper::getValueArray($esHit, 'contacts'));
        $hit->spatials = Spatial::parse(ElasticsearchHelper::getValueArray($esHit, 'spatials'));
        $hit->crs = ElasticsearchHelper::getValueArray($esHit, 'crs');
        $hit->temporal = Temporal::parse(ElasticsearchHelper::getValue($esHit, 'temporal'));
        $hit->keywords = Keyword::parse(ElasticsearchHelper::getValueArray($esHit, 'keywords'));
        $hit->references = Reference::parse(ElasticsearchHelper::getValueArray($esHit, 'references'));
        $hit->fulltext = ElasticsearchHelper::getValueArray($esHit, 'fulltext');
        $hit->exports = Exports::parse(ElasticsearchHelper::getValue($esHit, 'exports'));
        $hit->tags = ElasticsearchHelper::getValueArray($esHit, 'tags');
        return $hit;
    }

}