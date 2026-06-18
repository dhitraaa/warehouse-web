<?php

namespace App\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;

class StoreUnitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $unit = $this->route('unit');
        $unitId = is_object($unit) ? $unit->id : $unit;

        return [
            'name'      => 'required|string|max:255|unique:units,name' . ($unitId ? ',' . $unitId : ''),
            'symbol'    => 'required|string|max:50|unique:units,symbol' . ($unitId ? ',' . $unitId : ''),
            'is_active' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'   => 'Nama satuan wajib diisi.',
            'name.unique'     => 'Nama satuan sudah digunakan.',
            'symbol.required' => 'Simbol satuan wajib diisi.',
            'symbol.unique'   => 'Simbol satuan sudah digunakan.',
        ];
    }
}
