<?php

namespace App\Console\Commands;

use App\Models\ContactMessage;
use Illuminate\Console\Command;

class ListContactsCommand extends Command
{
    protected $signature = 'contacts:list {--limit=25 : Maximum number of contact submissions to display}';

    protected $description = 'Display recent KtsTechAi contact page messages stored in the database';

    public function handle(): int
    {
        $limit = max(1, min(100, (int) $this->option('limit')));

        $contacts = ContactMessage::query()
            ->latest('id')
            ->limit($limit)
            ->get(['id', 'full_name', 'mobile', 'email', 'enquiry_type', 'course', 'preferred_contact_mode', 'status', 'created_at']);

        if ($contacts->isEmpty()) {
            $this->info('No contact messages recorded yet.');

            return self::SUCCESS;
        }

        $this->table(
            ['ID', 'Full Name', 'Mobile', 'Email', 'Enquiry Type', 'Program / Service', 'Contact Mode', 'Status', 'Submitted At'],
            $contacts->map(fn (ContactMessage $c) => [
                $c->id,
                $c->full_name,
                $c->mobile,
                $c->email ?? '-',
                $c->enquiry_type ?? '-',
                $c->course,
                $c->preferred_contact_mode ?? '-',
                $c->status,
                $c->created_at?->format('Y-m-d H:i:s'),
            ])->all()
        );

        return self::SUCCESS;
    }
}
