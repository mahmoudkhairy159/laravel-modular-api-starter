<?php

namespace Modules\FAQs\App\Transformers\Api\FaqTopic;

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

        ];
    }
}
