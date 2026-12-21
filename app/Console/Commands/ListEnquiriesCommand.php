<?php

namespace App\Console\Commands;

use App\Models\Enquiry;
use Illuminate\Console\Command;

class ListEnquiriesCommand extends Command
{
    protected $signature = 'enquiries:list {--limit=25 : Maximum number of enquiries to display}';

    protected $description = 'Display recent KtsTechAi enquiries stored in the database';

    public function handle(): int
    {
        $limit = max(1, min(100, (int) $this->option('limit')));

        $enquiries = Enquiry::query()
            ->latest('id')
            ->limit($limit)
            ->get(['id', 'full_name', 'mobile', 'email', 'qualification', 'course', 'source', 'status', 'created_at']);

        if ($enquiries->isEmpty()) {
            $this->info('No enquiries recorded yet.');

            return self::SUCCESS;
        }

        $this->table(
            ['ID', 'Full Name', 'Mobile', 'Email', 'Qualification', 'Course', 'Source', 'Status', 'Submitted At'],
            $enquiries->map(fn (Enquiry $e) => [
                $e->id,
                $e->full_name,
                $e->mobile,
                $e->email ?? '-',
                $e->qualification ?? '-',
                $e->course,
                $e->source,
                $e->status,
                $e->created_at?->format('Y-m-d H:i:s'),
            ])->all()
        );

        return self::SUCCESS;
    }
}
