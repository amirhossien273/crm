<?php

namespace Modules\Chat\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Chat\App\Http\Requests\StoreChatRequest;
use Modules\Chat\App\Http\Requests\StoreMessageRequest;
use Modules\Chat\App\Models\Chat;
use Modules\Chat\App\Models\Message;
use Morilog\Jalali\Jalalian;

class ChatController extends Controller
{
    public function index()
    {
        return view('chat::index');
    }

    public function list()
    {
        $userId = auth()->id();

        $chats = Chat::whereHas('users', function($q) use ($userId) {
            $q->where('chatable_id', $userId)
            ->where('chatable_type', \Modules\Auth\App\Models\User::class);
        })
        ->with(['messages' => function($q){
            $q->latest()->first();
        }, 'users'])
        ->get();

        return response()->json($chats);
    }

    public function store(StoreChatRequest $request)
    {
        $chat = Chat::create([
            'name' => $request->name,
            'type' => $request->type
        ]);

        $chat->users()->attach(array_merge([$request->user()->id], $request->user_ids));

        return response()->json($chat->load('users'));
    }

    public function show($chatId)
    {
        $chat = Chat::with(['messages.from'])->findOrFail($chatId);

        $chat->messages->transform(function ($message) {
            $message->time = Jalalian::fromCarbon($message->created_at)->format('Y/m/d H:i');
            return $message;
        });

        return response()->json($chat);
    }

    public function sendMessage(StoreMessageRequest $request, $chatId)
    {
        $chat = Chat::findOrFail($chatId);

        if(!$chat->users->contains(auth()->id())) {
            return response()->json(['error' => 'Access denied'], 403);
        }

        $message = Message::create([
            'chat_id' => $chat->id,
            'from_id' => auth()->id(),
            'from_type' => \Modules\Auth\App\Models\User::class,
            'text' => $request->text,
            'time' => now()
        ]);

        return response()->json($message->load('from'));
    }
}
