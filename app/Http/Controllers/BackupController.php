<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

class BackupController extends Controller
{
    public function run()
    {
        try {

            set_time_limit(0);

            $database = env('DB_DATABASE');
            $username = env('DB_USERNAME');
            $password = env('DB_PASSWORD');

            // USB path
            $path = 'E:\\backup';

            // Check USB
            if (!file_exists('E:\\')) {
                return back()->with('error', 'USB not connected.');
            }

            // Create folder
            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }

            // Backup filename
            $filename = 'backup_' . date('Y-m-d_H-i-s') . '.sql';

            $fullPath = $path . '\\' . $filename;

            // mysqldump path
            $mysqldump = 'C:\\xampp\\mysql\\bin\\mysqldump.exe';

            // Command
            $command = "\"{$mysqldump}\" --user={$username}";

            if (!empty($password)) {
                $command .= " --password={$password}";
            }

            $command .= " {$database} > \"{$fullPath}\" 2>&1";

            // Execute
            exec($command, $output, $result);

            // Success
            if ($result === 0 && file_exists($fullPath) && filesize($fullPath) > 0) {

                return back()->with(
                    'success',
                    'Backup created successfully in USB.'
                );

            } else {

                return back()->with(
                    'error',
                    'Backup failed.'
                );
            }

        } catch (\Exception $e) {

            return back()->with(
                'error',
                $e->getMessage()
            );
        }
    }

public function restore()
{
    try {

        set_time_limit(0);

        $database = env('DB_DATABASE');
        $username = env('DB_USERNAME');
        $password = env('DB_PASSWORD');

        // Backup folder path
        $path = 'E:\\backup';

        // Check folder exists
        if (!file_exists($path)) {
            return back()->with('error', 'Backup folder not found.');
        }

        // Get latest backup file
        $files = glob($path . '\\*.sql');

        if (!$files || count($files) == 0) {
            return back()->with('error', 'No backup file found.');
        }

        // Latest file
        rsort($files);

        $latestBackup = $files[0];

        // mysql.exe path
        $mysql = 'C:\\xampp\\mysql\\bin\\mysql.exe';

        // Command
        $command = "\"{$mysql}\" --user={$username}";

        if (!empty($password)) {
            $command .= " --password={$password}";
        }

        $command .= " {$database} < \"{$latestBackup}\" 2>&1";

        // Execute restore
        exec($command, $output, $result);

        if ($result === 0) {

            return back()->with(
                'success',
                'Database restored successfully.'
            );

        } else {

            return back()->with(
                'error',
                'Restore failed.'
            );
        }

    } catch (\Exception $e) {

        return back()->with(
            'error',
            $e->getMessage()
        );
    }
}

}
