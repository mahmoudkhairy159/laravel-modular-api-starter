<?php

namespace Modules\FAQs\App\Filters;

use EloquentFilter\ModelFilter;

class FaqFilter extends ModelFilter
{

    public function search($search)
    {
        return $this->where(function ($q) use ($search) {
            return $q->whereTranslationLike('question', "%$search%")->orWhereTranslationLike('answer', 'LIKE', "%$search%");
        });
    }

}
