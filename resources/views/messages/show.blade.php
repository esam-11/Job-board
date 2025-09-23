@extends('layouts.app')

@section('title', 'عرض المحادثة')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        message with {{ $otherUser->name }}
                    </div>
                    <div class="card-body">
                        @if($messages->count() > 0)
                            @foreach($messages as $message)
                                <div class="mb-3">
                                    <div
                                        class="d-flex {{ $message->sender_id == auth()->id() ? 'justify-content-end' : 'justify-content-start' }}">
                                        <div
                                            class="p-2 rounded {{ $message->sender_id == auth()->id() ? 'bg-success text-white' : 'bg-light' }}">
                                            <strong>{{ $message->sender->name }}:</strong>
                                            <span>{{ $message->message }}</span>
                                            <br>
                                            <small class="text-muted">{{ $message->created_at->format('Y-m-d H:i') }}</small>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="alert alert-info"> no messages yet</div>
                        @endif
                        <form method="POST" action="{{ route('messages.store', $otherUser->id) }}">
                            @csrf
                            <div class="mb-3">
                                <label for="message" class="form-label"> write new message</label>
                                <textarea name="message" id="message" class="form-control" rows="3" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">send</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection