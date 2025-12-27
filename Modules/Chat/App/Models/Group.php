<?php

namespace Modules\Chat\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Chat\Database\factories\GroupFactory;

class Group extends Model
{
    use HasFactory;


    protected $fillable = ['name', 'path', 'active'];

    public function users()
    {
        return $this->morphedByMany(User::class, 'chatable');
    }

    public function chats()
    {
        return $this->morphToMany(Chat::class, 'chatable');
    }
}
