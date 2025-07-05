<?php

namespace Modules\FAQs\App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Area\Database\factories\StateTranslationFactory;

class FaqTranslation extends Model
{
    use HasFactory, Sluggable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['question', 'answer'];
      protected $table = 'faq_translations';

    public $timestamps = false;
    //slug
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['question', 'id'],
                'separator' => '-',
            ],
        ];
    }
    //slug
}
