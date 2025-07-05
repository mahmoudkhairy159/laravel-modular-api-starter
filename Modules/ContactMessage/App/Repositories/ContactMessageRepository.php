<?php

namespace Modules\ContactMessage\App\Repositories;

use Illuminate\Support\Facades\DB;
use Modules\ContactMessage\App\Models\ContactMessage;
use Prettus\Repository\Eloquent\BaseRepository;

class ContactMessageRepository extends BaseRepository
{
    public function model()
    {
        return ContactMessage::class;
    }
    public function getAll()
    {
        return $this->model
            ->filter(request()->all())
            ->orderBy('created_at', 'desc');
    }
    public function getOneById($id)
    {
        try {
            DB::beginTransaction();
            $message = $this->model->findOrFail($id);
            if ($message->seen == ContactMessage::STATUS_UNSEEN) {
                $message->update(['seen' => ContactMessage::STATUS_SEEN]);
            }
            DB::commit();
            return $message;
        } catch (\Throwable $th) {
            DB::rollBack();
            return false;
        }
    }
}