<div class="card shadow-sm border-0">
    <div class="card-header bg-gradient bg-primary text-white py-3">
        <h5 class="mb-0 fw-semibold">
            <i class="bi bi-geo-alt-fill me-2"></i>Daftar Lokasi
        </h5>
    </div>
    
    <div class="card-body p-0">
        <x-table-list class="table table-hover mb-0">
            <x-slot name="header">
                <thead class="table-light">
                    <tr>
                        <th class="py-3 ps-4 fw-semibold text-uppercase text-muted small">#</th>
                        <th class="py-3 fw-semibold text-uppercase text-muted small">
                            <i class="bi bi-building me-1"></i>Nama Lokasi
                        </th>
                        <th class="py-3 fw-semibold text-uppercase text-muted small text-center">
                            <i class="bi bi-box me-1"></i>Jumlah Barang
                        </th>
                        <th class="py-3 fw-semibold text-uppercase text-muted small">
                            <i class="bi bi-list-ul me-1"></i>Daftar Barang
                        </th>
                        @can('manage lokasi')
                            <th class="py-3 pe-4 fw-semibold text-uppercase text-muted small text-center">Aksi</th>
                        @endcan
                    </tr>
                </thead>
            </x-slot>

            @forelse ($lokasis as $index => $lokasi)
                <tr class="border-bottom">
                    <td class="ps-4 py-3 fw-semibold text-primary">
                        {{ $lokasis->firstItem() + $index }}
                    </td>
                    
                    <td class="py-3">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                                <i class="bi bi-geo-alt-fill text-primary"></i>
                            </div>
                            <div>
                                <span class="fw-semibold">{{ $lokasi->nama_lokasi }}</span>
                            </div>
                        </div>
                    </td>

                    <td class="py-3 text-center">
                        <span class="badge bg-{{ $lokasi->barang_count > 0 ? 'success' : 'secondary' }} rounded-pill px-3 py-2 fs-6">
                            {{ $lokasi->barang_count }}
                        </span>
                    </td>

                    <td class="py-3">
                        @if($lokasi->barang_count > 0)
                            <div class="accordion accordion-flush" id="accordion{{ $lokasi->id }}">
                                <div class="accordion-item border-0">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed p-0 bg-transparent border-0 shadow-none" 
                                                type="button" 
                                                data-bs-toggle="collapse" 
                                                data-bs-target="#collapse{{ $lokasi->id }}" 
                                                aria-expanded="false">
                                            <span class="badge bg-light text-dark rounded-pill px-3 py-2">
                                                <i class="bi bi-eye me-1"></i>Lihat {{ $lokasi->barang_count }} barang
                                            </span>
                                        </button>
                                    </h2>
                                    <div id="collapse{{ $lokasi->id }}" 
                                         class="accordion-collapse collapse" 
                                         data-bs-parent="#accordion{{ $lokasi->id }}">
                                        <div class="accordion-body p-0 mt-2">
                                            @foreach($lokasi->barang as $barang)
                                                <div class="d-flex align-items-center py-1 px-2 rounded mb-1 bg-light bg-opacity-50">
                                                    <i class="bi bi-box-seam me-2 text-muted"></i>
                                                    <small class="text-muted me-2">{{ $barang->kode_barang }}</small>
                                                    <small>{{ $barang->nama_barang }}</small>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="d-flex align-items-center text-muted">
                                <i class="bi bi-inbox me-2"></i>
                                <small>Tidak ada barang</small>
                            </div>
                        @endif
                    </td>

                    @can('manage lokasi')
                        <td class="py-3 pe-4">
                            <div class="d-flex justify-content-center gap-1">
                                <x-tombol-aksi 
                                    href="{{ route('lokasi.edit', $lokasi->id) }}" 
                                    type="edit" 
                                    class="btn btn-outline-warning btn-sm rounded-circle p-2" />
                                <x-tombol-aksi 
                                    href="{{ route('lokasi.destroy', $lokasi->id) }}" 
                                    type="delete" 
                                    class="btn btn-outline-danger btn-sm rounded-circle p-2" />
                            </div>
                        </td>
                    @endcan
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-5">
                        <div class="d-flex flex-column align-items-center justify-content-center">
                            <div class="bg-light rounded-circle p-4 mb-3">
                                <i class="bi bi-inbox display-4 text-muted"></i>
                            </div>
                            <h6 class="text-muted mb-2">Belum Ada Data Lokasi</h6>
                            <p class="text-muted mb-0 small">Data lokasi belum tersedia saat ini.</p>
                            @can('manage lokasi')
                                <div class="mt-3">
                                    <x-tombol-tambah 
                                        label="Tambah Lokasi Pertama" 
                                        href="{{ route('lokasi.create') }}" 
                                        class="btn btn-primary btn-sm rounded-pill" />
                                </div>
                            @endcan
                        </div>
                    </td>
                </tr>
            @endforelse
        </x-table-list>
    </div>
</div>