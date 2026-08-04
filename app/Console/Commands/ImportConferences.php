<?php

namespace App\Console\Commands;

use App\Models\Conference;
use App\Services\CallingAllPapers;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('cfps:import')]
#[Description('Import conferences from CallingAllPapers')]
class ImportConferences extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(CallingAllPapers $cfps): void
    {
        $conferences = $cfps->conferences()['cfps'];
        foreach ($conferences as $conference) {
            $this->importOrUpdateConference($conference);
        }
    }

    public function importOrUpdateConference(array $conference)
    {
        // dd($conference);
        $existingConference = Conference::firstOrNew(
            ['cfp_id' => $conference['_rel']['cfp_uri']],
            [
                'title' => $conference['name'],
                'location' => $conference['location'],
                'description' => $conference['description'],
                'url' => $conference['uri'],
                'start_date' => $conference['dateEventStart'],
                'end_date' => $conference['dateEventEnd'],
                'cfp_start_date' => $conference['dateCfpStart'],
                'cfp_end_date' => $conference['dateCfpEnd'],
            ]
        );
        $existingConference->save();

        $this->info("Imported conference: {$conference['name']}");
    }
}
