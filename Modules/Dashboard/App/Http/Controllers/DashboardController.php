<?php

// Modules/Dashboard/App/Http/Controllers/DashboardController.php

namespace Modules\Dashboard\App\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Modules\Dashboard\App\Models\DashboardShortcut;
use Modules\Task\App\Models\TaskAssignee;

class DashboardController extends Controller
{
    public function index()
    {
        // گرفتن آخرین 6 تسک اختصاص داده شده به کاربر جاری
        $tasks = TaskAssignee::with('task.assignees.user', 'task.assignees.assignedBy') // eager load assignees + user + assignedBy
        ->where('user_id', auth()->id())
            ->whereHas('task', fn($q) => $q->whereIn('status', ['pending', 'in_progress']))
            ->latest('assigned_at')
            ->take(6)
            ->get()
            ->pluck('task'); // فقط مدل Task‌ها

        $shortcuts = auth()->user()
            ->shortcuts()
            ->orderBy('order')
            ->get();

        return view('dashboard::index', compact('tasks', 'shortcuts'));
    }


    public function updateShortcutOrder(Request $request)
    {
        foreach ($request->order as $index => $id) {
            DashboardShortcut::where('id', $id)
                ->where('user_id', auth()->id())
                ->update(['order' => $index]);
        }

        return response()->json(['success' => true]);
    }
}
