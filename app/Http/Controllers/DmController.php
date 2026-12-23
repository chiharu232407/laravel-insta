<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;

class DmController extends Controller
{
    private $user;
    private $message;

    public function __construct(User $user, Message $message)
    {
        $this->user = $user;
        $this->message = $message;
    }

    public function index()
    {
        $my_id = Auth::user()->id;

        $messages = $this->message
            ->where('sender_id', $my_id)
            ->orWhere('receiver_id', $my_id)
            ->latest()
            ->get();

        $partners = [];
        foreach ($messages as $message) {
            if ($message->sender_id === $my_id) {
                $partner = $message->receiver;
            } else {
                $partner = $message->sender;
            }
            $partners[$partner->id] = $partner;
        }

        $all_users = $this->user->where('id', '!=', $my_id)
            ->whereNotIn('id', array_keys($partners))
            ->get();

        return view('users.dm.index')
            ->with('partners', $partners)
            ->with('all_users', $all_users);
    }

    public function show($user_id)
    {
        $user = $this->user->findOrFail($user_id);
        $my_id = Auth::user()->id;

        $messages = $this->message
            ->where(function ($query) use ($my_id, $user_id) {
                $query->where('sender_id', $my_id)->where('receiver_id', $user_id);
            })
            ->orWhere(function ($query) use ($my_id, $user_id) {
                $query->where('sender_id', $user_id)->where('receiver_id', $my_id);
            })
            ->oldest()
            ->get();

        return view('users.dm.show')->with('user', $user)->with('messages', $messages);
    }

    public function messages($user_id)
    {
        $my_id = Auth::user()->id;

        $messages = $this->message
            ->where(function ($query) use ($my_id, $user_id) {
                $query->where('sender_id', $my_id)->where('receiver_id', $user_id);
            })
            ->orWhere(function ($query) use ($my_id, $user_id) {
                $query->where('sender_id', $user_id)->where('receiver_id', $my_id);
            })
            ->oldest()
            ->get();
        
        return view('users.dm.messages')->with('messages',$messages);
    }

    public function store(Request $request, $user_id)
    {
        $request->validate([
            'body' => 'required|max:1000'
        ]);

        $this->message->sender_id = Auth::user()->id;
        $this->message->receiver_id = $user_id;
        $this->message->body = $request->body;
        $this->message->save();

        return redirect()->route('dm.show', $user_id);
    }
}
