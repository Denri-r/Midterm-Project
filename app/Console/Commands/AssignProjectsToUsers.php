<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Project;
use Illuminate\Console\Command;

class AssignProjectsToUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'projects:assign-to-users';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Assign existing projects without user_id to the first user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $firstUser = User::first();
        
        if (!$firstUser) {
            $this->error('No users found. Please create a user first.');
            return 1;
        }
        
        $projectsWithoutUser = Project::whereNull('user_id')->get();
        
        if ($projectsWithoutUser->isEmpty()) {
            $this->info('No projects without user assignment found.');
            return 0;
        }
        
        $count = $projectsWithoutUser->count();
        
        foreach ($projectsWithoutUser as $project) {
            $project->update(['user_id' => $firstUser->id]);
        }
        
        $this->info("Assigned {$count} projects to {$firstUser->name} ({$firstUser->email})");
        return 0;
    }
}
