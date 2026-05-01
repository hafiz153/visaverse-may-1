<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class ExportDatabase extends Command
{
    protected $signature = 'db:export {--path= : Custom export path}';
    protected $description = 'Export the MySQL database to a .sql file';

    // Windows and Unix mysqldump paths to check
    protected $mysqlDumpPaths = [
        'C:\xampp\mysql\bin\mysqldump.exe',
        'C:\wamp64\bin\mysql\mysql8.0.31\bin\mysqldump.exe',
        'C:\Program Files\MySQL\MySQL Server 8.0\bin\mysqldump.exe',
        '/usr/bin/mysqldump',
        '/usr/local/mysql/bin/mysqldump',
        '/opt/homebrew/bin/mysqldump'
    ];

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Find the mysqldump executable
     */
    protected function findMysqlDump(): ?string
    {
        // First check if mysqldump is in PATH
        $osPath = PHP_OS_FAMILY === 'Windows' ? 'mysqldump.exe' : 'mysqldump';
        exec("which {$osPath} 2>/dev/null", $output, $resultCode);
        if ($resultCode === 0 && !empty($output[0])) {
            return $output[0];
        }

        // Check known paths
        foreach ($this->mysqlDumpPaths as $path) {
            if (file_exists($path)) {
                return $path;
            }
        }

        return null;
    }

    /**
     * Execute the console command
     */
    public function handle()
    {
        // Find mysqldump executable
        $mysqldump = $this->findMysqlDump();
        
        if (!$mysqldump) {
            $this->error('mysqldump executable not found! Please ensure MySQL is installed and the path is correct.');
            return 1;
        }

        // Get database configuration
        $dbHost = config('database.connections.mysql.host');
        $dbName = config('database.connections.mysql.database');
        $dbUser = config('database.connections.mysql.username');
        $dbPass = config('database.connections.mysql.password');

        // Set up storage path
        $storagePath = $this->option('path') ?: storage_path('app/sql');
        
        // Create directory if it doesn't exist
        if (!File::exists($storagePath)) {
            File::makeDirectory($storagePath, 0755, true);
        }

        // Define the filename with a timestamp
        $fileName = "backup_" . date('Y_m_d_H_i_s') . ".sql";
        $filePath = $storagePath . DIRECTORY_SEPARATOR . $fileName;

        // Construct the mysqldump command with proper escaping
        if (PHP_OS_FAMILY === 'Windows') {
            // Windows version
            $command = "\"{$mysqldump}\" --user=\"{$dbUser}\" --password=\"{$dbPass}\" --host=\"{$dbHost}\" \"{$dbName}\" > \"{$filePath}\"";
        } else {
            // Unix version
            $command = sprintf('%s --user=%s --password=%s --host=%s %s > %s',
                escapeshellcmd($mysqldump),
                escapeshellarg($dbUser),
                escapeshellarg($dbPass),
                escapeshellarg($dbHost),
                escapeshellarg($dbName),
                escapeshellarg($filePath)
            );
        }

        // Execute the command
        $output = null;
        $resultCode = null;

        // Show progress
        $this->info('Starting database export...');
        $this->info('Using mysqldump from: ' . $mysqldump);
        
        exec($command, $output, $resultCode);

        // Check the result and give feedback
        if ($resultCode === 0 && File::exists($filePath) && File::size($filePath) > 0) {
            $this->info('Database export successful!');
            $this->info('File saved as: ' . $filePath);
            $this->info('File size: ' . round(File::size($filePath) / 1024 / 1024, 2) . ' MB');
        } else {
            $this->error('Database export failed!');
            $this->error('Command output: ' . implode("\n", $output));
            if (!File::exists($filePath)) {
                $this->error('Export file was not created.');
            } elseif (File::size($filePath) === 0) {
                $this->error('Export file is empty.');
            }
            return 1;
        }

        return 0;
    }
}