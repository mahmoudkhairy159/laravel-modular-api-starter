<?php

namespace Modules\FAQs\App\Models;

use Astrotomic\Translatable\Translatable;
use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\FAQs\App\Filters\FaqFilter;

class Faq extends Model implements TranslatableContract
{
    use HasFactory, Filterable, SoftDeletes, Translatable;

       protected $table = 'faqs';


    // Attributes that are translatable
    public $translatedAttributes = ['question', 'answer'];

    // Mass assignable attributes
    protected $fillable = [
        'topic_id',
        'created_by',
        'updated_by',
        'status',
    ];

    // Constants

    // Status
    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE = 1;
/************************************* Query Scopes **********************************************/

    /**
     * Scope a query to only include active faqs.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    /************************************* End Query Scopes ******************************************/

    // Filtering

    /**
     * Provide the model filter.
     *
     */
    public function modelFilter()
    {
        return $this->provideFilter(FaqFilter::class);
    }

    // Relationships

    /**
     * Get the topic associated with the FAQ.
     */
    public function topic()
    {
        return $this->belongsTo(FaqTopic::class, 'topic_id');
    }
}
