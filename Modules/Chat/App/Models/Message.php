<?php

namespace Modules\Chat\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Chat\Database\factories\MessageFactory;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'chat_id',
        'from_id',
        'from_type',
        'text',
        'time'
    ];

    public function chat()
    {
        return $this->belongsTo(Chat::class);
    }

    public function from()
    {
        return $this->morphTo();
    }
}
