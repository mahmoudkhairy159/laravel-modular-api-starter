<?php

namespace Modules\FAQs\App\Models;

use Astrotomic\Translatable\Translatable;
use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\FAQs\App\Filters\FaqTopicFilter;

class FaqTopic extends Model implements TranslatableContract
{
    use HasFactory, Filterable, Translatable, SoftDeletes;

      protected $table = 'faq_topics';


    // Attributes that are translatable
    public $translatedAttributes = ['name', 'slug'];

    // Foreign key for translation
    protected $translationForeignKey = 'topic_id';

    // Mass assignable attributes
    protected $fillable = [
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
        return $this->provideFilter(FaqTopicFilter::class);
    }

    // Relationships

    /**
     * Get the FAQs associated with the topic.
     */
    public function faqs()
    {
        return $this->hasMany(Faq::class, 'topic_id');
    }
}
