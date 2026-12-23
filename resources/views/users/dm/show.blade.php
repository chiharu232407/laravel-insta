@extends('layouts.app')

@section('content')
    <h1>{{ $user->name }}</h1>

    <div id="chat-box" class="overflow-auto" style="height: 60vh;">
        @include('users.dm.messages')
    </div>

    <form action="{{ route('dm.store', $user->id) }}" method="post" class="d-flex gap-2 mt-5">
        @csrf
        <input type="text" name="body" class="form-control rounded-pill" placeholder="Message...">
        <button type="submit" class="btn btn-success rounded-pill px-4">Send</button>
    </form>

    <script>
        const chatBox = document.getElementById('chat-box');
        chatBox.scrollTop = chatBox.scrollHeight;

        async function loadMessages() {
            const response = await fetch("{{ route('dm.messages',$user->id) }}");

            
            if(response.ok){
                const isAtBottom = chatBox.scrollHeight - chatBox.scrollTop - chatBox.clientHeight < 50

                chatBox.innerHTML = await response.text();

                if(isAtBottom){
                    chatBox.scrollTop = chatBox.scrollHeight;
                }
            }   
        }

        setInterval(loadMessages, 3000);
    </script>
@endsection
