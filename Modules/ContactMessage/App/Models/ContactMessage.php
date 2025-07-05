<?php

namespace Modules\ContactMessage\App\Models;

use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\ContactMessage\App\Filters\ContactMessageFilter;

class ContactMessage extends Model
{
    use HasFactory,Filterable;

    protected $fillable = ['name','phone','email','message','seen','ip'];

    protected $table = "contact_messages";


    const STATUS_SEEN = 1;
    const STATUS_UNSEEN = 0;
    public function modelFilter()
    {
        return $this->provideFilter(ContactMessageFilter::class);
    }
}
