<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    public const STATUSES = [
        'pending' => 'بانتظار التأكيد',
        'confirmed' => 'مؤكّد',
        'cancelled' => 'ملغي',
        'completed' => 'مكتمل',
    ];

    private const DURATION_MINUTES = 30;

    protected $fillable = ['patient_id', 'doctor_id', 'starts_at', 'status'];

    protected $casts = ['starts_at' => 'datetime', 'reminder_sent_at' => 'datetime'];

    public function scopeDueForReminder(Builder $query): Builder
    {
        $tomorrow = today()->addDay();

        return $query->where('status', 'confirmed')
            ->whereNull('reminder_sent_at')
            ->where('starts_at', '>=', $tomorrow)
            ->where('starts_at', '<', $tomorrow->copy()->addDay());
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public static function hasConflict(int $doctorId, CarbonInterface $start, ?int $exceptId = null): bool
    {
        $query = static::query()
            ->where('doctor_id', $doctorId)
            ->where('status', '!=', 'cancelled');

        if ($exceptId !== null) {
            $query->whereKeyNot($exceptId);
        }

        // Older SQLite rows may contain the "T" separator from datetime-local inputs.
        $connection = $query->getConnection();
        $column = $connection->getDriverName() === 'sqlite'
            ? $connection->raw('datetime(starts_at)')
            : 'starts_at';

        return $query
            ->where($column, '>', $start->copy()->subMinutes(self::DURATION_MINUTES))
            ->where($column, '<', $start->copy()->addMinutes(self::DURATION_MINUTES))
            ->exists();
    }
}
