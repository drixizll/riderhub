<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'type' => ['required', 'in:ride,delivery'],
            'pickup_address' => ['required', 'string', 'max:255'],
            'pickup_lat' => ['required', 'numeric', 'between:-90,90'],
            'pickup_lng' => ['required', 'numeric', 'between:-180,180'],
            'dropoff_address' => ['required', 'string', 'max:255'],
            'dropoff_lat' => ['required', 'numeric', 'between:-90,90'],
            'dropoff_lng' => ['required', 'numeric', 'between:-180,180'],
            'item_description' => ['nullable', 'required_if:type,delivery', 'string', 'max:255'],
            'recipient_name' => ['nullable', 'string', 'max:100'],
            'recipient_phone' => ['nullable', 'string', 'regex:/^\+?[0-9]{10,13}$/'],
            'payment_method' => ['required', 'in:cash,online'],
            'promo_code' => ['nullable', 'string', 'max:40'],
            'scheduled_at' => ['nullable', 'date', 'after:now'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'recipient_phone.regex' => 'Recipient contact number must contain numbers only (10–13 digits, e.g. 09171234567).',
        ];
    }

    /**
     * Reject bookings whose pickup and drop-off pins are (almost) the same point.
     */
    public function after(): array
    {
        return [
            function (\Illuminate\Validation\Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $lat1 = deg2rad((float) $this->input('pickup_lat'));
                $lat2 = deg2rad((float) $this->input('dropoff_lat'));
                $deltaLat = $lat2 - $lat1;
                $deltaLng = deg2rad((float) $this->input('dropoff_lng') - (float) $this->input('pickup_lng'));
                $a = sin($deltaLat / 2) ** 2 + cos($lat1) * cos($lat2) * sin($deltaLng / 2) ** 2;
                $distanceKm = 6371 * 2 * atan2(sqrt($a), sqrt(1 - $a));

                if ($distanceKm < 0.05) {
                    $validator->errors()->add('dropoff_address', 'Pickup and drop-off must be at least 50 meters apart. Adjust the pins on the map.');
                }

                $pickupAddr = strtolower(trim((string) $this->input('pickup_address', '')));
                $dropoffAddr = strtolower(trim((string) $this->input('dropoff_address', '')));
                if ($pickupAddr !== '' && $pickupAddr === $dropoffAddr) {
                    $validator->errors()->add('dropoff_address', 'Drop-off address cannot be the same as your pickup address.');
                }

                $code = strtoupper(trim((string) $this->input('promo_code', '')));
                if ($code !== '') {
                    $promos = config('riderhub.promos', []);
                    if (! isset($promos[$code])) {
                        $validator->errors()->add('promo_code', "Promo code {$code} is invalid or expired.");
                    } else {
                        $alreadyUsed = \App\Models\Booking::withTrashed()
                            ->where('customer_id', auth()->id())
                            ->where('promo_code', $code)
                            ->where('status', '!=', 'cancelled')
                            ->exists();

                        if ($alreadyUsed) {
                            $validator->errors()->add('promo_code', "You have already redeemed promo code {$code}. Each promo code can only be used once per account.");
                        }
                    }
                }
            },
        ];
    }
}
