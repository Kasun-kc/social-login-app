@extends('layouts.app')

@section('title', 'Gmail Messages - Social Login App')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="fas fa-envelope text-success me-2"></i>
                    Gmail Messages
                </h4>
                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left me-1"></i>Back to Dashboard
                </a>
            </div>
            <div class="card-body">
                @if(count($messages) > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>From</th>
                                    <th>Subject</th>
                                    <th>Date</th>
                                    <th>Snippet</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($messages as $message)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                                    {{ strtoupper(substr($message['from'], 0, 1)) }}
                                                </div>
                                                <div>
                                                    <strong>{{ $message['from'] }}</strong>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <strong>{{ $message['subject'] ?: 'No Subject' }}</strong>
                                        </td>
                                        <td>
                                            @if($message['date'])
                                                {{ \Carbon\Carbon::parse($message['date'])->format('M j, Y g:i A') }}
                                            @else
                                                <span class="text-muted">Unknown</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($message['snippet'])
                                                <div class="text-truncate" style="max-width: 300px;" title="{{ $message['snippet'] }}">
                                                    {{ $message['snippet'] }}
                                                </div>
                                            @else
                                                <span class="text-muted">No preview available</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-inbox text-muted fa-3x mb-3"></i>
                        <h5 class="text-muted">No messages found</h5>
                        <p class="text-muted">No messages were found in your inbox.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection 