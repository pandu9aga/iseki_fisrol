@extends('admins.layouts.index')

@section('content')
<style>
    /* Semua tabel patrol ukurannya seragam */
    /* Semua tabel patrol ukurannya seragam */
    .table-patrol th,
    .table-patrol td {
        vertical-align: middle;
        text-align: center;
    }

    .table-patrol thead th {
        text-align: center !important;
        vertical-align: middle !important;
    }

    .table-patrol th:nth-child(1),
    .table-patrol td:nth-child(1) {
        width: 50px;
    }

    .table-patrol th:nth-child(2),
    .table-patrol td:nth-child(2) {
        width: 200px;
    }

    .table-patrol th:nth-child(3),
    .table-patrol td:nth-child(3) {
        width: 400px;
        text-align: left;
        /* <-- ini bikin rata kiri */
    }

    .table-patrol th:nth-child(4),
    .table-patrol td:nth-child(4) {
        width: 80px;
    }

    .table-patrol th:nth-child(5),
    .table-patrol td:nth-child(5) {
        width: 250px;
    }
</style>
<div class="container-fluid">
    <div class="card shadow mb-4">
        <form action="{{ route('nilai.store', ['id' => $patrol->Id_Patrol]) }}" method="POST"> @csrf <div
                class="card-header py-3">
                <h4 class="m-0 font-weight-bold text-primary mb-2">Formulir Patrol 5S</h4>
                <!-- Baris info patrol + tombol -->
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="m-0 font-weight-bold"> Lokasi Patrol 5S: {{ $patrol->Name_Patrol ?? '-' }} </p>
                        <p class="m-0 font-weight"> Waktu Patrol 5S:
                            {{ $patrol->Time_Patrol ? \Carbon\Carbon::parse($patrol->Time_Patrol)->format('d F Y') : '-' }}
                        </p>
                        <div class="mt-2 mb-2 position-relative" style="max-width: 350px;">
                            <label for="nikSearch" class="form-label font-weight-bold mb-1">NIK / Nama Penilai <span class="text-danger">*</span></label>
                            <input type="hidden" name="nik" id="nik" value="{{ old('nik', $member->nik ?? '') }}" required>
                            <input type="text" id="nikSearch" class="form-control form-control-sm"
                                placeholder="Ketik NIK atau Nama..." autocomplete="off"
                                value="{{ old('nik', $member ? $member->nik . ' - ' . $member->nama : '') }}">
                            <div id="nikResults" class="list-group position-absolute w-100 shadow-sm"
                                style="z-index: 1050; max-height: 200px; overflow-y: auto; display: none;"></div>
                            <div id="selectedEmployee" class="mt-1 small text-success font-weight-bold {{ old('nik', $member->nik ?? '') ? '' : 'd-none' }}">
                                Dipilih: <span id="selectedEmployeeText">{{ old('nik', $member ? $member->nik . ' - ' . $member->nama : '') }}</span>
                            </div>
                            @error('nik')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Standar Poin Mobile (Per Baris ke Bawah) --}}
                        <div class="d-md-none mb-3 border rounded p-2 bg-white small text-dark">
                            <div class="fw-bold mb-2 text-primary">Standar Poin:</div>
                            <div class="mb-1"><span class="badge bg-secondary me-1">0</span> Belum melakukan kegiatan 5S/belum ada usaha sama sekali.</div>
                            <div class="mb-1"><span class="badge bg-secondary me-1">1</span> Sudah memulai kegiatan 5S tapi masih ada banyak perbaikan major (perbaikan butuh beberapa hari).</div>
                            <div class="mb-1"><span class="badge bg-secondary me-1">2</span> Sudah memulai kegiatan 5S dengan baik tapi masih perlu sedikit perbaikan major.</div>
                            <div class="mb-1"><span class="badge bg-secondary me-1">3</span> Sudah melakukan kegiatan 5S dengan baik, hanya perlu perbaikan minor.</div>
                            <div><span class="badge bg-success me-1">4</span> Sudah melakukan kegiatan 5S dengan sempurna.</div>
                        </div>

                        <table border="1" cellspacing="0" cellpadding="6" class="d-none d-md-table"
                            style="width:100%; border-collapse: collapse; text-align: center; font-weight:normal; color:#000; background-color:#fff;">
                            <thead>
                                <tr style="background-color:#f2f2f2; font-weight:bold; color:#000;">
                                    <th style="width:15%;">Standar Poin</th>
                                    <th>0</th>
                                    <th>1</th>
                                    <th>2</th>
                                    <th>3</th>
                                    <th>4</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td style="font-weight:bold;">Keterangan</td>
                                    <td style="text-align: left;">Belum melakukan kegiatan 5S/belum ada usaha sama
                                        sekali.</td>
                                    <td style="text-align: left;">Sudah memulai kegiatan 5S tapi masih ada banyak
                                        perbaikan major (perbaikan butuh beberapa hari).</td>
                                    <td style="text-align: left;">Cukup baik, hanya perlu beberapa improvement minor
                                        (perbaikan bisa saat itu juga).</td>
                                    <td style="text-align: left;">Sudah baik hanya perlu sedikit improvement.</td>
                                    <td style="text-align: left;">Sudah sangat baik, dipertahankan seperti ini.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle table-patrol">
                        <thead class="table-light">
                            <tr>
                                <th rowspan="2" style="width: 50px;">No</th>
                                <th colspan="2">Cek Item</th>
                                <th colspan="2">Penilaian</th>
                            </tr>
                            <tr>
                                <th style="width: 200px;">Step 1: SEIRI <br> Ringkas</th>
                                <th>Deskripsi</th>
                                <th style="width: 80px;">0-4</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>Makanan</td>
                                <td>Tidak ada makanan di tempat melakukan pekerjaan</td>
                                <td> <input type="text" maxlength="1" pattern="^[0-4\-]$" title="Masukkan angka 0-4 atau -" name="nilai[1]" value="{{ $existingNilai[1] ?? '' }}" class="form-control" placeholder="0-4 atau -" required> </td>
                            </tr>
                            <tr>
                                <td rowspan="3">2</td>
                                <td rowspan="3">Part, Alat dan Bahan</td>
                                <td>Tidak ada barang yang tidak diperlukan di area kerja</td>
                                <td> <input type="text" maxlength="1" pattern="^[0-4\-]$" title="Masukkan angka 0-4 atau -" name="nilai[2]" value="{{ $existingNilai[2] ?? '' }}" class="form-control" placeholder="0-4 atau -" required> </td>
                            </tr>
                            <tr>
                                <td style="text-align: left;">Tidak ada part dan alat yang tergeletak di lantai</td>
                                <td> <input type="text" maxlength="1" pattern="^[0-4\-]$" title="Masukkan angka 0-4 atau -" name="nilai[3]" value="{{ $existingNilai[3] ?? '' }}" class="form-control" placeholder="0-4 atau -" required> </td>
                            </tr>
                            <tr>
                                <td style="text-align: left;">Stok persediaan barang tidak berlebihan</td>
                                <td> <input type="text" maxlength="1" pattern="^[0-4\-]$" title="Masukkan angka 0-4 atau -" name="nilai[4]" value="{{ $existingNilai[4] ?? '' }}" class="form-control" placeholder="0-4 atau -" required> </td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>Dokumen</td>
                                <td>Tidak ada dokumen yang tidak diperlukan di area kerja</td>
                                <td> <input type="text" maxlength="1" pattern="^[0-4\-]$" title="Masukkan angka 0-4 atau -" name="nilai[5]" value="{{ $existingNilai[5] ?? '' }}" class="form-control" placeholder="0-4 atau -" required> </td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td>Pengumuman/Tampilan</td>
                                <td>Pengumuman dan tampilan sesuai standar</td>
                                <td> <input type="text" maxlength="1" pattern="^[0-4\-]$" title="Masukkan angka 0-4 atau -" name="nilai[6]" value="{{ $existingNilai[6] ?? '' }}" class="form-control" placeholder="0-4 atau -" required> </td>
                            <tr class="table-secondary fw-bold">
                                <td colspan="3">Total Score</td>
                                <td colspan="2">
                                    {{ app('App\Http\Controllers\Admins\NilaiController')->totalPerStep($patrol->Id_Patrol, 1) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div> {{-- Bagian 2 --}}
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle table-patrol">
                        <thead class="table-light">
                            <tr>
                                <th rowspan="2" style="width: 50px;">No</th>
                                <th colspan="2">Cek Item</th>
                                <th colspan="2">Penilaian</th>
                            </tr>
                            <tr>
                                <th style="width: 200px;">Step 2: SEITON <br> Rapi</th>
                                <th>Deskripsi</th>
                                <th style="width: 80px;">0-4</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>5</td>
                                <td>Garis pembagi</td>
                                <td>Semua ada garis pembagi</td>
                                <td> <input type="text" maxlength="1" pattern="^[0-4\-]$" title="Masukkan angka 0-4 atau -" name="nilai[7]" value="{{ $existingNilai[7] ?? '' }}" class="form-control" placeholder="0-4 atau -" required> </td>
                            </tr>
                            <tr>
                                <td>6</td>
                                <td>Label Identitas</td>
                                <td>Semua barang (part, alat, bahan) terdapat label yang jelas</td>
                                <td> <input type="text" maxlength="1" pattern="^[0-4\-]$" title="Masukkan angka 0-4 atau -" name="nilai[8]" value="{{ $existingNilai[8] ?? '' }}" class="form-control" placeholder="0-4 atau -" required> </td>
                            </tr>
                            <tr>
                                <td rowspan="3">7</td>
                                <td rowspan="3">Alat, Part dan Bahan</td>
                                <td>Diletakkan di tempat yang ditentukan</td>
                                <td> <input type="text" maxlength="1" pattern="^[0-4\-]$" title="Masukkan angka 0-4 atau -" name="nilai[9]" value="{{ $existingNilai[9] ?? '' }}" class="form-control" placeholder="0-4 atau -" required> </td>
                            </tr>
                            <tr>
                                <td style="text-align: left;">Ditempatkan di tempat yang memadai</td>
                                <td> <input type="text" maxlength="1" pattern="^[0-4\-]$" title="Masukkan angka 0-4 atau -" name="nilai[10]" value="{{ $existingNilai[10] ?? '' }}" class="form-control" placeholder="0-4 atau -" required> </td>
                            </tr>
                            <tr>
                                <td style="text-align: left;">Tidak ada alat rusak/tidak berfungsi</td>
                                <td> <input type="text" maxlength="1" pattern="^[0-4\-]$" title="Masukkan angka 0-4 atau -" name="nilai[11]" value="{{ $existingNilai[11] ?? '' }}" class="form-control" placeholder="0-4 atau -" required> </td>
                            </tr>
                            <tr>
                                <td>8</td>
                                <td>Bahan B3</td>
                                <td>Area stok B3 terdapat simbol MSDS</td>
                                <td> <input type="text" maxlength="1" pattern="^[0-4\-]$" title="Masukkan angka 0-4 atau -" name="nilai[12]" value="{{ $existingNilai[12] ?? '' }}" class="form-control" placeholder="0-4 atau -" required> </td>
                            </tr>
                            <tr>
                                <td>9</td>
                                <td>Akses Darurat</td>
                                <td>Perangkat keselamatan tidak terhalang</td>
                                <td> <input type="text" maxlength="1" pattern="^[0-4\-]$" title="Masukkan angka 0-4 atau -" name="nilai[13]" value="{{ $existingNilai[13] ?? '' }}" class="form-control" placeholder="0-4 atau -" required> </td>
                            </tr>
                            <tr>
                                <td>10</td>
                                <td>Pengendali Visual</td>
                                <td>Kondisi area kerja sesuai standar</td>
                                <td> <input type="text" maxlength="1" pattern="^[0-4\-]$" title="Masukkan angka 0-4 atau -" name="nilai[14]" value="{{ $existingNilai[14] ?? '' }}" class="form-control" placeholder="0-4 atau -" required> </td>
                            </tr>
                            <tr class="table-secondary fw-bold">
                                <td colspan="3">Total Score</td>
                                <td colspan="2">
                                    {{ app('App\Http\Controllers\Admins\NilaiController')->totalPerStep($patrol->Id_Patrol, 2) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div> {{-- Bagian 3 --}}
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle table-patrol">
                        <thead class="table-light">
                            <tr>
                                <th rowspan="2" style="width: 50px;">No</th>
                                <th colspan="2">Cek Item</th>
                                <th colspan="2">Penilaian</th>
                            </tr>
                            <tr>
                                <th style="width: 200px;">Step 3: SEISO <br> Resik</th>
                                <th>Deskripsi</th>
                                <th style="width: 80px;">0-4</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>11</td>
                                <td>Lantai</td>
                                <td>Lantai bersih, tidak licin, tidak ada part/sampah</td>
                                <td> <input type="text" maxlength="1" pattern="^[0-4\-]$" title="Masukkan angka 0-4 atau -" name="nilai[15]" value="{{ $existingNilai[15] ?? '' }}" class="form-control" placeholder="0-4 atau -" required> </td>
                            </tr>
                            <tr>
                                <td>12</td>
                                <td>Mesin/Peralatan</td>
                                <td>Membersihkan area mesin yang memungkinkan dijangkau</td>
                                <td> <input type="text" maxlength="1" pattern="^[0-4\-]$" title="Masukkan angka 0-4 atau -" name="nilai[16]" value="{{ $existingNilai[16] ?? '' }}" class="form-control" placeholder="0-4 atau -" required> </td>
                            </tr>
                            <tr>
                                <td>13</td>
                                <td>Tempat Sampah</td>
                                <td>Tempat sampah tidak overload</td>
                                <td> <input type="text" maxlength="1" pattern="^[0-4\-]$" title="Masukkan angka 0-4 atau -" name="nilai[17]" value="{{ $existingNilai[17] ?? '' }}" class="form-control" placeholder="0-4 atau -" required> </td>
                            </tr>
                            <tr>
                                <td>14</td>
                                <td>Peralatan Kebersihan</td>
                                <td>Jumlah peralatan kebersihan cukup dan tersusun rapi/tidak rusak</td>
                                <td> <input type="text" maxlength="1" pattern="^[0-4\-]$" title="Masukkan angka 0-4 atau -" name="nilai[18]" value="{{ $existingNilai[18] ?? '' }}" class="form-control" placeholder="0-4 atau -" required> </td>
                            </tr>
                            <tr>
                                <td>15</td>
                                <td>Jadwal Kebersihan</td>
                                <td>Ada jadwal khusus kebersihan</td>
                                <td> <input type="text" maxlength="1" pattern="^[0-4\-]$" title="Masukkan angka 0-4 atau -" name="nilai[19]" value="{{ $existingNilai[19] ?? '' }}" class="form-control" placeholder="0-4 atau -" required> </td>
                            </tr>
                            <tr class="table-secondary fw-bold">
                                <td colspan="3">Total Score</td>
                                <td colspan="2">
                                    {{ app('App\Http\Controllers\Admins\NilaiController')->totalPerStep($patrol->Id_Patrol, 3) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div> {{-- Bagian 4 --}}
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle table-patrol">
                        <thead class="table-light">
                            <tr>
                                <th rowspan="2" style="width: 50px;">No</th>
                                <th colspan="2">Cek Item</th>
                                <th colspan="2">Penilaian</th>
                            </tr>
                            <tr>
                                <th style="width: 200px;">Step 4: SEIKETSU <br> Rawat</th>
                                <th>Deskripsi</th>
                                <th style="width: 80px;">0-4</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>16</td>
                                <td>Pengisian Check Sheet</td>
                                <td>Check sheet diisi sesuai jadwal</td>
                                <td> <input type="text" maxlength="1" pattern="^[0-4\-]$" title="Masukkan angka 0-4 atau -" name="nilai[20]" value="{{ $existingNilai[20] ?? '' }}" class="form-control" placeholder="0-4 atau -" required> </td>
                            </tr>
                            <tr>
                                <td>17</td>
                                <td>Kondisi Lingkungan</td>
                                <td>Bersih dan kerapian terjaga</td>
                                <td> <input type="text" maxlength="1" pattern="^[0-4\-]$" title="Masukkan angka 0-4 atau -" name="nilai[21]" value="{{ $existingNilai[21] ?? '' }}" class="form-control" placeholder="0-4 atau -" required> </td>
                            </tr>
                            <tr>
                                <td>18</td>
                                <td>Visual Display</td>
                                <td>Standard ditempel di tempat mudah terlihat</td>
                                <td> <input type="text" maxlength="1" pattern="^[0-4\-]$" title="Masukkan angka 0-4 atau -" name="nilai[22]" value="{{ $existingNilai[22] ?? '' }}" class="form-control" placeholder="0-4 atau -" required> </td>
                            </tr>
                            <tr class="table-secondary fw-bold">
                                <td colspan="3">Total Score</td>
                                <td colspan="2">
                                    {{ app('App\Http\Controllers\Admins\NilaiController')->totalPerStep($patrol->Id_Patrol, 4) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div> {{-- Bagian 5 --}}
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle table-patrol">
                        <thead class="table-light">
                            <tr>
                                <th rowspan="2" style="width: 50px;">No</th>
                                <th colspan="2">Cek Item</th>
                                <th colspan="2">Penilaian</th>
                            </tr>
                            <tr>
                                <th style="width: 200px;">Step 5: SHITSUKE <br> Rajin</th>
                                <th>Deskripsi</th>
                                <th style="width: 80px;">0-4</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>19</td>
                                <td>Peraturan Departemen</td>
                                <td>Mematuhi peraturan internal yang berlaku</td>
                                <td> <input type="text" maxlength="1" pattern="^[0-4\-]$" title="Masukkan angka 0-4 atau -" name="nilai[23]" value="{{ $existingNilai[23] ?? '' }}" class="form-control" placeholder="0-4 atau -" required> </td>
                            </tr>
                            <tr>
                                <td>20</td>
                                <td>Berpakaian</td>
                                <td>Memakai pakaian dan atribut sesuai ketentuan</td>
                                <td> <input type="text" maxlength="1" pattern="^[0-4\-]$" title="Masukkan angka 0-4 atau -" name="nilai[24]" value="{{ $existingNilai[24] ?? '' }}" class="form-control" placeholder="0-4 atau -" required> </td>
                            </tr>
                            <tr>
                                <td>21</td>
                                <td>Pemisahan Sampah</td>
                                <td>Mematuhi peraturan pemilahan sampah</td>
                                <td> <input type="text" maxlength="1" pattern="^[0-4\-]$" title="Masukkan angka 0-4 atau -" name="nilai[25]" value="{{ $existingNilai[25] ?? '' }}" class="form-control" placeholder="0-4 atau -" required> </td>
                            </tr>
                            <tr class="table-secondary fw-bold">
                                <td colspan="3">Total Score</td>
                                <td colspan="2">
                                    {{ app('App\Http\Controllers\Admins\NilaiController')->totalPerStep($patrol->Id_Patrol, 5) }}
                                </td>
                            </tr>
                            <tr class="table-secondary fw-bold">
                                <td colspan="3">Total Score Keseluruhan</td>
                                <td colspan="2">
                                    {{ app('App\Http\Controllers\Admins\NilaiController')->totalNilai($patrol->Id_Patrol) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-between">
                <!-- Tombol Back di kiri -->
                <a href="{{ route('patrol') }}" class="btn btn-outline-primary">Back to Patrol</a>
                <!-- Tombol Simpan di kanan -->
                <button type="submit" class="btn btn-primary">
                    Simpan Nilai Patrol
                </button>
            </div>
        </form>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('nikSearch');
    const hiddenNik = document.getElementById('nik');
    const resultsBox = document.getElementById('nikResults');
    const selectedBox = document.getElementById('selectedEmployee');
    const selectedText = document.getElementById('selectedEmployeeText');
    let debounceTimer;

    searchInput.addEventListener('input', function() {
        const q = this.value.trim();
        hiddenNik.value = '';
        selectedBox.classList.add('d-none');

        clearTimeout(debounceTimer);
        if (q.length < 1) {
            resultsBox.style.display = 'none';
            resultsBox.innerHTML = '';
            return;
        }

        debounceTimer = setTimeout(() => {
            fetch(`{{ route('admin.employee.search') }}?q=${encodeURIComponent(q)}`)
                .then(res => res.json())
                .then(data => {
                    resultsBox.innerHTML = '';
                    if (!data.length) {
                        resultsBox.innerHTML = '<div class="list-group-item small text-muted">Tidak ditemukan</div>';
                        resultsBox.style.display = 'block';
                        return;
                    }
                    data.forEach(emp => {
                        const item = document.createElement('button');
                        item.type = 'button';
                        item.className = 'list-group-item list-group-item-action py-1 px-2 small';
                        item.textContent = `${emp.nik} - ${emp.nama}`;
                        item.addEventListener('click', function() {
                            hiddenNik.value = emp.nik;
                            searchInput.value = `${emp.nik} - ${emp.nama}`;
                            selectedText.textContent = `${emp.nik} - ${emp.nama}`;
                            selectedBox.classList.remove('d-none');
                            resultsBox.style.display = 'none';
                        });
                        resultsBox.appendChild(item);
                    });
                    resultsBox.style.display = 'block';
                });
        }, 250);
    });

    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !resultsBox.contains(e.target)) {
            resultsBox.style.display = 'none';
        }
    });

    document.querySelectorAll('input[name^="nilai["]').forEach(function(input) {
        input.addEventListener('input', function() {
            const val = this.value;
            if (val !== '' && !/^[0-4\-]$/.test(val)) {
                this.value = val.replace(/[^0-4\-]/g, '').slice(0, 1);
            }
        });
    });
});
</script>
@endsection