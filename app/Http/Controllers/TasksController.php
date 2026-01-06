<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task; // Tambah import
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
        Task::create($validated);

        return redirect()->route('tasks.index')->with('success', 'Task berhasil ditambahkan!');
    }
}
