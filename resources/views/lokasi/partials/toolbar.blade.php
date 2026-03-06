<div class="card shadow-sm border-0 mb-4">
    <div class="card-body py-3">
        <div class="row align-items-center g-3">
            <div class="col-md-6">
                @can('manage lokasi')
                    <x-tombol-tambah 
                        label="Tambah Lokasi" 
                        href="{{ route('lokasi.create') }}" 
                        class="btn btn-primary btn-lg px-4 rounded-pill shadow-sm" />
                @endcan
            </div>

            <div class="col-md-6">
                <div class="position-relative">
                    <x-form-search 
                        placeholder="Cari nama lokasi..." 
                        class="form-control form-control-lg border-0 bg-light rounded-pill ps-5 shadow-sm" />
                    <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                </div>
            </div>
        </div>
    </div>
</div>