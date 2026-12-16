<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class PromoteUserToAdmin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:make-admin {email : Email tài khoản cần nâng phân quyền} {--revoke : Hạ quyền về khách hàng thay vì nâng lên Admin}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Nâng phân quyền tài khoản từ User/Customer lên Quản trị viên (Admin) hoặc hạ quyền';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $email = trim((string) $this->argument('email'));
        $user = User::where('email', $email)->first();

        if (! $user) {
            $this->error("Không tìm thấy tài khoản nào với email: {$email}");

            return self::FAILURE;
        }

        if ($this->option('revoke')) {
            if ($user->isAdmin() && User::where('role', User::ROLE_ADMIN)->count() <= 1) {
                $this->error('Không thể hạ quyền Quản trị viên duy nhất của hệ thống.');

                return self::FAILURE;
            }

            $user->update(['role' => User::ROLE_CUSTOMER]);
            $this->info("Đã chuyển tài khoản [{$user->email}] về Khách hàng (customer).");

            return self::SUCCESS;
        }

        $user->update(['role' => User::ROLE_ADMIN]);
        $this->info("Đã nâng phân quyền tài khoản [{$user->email}] lên Quản trị viên (admin) thành công!");

        return self::SUCCESS;
    }
}
