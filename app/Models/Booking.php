<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    const ROOMS = ['Аудитория', 'Коворкинг', 'Кинозал'];
    const PAYMENTS = ['Банковская карта', 'Банковский перевод'];
    const STATUSES = ['Новая', 'Мероприятие назначено', 'Мероприятие завершено'];

    protected $fillable = ['room', 'starts_at', 'payment', 'user_id'];
    protected $casts = ['starts_at' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
