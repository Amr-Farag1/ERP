<?php

namespace App\Services;

use App\Models\Cashbox;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CashboxService
{
    public function validateCashbox(array $data)
    {
        return Validator::make($data, [
            'branch_id' => ['required', 'integer', 'exists:branches,id'],
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', Rule::unique('cashboxes', 'code'), 'max:255'],
            'opening_balance' => ['nullable', 'numeric', 'min:0'],
            'is_active' => ['boolean', 'sometimes'],
        ])->validate();
    }

    public function createCashbox(array $data)
    {
        return DB::transaction(function () use ($data) {
            $this->validateCashbox($data);
            $newCashbox = Cashbox::create([
                'branch_id' => $data['branch_id'],
                'name' => $data['name'],
                'code' => $data['code'],
                'opening_balance' => $data['opening_balance'] ?? 0,
                'current_balance' => $data['opening_balance'] ?? 0,
                'is_active' => $data['is_active'] ?? true,

            ]);

            return $newCashbox;
        });
    }

    public function validateCashboxUpdate(array $data, Cashbox $cashbox)
    {
        return Validator::make($data, [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'code' => ['sometimes', 'required', 'string', Rule::unique('cashboxes', 'code')->ignore($cashbox->id)],
        ])->validate();
    }

    public function updateCashbox(int $id, array $data)
    {
        if (empty($data)) {
            throw ValidationException::withMessages([
                'cashbox' => 'At least one field is required for update.',
            ]);
        }
        $cashbox = Cashbox::findOrFail($id);
        $validatedData = $this->validateCashboxUpdate($data, $cashbox);
        if (empty($validatedData)) {
            throw ValidationException::withMessages([
                'cashbox' => 'No valid fields provided for update.',
            ]);
        }
        $cashbox->update($validatedData);

        return $cashbox;
    }

    public function closeCashbox(Cashbox $cashbox)
    {
        return DB::transaction(function () use ($cashbox) {
            $cashbox = Cashbox::whereKey($cashbox->id)->lockForUpdate()->firstOrFail();
            if ($cashbox->is_active === false) {
                throw ValidationException::withMessages([
                    'cashbox_id' => 'Current cashbox is already inactive.',
                ]);
            }
            if ($cashbox->current_balance != 0) {
                throw ValidationException::withMessages([
                    'current_balance' => 'Cashbox balance must be zero before closing.',
                ]);
            }
            $cashbox->is_active = false;
            $cashbox->save();

            return $cashbox;
        });
    }

    public function activateCashbox(Cashbox $cashbox): Cashbox
    {
        return DB::transaction(function () use ($cashbox) {
            $cashbox = Cashbox::whereKey($cashbox->id)->lockForUpdate()->firstOrFail();
            if ($cashbox->is_active === true) {
                throw ValidationException::withMessages([
                    'cashbox_id' => 'Current cashbox is already active.',
                ]);
            }
            if ((float) $cashbox->current_balance != 0.0) {
                throw ValidationException::withMessages([
                    'current_balance' => 'Cashbox balance must be zero before activation.',
                ]);
            }
            $cashbox->is_active = true;
            $cashbox->save();

            return $cashbox;
        });
    }
}
