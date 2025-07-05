<?php

namespace Modules\FAQs\App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FaqTopicTranslation extends Model
{
    use HasFactory,Sluggable;

    protected $fillable = ['name','slug'];
    protected $table = 'faq_topic_translations';

    public $timestamps = false;

    //slug
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['name', 'id'],
                'separator' => '-',
            ],
        ];
    }
    //slug
}
