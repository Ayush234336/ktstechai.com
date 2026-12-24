<?php

namespace App\Console\Commands;

use App\Models\StudentRegistration;
use Illuminate\Console\Command;

class ListRegistrationsCommand extends Command
{
    protected $signature = 'registrations:list {--limit=25 : Maximum number of student registrations to display}';

    protected $description = 'Display recent Career Transformation student registrations';

    public function handle(): int
    {
        $limit = max(1, min(100, (int) $this->option('limit')));

        $items = StudentRegistration::query()
            ->latest('id')
            ->limit($limit)
            ->get([
                'id',
                'full_name',
                'mobile',
                'email',
                'course',
                'preferred_training_mode',
                'qualification',
                'current_status',
                'guardian_relationship',
                'status',
                'created_at',
            ]);

        if ($items->isEmpty()) {
            $this->info('No student registrations recorded yet.');

            return self::SUCCESS;
        }

        $this->table(
            ['ID', 'Full Name', 'Mobile', 'Email', 'Course', 'Mode', 'Qualification', 'Profile', 'Relationship', 'Status', 'Submitted At'],
            $items->map(fn (StudentRegistration $r) => [
                $r->id,
                $r->full_name,
                $r->mobile,
                $r->email,
                $r->course,
                $r->preferred_training_mode ?: '-',
                $r->qualification ?: '-',
                $r->current_status ?: '-',
                $r->guardian_relationship ?: '-',
                $r->status,
                $r->created_at?->format('Y-m-d H:i:s'),
            ])->all()
        );

        return self::SUCCESS;
    }
}
