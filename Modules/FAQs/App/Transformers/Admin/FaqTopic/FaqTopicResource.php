<?php

namespace Modules\FAQs\App\Transformers\Admin\FaqTopic;

use Illuminate\Http\Resources\Json\JsonResource;

class FaqTopicResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            "name" => $this->name,
            "status" => $this->status,
            'updated_at' => $this->updated_at,
            'created_at' => $this->created_at,
            'translations' => $this->getTranslationsArray()
        ];
    }
}
