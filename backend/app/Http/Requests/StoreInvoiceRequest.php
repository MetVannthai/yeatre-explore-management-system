<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class StoreInvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['required', 'string', 'max:255'],
            'invoice_date' => ['required', 'date'],
            'trip_date' => ['required', 'date'],
            'items' => ['required', 'array', 'min:1', 'max:30'],
            'items.*.description' => ['required', 'string', 'max:2000'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:10000'],
            'items.*.unit_price' => [
                'required',
                'numeric',
                'decimal:0,2',
                'min:0.01',
                'max:9999999999.99',
            ],
            'discount_percent' => [
                'nullable',
                'numeric',
                'decimal:0,2',
                'between:0,100',
            ],
            'deposit' => [
                'required',
                'numeric',
                'decimal:0,2',
                'min:0',
                'max:9999999999.99',
            ],
            'notes' => ['nullable', 'string', 'max:10000'],
            'logo_image' => ['nullable', 'image', 'max:5120'],
            'khqr_image' => ['nullable', 'image', 'max:5120'],
            'khqr_crop_data' => ['nullable', 'string', 'max:7000000'],
            'seller_signature_image' => ['nullable', 'image', 'max:5120'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $cropData = $this->input('khqr_crop_data');
            if (! \is_string($cropData) || $cropData === '') {
                return;
            }

            if (! preg_match('/^data:image\/png;base64,([A-Za-z0-9+\/=]+)$/D', $cropData, $matches)) {
                $validator->errors()->add('khqr_crop_data', 'The KHQR crop data is invalid.');

                return;
            }

            $image = base64_decode($matches[1], true);
            $imageInfo = $image === false ? false : getimagesizefromstring($image);
            if ($imageInfo === false || ($imageInfo['mime'] ?? null) !== 'image/png') {
                $validator->errors()->add('khqr_crop_data', 'The KHQR crop must be a valid PNG image.');
            }
        });
    }

    public function attributes(): array
    {
        return [
            'customer_name' => 'customer name',
            'invoice_date' => 'invoice date',
            'trip_date' => 'trip date',
            'items.*.description' => 'item description',
            'items.*.qty' => 'quantity',
            'items.*.unit_price' => 'unit price',
            'discount_percent' => 'discount percentage',
            'deposit' => 'deposit',
            'logo_image' => 'company logo',
            'khqr_image' => 'KHQR image',
            'khqr_crop_data' => 'KHQR crop',
            'seller_signature_image' => 'seller signature',
        ];
    }
}
