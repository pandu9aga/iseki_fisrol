@extends('admins.layouts.index')

@section('content')
<style>
    @media (max-width: 767.98px) {
        .table-patrol-mobile th,
        .table-patrol-mobile td {
            padding: 0.4rem 0.35rem !important;
            font-size: 0.8rem !important;
            white-space: normal !important;
            word-break: break-word;
            vertical-align: middle;
        }
        .table-patrol-mobile .btn {
            padding: 0.2rem 0.4rem;
            font-size: 0.75rem;
            margin-bottom: 2px;
        }
    }
</style>
<div class="container-fluid">

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h4 class="m-0 font-weight-bold text-primary">Data Patrol</h4>
            <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addPatrolModal">Tambah
                Patrol</button>
        </div>
        <div class="card-body">
            {{-- Mobile Card List View --}}
            <div class="d-md-none">
                <div class="input-group input-group-sm mb-3">
                    <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" id="mobilePatrolSearch" class="form-control border-start-0" placeholder="Cari nama atau tanggal patrol...">
                </div>
                @forelse ($patrols as $patrol)
                <div class="card mb-3 border-0 shadow-sm mobile-patrol-card" style="border-radius: 12px; border-left: 4px solid #4e73df !important;"
                    data-search="{{ strtolower($patrol->Name_Patrol . ' ' . \Carbon\Carbon::parse($patrol->Time_Patrol)->format('d M Y')) }}">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h6 class="font-weight-bold text-dark mb-0">{{ $patrol->Name_Patrol }}</h6>
                            <span class="badge bg-light text-secondary border small">
                                <i class="far fa-calendar-alt me-1"></i>
                                {{ \Carbon\Carbon::parse($patrol->Time_Patrol)->format('d M Y') }}
                            </span>
                        </div>
                        <div class="d-flex flex-wrap gap-2 mt-3">
                            <a href="{{ route('temuan.index', ['id' => $patrol->Id_Patrol]) }}"
                                class="btn btn-sm btn-primary flex-fill" style="border-radius: 8px;">
                                <i class="fas fa-camera me-1"></i> Temuan
                            </a>
                            <a href="{{ route('nilai.index', ['id' => $patrol->Id_Patrol]) }}"
                                class="btn btn-sm btn-success flex-fill" style="border-radius: 8px;">
                                <i class="fas fa-star me-1"></i> Nilai
                            </a>
                            <a href="{{ route('average.index', ['patrolId' => $patrol->Id_Patrol]) }}"
                                class="btn btn-sm btn-info text-white flex-fill" style="border-radius: 8px;">
                                <i class="fas fa-chart-bar me-1"></i> Rekap
                            </a>
                        </div>
                        <div class="d-flex gap-2 mt-2 pt-2 border-top">
                            <button type="button" class="btn btn-sm btn-outline-success flex-fill" data-bs-toggle="modal"
                                data-bs-target="#editPatrolModal" data-id="{{ $patrol->Id_Patrol }}"
                                data-name="{{ $patrol->Name_Patrol }}"
                                data-time="{{ \Carbon\Carbon::parse($patrol->Time_Patrol)->format('Y-m-d\TH:i') }}">
                                <i class="fas fa-edit me-1"></i> Edit
                            </button>
                            <form action="{{ route('patrol.destroy', ['id' => $patrol->Id_Patrol]) }}" method="POST"
                                class="flex-fill" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                                    <i class="fas fa-trash me-1"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center text-muted py-4">Belum ada data patrol.</div>
                @endforelse
            </div>

            {{-- Desktop Table View --}}
            <div class="table-responsive d-none d-md-block">
                <table class="table table-bordered datatable table-patrol-mobile" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Name Patrol</th>
                            <th>Time Patrol</th>
                            <th>Action</th>
                            <th>Temuan</th>
                            <th>Penilaian</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>No</th>
                            <th>Name Patrol</th>
                            <th>Time Patrol</th>
                            <th>Action</th>
                            <th>Temuan</th>
                            <th>Penilaian</th>
                        </tr>
                    </tfoot>
                    <tbody>
                        @foreach ($patrols as $patrol)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $patrol->Name_Patrol }}</td>
                            <td>{{ \Carbon\Carbon::parse($patrol->Time_Patrol)->format('d F Y') }}</td>
                            <td>
                                <button type="button" class="btn btn-outline-success" data-bs-toggle="modal"
                                    data-bs-target="#editPatrolModal" data-id="{{ $patrol->Id_Patrol }}"
                                    data-name="{{ $patrol->Name_Patrol }}"
                                    data-time="{{ \Carbon\Carbon::parse($patrol->Time_Patrol)->format('Y-m-d\TH:i') }}">
                                    Edit
                                </button>

                                <form action="{{ route('patrol.destroy', $patrol->Id_Patrol) }}" method="POST"
                                    class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger">Delete</button>
                                </form>

                                {{-- <a href="{{ route('patrol_member.index', ['id' => $patrol->Id_Patrol]) }}"
                                class="btn btn-outline-info">
                                View Member
                                </a> --}}
                            </td>
                            <td>
                                <a href="{{ route('temuan.index', ['id' => $patrol->Id_Patrol]) }}" class="btn btn-sm btn-outline-primary">
                                    Temuan
                                </a>
                            </td>
                            <td>
                                <a href="{{ route('nilai.index', ['id' => $patrol->Id_Patrol]) }}" class="btn btn-sm btn-outline-success">
                                    Nilai
                                </a>
                                <a href="{{ route('average.index', ['patrolId' => $patrol->Id_Patrol]) }}" class="btn btn-sm btn-outline-info">
                                    Rekap Nilai
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection

@section('modal')
<!-- Modal Tambah Patrol -->
<div class="modal fade" id="addPatrolModal" tabindex="-1" aria-labelledby="addPatrolLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('patrol.create') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="addPatrolLabel">Tambah Patrol</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="Name_Patrol" class="form-label">Nama Patrol</label>
                        <input type="text" class="form-control" id="Name_Patrol" name="Name_Patrol" required>
                    </div>
                    <div class="mb-3">
                        <label for="Time_Patrol" class="form-label">Tanggal Patrol</label>
                        <input type="date" class="form-control" id="Time_Patrol" name="Time_Patrol" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Patrol -->
<div class="modal fade" id="editPatrolModal" tabindex="-1" aria-labelledby="editPatrolLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editPatrolForm" method="POST" action="">
                @csrf
                @method('PUT')
                <input type="hidden" id="edit_patrol_id" name="id">

                <div class="modal-header">
                    <h5 class="modal-title" id="editPatrolLabel">Edit Patrol</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_name_patrol" class="form-label">Nama Patrol</label>
                        <input type="text" class="form-control" id="edit_name_patrol" name="Name_Patrol" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_time_patrol" class="form-label">Tanggal Patrol</label>
                        <input type="date" class="form-control" id="edit_time_patrol" name="Time_Patrol" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('mobilePatrolSearch');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const q = this.value.toLowerCase().trim();
            document.querySelectorAll('.mobile-patrol-card').forEach(function(card) {
                const text = card.dataset.search || '';
                card.style.display = text.includes(q) ? '' : 'none';
            });
        });
    }
});
</script>
@endsection

@section('script')
<script>
    const editModal = document.getElementById('editPatrolModal');

    editModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id');
        const name = button.getAttribute('data-name');
        const time = button.getAttribute('data-time');

        document.getElementById('edit_patrol_id').value = id;
        document.getElementById('edit_name_patrol').value = name;
        // Format tanggal saja YYYY-MM-DD
        document.getElementById('edit_time_patrol').value = time.split('T')[0];

        const form = document.getElementById('editPatrolForm');
        form.action = `./patrol/${id}`;
    });
</script>
@endsection