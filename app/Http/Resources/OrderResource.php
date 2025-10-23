<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            ...parent::toArray($request),
            "order_date" => $this->order_date ? Carbon::parse($this->order_date)->format('Y-m-d') : null,
            'main_order_name' => $this->getMainOrderName(),
            'package_name' => $this->package->name ?? '',
        ];
    }

    protected function getMainOrderName(): string
    {
        $items = json_decode($this->json_items, true);

        if (!is_array($items)) {
            return '';
        }
        foreach ($items as $key => $value) {
            if (is_array($value) && isset($value['main_order_name'])) {
                return $value['main_order_name'] ?? '';
            } else if (strpos($key, 'main_order_name') !== false) {
                return $value ?? '';
            }
        }
        return '';
    }
}
