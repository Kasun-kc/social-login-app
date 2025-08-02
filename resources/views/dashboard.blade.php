@extends('layouts.app')

@section('title', 'Dashboard - Social Login App')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">
                    <i class="fas fa-tachometer-alt me-2"></i>
                    Dashboard
                </h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 text-center">
                        <img src="{{ $user->avatar ?? 'https://via.placeholder.com/150' }}" 
                             alt="Profile Picture" class="rounded-circle mb-3" width="150" height="150">
                        <h5>{{ $user->name }}</h5>
                        <p class="text-muted">{{ $user->email }}</p>
                    </div>
                    <div class="col-md-9">
                        <h5>Welcome back, {{ $user->name }}!</h5>
                        <p class="text-muted">You can now access your Google services through the navigation menu above.</p>
                        
                        <div class="row mt-4">
                            <div class="col-md-4">
                                <div class="card border-primary h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-calendar text-primary fa-3x mb-3"></i>
                                        <h6>Calendar Events</h6>
                                        <p class="text-muted small">View your upcoming calendar events</p>
                                        <a href="{{ route('google.calendar') }}" class="btn btn-outline-primary btn-sm">
                                            View Calendar
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card border-success h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-envelope text-success fa-3x mb-3"></i>
                                        <h6>Gmail Messages</h6>
                                        <p class="text-muted small">Check your latest emails</p>
                                        <a href="{{ route('google.gmail') }}" class="btn btn-outline-success btn-sm">
                                            View Gmail
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card border-warning h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-tasks text-warning fa-3x mb-3"></i>
                                        <h6>Google Tasks</h6>
                                        <p class="text-muted small">Manage your to-do items</p>
                                        <a href="{{ route('google.tasks') }}" class="btn btn-outline-warning btn-sm">
                                            View Tasks
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
