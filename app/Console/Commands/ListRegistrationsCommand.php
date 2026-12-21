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
                'graduation_qualification',
                'graduation_passout_year',
                'father_name',
                'status',
                'created_at',
            ]);

        if ($items->isEmpty()) {
            $this->info('No student registrations recorded yet.');

            return self::SUCCESS;
        }

        $this->table(
            ['ID', 'Full Name', 'Mobile', 'Email', 'Course', 'Qualification', 'Passout', 'Father Name', 'Status', 'Submitted At'],
            $items->map(fn (StudentRegistration $r) => [
                $r->id,
                $r->full_name,
                $r->mobile,
                $r->email,
                $r->course,
                $r->graduation_qualification ?: '-',
                $r->graduation_passout_year ?: '-',
                $r->father_name ?: '-',
                $r->status,
                $r->created_at?->format('Y-m-d H:i:s'),
            ])->all()
        );

        return self::SUCCESS;
    }
}
