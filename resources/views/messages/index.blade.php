@extends('layouts.app')

@section('title', 'Messages')

@section('content')
    <div class="container py-5">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-4">Messages</h1>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                @if($conversations->count() > 0)
                    @foreach($conversations as $userId => $messages)
                        @php
                            $otherUser = $messages->first()->sender_id === auth()->id()
                                ? $messages->first()->receiver
                                : $messages->first()->sender;
                            $lastMessage = $messages->first();
                        @endphp
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <h6 class="mb-1">{{ $otherUser->name }}</h6>
                                        <p class="text-muted mb-1">{{ $lastMessage->message }}</p>
                                        <small class="text-muted">{{ $lastMessage->created_at->diffForHumans() }}</small>
                                    </div>
                                    <div class="col-md-4 text-end">
                                        <a href="{{ route('messages.show', $userId) }}" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-comment me-2"></i>View Conversation
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="alert alert-info">لا توجد محادثات بعد.</div>
                @endif
            </div>
        </div>
    </div>
@endsection