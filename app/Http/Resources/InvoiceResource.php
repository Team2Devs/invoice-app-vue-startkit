<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InvoiceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */

    public static $wrap = null;

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'customer_id' => $this->customer_id,
            'number' => $this->number,
            'date' => $this->date,
            'due_date' => $this->due_date,
            'reference' => $this->reference,
            'sub_total' => $this->sub_total,
            'discount' => $this->discount,
            'note' => $this->note,
            'user_id' => $this->user_id,
            //Relationships
            'customer' => $this->customer ? [
                'id' => $this->customer->id,
                'name' => $this->customer->name,
            ] : null,
            'user' => $this->user ? [
                'id' => $this->user->id,
                'name' => $this->user->name,
            ] : null,
            'invoice_items' => $this->invoice_items->map(function ($item) {
                return [
                    'id' => $item->id,
                    'invoice_id' => $item->invoice_id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    //product relationship(if available)
                    'product' => $item->product ? [
                        'id' => $item->product->id,
                        'name' => $item->product->name,
                    ] : null,
                ];
            })
        ];
    }
}
