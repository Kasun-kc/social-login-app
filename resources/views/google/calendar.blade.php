@extends('layouts.app')

@section('title', 'Google Calendar - Social Login App')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="fas fa-calendar text-primary me-2"></i>
                    Google Calendar Events
                </h4>
                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left me-1"></i>Back to Dashboard
                </a>
            </div>
            <div class="card-body">
                @if(count($events) > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Event</th>
                                    <th>Start Time</th>
                                    <th>End Time</th>
                                    <th>Location</th>
                                    <th>Description</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($events as $event)
                                    <tr>
                                        <td>
                                            <strong>{{ $event->getSummary() ?? 'No Title' }}</strong>
                                            @if($event->getAttendees())
                                                <br>
                                                <small class="text-muted">
                                                    Attendees: {{ count($event->getAttendees()) }}
                                                </small>
                                            @endif
                                        </td>
                                        <td>
                                            @if($event->getStart()->getDateTime())
                                                {{ \Carbon\Carbon::parse($event->getStart()->getDateTime())->format('M j, Y g:i A') }}
                                            @else
                                                {{ \Carbon\Carbon::parse($event->getStart()->getDate())->format('M j, Y') }}
                                            @endif
                                        </td>
                                        <td>
                                            @if($event->getEnd()->getDateTime())
                                                {{ \Carbon\Carbon::parse($event->getEnd()->getDateTime())->format('M j, Y g:i A') }}
                                            @else
                                                {{ \Carbon\Carbon::parse($event->getEnd()->getDate())->format('M j, Y') }}
                                            @endif
                                        </td>
                                        <td>
                                            @if($event->getLocation())
                                                <i class="fas fa-map-marker-alt text-danger me-1"></i>
                                                {{ $event->getLocation() }}
                                            @else
                                                <span class="text-muted">No location</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($event->getDescription())
                                                <div class="text-truncate" style="max-width: 200px;" title="{{ $event->getDescription() }}">
                                                    {{ Str::limit($event->getDescription(), 100) }}
                                                </div>
                                            @else
                                                <span class="text-muted">No description</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-calendar-times text-muted fa-3x mb-3"></i>
                        <h5 class="text-muted">No upcoming events found</h5>
                        <p class="text-muted">You don't have any upcoming calendar events.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection 