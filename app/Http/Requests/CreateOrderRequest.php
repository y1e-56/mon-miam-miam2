<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateOrderRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            // When placing an order from the authenticated user's cart, the request
            // doesn't need to include user_id or items. Make them conditional.
            'user_id' => 'sometimes|integer|exists:users,id',
            'items' => 'sometimes|array|min:1',
            'items.*.menu_item_id' => 'required|integer|exists:menu_items,id',
            'items.*.quantity' => 'required|integer|min:1',
            'delivery' => 'nullable|boolean',
            'address' => 'nullable|string|max:255',
            'delivery_address' => 'nullable|string|max:255',
            'comment' => 'nullable|string|max:500',
            'use_points' => 'nullable|boolean',
            'points_discount' => 'nullable|numeric|min:0',
            'promo_code' => 'nullable|string|exists:promotions,code',
        ];
    }
}
