<?php


namespace Modules\Dashboard\App\Models;

use Illuminate\Database\Eloquent\Model;

class DashboardShortcut extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'icon',
        'route',
        'order',
    ];
}
