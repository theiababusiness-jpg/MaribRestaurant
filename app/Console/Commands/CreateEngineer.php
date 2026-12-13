<?php

namespace App\Console\Commands;

use App\Models\AdminUser;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateEngineer extends Command
{
    protected $signature = 'engineer:create
        {email? : البريد الإلكتروني لحساب المهندس}
        {--name= : اسم المهندس}
        {--password= : كلمة المرور (وإلا تُطلب تفاعليًّا أو من ENGINEER_PASSWORD)}';

    protected $description = 'إنشاء أو تحديث حساب المهندس (لوحة المهندس المنفصلة)';

    public function handle(): int
    {
        $email = $this->argument('email') ?: env('ENGINEER_EMAIL');
        if (! $email) {
            $email = $this->ask('البريد الإلكتروني للمهندس');
        }

        $password = $this->option('password') ?: env('ENGINEER_PASSWORD');
        if (! $password) {
            $password = $this->secret('كلمة مرور المهندس (إعادة كتابتها لتحديثها لاحقًا بنفس القيمة)');
        }

        if (! $email || ! $password) {
            $this->error('البريد وكلمة المرور مطلوبان.');

            return self::FAILURE;
        }

        $user = AdminUser::updateOrCreate(
            ['email' => $email],
            [
                'name' => $this->option('name') ?: 'المهندس',
                'password' => Hash::make($password),
                'is_engineer' => true,
            ]
        );

        $this->info("تم حفظ حساب المهندس: {$user->email}");

        return self::SUCCESS;
    }
}
