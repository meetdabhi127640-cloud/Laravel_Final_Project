@extends('layouts.app')

@section('title', 'Notifications')
@section('page_title', 'System Notifications')
@section('breadcrumb', 'Activity & Updates')

@section('content')
<div class="row">
    <div class="col-lg-10 mx-auto">
        <div class="card card-custom">
            <div class="card-header-custom">
                <h5><i class="bi bi-bell-fill text-primary"></i> Notifications & Activity Alerts</h5>
                <div>
                    <form action="{{ route('notifications.readAll') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-custom">
                            <i class="bi bi-check2-all me-1"></i> Mark All as Read
                        </button>
                    </form>
                </div>
            </div>
            <div class="card-body-custom p-0">
                @if($notifications->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-bell-slash fs-1 d-block mb-3 text-secondary"></i>
                        <h6>No notifications yet</h6>
                        <p class="small mb-0">You're all caught up! Updates regarding appointments and prescriptions will appear here.</p>
                    </div>
                @else
                    <div class="list-group list-group-flush">
                        @foreach($notifications as $item)
                            <div class="list-group-item p-3 d-flex align-items-start gap-3 {{ !$item->is_read ? 'bg-light border-start border-primary border-4' : '' }}">
                                <div class="stat-icon-wrapper {{ !$item->is_read ? 'stat-icon-primary' : 'bg-light text-muted' }}" style="width: 44px; height: 44px; font-size: 1.25rem;">
                                    <i class="bi {{ !$item->is_read ? 'bi-bell-fill' : 'bi-bell' }}"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <h6 class="mb-1 fw-bold {{ !$item->is_read ? 'text-primary' : 'text-dark' }}">{{ $item->title }}</h6>
                                        <small class="text-muted">{{ $item->created_at->diffForHumans() }}</small>
                                    </div>
                                    <p class="mb-2 text-muted small">{{ $item->message }}</p>
                                    <div class="d-flex gap-2 align-items-center">
                                        @if($item->link)
                                            <a href="{{ $item->link }}" class="btn btn-sm btn-primary-custom py-1 px-2 small">
                                                <i class="bi bi-arrow-right me-1"></i> View Details
                                            </a>
                                        @endif
                                        @if(!$item->is_read)
                                            <form action="{{ route('notifications.read', $item->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-secondary py-1 px-2 small">
                                                    Mark Read
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="p-3 border-top text-muted small">
                        Showing all {{ $notifications->count() }} {{ Str::plural('notification', $notifications->count()) }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
