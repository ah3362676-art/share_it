<?php

namespace App\Interfaces;

use App\Models\Folder;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface FolderRepositoryInterface
{
    public function paginate(int $perPage = 10): LengthAwarePaginator;

    public function getAll(): Collection;

    public function findById(int $id): ?Folder;

    public function create(array $data): Folder;

    public function update(Folder $folder, array $data): bool;

    public function delete(Folder $folder): bool;
}
