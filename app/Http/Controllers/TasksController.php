<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task; // Tambah import
use App\Models\TaskRecurrence; // Tambah import
use Illuminate\Support\Facades\Storage; // Untuk file upload

class TasksController extends Controller
{
     public function index()
    {
        $userId = auth()->id() ?? 1;
        $tasks = Task::where('user_id', $userId)
            ->whereIn('status', ['pending', 'in_progress'])
            ->orderBy('deadline')
            ->get();
        return view('layouts.index2', compact('tasks'));
    }

    public function tambah()
    {
        return view('tasks.tambah'); // View untuk menampilkan form tambah task
    }

    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'deadline' => 'nullable|date',
            'status' => 'required|in:pending,in_progress,completed',
            'notes' => 'nullable|string',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:2048', // Max 2MB
            'enable_recurrence' => 'nullable|boolean',
            'repeat_type' => 'nullable|in:daily,weekly,monthly,yearly',
            'repeat_interval' => 'nullable|integer|min:1',
            'repeat_time' => 'nullable|date_format:H:i',
            'repeat_day' => 'nullable|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after:start_date',
        ]);

        // Handle file upload jika ada
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $path = $file->store('attachments', 'public'); // Simpan ke storage/app/public/attachments
            $validated['attachment_path'] = $path; // Tambah ke data
        }

        // Set user_id (gunakan auth jika ada, atau default 1)
        $validated['user_id'] = auth()->id() ?? 1;

        // Simpan task ke database
        $task = Task::create($validated);

        // Jika recurrence enabled, simpan recurrence
        if ($request->enable_recurrence) {
            TaskRecurrence::create([
                'task_id' => $task->id,
                'repeat_type' => $request->repeat_type,
                'repeat_interval' => $request->repeat_interval ?? 1,
                'repeat_time' => $request->repeat_time,
                'repeat_day' => $request->repeat_day,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
            ]);
        }

        return redirect()->route('tasks.index')->with('success', 'Task berhasil ditambahkan!');
    }

    public function edit(Task $task)
    {
        $task->load('recurrence'); // Load recurrence relation
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'deadline' => 'nullable|date',
            'status' => 'required|in:pending,in_progress,completed',
            'notes' => 'nullable|string',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:2048',
            'enable_recurrence' => 'nullable|boolean',
            'repeat_type' => 'nullable|in:daily,weekly,monthly,yearly',
            'repeat_interval' => 'nullable|integer|min:1',
            'repeat_time' => 'nullable|date_format:H:i',
            'repeat_day' => 'nullable|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after:start_date',
        ]);

        if ($request->hasFile('attachment')) {
            // Hapus file lama jika ada
            if ($task->attachment_path) {
                Storage::disk('public')->delete($task->attachment_path);
            }
            $path = $request->file('attachment')->store('attachments', 'public');
            $validated['attachment_path'] = $path;
        }

        $task->update($validated);

        // Handle recurrence
        if ($request->enable_recurrence) {
            $recurrenceData = [
                'repeat_type' => $request->repeat_type,
                'repeat_interval' => $request->repeat_interval ?? 1,
                'repeat_time' => $request->repeat_time,
                'repeat_day' => $request->repeat_day,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
            ];
            $task->recurrence()->updateOrCreate([], $recurrenceData);
        } else {
            $task->recurrence()->delete();
        }

        return redirect()->route('tasks.index')->with('success', 'Task berhasil diupdate!');
    }

    public function complete(Task $task)
    {
        $task->update(['status' => 'completed']);
        return redirect()->route('tasks.index')->with('success', 'Task ditandai selesai!');
    }

    public function completed()
    {
        $userId = auth()->id() ?? 1;
        $tasks = Task::where('user_id', $userId)
            ->where('status', 'completed')
            ->orderBy('deadline')
            ->get();
        return view('tasks.completed', compact('tasks'));
    }

    public function destroy(Task $task)
    {
        if ($task->attachment_path) {
            Storage::disk('public')->delete($task->attachment_path);
        }
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Task berhasil dihapus!');
    }
}
