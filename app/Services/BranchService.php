<?php

namespace App\Services;

use App\Models\Branch;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BranchService
{
    public function validateBranch(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:255', 'unique:branches,code'],
            'address' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
        ])->validate();
    }

    public function createBranch(array $data): Branch
    {
        return DB::transaction(function () use ($data) {
            $validatedData = $this->validateBranch($data);

            return Branch::create($validatedData);
        });
    }

    public function updateBranch(int $id, array $data): Branch
    {
        if (empty($data)) {
            throw ValidationException::withMessages([
                'branch' => 'At least one field is required for update.',
            ]);
        }
        $branch = Branch::findOrFail($id);
        $validatedData = Validator::make($data, [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'code' => ['sometimes', 'required', 'string', 'max:255',
                Rule::unique('branches', 'code')->ignore($branch->id)
                ],
            'address' => ['sometimes', 'nullable', 'string'],
            'phone' => ['sometimes', 'nullable', 'string', 'max:255'],
        ])->validate();
        if (empty($validatedData)) {
            throw ValidationException::withMessages([
                'branch' => 'No valid fields provided for update.',
            ]);
        }
        $branch->update($validatedData);

        return $branch;
    }

    public function toggleBranchStatus(int $id): Branch
    {
        return DB::transaction(function () use ($id) {
            $branch = Branch::whereKey($id)->lockForUpdate()->firstOrFail();

            if ($branch->is_active) {
                $hasActiveWarehouses = $branch->warehouses()->where('is_active', true)->exists();
                $hasActiveCashboxes = $branch->cashboxes()->where('is_active', true)->exists();
                if ($hasActiveWarehouses || $hasActiveCashboxes) {
                    throw ValidationException::withMessages([
                        'branch' => 'Cannot deactivate branch while it has active warehouses or cashboxes.',
                    ]);
                }
            }
            $branch->is_active = ! $branch->is_active;
            $branch->save();

            return $branch;
        });
    }
}
