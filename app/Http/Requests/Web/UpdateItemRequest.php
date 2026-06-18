<?php

namespace App\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;

class UpdateItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $item = $this->route('item');
        $itemId = is_object($item) ? $item->id : $item;

        return [
            'code'          => 'required|string|max:50|unique:items,code,' . $itemId,
            'name'          => 'required|string|max:255',
            'category_id'   => 'required|exists:categories,id',
            'unit_id'       => 'required|exists:units,id',
            'minimum_stock' => 'required|integer|min:0',
            'description'   => 'nullable|string',
            'is_active'     => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'code.required'          => 'Kode barang wajib diisi.',
            'code.unique'            => 'Kode barang sudah digunakan.',
            'name.required'          => 'Nama barang wajib diisi.',
            'category_id.required'   => 'Kategori wajib dipilih.',
            'category_id.exists'     => 'Kategori tidak valid.',
            'unit_id.required'       => 'Satuan wajib dipilih.',
            'unit_id.exists'         => 'Satuan tidak valid.',
            'minimum_stock.required' => 'Minimum stok wajib diisi.',
            'minimum_stock.integer'  => 'Minimum stok harus berupa angka.',
            'minimum_stock.min'      => 'Minimum stok tidak boleh kurang dari 0.',
        ];
    }
}
