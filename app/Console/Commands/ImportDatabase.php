<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class ImportDatabase extends Command
{
    protected $signature = 'db:import 
        {file? : Path to the .sql file to import}
        {--force : Force import without confirmation}
        {--list : List available backup files}';

    protected $description = 'Import a .sql file into the MySQL database';

    // Windows and Unix mysql paths to check
    protected $mysqlPaths = [
        'C:\xampp\mysql\bin\mysql.exe',
        'C:\wamp64\bin\mysql\mysql8.0.31\bin\mysql.exe',
        'C:\Program Files\MySQL\MySQL Server 8.0\bin\mysql.exe',
        '/usr/bin/mysql',
        '/usr/local/mysql/bin/mysql',
        '/opt/homebrew/bin/mysql'
    ];

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Find the mysql executable
     */
    protected function findMysql(): ?string
    {
        // First check if mysql is in PATH
        $osPath = PHP_OS_FAMILY === 'Windows' ? 'mysql.exe' : 'mysql';
        exec("which {$osPath} 2>/dev/null", $output, $resultCode);
        if ($resultCode === 0 && !empty($output[0])) {
            return $output[0];
        }

        // Check known paths
        foreach ($this->mysqlPaths as $path) {
            if (file_exists($path)) {
                return $path;
            }
        }

        return null;
    }

    /**
     * Get list of available backup files
     */
    protected function getBackupFiles(): array
    {
        $path = storage_path('app/sql');
        if (!File::exists($path)) {
            return [];
        }

        return collect(File::files($path))
            ->filter(function ($file) {
                return $file->getExtension() === 'sql';
            })
            ->map(function ($file) {
                return [
                    'name' => $file->getFilename(),
                    'path' => $file->getPathname(),
                    'size' => round($file->getSize() / 1024 / 1024, 2) . ' MB',
                    'modified' => date('Y-m-d H:i:s', $file->getMTime())
                ];
            })
            ->all();
    }

    /**
     * Execute the console command
     */
    public function handle()
    {
        // Check if we should just list the available backups
        if ($this->option('list')) {
            $files = $this->getBackupFiles();
            if (empty($files)) {
                $this->warn('No backup files found in ' . storage_path('app/sql'));
                return 1;
            }

            $this->table(
                ['Filename', 'Size', 'Modified'],
                collect($files)->map(fn($file) => [$file['name'], $file['size'], $file['modified']])
            );
            return 0;
        }

        // Find mysql executable
        $mysql = $this->findMysql();
        if (!$mysql) {
            $this->error('mysql executable not found! Please ensure MySQL is installed and the path is correct.');
            return 1;
        }

        // Get database configuration
        $dbHost = config('database.connections.mysql.host');
        $dbName = config('database.connections.mysql.database');
        $dbUser = config('database.connections.mysql.username');
        $dbPass = config('database.connections.mysql.password');

        // Get the file to import
        $filePath = $this->argument('file');
        if (!$filePath) {
            // If no file specified, list available backups and ask user to choose
            $files = $this->getBackupFiles();
            if (empty($files)) {
                $this->error('No backup files found in ' . storage_path('app/sql'));
                return 1;
            }

            $choices = collect($files)->pluck('name')->all();
            $selectedFile = $this->choice('Select a backup file to import:', $choices);
            $filePath = collect($files)->first(fn($file) => $file['name'] === $selectedFile)['path'];
        }

        // Verify file exists
        if (!File::exists($filePath)) {
            $this->error("File not found: {$filePath}");
            return 1;
        }

        // Confirm import unless --force is used
        if (!$this->option('force')) {
            if (!$this->confirm('This will overwrite your current database. Do you wish to continue?')) {
                $this->info('Import cancelled.');
                return 0;
            }
        }

        // Construct the mysql import command
        if (PHP_OS_FAMILY === 'Windows') {
            // Windows version
            $command = "\"{$mysql}\" --user=\"{$dbUser}\" --password=\"{$dbPass}\" --host=\"{$dbHost}\" \"{$dbName}\" < \"{$filePath}\"";
        } else {
            // Unix version
            $command = sprintf('%s --user=%s --password=%s --host=%s %s < %s',
                escapeshellcmd($mysql),
                escapeshellarg($dbUser),
                escapeshellarg($dbPass),
                escapeshellarg($dbHost),
                escapeshellarg($dbName),
                escapeshellarg($filePath)
            );
        }

        // Show progress
        $this->info('Starting database import...');
        $this->info('Using mysql from: ' . $mysql);
        $this->info('Importing file: ' . $filePath);

        // Execute the command
        $output = null;
        $resultCode = null;
        exec($command, $output, $resultCode);

        // Check the result and give feedback
        if ($resultCode === 0) {
            $this->info('Database import completed successfully!');
        } else {
            $this->error('Database import failed!');
            $this->error('Command output: ' . implode("\n", $output));
            return 1;
        }

        return 0;
    }
}