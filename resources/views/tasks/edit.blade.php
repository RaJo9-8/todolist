@extends('layouts.app')
@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Edit Task</div>

                    <div class="card-body">
                        <form action="{{ route('tasks.update', $task) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="form-group">
                                <label for="title">Judul Tugas</label>
                                <input type="text" class="form-control" id="title" name="title" value="{{ $task->title }}" required>
                            </div>
                            <div class="form-group">
                                <label for="deadline">Deadline</label>
                                <input type="date" class="form-control" id="deadline" name="deadline" value="{{ $task->deadline ? $task->deadline->format('Y-m-d') : '' }}">
                            </div>
                            <div class="form-group">
                                <label for="status">Status</label>
                                <select class="form-control" id="status" name="status">
                                    <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="in_progress" {{ $task->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="notes">Deskripsi Tugas</label>
                                <textarea class="form-control" id="notes" name="notes" rows="3">{{ $task->notes }}</textarea>
                            </div>
                            <div class="form-group">
                                <label for="attachment">Lampiran (biarkan kosong jika tidak ingin ganti)</label>
                                <input type="file" class="form-control-file" id="attachment" name="attachment">
                                @if($task->attachment_path)
                                    <small>Current: <a href="{{ asset('storage/' . $task->attachment_path) }}" target="_blank">Download</a></small>
                                @endif
                            </div>
                            <div class="form-group">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="enable_recurrence" name="enable_recurrence" {{ $task->recurrence ? 'checked' : '' }}>
                                    <label class="form-check-label" for="enable_recurrence">
                                        Enable Recurrence
                                    </label>
                                </div>
                            </div>
                            <div id="recurrence_fields" style="{{ $task->recurrence ? 'display: block;' : 'display: none;' }}">
                                <div class="form-group">
                                    <label for="repeat_type">Repeat Type</label>
                                    <select class="form-control" id="repeat_type" name="repeat_type">
                                        <option value="daily" {{ $task->recurrence && $task->recurrence->repeat_type == 'daily' ? 'selected' : '' }}>Daily</option>
                                        <option value="weekly" {{ $task->recurrence && $task->recurrence->repeat_type == 'weekly' ? 'selected' : '' }}>Weekly</option>
                                        <option value="monthly" {{ $task->recurrence && $task->recurrence->repeat_type == 'monthly' ? 'selected' : '' }}>Monthly</option>
                                        <option value="yearly" {{ $task->recurrence && $task->recurrence->repeat_type == 'yearly' ? 'selected' : '' }}>Yearly</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="repeat_interval">Repeat Interval</label>
                                    <input type="number" class="form-control" id="repeat_interval" name="repeat_interval" value="{{ $task->recurrence ? $task->recurrence->repeat_interval : 1 }}" min="1">
                                </div>
                                <div class="form-group" id="repeat_time_group" style="{{ $task->recurrence && $task->recurrence->repeat_type == 'daily' ? 'display: block;' : 'display: none;' }}">
                                    <label for="repeat_time">Repeat Time (for Daily)</label>
                                    <input type="time" class="form-control" id="repeat_time" name="repeat_time" value="{{ $task->recurrence ? $task->recurrence->repeat_time->format('H:i') : '' }}">
                                </div>
                                <div class="form-group" id="repeat_day_group" style="{{ $task->recurrence && $task->recurrence->repeat_type == 'weekly' ? 'display: block;' : 'display: none;' }}">
                                    <label for="repeat_day">Repeat Day (for Weekly)</label>
                                    <select class="form-control" id="repeat_day" name="repeat_day">
                                        <option value="monday" {{ $task->recurrence && $task->recurrence->repeat_day == 'monday' ? 'selected' : '' }}>Monday</option>
                                        <option value="tuesday" {{ $task->recurrence && $task->recurrence->repeat_day == 'tuesday' ? 'selected' : '' }}>Tuesday</option>
                                        <option value="wednesday" {{ $task->recurrence && $task->recurrence->repeat_day == 'wednesday' ? 'selected' : '' }}>Wednesday</option>
                                        <option value="thursday" {{ $task->recurrence && $task->recurrence->repeat_day == 'thursday' ? 'selected' : '' }}>Thursday</option>
                                        <option value="friday" {{ $task->recurrence && $task->recurrence->repeat_day == 'friday' ? 'selected' : '' }}>Friday</option>
                                        <option value="saturday" {{ $task->recurrence && $task->recurrence->repeat_day == 'saturday' ? 'selected' : '' }}>Saturday</option>
                                        <option value="sunday" {{ $task->recurrence && $task->recurrence->repeat_day == 'sunday' ? 'selected' : '' }}>Sunday</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="start_date">Start Date</label>
                                    <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $task->recurrence ? $task->recurrence->start_date->format('Y-m-d') : '' }}" required>
                                </div>
                                <div class="form-group">
                                    <label for="end_date">End Date (optional)</label>
                                    <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $task->recurrence ? $task->recurrence->end_date?->format('Y-m-d') : '' }}">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.getElementById('enable_recurrence').addEventListener('change', function() {
        const fields = document.getElementById('recurrence_fields');
        fields.style.display = this.checked ? 'block' : 'none';
    });

    document.getElementById('repeat_type').addEventListener('change', function() {
        const timeGroup = document.getElementById('repeat_time_group');
        const dayGroup = document.getElementById('repeat_day_group');
        if (this.value === 'daily') {
            timeGroup.style.display = 'block';
            dayGroup.style.display = 'none';
        } else if (this.value === 'weekly') {
            timeGroup.style.display = 'none';
            dayGroup.style.display = 'block';
        } else {
            timeGroup.style.display = 'none';
            dayGroup.style.display = 'none';
        }
    });
</script>
@endpush