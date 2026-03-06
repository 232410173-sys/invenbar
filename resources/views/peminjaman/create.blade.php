<x-main-layout :titlePage="__('Tambah Peminjaman')">

    <x-notif-alert class="mt-4" />

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Form Tambah Peminjaman</h5>
            <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="card-body">
            <form action="{{ route('peminjaman.store') }}" method="POST">
                @csrf

                <!-- Pilih Barang -->
                <div class="mb-3">
                    <label for="barang_id" class="form-label">Pilih Barang</label>
                    <select name="barang_id" id="barang_id" class="form-select" required>
                        <option value="">-- Pilih Barang --</option>
                        @foreach ($barangs as $barang)
                            <option value="{{ $barang->id }}"
                                {{ old('barang_id') == $barang->id ? 'selected' : '' }}>
                                {{ $barang->nama_barang }} ({{ $barang->kategori->nama_kategori ?? 'Tanpa Kategori' }})
                            </option>
                        @endforeach
                    </select>
                    @error('barang_id')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Nama Peminjam -->
                <div class="mb-3">
                    <label for="nama_peminjam" class="form-label">Nama Peminjam</label>
                    <input type="text" name="nama_peminjam" id="nama_peminjam" class="form-control"
                        value="{{ old('nama_peminjam') }}" required>
                    @error('nama_peminjam')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Kelas -->
                <div class="mb-3">
                    <label for="kelas" class="form-label">Kelas</label>
                    <input type="text" name="kelas" id="kelas" class="form-control"
                        value="{{ old('kelas') }}" placeholder="Contoh: XII RPL 1">
                    @error('kelas')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Kontak -->
                <div class="mb-3">
                    <label for="kontak" class="form-label">Kontak</label>
                    <input type="text" name="kontak" id="kontak" class="form-control"
                        value="{{ old('kontak') }}" placeholder="Nomor HP / WhatsApp">
                    @error('kontak')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Tanggal Pinjam -->
                <div class="mb-3">
                    <label for="tanggal_pinjam" class="form-label">Tanggal Pinjam</label>
                    <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" class="form-control"
                        value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" required>
                    @error('tanggal_pinjam')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Keterangan -->
                <div class="mb-3">
                    <label for="keterangan" class="form-label">Keterangan</label>
                    <textarea name="keterangan" id="keterangan" rows="3" class="form-control"
                        placeholder="Contoh: Dipinjam untuk kegiatan praktikum">{{ old('keterangan') }}</textarea>
                    @error('keterangan')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Tombol Simpan -->
                <div class="text-end">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save"></i> Simpan Peminjaman
                    </button>
                </div>
            </form>
        </div>
    </div>

</x-main-layout>
