<?php

namespace App\Interfaces;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface UserRepositoryInterface
{
    // Pagination جلب المستخدمين مع
    public function paginate(int $perPage = 10): LengthAwarePaginator;

    // جلب جميع المستخدمين
    public function getAll(): Collection;

    //ID البحث عن مستخدم بالـ
    public function findById(int $id): ?User;

    // البحث عن مستخدم بالإيميل
    public function findByEmail(string $email): ?User;

    // إنشاء مستخدم جديد
    public function create(array $data): User;

    // تحديث بيانات مستخدم
    public function update(User $user, array $data): bool;

    // حذف مستخدم
    public function delete(User $user): bool;
}
