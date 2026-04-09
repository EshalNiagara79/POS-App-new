<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255|unique:products,name,' . $this->product->id,
            'sku' => 'required|string|max:255|unique:products,sku,' . $this->product->id,
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0|decimal:0,2',
            'cost' => 'nullable|numeric|min:0|decimal:0,2',
            'stock' => 'required|integer|min:0',
            'reorder_level' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori harus dipilih',
            'category_id.exists' => 'Kategori tidak ditemukan',
            'name.required' => 'Nama produk harus diisi',
            'name.unique' => 'Nama produk sudah ada',
            'name.max' => 'Nama produk maksimal 255 karakter',
            'sku.required' => 'SKU produk harus diisi',
            'sku.unique' => 'SKU produk sudah ada',
            'sku.max' => 'SKU maksimal 255 karakter',
            'price.required' => 'Harga harus diisi',
            'price.numeric' => 'Harga harus berupa angka',
            'price.min' => 'Harga minimal 0',
            'cost.numeric' => 'Biaya harus berupa angka',
            'cost.min' => 'Biaya minimal 0',
            'stock.required' => 'Stok harus diisi',
            'stock.integer' => 'Stok harus berupa angka bulat',
            'stock.min' => 'Stok minimal 0',
            'reorder_level.required' => 'Level pemesanan ulang harus diisi',
            'reorder_level.integer' => 'Level pemesanan ulang harus berupa angka bulat',
            'reorder_level.min' => 'Level pemesanan ulang minimal 0',
            'image.image' => 'File harus berupa gambar',
            'image.mimes' => 'Format gambar harus jpeg, png, jpg, atau gif',
            'image.max' => 'Ukuran gambar maksimal 2MB',
        ];
    }
}
