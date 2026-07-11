<?php

namespace App\Repositories;

use App\Interfaces\FolderRepositoryInterface;
use App\Models\Folder;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class FolderRepository implements FolderRepositoryInterface
{
    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return Folder::with(['parent', 'user'])
            ->latest()
            ->paginate($perPage);
    }

    public function getAll(): Collection
    {
        return Folder::with(['parent', 'user'])
            ->latest()
            ->get();
    }

    public function findById(int $id): ?Folder
    {
        return Folder::with(['parent', 'children', 'files', 'user'])
            ->find($id);
    }

    public function create(array $data): Folder
    {
        return Folder::create($data);
    }

    public function update(Folder $folder, array $data): bool
    {
        return $folder->update($data);
    }

    public function delete(Folder $folder): bool
    {
        return $folder->delete();
    }
}
