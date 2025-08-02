@extends('layouts.app')

@section('title', 'Google Tasks - Social Login App')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="fas fa-tasks text-warning me-2"></i>
                    Google Tasks
                </h4>
                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left me-1"></i>Back to Dashboard
                </a>
            </div>
            <div class="card-body">
                @if(count($allTasks) > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Task</th>
                                    <th>List</th>
                                    <th>Due Date</th>
                                    <th>Status</th>
                                    <th>Notes</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($allTasks as $task)
                                    <tr class="{{ $task['completed'] ? 'table-secondary' : '' }}">
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($task['completed'])
                                                    <i class="fas fa-check-circle text-success me-2"></i>
                                                    <span class="text-decoration-line-through">{{ $task['title'] }}</span>
                                                @else
                                                    <i class="fas fa-circle text-muted me-2"></i>
                                                    <strong>{{ $task['title'] }}</strong>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $task['list_title'] }}</span>
                                        </td>
                                        <td>
                                            @if($task['due'])
                                                @php
                                                    $dueDate = \Carbon\Carbon::parse($task['due']);
                                                    $isOverdue = $dueDate->isPast() && !$task['completed'];
                                                @endphp
                                                <span class="{{ $isOverdue ? 'text-danger' : '' }}">
                                                    {{ $dueDate->format('M j, Y') }}
                                                    @if($isOverdue)
                                                        <i class="fas fa-exclamation-triangle text-danger ms-1"></i>
                                                    @endif
                                                </span>
                                            @else
                                                <span class="text-muted">No due date</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($task['completed'])
                                                <span class="badge bg-success">Completed</span>
                                            @else
                                                <span class="badge bg-warning">Pending</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($task['notes'])
                                                <div class="text-truncate" style="max-width: 200px;" title="{{ $task['notes'] }}">
                                                    {{ Str::limit($task['notes'], 100) }}
                                                </div>
                                            @else
                                                <span class="text-muted">No notes</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-clipboard-list text-muted fa-3x mb-3"></i>
                        <h5 class="text-muted">No tasks found</h5>
                        <p class="text-muted">No tasks were found in your Google Tasks.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection 