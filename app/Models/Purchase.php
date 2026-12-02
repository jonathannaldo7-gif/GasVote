<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['invoice_number', 'user_id', 'data_package_id', 'phone', 'quantity', 'unit_price', 'total_amount', 'bonus_votes', 'payment_method', 'payment_bank', 'payment_code', 'status', 'paid_at', 'expires_at'])]
class Purchase extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'integer',
            'total_amount' => 'integer',
            'bonus_votes' => 'integer',
            'paid_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<DataPackage, $this>
     */
    public function dataPackage(): BelongsTo
    {
        return $this->belongsTo(DataPackage::class);
    }

    /**
     * Format label waktu transaksi dalam zona waktu WIB.
     */
    public function formattedDatetime(): string
    {
        $timestamp = ($this->paid_at ?? $this->created_at ?? now())->timezone('Asia/Jakarta');

        $months = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        $monthLabel = $months[(int) $timestamp->format('n')] ?? $timestamp->format('M');

        return sprintf('%d %s %s · %s WIB', (int) $timestamp->format('j'), $monthLabel, $timestamp->format('Y'), $timestamp->format('H.i'));
    }
}
