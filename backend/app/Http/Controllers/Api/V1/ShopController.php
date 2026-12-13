<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Shop;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The signed-in user's own shop. */
class ShopController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $shop = $request->user()->shop;
        abort_unless($shop, 404, 'You have no shop yet.');

        return response()->json(['shop' => $shop]);
    }

    public function store(Request $request): JsonResponse
    {
        abort_if($request->user()->shop()->exists(), 409, 'You already have a shop.');

        $data = $request->validate($this->rules(true));

        $shop = new Shop($data);
        $shop->user()->associate($request->user());
        $shop->slug = Shop::uniqueSlug($data['name']);
        $shop->save();

        return response()->json(['shop' => $shop], 201);
    }

    public function update(Request $request): JsonResponse
    {
        $shop = $request->user()->shop;
        abort_unless($shop, 404, 'You have no shop yet.');
        abort_if($shop->status === 'suspended', 403, 'This shop is suspended.');

        $shop->fill($request->validate($this->rules(false)));

        // A new name or new payout details must be checked again.
        $needsReview = $shop->status === 'rejected'
            || $shop->isDirty(['name', 'bank_code', 'account_name'])
            || ($request->filled('account_number') && $request->input('account_number') !== $shop->getOriginal('account_number'));

        if ($needsReview) {
            $shop->status = 'pending';
            $shop->rejection_reason = null;
            $shop->chapa_subaccount_id = null;
        }
        $shop->save();

        return response()->json(['shop' => $shop]);
    }

    private function rules(bool $creating): array
    {
        $required = $creating ? 'required' : 'sometimes';
        $locales = implode(',', array_keys(config('gabacloud.locales')));

        return [
            'name' => [$required, 'string', 'max:120'],
            'phone' => [$required, 'string', 'max:30'],
            'description' => ['nullable', "array:{$locales}"],
            'description.*' => ['nullable', 'string', 'max:2000'],
            'bank_code' => ['nullable', 'string', 'max:20'],
            'account_name' => ['nullable', 'string', 'max:150'],
            'account_number' => ['nullable', 'string', 'max:40'],
        ];
    }
}
