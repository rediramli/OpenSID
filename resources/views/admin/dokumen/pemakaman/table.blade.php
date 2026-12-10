<div class="box box-info">
    <div class="box-header with-border">
        @php
            $listCetakUnduh = [
                ['url' => 'pemakaman/dialog_cetak/buku/cetak', 'judul' => 'Cetak Buku Pokok Pemakaman', 'icon' => 'fa fa-print', 'modal' => true],
                ['url' => 'pemakaman/dialog_cetak/buku/unduh', 'judul' => 'Unduh Buku Pokok Pemakaman', 'icon' => 'fa fa-download', 'modal' => true],
                ['url' => 'pemakaman/dialog_cetak/pelaporan/cetak', 'judul' => 'Cetak Pelaporan Kematian', 'icon' => 'fa fa-print', 'modal' => true],
                ['url' => 'pemakaman/dialog_cetak/pelaporan/unduh', 'judul' => 'Unduh Pelaporan Kematian', 'icon' => 'fa fa-download', 'modal' => true],
            ];
        @endphp

        <x-split-button
            judul="Cetak/Unduh"
            :list="$listCetakUnduh"
            :icon="'fa fa-arrow-circle-down'"
            :type="'bg-purple'"
            :target="true"
        />

        @can('u')
            <a href="{{ site_url('pemakaman/form') }}" class="btn btn-sm btn-success pull-right" title="Tambah Data Pemakaman">
                <i class="fa fa-plus"></i> Tambah
            </a>
        @endcan
    </div>
    <div class="box-body">
        <div class="dataTables_wrapper form-inline dt-bootstrap no-footer">
            <div class="row">
                <div class="col-sm-12">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="tabeldata">
                            <thead class="bg-gray color-palette">
                                <tr>
                                    <th>No.</th>
                                    <th>Aksi</th>
                                    <th>NIK</th>
                                    <th>Nama</th>
                                    <th>Tgl Pemakaman</th>
                                    <th>Tempat Pemakaman</th>
                                    <th>Nama Pelapor</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@push('scripts')
    <script>
        $(document).ready(function() {
            $('#tabeldata').DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('kependudukan.pemakaman.datatables') }}",
                },
                columns: [
                    { data: 'DT_RowIndex', class: 'padat', searchable: false, orderable: false },
                    { data: 'aksi', class: 'aksi', searchable: false, orderable: false },
                    { data: 'nik', name: 'tweb_penduduk.nik', searchable: true, orderable: true },
                    { data: 'nama', name: 'tweb_penduduk.nama', searchable: true, orderable: true },
                    { data: 'tgl_pemakaman', name: 'pemakaman.tgl_pemakaman', searchable: true, orderable: true },
                    { data: 'tempat_pemakaman', name: 'pemakaman.tempat_pemakaman', searchable: true, orderable: false },
                    { data: 'nama_pelapor', name: 'pemakaman.nama_pelapor', searchable: true, orderable: false },
                    { data: 'keterangan', name: 'pemakaman.keterangan', searchable: true, orderable: false },
                ],
            });
        });
    </script>
@endpush
