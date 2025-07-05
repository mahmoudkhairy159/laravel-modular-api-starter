<?php

namespace Modules\FAQs\App\Filters;

use EloquentFilter\ModelFilter;

class FaqTopicFilter extends ModelFilter
{

    public function search($search)
    {
        return $this->where(function ($q) use ($search) {
            return $q->whereTranslationLike('name', "%$search%");
        });
    }
    public function status($status)
    {
        return $this->where(function ($q) use ($status) {
            return $q->where('status', $status);
        });
    }
}
