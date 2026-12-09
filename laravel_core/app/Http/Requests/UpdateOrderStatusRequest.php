<?php

namespace App\Http\Requests;

use App\Services\OrderStatusTransitionService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi pembaruan status pemenuhan tiket (fulfillment) oleh admin.
 * Hanya transisi fulfillment yang diizinkan; status pembayaran (paid/failed)
 * tidak boleh diubah melalui form ini (P0-3).
 */
class UpdateOrderStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'order_status' => ['required', Rule::in([
                OrderStatusTransitionService::FULFILLMENT_AWAITING_TICKET,
                OrderStatusTransitionService::FULFILLMENT_TICKET_UPLOADED,
                OrderStatusTransitionService::FULFILLMENT_COMPLETED,
                OrderStatusTransitionService::FULFILLMENT_CANCELLED,
            ])],
            'admin_notes'  => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'order_status.in' => 'Status pemenuhan yang dipilih tidak diperbolehkan melalui form admin.',
        ];
    }
}
