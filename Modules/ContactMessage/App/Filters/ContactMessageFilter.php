<?php

namespace Modules\ContactMessage\App\Filters;

use EloquentFilter\ModelFilter;

class ContactMessageFilter extends ModelFilter
{
    public function search($search)
    {
        return $this->where(function ($q) use ($search) {
            return $q->whereFullText(['name', 'email', 'phone'], "%$search%");

        });
    }


    public function name($name)
    {
        return $this->where(function ($q) use ($name) {
            return $q->where('name','LIKE', $name);
        });
    }

    public function email($email)
    {
        return $this->where(function ($q) use ($email) {
            return $q->whereTranslationLike('email','LIKE',"%$email%");
        });
    }
    public function phone($phone)
    {
        return $this->where(function ($q) use ($phone) {
            return $q->where('phone','LIKE',"%$phone%");
        });
    }
    public function message($message)
    {
        return $this->where(function ($q) use ($message) {
            return $q->where('message','LIKE',"%$message%");
        });
    }
    public function seen($seen)
    {
        return $this->where(function ($q) use ($seen) {
            return $q->where('seen',$seen);
        });
    }
}
