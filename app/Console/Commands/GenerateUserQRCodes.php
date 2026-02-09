<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class GenerateUserQRCodes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:generate-qr {--all : Generate for all users} {--user= : Generate for specific user ID}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate QR codes for users';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $userId = $this->option('user');
        $all = $this->option('all');

        if ($userId) {
            $users = User::where('id', $userId)->get();
        } elseif ($all) {
            $users = User::all();
        } else {
            $this->error('Please specify --all or --user=ID');
            return 1;
        }

        if ($users->isEmpty()) {
            $this->error('No users found');
            return 1;
        }

        $this->info("Generating QR codes for {$users->count()} user(s)...");
        $bar = $this->output->createProgressBar($users->count());

        foreach ($users as $user) {
            $result = $user->generateQRCode();
            if ($result['success']) {
                $this->line("\n✅ Generated QR for {$user->name} ({$user->email})");
            } else {
                $this->line("\n❌ Failed for {$user->name}: {$result['message']}");
            }
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info('QR code generation completed!');
        return 0;
    }
}
