<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'order_id' => $this->order_id,
            'payment_method' => $this->payment_method,
            'payment_intent_id' => $this->payment_intent_id,
            'status' => $this->status,
            'amount' => $this->amount,
            'currency' => $this->currency,
            'metadata' => $this->metadata,
            'paid_at' => $this->paid_at,
            'failed_at' => $this->failed_at,
            'failure_reason' => $this->failure_reason,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
