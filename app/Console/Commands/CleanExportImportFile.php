<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use File;
use Illuminate\Console\Command;
use Storage;

class CleanExportImportFile extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'file:cleanup-export-import';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Xoá các file export/import đã hết hạn';

    private $expiredAt;

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Đang kiểm tra và xoá các file export/import cũ...');

        $now = Carbon::now();
        $this->expiredAt = $now->subDay();

        $this->deleteExportFiles();
        $this->deleteImportFiles();

        $this->info('Dọn dẹp hoàn tất!');
    }

    private function deleteExportFiles()
    {
        $this->info('Đang xóa các file import cũ...');

        $exportFiles = Storage::disk('public')->files('exports');
        foreach ($exportFiles as $file) {
            $fullPath = storage_path("app/public/$file");
            $this->deleteFile($fullPath);
        }

        $this->info('Đã xóa các file import cũ');
    }

    private function deleteImportFiles()
    {
        $this->info('Đang xóa các file export cũ...');

        $importFiles = Storage::files('imports');
        foreach ($importFiles as $file) {
            $fullPath = storage_path("app/$file");
            $this->deleteFile($fullPath);
        }

        $this->info('Đã xóa các file export cũ');
    }

    private function deleteFile($filePath)
    {
        if (File::exists($filePath) && File::lastModified($filePath) < $this->expiredAt->timestamp) {
            File::delete($filePath);
            $this->line("Đã xoá file: {$filePath}");
        }
    }
}
