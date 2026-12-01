@extends('layouts.app')

@section('title', 'Edit Supplier')
@section('breadcrumb', 'Data Supplier / Edit')

@section('content')
<div class="max-w-3xl space-y-5">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit Supplier: {{ $supplier->name }}</h1>
            <p class="text-sm text-gray-500 mt-0.5">Perbarui informasi supplier {{ $supplier->code }}</p>
        </div>
        <a href="{{ route('suppliers.index') }}" class="px-3.5 py-2 border border-gray-300 rounded-md text-sm text-gray-700 bg-white hover:bg-gray-50">
            &larr; Kembali
        </a>
    </div>

    <form action="{{ route('suppliers.update', $supplier) }}" method="POST" class="bg-white rounded-lg border border-gray-200 p-6 space-y-4">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kode Supplier *</label>
                <input type="text" name="code" value="{{ old('code', $supplier->code) }}" required class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Supplier *</label>
                <input type="text" name="name" value="{{ old('name', $supplier->name) }}" required class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kota / Wilayah *</label>
                <input type="text" name="city" value="{{ old('city', $supplier->city) }}" required class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Provinsi</label>
                <input type="text" name="province" value="{{ old('province', $supplier->province) }}" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon (Hanya Angka)</label>
                <input type="text" name="phone" value="{{ old('phone', preg_replace('/[^0-9]/', '', $supplier->phone ?? '')) }}" inputmode="numeric" pattern="[0-9]*"
                       oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                       placeholder="081234567890"
                       class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $supplier->email) }}" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kontak</label>
                <input type="text" name="contact_person" value="{{ old('contact_person', $supplier->contact_person) }}" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status Supplier *</label>
                    <select name="status" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm bg-white">
                        <option value="kandidat" {{ old('status', $supplier->status) === 'kandidat' ? 'selected' : '' }}>Kandidat</option>
                        <option value="aktual" {{ old('status', $supplier->status) === 'aktual' ? 'selected' : '' }}>Aktual</option>
                        <option value="tidak_aktif" {{ old('status', $supplier->status) === 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Verifikasi *</label>
                    <select name="verification_status" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm bg-white">
                        <option value="belum_diverifikasi" {{ old('verification_status', $supplier->verification_status) === 'belum_diverifikasi' ? 'selected' : '' }}>Belum diverifikasi</option>
                        <option value="terverifikasi" {{ old('verification_status', $supplier->verification_status) === 'terverifikasi' ? 'selected' : '' }}>Terverifikasi</option>
                    </select>
                </div>
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap</label>
            <textarea name="address" rows="2" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">{{ old('address', $supplier->address) }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
            <textarea name="notes" rows="2" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">{{ old('notes', $supplier->notes) }}</textarea>
        </div>

        <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('suppliers.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-sm text-gray-700 hover:bg-gray-50">Batal</a>
            <button type="submit" class="px-5 py-2 bg-[#0D8B8D] hover:bg-[#09696B] text-white rounded-md text-sm font-medium">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
