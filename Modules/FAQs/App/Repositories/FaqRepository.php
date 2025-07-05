<?php

namespace Modules\FAQs\App\Repositories;

use App\Traits\SoftDeletableTrait;
use App\Types\CacheKeysType;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Modules\FAQs\App\Models\Faq;
use Prettus\Repository\Eloquent\BaseRepository;

class FaqRepository extends BaseRepository
{
    use SoftDeletableTrait;
    public $retrievedData = [
        'id',
        'topic_id',
        'status',
        'updated_at',
        'created_at',
    ];
    public function model()
    {
        return Faq::class;
    }
    /*****************************************Retrieving For Admins **************************************/
    public function getAll()
    {
        return $this->model
            ->select($this->retrievedData)
            ->with([
                'topic' => function ($query) {
                    $query->select('id')->withTranslation();
                }
            ])
            ->filter(request()->all())
            ->orderBy('created_at', 'desc');
    }
    public function getFaqsByTopicId($topic_id)
    {
        return $this->model
            ->select($this->retrievedData)
            ->with([
                'topic' => function ($query) {
                    $query->select('id')->withTranslation();
                }
            ])
            ->where('topic_id', $topic_id)
            ->filter(request()->all())
            ->orderBy('created_at', 'desc');
    }
    /*****************************************End Retrieving For Admins **************************************/
    /*****************************************Retrieving For Users **************************************/
    public function getCachedActiveFaqsByTopicId($topic_id)
    {
        return Cache::remember(CacheKeysType::faqsCacheKey($topic_id), now()->addDays(5), function () use ($topic_id) {
            return $this->getActiveFaqsByTopicId($topic_id);
        });
    }

    public function getActiveFaqsByTopicId($topic_id)
    {
        return $this->model
            ->select($this->retrievedData)
            ->with([
                'topic' => function ($query) {
                    $query->select('id')->withTranslation();
                }
            ])
            ->where('topic_id', $topic_id)
            ->active()
            ->filter(request()->all())
            ->orderBy('created_at', 'desc')->get();
    }
    /*****************************************End Retrieving For Users **************************************/



    public function restore($id)
    {
        try {
            DB::beginTransaction();
            $model = $this->model->withTrashed()->findOrFail($id);
            $restored = $model->restore();
            DB::commit();
            return $model;
        } catch (\Throwable $th) {
            DB::rollBack();
            return false;
        }
    }




}
