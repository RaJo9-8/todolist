@extends('layouts.app')
@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Dashboard</div>

                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success" role="alert">
                                {{ session('success') }}
                            </div>
                        @endif

                        <h4>Pending and In-Progress Tasks</h4>
                        @if($tasks->count() > 0)
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Status</th>
                                        <th>Deadline</th>
                                        <th>Notes</th>
                                        <th>Attachment</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($tasks as $task)
                                        <tr>
                                            <td>{{ $task->title }}</td>
                                            <td>
                                                @if($task->status == 'pending')
                                                    <span class="badge badge-warning">Pending</span>
                                                @elseif($task->status == 'in_progress')
                                                    <span class="badge badge-info">In Progress</span>
                                                @endif
                                            </td>
                                            <td>{{ $task->deadline ? \Carbon\Carbon::parse($task->deadline)->format('d M Y') : '-' }}</td>
                                            <td>{{ $task->notes }}</td>
                                            <td>
                                                @if($task->attachment_path)
                                                    <a href="{{ asset('storage/' . $task->attachment_path) }}" target="_blank">Download</a>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-warning">Edit</a>
                                                @if($task->status != 'completed')
                                                    <form action="{{ route('tasks.complete', $task) }}" method="POST" style="display:inline;">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="btn btn-sm btn-success">Complete</button>
                                                    </form>
                                                @endif
                                                <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <p>No pending or in-progress tasks.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>