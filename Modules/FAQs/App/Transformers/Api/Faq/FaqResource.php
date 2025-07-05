<?php

namespace Modules\FAQs\App\Transformers\Api\Faq;

use Illuminate\Http\Resources\Json\JsonResource;

class FaqResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'topic_id' => $this->topic_id,
            'topic' => $this->topic?$this->topic->name:null,
            "question" => $this->question,
            "answer" => $this->answer,

        ];
    }
}
