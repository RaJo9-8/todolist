@extends('layouts.app')
@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Tambah Task</div>

                    <div class="card-body">
                        <form action="{{ route('tasks.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label for="title">Judul Tugas</label>
                                <input type="text" class="form-control" id="title" name="title" required>
                            </div>
                            <div class="form-group">
                                <label for="due_date">Deadline</label>
                                <input type="date" class="form-control" id="due_date" name="deadline">
                            </div>
                            <div class="form-group">
                                <label for="status">Status</label>
                                <select class="form-control" id="status" name="status">
                                    <option value="pending">Pending</option>
                                    <option value="in_progress">In Progress</option>
                                    <option value="completed">Completed</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="description">Deskripsi Tugas</label>
                                <textarea class="form-control" id="description" name="notes" rows="3"></textarea>
                            </div>
                            <div class="form-group">
                                <label for="attachment">Lampiran</label>
                                <input type="file" class="form-control-file" id="attachment" name="attachment">
                            </div>
                            <div class="form-group">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="enable_recurrence" name="enable_recurrence">
                                    <label class="form-check-label" for="enable_recurrence">
                                        Aktifkan Pengulangan
                                    </label>
                                </div>
                            </div>
                            <div id="recurrence_fields" style="display: none;">
                                <div class="form-group">
                                    <label for="repeat_type">Tipe Pengulangan</label>
                                    <select class="form-control" id="repeat_type" name="repeat_type">
                                        <option value="daily">Harian</option>
                                        <option value="weekly">Mingguan</option>
                                        <option value="monthly">Bulanan</option>
                                        <option value="yearly">Tahunan</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="repeat_interval">Interval Pengulangan</label>
                                    <input type="number" class="form-control" id="repeat_interval" name="repeat_interval" value="1" min="1">
                                </div>
                                <div class="form-group" id="repeat_time_group">
                                    <label for="repeat_time">Waktu Pengulangan (untuk Harian)</label>
                                    <input type="time" class="form-control" id="repeat_time" name="repeat_time">
                                </div>
                                <div class="form-group" id="repeat_day_group" style="display: none;">
                                    <label for="repeat_day">Hari Pengulangan (untuk Mingguan)</label>
                                    <select class="form-control" id="repeat_day" name="repeat_day">
                                        <option value="monday">Senin</option>
                                        <option value="tuesday">Selasa</option>
                                        <option value="wednesday">Rabu</option>
                                        <option value="thursday">Kamis</option>
                                        <option value="friday">Jumat</option>
                                        <option value="saturday">Sabtu</option>
                                        <option value="sunday">Minggu</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="start_date">Tanggal Mulai</label>
                                    <input type="date" class="form-control" id="start_date" name="start_date" required>
                                </div>
                                <div class="form-group">
                                    <label for="end_date">Tanggal Berakhir (opsional)</label>
                                    <input type="date" class="form-control" id="end_date" name="end_date">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">Simpan</button>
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