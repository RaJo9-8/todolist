<?php

namespace App\Console\Commands;

use App\Models\TaskRecurrence;
use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Console\Command;

class GenerateRecurringTasks extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tasks:generate-recurring';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate recurring tasks based on TaskRecurrence settings';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $now = Carbon::now();
        $recurrences = TaskRecurrence::with('task')->get();

        foreach ($recurrences as $recurrence) {
            $task = $recurrence->task;
            $startDate = Carbon::parse($recurrence->start_date);
            $endDate = $recurrence->end_date ? Carbon::parse($recurrence->end_date) : null;

            // Skip if not started or ended
            if ($now->lt($startDate) || ($endDate && $now->gt($endDate))) {
                continue;
            }

            $shouldCreate = false;

            if ($recurrence->repeat_type === 'daily') {
                if ($recurrence->repeat_time) {
                    $repeatTime = Carbon::createFromFormat('H:i', $recurrence->repeat_time);
                    $scheduledTime = $now->copy()->setTime($repeatTime->hour, $repeatTime->minute)->startOfMinute();
                    if ($now->gte($scheduledTime)) {
                        $shouldCreate = true;
                    }
                } else {
                    // Jika tidak ada waktu, buat setiap hari
                    $shouldCreate = true;
                }
            } elseif ($recurrence->repeat_type === 'weekly') {
                if ($recurrence->repeat_day && strtolower($now->format('l')) === $recurrence->repeat_day) {
                    $shouldCreate = true;
                }
            }
            // Add logic for monthly/yearly if needed

            if ($shouldCreate) {
                // Check if task already exists for today
                $existing = Task::where('title', $task->title)
                    ->where('user_id', $task->user_id)
                    ->whereDate('created_at', $now->toDateString())
                    ->exists();

                if (!$existing) {
                    Task::create([
                        'user_id' => $task->user_id,
                        'title' => $task->title,
                        'notes' => $task->notes,
                        'status' => 'pending',
                        'deadline' => $task->deadline,
                    ]);
                    $this->info("Created recurring task: {$task->title}");
                }
            }
        }

        $this->info('Recurring tasks generation completed.');
    }
}
