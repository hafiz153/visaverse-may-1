<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;

class GenerateMigrationCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mm';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate a new database migration interactively for creating or updating a table.';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $type = $this->choice(
            'What type of migration do you want to create?',
            ['Create a new table', 'Update an existing table'],
            0
        );

        $tableName = $this->ask('What is the name of the database table? (e.g., posts, products)');

        if (!$tableName) {
            $this->error('The table name is required.');
            return Command::FAILURE;
        }

        if ($type === 'Create a new table') {
            $migrationName = 'create_' . Str::snake($tableName) . '_table';
            $this->info("Generating a 'create' migration for the '{$tableName}' table.");
            Artisan::call('make:migration', [
                'name' => $migrationName,
                '--create' => $tableName,
            ]);
        } else { // 'Update an existing table'
            $description = $this->ask('Briefly describe the change (e.g., add_user_id_to_posts_table)');
            if (!$description) {
                $this->error('The description is required for an update migration.');
                return Command::FAILURE;
            }
            $migrationName = Str::snake($description);
            $this->info("Generating an 'update' migration for the '{$tableName}' table.");
            Artisan::call('make:migration', [
                'name' => $migrationName,
                '--table' => $tableName,
            ]);
        }

        $this->info('---');
        $this->info(Artisan::output());
        $this->info("Migration generated successfully!");

        return Command::SUCCESS;
    }
}