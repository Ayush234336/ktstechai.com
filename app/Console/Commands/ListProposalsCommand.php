<?php

namespace App\Console\Commands;

use App\Models\CampusProposal;
use Illuminate\Console\Command;

class ListProposalsCommand extends Command
{
    protected $signature = 'proposals:list {--limit=25 : Maximum number of campus proposals to display}';

    protected $description = 'Display recent Six Month Live Projects / Campus Training proposal submissions';

    public function handle(): int
    {
        $limit = max(1, min(100, (int) $this->option('limit')));

        $items = CampusProposal::query()
            ->latest('id')
            ->limit($limit)
            ->get(['id', 'full_name', 'mobile', 'email', 'college', 'program', 'student_count', 'created_at']);

        if ($items->isEmpty()) {
            $this->info('No campus proposals recorded yet.');

            return self::SUCCESS;
        }

        $this->table(
            ['ID', 'Full Name', 'Mobile', 'Email', 'College', 'Program', 'Students', 'Submitted At'],
            $items->map(fn (CampusProposal $p) => [
                $p->id,
                $p->full_name,
                $p->mobile,
                $p->email,
                $p->college,
                $p->program,
                $p->student_count ?? '-',
                $p->created_at?->format('Y-m-d H:i:s'),
            ])->all()
        );

        return self::SUCCESS;
    }
}
