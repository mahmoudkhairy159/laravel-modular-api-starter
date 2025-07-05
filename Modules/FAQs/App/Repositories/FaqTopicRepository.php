<?php

namespace Modules\FAQs\App\Repositories;

use App\Traits\SoftDeletableTrait;
use Illuminate\Support\Facades\DB;
use Modules\FAQs\App\Models\FaqTopic;
use Prettus\Repository\Eloquent\BaseRepository;

class FaqTopicRepository extends BaseRepository
{
    use SoftDeletableTrait;
    public $retrievedData = [
        'faq_topics.id',
        'status',
        'updated_at',
        'created_at',
    ];
    public function model()
    {
        return FaqTopic::class;
    }

    /***************************************** Retrieving For Admins **************************************/
    public function getAll()
    {
        return $this->model
            ->select($this->retrievedData)
            ->filter(request()->all())
            ->orderBy('created_at', 'desc');
    }
    /*****************************************End Retrieving For Admins **************************************/
    /***************************************** Retrieving For Users **************************************/

    public function getAllActive($locale)
    {
        return DB::table('faq_topics')
            ->select([
                'faq_topics.id',
                'faq_topics.status',
                'faq_topics.created_at',
                'faq_topics.updated_at',
                'faq_topic_translations.name',
                'faq_topic_translations.slug',
                'faq_topic_translations.locale',
            ])
            ->where('status', FaqTopic::STATUS_ACTIVE)
            ->join('faq_topic_translations', function ($join) use ($locale) {
                $join->on('faq_topic_translations.topic_id', '=', 'faq_topics.id')
                    ->where('faq_topic_translations.locale', '=', $locale);
            })
            ->orderBy('faq_topics.created_at', 'asc');
    }
    /*****************************************End Retrieving For Users **************************************/






}
