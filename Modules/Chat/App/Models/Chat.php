<?php

namespace Modules\Chat\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Chat\Database\factories\ChatFactory;

class Chat extends Model
{
    use HasFactory;

    use HasFactory;

    protected $fillable = [
        'name',
        'type'  
    ];

    public function users()
    {
        return $this->morphedByMany(\Modules\Auth\App\Models\User::class, 'chatable');
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }
}
