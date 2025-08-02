@extends('layouts.app')

@section('title', 'Welcome - Social Login App')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header text-center">
                <h1 class="mb-0">
                    <i class="fab fa-google text-primary me-2"></i>
                    Social Login App
                </h1>
            </div>
            <div class="card-body text-center">
                <h5 class="card-title mb-4">Welcome to the Google Integration App</h5>
                <p class="card-text mb-4">
                    This application allows you to login with your Google account and access your:
                </p>
                
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card border-primary">
                            <div class="card-body">
                                <i class="fas fa-calendar text-primary fa-2x mb-2"></i>
                                <h6>Calendar Events</h6>
                                <small class="text-muted">View your upcoming events</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-success">
                            <div class="card-body">
                                <i class="fas fa-envelope text-success fa-2x mb-2"></i>
                                <h6>Gmail Messages</h6>
                                <small class="text-muted">Check your inbox</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-warning">
                            <div class="card-body">
                                <i class="fas fa-tasks text-warning fa-2x mb-2"></i>
                                <h6>Google Tasks</h6>
                                <small class="text-muted">Manage your to-do items</small>
                            </div>
                        </div>
                    </div>
                </div>

                @guest
                    <a href="{{ route('google.login') }}" class="btn btn-google btn-lg">
                        <i class="fab fa-google me-2"></i>
                        Login with Google
                    </a>
                @else
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i>
                        You are logged in as <strong>{{ auth()->user()->name }}</strong>
                    </div>
                    <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-tachometer-alt me-2"></i>
                        Go to Dashboard
                    </a>
                @endguest
            </div>
        </div>
    </div>
</div>
@endsection
