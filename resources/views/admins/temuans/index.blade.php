@extends('admins.layouts.index')

@section('content')
<!-- TUI CSS -->
<link href="{{ asset('assets/css/tui-image-editor.css') }}" rel="stylesheet">
<link href="{{ asset('assets/css/tui-color-picker.css') }}" rel="stylesheet">
<div class="container-fluid">

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h4 class="m-0 font-weight-bold text-primary mb-2">Temuan 5S</h4>

            <div class="d-flex align-items-start align-items-md-center justify-content-between flex-column flex-md-row gap-3">
                <div>
                    <p class="m-0 font-weight-bold">
                        Name Patrol 5S: {{ $patrol->Name_Patrol ?? '-' }}
                    </p>
                    <p class="m-0 font-weight">
                        Time Patrol 5S:
                        {{ $patrol->Time_Patrol ? \Carbon\Carbon::parse($patrol->Time_Patrol)->format('d F Y') : '-' }}
                    </p>
                </div>

                <div class="d-flex align-items-center gap-2 flex-column flex-sm-row w-100 w-md-auto">
                    
                    <form action="{{ route('temuan.index', $patrol->Id_Patrol) }}" method="GET" class="w-100 w-sm-auto">
                        <select name="filter_pic" class="form-select form-select-sm w-100" style="min-width: 200px;" onchange="this.form.submit()">
                            <option value="">Semua PIC Proses</option>
                            @foreach($uniquePics as $pic)
                            <option value="{{ $pic->pic_proses_nik }}" {{ request('filter_pic') == $pic->pic_proses_nik ? 'selected' : '' }}>
                                {{ $pic->pic_name }}
                            </option>
                            @endforeach
                        </select>
                    </form>

                    <div class="d-flex align-items-center gap-2 w-100 w-sm-auto justify-content-start justify-content-sm-end">
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTemuanModal">
                            <i class="fas fa-plus me-1"></i> Tambah
                        </button>
                        
                        <a href="{{ route('temuan.export', ['id' => $patrol->Id_Patrol, 'filter_pic' => request('filter_pic')]) }}" class="btn btn-success text-nowrap">
                            <i class="fas fa-file-powerpoint me-1"></i> Export PPT
                        </a>
                    </div>

                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0" id="example">
                    <thead>
                        <tr>
                            <th style="width: 35px;"><input type="checkbox" id="selectAllTemuan" title="Pilih Semua"></th>
                            <th>No</th>
                            <th>Penemu</th>
                            <th>Foto Temuan</th>
                            <th>Hasil Temuan</th>
                            <th>Foto Perbaikan</th>
                            <th>Hasil Perbaikan</th>
                            <th>PIC Proses</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($groupedTemuans as $group)
                        @php
                            $temuan = $group->first();
                            $isGroup = $group->count() > 1;
                            $index = $loop->index;
                        @endphp
                        <tr class="{{ $temuan->Status_Temuan == 'Done' ? 'done-row' : '' }}">
                            <td>
                                <input type="checkbox" class="temuan-checkbox" autocomplete="off" value="{{ $group->pluck('Id_Temuan')->implode(',') }}">
                            </td>
                            <td>
                                @if ($isGroup)
                                    @foreach ($group as $gItem)
                                        <div class="mb-1 d-flex align-items-center">
                                            <span class="badge bg-primary">{{ $gItem->display_number }}</span>
                                            <button type="button" class="btn btn-xs btn-outline-danger ms-1 ungroup-btn"
                                                data-id="{{ $gItem->Id_Temuan }}" title="Pisahkan {{ $gItem->display_number }}"
                                                style="padding: 0 4px; font-size: 0.7rem;">
                                                <i class="fas fa-unlink"></i>
                                            </button>
                                        </div>
                                    @endforeach
                                @else
                                    <span class="fw-bold">{{ $temuan->display_number ?? $loop->iteration }}</span>
                                @endif
                            </td>
                            <td class="text-primary">
                                <div>
                                    @foreach ($group as $gItem)
                                        <div class="{{ $isGroup ? 'mb-1' : '' }}">
                                            @if ($isGroup)<span class="badge bg-secondary me-1">{{ $gItem->display_number }}</span>@endif
                                            <b>
                                                @if ($gItem->nik_penemu)
                                                {{ $gItem->nik_penemu_name ?? $gItem->nik_penemu }}
                                                @elseif ($gItem->user && $gItem->user->Id_Type_User == 1)
                                                {{ $gItem->user->Name_User ?? '-' }}
                                                @else
                                                {{ $gItem->member->nama ?? '-' }}
                                                @endif
                                            </b>
                                        </div>
                                    @endforeach
                                </div>
                            </td>
                            <td>
                                @foreach ($group as $gItem)
                                    @if ($gItem->Path_Temuan)
                                        <div class="{{ $isGroup ? 'mb-2' : '' }}">
                                            @if ($isGroup)<span class="badge bg-secondary d-block mb-1" style="width: fit-content;">{{ $gItem->display_number }}</span>@endif
                                            <img src="{{ asset('uploads/' . $gItem->Path_Temuan) }}" style="max-height:100px;">
                                        </div>
                                    @endif
                                @endforeach
                            </td>
                            <td>
                                @foreach ($group as $gItem)
                                    <div class="{{ $isGroup ? 'mb-1' : '' }}">
                                        @if ($isGroup)<b>[{{ $gItem->display_number }}]</b> @endif{{ $gItem->Desc_Temuan }}
                                    </div>
                                @endforeach
                            </td>
                            <td>
                                @if ($temuan->Path_Update_Temuan)
                                <img src="{{ asset('uploads/' . $temuan->Path_Update_Temuan) }}"
                                    style="max-height:100px;">
                                @endif
                            </td>
                            <td>{{ $temuan->Desc_Update_Temuan }}</td>
                            <td>
                                <div style="max-height: 100px; overflow-y: auto;">
                                    @if ($temuan->pic_proses_nik)
                                    <span class="badge bg-info text-white">{{ $temuan->pic_proses_name ?? $temuan->pic_proses_nik }}</span>
                                    @else
                                    <span class="text-muted">-</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @php
                                    $groupItemsData = $group->map(function($g) {
                                        return [
                                            'number' => $g->display_number,
                                            'penemu' => $g->nik_penemu ? ($g->nik_penemu_name ?? $g->nik_penemu) : ($g->user && $g->user->Id_Type_User == 1 ? ($g->user->Name_User ?? '-') : ($g->member->nama ?? '-')),
                                            'foto'   => $g->Path_Temuan ? asset('uploads/' . $g->Path_Temuan) : null,
                                            'desc'   => $g->Desc_Temuan,
                                        ];
                                    })->values();
                                @endphp
                                <button type="button" class="btn btn-success view-temuan" data-bs-toggle="modal"
                                    data-bs-target="#viewTemuanModal" data-index="{{ $index }}"
                                    data-id="{{ $temuan->Id_Temuan }}"
                                    data-group-items="{{ json_encode($groupItemsData) }}"
                                    data-nama-penemu="{{ $temuan->nik_penemu ? ($temuan->nik_penemu_name ?? $temuan->nik_penemu) : ($temuan->user && $temuan->user->Id_Type_User == 1 ? $temuan->user->Name_User ?? '-' : $temuan->member->nama ?? '-') }}"
                                    data-foto-temuan="{{ $temuan->Path_Temuan }}"
                                    data-desc-temuan="{{ $temuan->Desc_Temuan }}"
                                    data-foto-update="{{ $temuan->Path_Update_Temuan }}"
                                    data-desc-update="{{ $temuan->Desc_Update_Temuan }}"
                                    data-status="{{ $temuan->Status_Temuan }}"
                                    data-pic-proses-nik="{{ $temuan->pic_proses_nik }}"
                                    data-pic-proses-name="{{ $temuan->pic_proses_name }}"
                                    data-rotate-temuan="{{ $temuan->Rotate_Temuan }}"
                                    data-rotate-update="{{ $temuan->Rotate_Update }}"
                                    data-iteration="{{ $loop->iteration }}">
                                    View
                                </button>
                                <form action="{{ route('temuan.destroy', $temuan->Id_Temuan) }}" method="POST"
                                    class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <a href="{{ route('patrol') }}" class="btn btn-outline-primary">Back to patrol</a>
        </div>
    </div>
</div>

<!-- ========== Modal Tambah Temuan (Admin - 2 Step) ========== -->
<div class="modal fade" id="addTemuanModal" tabindex="-1" aria-labelledby="addTemuanLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addTemuanLabel">Tambah Temuan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Progress Steps -->
                <div class="d-flex justify-content-center mb-4">
                    <div class="step-indicator active" id="step-ind-1">
                        <span class="step-number">1</span>
                        <span class="step-text">Input NIK</span>
                    </div>
                    <div class="step-line"></div>
                    <div class="step-indicator" id="step-ind-2">
                        <span class="step-number">2</span>
                        <span class="step-text">Upload Temuan</span>
                    </div>
                </div>

                <!-- Step 1: Input NIK -->
                <div id="add-step-1">
                    <div class="mb-3">
                        <label class="form-label fw-bold">NIK Penemu</label>
                        <div class="input-group">
                            <input type="text" id="inputNikPenemu" class="form-control form-control-lg"
                                placeholder="Ketik NIK atau nama karyawan..." autocomplete="off">
                        </div>
                        <small class="form-text text-muted">Ketik NIK atau nama untuk mencari, lalu pilih dari daftar</small>
                    </div>

                    <!-- Search results -->
                    <div id="nikSearchResults" class="list-group mb-3" style="max-height: 250px; overflow-y: auto;"></div>
                </div>

                <!-- Step 2: Upload Foto + Keterangan -->
                <div id="add-step-2" class="d-none">
                    <div class="alert alert-info d-flex align-items-center mb-3">
                        <i class="fas fa-user me-2"></i>
                        <span>Penemu: <strong id="step2PenemuName">-</strong> (<span id="step2PenemuNik">-</span>)</span>
                        <button type="button" class="btn btn-sm btn-outline-secondary ms-auto" id="btnBackStep1">
                            <i class="fas fa-arrow-left me-1"></i> Ganti NIK
                        </button>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Foto Temuan <span class="text-danger">*</span></label>
                        <input type="file" id="addFotoTemuan" class="form-control" accept="image/*" capture="environment">
                    </div>
                    <div class="mb-3" id="previewAddFotoSection" style="display:none;">
                        <label class="form-label text-muted small">Pratinjau Foto</label><br>
                        <img id="previewAddFoto" src="" alt="Preview" class="img-fluid rounded" style="max-height:250px; cursor:pointer;" title="Klik untuk edit foto">
                        <button type="button" class="btn btn-sm btn-outline-primary mt-2" id="btnEditAddFoto">
                            <i class="fas fa-edit me-1"></i> Edit Foto
                        </button>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Deskripsi Temuan <span class="text-danger">*</span></label>
                        <textarea id="addDescTemuan" rows="3" class="form-control"></textarea>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="button" class="btn btn-success" id="btnSaveTemuan">
                            <i class="fas fa-save me-1"></i> Simpan Temuan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ========== View Temuan Modal ========== -->
<div class="modal fade" id="viewTemuanModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable"
        style="width: 100vw;max-width: none;height: 100%;margin-left: 10px;margin-right: 10px;">
        <div class="modal-content">
            <div class="modal-header px-5 d-flex justify-content-between align-items-center">
                <h5 class="modal-title">Detail Temuan <span id="modalTemuanNo"></span></h5>
                <div>
                    <button type="button" class="btn btn-outline-primary btn-sm me-2" id="prevTemuan">&laquo;
                        Prev</button>
                    <button type="button" class="btn btn-outline-primary btn-sm me-5" id="nextTemuan">Next
                        &raquo;</button>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-6" id="singlePenemuWrap">
                        <div class="mb-0">
                            <label class="form-label">Penemu :</label>
                            <span id="modalNamaPenemu" class="fw-bold text-primary"></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-2">
                            <label class="form-label">PIC :</label>
                            <span id="modalPicProsesName" class="fw-bold text-info">-</span>
                        </div>
                        <div class="mb-0">
                            <form id="statusForm" action="{{ route('temuan.updateStatus', 0) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="Id_Temuan" id="statusTemuanId">
                                <div class="d-flex align-items-center">
                                    <label class="form-label me-3 mb-0">Status :</label>
                                    <div class="form-check form-switch mb-0 ms-2">
                                        <input class="form-check-input" type="checkbox" id="statusSwitchInput"
                                            name="Status_Temuan" value="Done">
                                        <label class="form-check-label" for="statusSwitchInput">Selesai</label>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Foto Temuan -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div id="groupTemuanList" class="d-none" style="max-height: 65vh; overflow-y: auto; padding-right: 4px;"></div>
                        <div id="singleTemuanLeft">
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="form-label">Foto Temuan</label>
                                    <div>
                                        <button type="button" class="btn btn-sm btn-outline-secondary me-1"
                                            onclick="rotateImage('modalFotoTemuan', -90)">↺</button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary"
                                            onclick="rotateImage('modalFotoTemuan', 90)">↻</button>
                                    </div>
                                </div>
                                <img id="modalFotoTemuan" src="" alt="Foto Temuan"
                                    class="img-fluid rounded rotateable"
                                    style="max-height:500px; transition: transform 0.3s;">
                            </div>
                        </div>
                    </div>

                    <!-- Foto Perbaikan -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label">Foto Perbaikan</label>
                                <div>
                                    <button type="button" class="btn btn-sm btn-outline-secondary me-1"
                                        onclick="rotateImage('modalFotoUpdate', -90)">↺</button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary"
                                        onclick="rotateImage('modalFotoUpdate', 90)">↻</button>
                                </div>
                            </div>
                            <img id="modalFotoUpdate" src="" alt="Foto Perbaikan"
                                class="img-fluid rounded rotateable"
                                style="max-height:500px; transition: transform 0.3s;">
                        </div>
                    </div>
                </div>

                <!-- Deskripsi -->
                <div class="row">
                    <div class="col-md-6" id="singleDescTemuanWrap">
                        <div class="mb-1">
                            <label class="form-label">Temuan :</label>
                            <p id="modalDescTemuan"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-1">
                            <label class="form-label">Perbaikan :</label>
                            <p id="modalDescUpdate"></p>
                        </div>
                    </div>
                </div>

                <hr>
                <!-- Form Update Perbaikan -->
                <form action="{{ route('temuan.update', 0) }}" method="POST"
                    enctype="multipart/form-data" id="updateTemuanForm">
                    @csrf
                    @method('PUT')

                    <!-- PIC Proses -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">PIC Proses <span class="text-danger">*</span></label>

                        <!-- Type Selection -->
                        <div class="mb-2">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="pic_type" id="picTypeMember" value="member" checked>
                                <label class="form-check-label" for="picTypeMember">Member</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="pic_type" id="picTypeLeader" value="leader">
                                <label class="form-check-label" for="picTypeLeader">Leader</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="pic_type" id="picTypeTeam" value="team">
                                <label class="form-check-label" for="picTypeTeam">Team</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="pic_type" id="picTypeOther" value="other">
                                <label class="form-check-label" for="picTypeOther">Lain-lain</label>
                            </div>
                        </div>

                        <!-- Hidden Input for Form Submission -->
                        <input type="hidden" name="pic_proses_nik" id="pic_proses_nik_input">

                        <!-- 1. Search Container (Member/Leader) -->
                        <div id="picSearchContainer">
                            <div class="position-relative">
                                <input type="text" id="pic_proses_search" class="form-control"
                                    placeholder="Ketik nama karyawan untuk mencari..." autocomplete="off">
                                <div id="picProsesResults" class="list-group position-absolute w-100" style="z-index:1050; max-height:200px; overflow-y:auto; display:none;"></div>
                            </div>
                            <div id="selectedPicProses" class="mt-2 d-none">
                                <span class="badge bg-primary fs-6 p-2" id="selectedPicProsesText"></span>
                                <button type="button" class="btn btn-sm btn-outline-danger ms-1" id="clearPicProses"><i class="fas fa-times"></i></button>
                            </div>
                        </div>

                        <!-- 3. Manual Input Container -->
                        <div id="picManualContainer" class="d-none">
                            <input type="text" class="form-control" id="picManualInput" placeholder="Ketik PIC Proses...">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="Path_Update_Temuan" class="form-label">Foto Perbaikan</label>
                        <input type="file" name="Path_Update_Temuan" id="Path_Update_Temuan" class="form-control"
                            accept="image/*" capture="environment">
                    </div>
                    <div class="mb-3">
                        <label for="Desc_Update_Temuan" class="form-label">Deskripsi Perbaikan</label>
                        <textarea name="Desc_Update_Temuan" id="Desc_Update_Temuan" rows="3" class="form-control"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Perbaikan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ========== TUI Image Editor Modal ========== -->
<div class="modal fade" id="tuiEditorModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Foto Temuan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0 d-flex flex-column" style="min-height:0;">
                <div id="custom-tui-toolbar"
                    class="p-2 border-bottom d-flex flex-wrap justify-content-start align-items-center gap-2 bg-light">
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-primary" data-tool="draw"><i
                                class="fas fa-edit"></i></button>
                        <button type="button" class="btn btn-outline-primary" data-tool="rect"><i
                                class="fas fa-square"></i></button>
                        <button type="button" class="btn btn-outline-primary" data-tool="arrow"><i
                                class="fas fa-arrow-right"></i></button>
                    </div>
                    <div class="vr mx-3 d-none d-md-block"></div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary" data-tool="undo"><i
                                class="fas fa-undo"></i></button>
                        <button type="button" class="btn btn-outline-secondary" data-tool="redo"><i
                                class="fas fa-redo"></i></button>
                        <button type="button" class="btn btn-outline-danger" data-tool="delete"><i
                                class="fas fa-trash"></i></button>
                    </div>
                    <div class="ms-auto d-flex gap-2">
                        <button type="button" class="btn btn-success" id="tui-save-btn">Simpan</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
                <div id="tui-editor-container" class="d-flex justify-content-center align-items-center bg-dark-subtle"
                    style="flex:1; overflow:hidden;">
                    <div id="tui-image-editor" style="width:100%; height:100%;"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('style')
<style>
    .done-row td {
        background-color: #4DA8DA !important;
        color: white !important;
    }

    /* Step indicator styles */
    .step-indicator {
        display: flex;
        flex-direction: column;
        align-items: center;
        opacity: 0.4;
    }

    .step-indicator.active {
        opacity: 1;
    }

    .step-number {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #4e73df;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        margin-bottom: 4px;
    }

    .step-text {
        font-size: 0.8rem;
        color: #555;
    }

    .step-line {
        flex: 1;
        height: 2px;
        background: #ccc;
        align-self: center;
        margin: 0 10px;
        margin-bottom: 18px;
    }

    /* TUI Editor */
    #tui-editor-container {
        height: calc(100vh - 120px);
        min-height: 0;
    }

    #tui-image-editor {
        width: 100%;
        height: 100%;
    }

    .tie-btn-history,
    .tie-btn-reset,
    .tie-btn-deleteAll,
    .tie-color-fill,
    .triangle,
    .circle,
    .tie-icon-add-button,
    .tui-image-editor-partition {
        display: none !important;
    }

    /* Toolbar buttons - bigger for mobile */
    #custom-tui-toolbar .btn {
        padding: 0.6rem 0.8rem;
        font-size: 1.2rem;
        min-width: 48px;
        min-height: 48px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
    }
    #custom-tui-toolbar .btn i {
        font-size: 1.3rem;
    }
    #custom-tui-toolbar .btn-success,
    #custom-tui-toolbar .btn-secondary {
        padding: 0.6rem 1rem;
        font-size: 1rem;
        min-width: auto;
        min-height: 40px;
    }
    @media (max-width: 576px) {
        #custom-tui-toolbar {
            gap: 0.5rem !important;
            padding: 0.5rem !important;
        }
        #custom-tui-toolbar .btn {
            padding: 0.7rem 0.9rem;
            font-size: 1.3rem;
            min-width: 52px;
            min-height: 52px;
        }
        #custom-tui-toolbar .btn i {
            font-size: 1.4rem;
        }
        #custom-tui-toolbar .btn-success,
        #custom-tui-toolbar .btn-secondary {
            padding: 0.5rem 0.8rem;
            font-size: 0.9rem;
            min-height: 44px;
        }
    }

    /* Modal Font Size Increase */
    #viewTemuanModal .modal-body {
        font-size: 1.25rem;
    }

    #viewTemuanModal .modal-title {
        font-size: 1.6rem;
        font-weight: bold;
    }

    #viewTemuanModal .form-label {
        font-size: 1.35rem;
        font-weight: bold;
    }

    #viewTemuanModal .btn {
        font-size: 1.2rem;
    }

    #viewTemuanModal p,
    #viewTemuanModal span,
    #viewTemuanModal input,
    #viewTemuanModal textarea,
    #viewTemuanModal .input-group-text {
        font-size: 1.3rem;
    }
</style>
@endsection

@section('script')
<!-- TUI JS -->
<script src="{{ asset('assets/js/tui-code-snippet.js') }}"></script>
<script src="{{ asset('assets/js/tui-color-picker.js') }}"></script>
<script src="{{ asset('assets/js/fabric.min.js') }}"></script>
<script src="{{ asset('assets/js/tui-image-editor.js') }}"></script>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const viewModal = document.getElementById("viewTemuanModal");
        const statusTemuanId = document.getElementById("statusTemuanId");
        const statusSwitchInput = document.getElementById("statusSwitchInput");
        const statusForm = document.getElementById("statusForm");
        const updateTemuanForm = document.getElementById("updateTemuanForm");

        let temuanButtons = Array.from(document.querySelectorAll(".view-temuan"));
        let currentIndex = -1;

        // ============ TUI Image Editor ============
        let tuiEditor = null;
        let editedImageData = null;

        function openTuiEditor(imageUrl) {
            const modal = new bootstrap.Modal(document.getElementById('tuiEditorModal'));
            modal.show();

            modal._element.addEventListener('shown.bs.modal', () => {
                const container = document.getElementById('tui-image-editor');
                container.innerHTML = '';
                const editorContainer = document.getElementById('tui-editor-container');
                const containerW = editorContainer.clientWidth  || window.innerWidth;
                const containerH = editorContainer.clientHeight || (window.innerHeight - 120);

                tuiEditor = new tui.ImageEditor(container, {
                    usageStatistics: false,
                    cssMaxWidth: containerW,
                    cssMaxHeight: containerH,
                });

                tuiEditor.loadImageFromURL(imageUrl, 'uploaded').then(() => {
                    const canvas = tuiEditor._graphics.getCanvas();

                    // Bigger Fabric.js selection controls for mobile
                    const sc = getDisplayScale(canvas);
                    canvas.selectionColor = 'rgba(255,20,147,0.15)';
                    canvas.selectionBorderColor = '#FF1493';
                    fabric.Object.prototype.set({
                        borderColor: '#FF1493',
                        cornerColor: '#FF1493',
                        cornerStrokeColor: '#FF1493',
                        cornerSize: Math.round(20 * sc),
                        transparentCorners: false,
                        touchCornerSize: Math.round(28 * sc),
                        padding: Math.round(10 * sc),
                        rotatingPointOffset: Math.round(55 * sc)
                    });

                    const img = canvas.getObjects()[0];
                    if (img) {
                        img.set({
                            originX: 'center',
                            originY: 'center',
                            left: canvas.getWidth() / 2,
                            top: canvas.getHeight() / 2
                        });
                        canvas.centerObject(img);
                        canvas.renderAll();
                    }
                });
            }, { once: true });

            modal._element.addEventListener('hidden.bs.modal', () => {
                if (tuiEditor) {
                    tuiEditor.destroy();
                    tuiEditor = null;
                }
                setTimeout(() => {
                    const otherModal = document.querySelector('.modal.show');
                    if (otherModal) {
                        document.body.classList.add('modal-open');
                        document.body.style.overflow = 'hidden';
                        const modalBody = otherModal.querySelector('.modal-body');
                        if (modalBody) modalBody.style.overflowY = 'auto';
                        if (!document.querySelector('.modal-backdrop')) {
                            const backdrop = document.createElement('div');
                            backdrop.className = 'modal-backdrop fade show';
                            document.body.appendChild(backdrop);
                        }
                    } else {
                        document.body.classList.remove('modal-open');
                        document.body.style.overflow = '';
                    }
                }, 100);
            }, { once: true });
        }

        function getDisplayScale(canvas) {
            const displayW = canvas.getElement().offsetWidth || canvas.getElement().clientWidth || canvas.getWidth();
            return canvas.getWidth() / displayW;
        }

        function toCanvas(displayPx, canvas) {
            return displayPx * getDisplayScale(canvas);
        }

        // TUI toolbar tools
        $(document).on('click', '[data-tool]', function(e) {
            if (!tuiEditor) return;
            const action = $(this).data('tool');
            tuiEditor.stopDrawingMode();

            const canvas = tuiEditor._graphics.getCanvas();

            if (action === 'draw') {
                tuiEditor.startDrawingMode('FREE_DRAWING', {
                    width: toCanvas(10, canvas),
                    color: '#FF1493'
                });

            } else if (action === 'rect') {
                const rectW = toCanvas(250, canvas);
                const rectH = toCanvas(180, canvas);
                const strokeW = toCanvas(6, canvas);

                const rect = new fabric.Rect({
                    left: canvas.getWidth() / 2,
                    top: canvas.getHeight() / 2,
                    width: rectW,
                    height: rectH,
                    fill: 'transparent',
                    stroke: '#FF1493',
                    strokeWidth: strokeW,
                    originX: 'center',
                    originY: 'center'
                });

                canvas.add(rect);
                canvas.setActiveObject(rect);

            } else if (action === 'arrow') {
                const sz = toCanvas(80, canvas);
                const cx = canvas.getWidth() / 2;
                const cy = canvas.getHeight() / 2;
                const sw = toCanvas(4, canvas);
                const headSz = sz * 0.35;
                const shaftLen = sz * 0.6;
                const arrow = new fabric.Group([
                    new fabric.Rect({
                        left: -shaftLen * 0.45, top: -sw / 2,
                        width: shaftLen, height: sw,
                        fill: '#FF1493', originX: 'center', originY: 'center'
                    }),
                    new fabric.Triangle({
                        left: shaftLen * 0.25,
                        width: headSz, height: headSz,
                        fill: '#FF1493', originX: 'center', originY: 'center',
                        angle: 90
                    })
                ], { left: cx, top: cy, originX: 'center', originY: 'center' });
                canvas.add(arrow);
                canvas.setActiveObject(arrow);
                canvas.renderAll();
            } else if (action === 'rotate') {
                tuiEditor.rotate(90);
            } else if (action === 'undo') {
                tuiEditor.undo();
            } else if (action === 'redo') {
                tuiEditor.redo();
            } else if (action === 'delete') {
                const canvas = tuiEditor._graphics.getCanvas();
                const active = canvas.getActiveObject();
                if (active) {
                    canvas.remove(active);
                    canvas.renderAll();
                }
            }
        });

        // TUI save
        $(document).on('click', '#tui-save-btn', function() {
            const dataURL = tuiEditor.toDataURL({
                format: 'jpeg',
                quality: 0.85
            });
            const tuiModal = bootstrap.Modal.getInstance(document.getElementById('tuiEditorModal'));
            tuiModal.hide();

            // Update preview in add modal
            if ($('#addTemuanModal').hasClass('show')) {
                $('#previewAddFoto').attr('src', dataURL);
                editedImageData = dataURL;
            }
        });

        // ============ Add Temuan - 2 Step Flow ============
        let selectedNikPenemu = '';
        let selectedNamaPenemu = '';

        // Search NIK — when selected, go directly to step 2
        let nikSearchTimeout;
        document.getElementById('inputNikPenemu').addEventListener('input', function() {
            clearTimeout(nikSearchTimeout);
            const q = this.value.trim();
            selectedNikPenemu = '';

            if (q.length < 1) {
                document.getElementById('nikSearchResults').innerHTML = '';
                return;
            }
            nikSearchTimeout = setTimeout(() => {
                fetch(`{{ route('admin.employee.search') }}?q=${encodeURIComponent(q)}`)
                    .then(r => r.json())
                    .then(data => {
                        const container = document.getElementById('nikSearchResults');
                        container.innerHTML = '';
                        if (data.length === 0) {
                            container.innerHTML = '<div class="list-group-item text-muted">Tidak ditemukan</div>';
                        }
                        data.forEach(emp => {
                            const item = document.createElement('a');
                            item.href = '#';
                            item.className = 'list-group-item list-group-item-action';
                            item.innerHTML = `<strong>${emp.nama}</strong> <span class="text-muted">(${emp.nik})</span>`;
                            item.addEventListener('click', function(e) {
                                e.preventDefault();
                                selectedNikPenemu = emp.nik;
                                selectedNamaPenemu = emp.nama;
                                // Go directly to step 2
                                document.getElementById('step2PenemuName').textContent = emp.nama;
                                document.getElementById('step2PenemuNik').textContent = emp.nik;
                                goToStep(2);
                            });
                            container.appendChild(item);
                        });
                    });
            }, 300);
        });

        // Step navigation
        document.getElementById('btnBackStep1').addEventListener('click', () => goToStep(1));

        function goToStep(step) {
            document.getElementById('add-step-1').classList.toggle('d-none', step !== 1);
            document.getElementById('add-step-2').classList.toggle('d-none', step !== 2);
            document.getElementById('step-ind-1').classList.toggle('active', step >= 1);
            document.getElementById('step-ind-2').classList.toggle('active', step >= 2);
        }

        // Photo preview + edit option
        document.getElementById('addFotoTemuan').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const url = URL.createObjectURL(file);
                document.getElementById('previewAddFoto').src = url;
                document.getElementById('previewAddFotoSection').style.display = 'block';
                editedImageData = null; // Reset edited data
            }
        });

        // Edit foto button -> open TUI editor
        document.getElementById('btnEditAddFoto').addEventListener('click', function() {
            const src = document.getElementById('previewAddFoto').src;
            if (src) openTuiEditor(src);
        });

        // Click on preview to edit
        document.getElementById('previewAddFoto').addEventListener('click', function() {
            if (this.src) openTuiEditor(this.src);
        });

        // Save temuan
        document.getElementById('btnSaveTemuan').addEventListener('click', async function() {
            const desc = document.getElementById('addDescTemuan').value.trim();
            const fileInput = document.getElementById('addFotoTemuan');
            const file = fileInput.files[0];

            if (!file && !editedImageData) {
                alert('Mohon pilih foto temuan.');
                return;
            }
            if (!desc) {
                alert('Mohon isi deskripsi temuan.');
                return;
            }

            const formData = new FormData();
            formData.append('Desc_Temuan', desc);
            formData.append('Id_Patrol', '{{ $patrol->Id_Patrol }}');
            formData.append('nik_penemu', selectedNikPenemu);

            // If edited via TUI, send base64. Otherwise send file.
            if (editedImageData) {
                formData.append('Path_Temuan', editedImageData);
            } else {
                formData.append('Path_Temuan', file);
            }

            try {
                const response = await fetch("{{ route('temuan.store', ['id' => $patrol->Id_Patrol]) }}", {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const data = await response.json();
                if (data.success) {
                    location.reload();
                } else {
                    alert('Gagal menyimpan temuan: ' + (data.message || ''));
                }
            } catch (err) {
                console.error(err);
                alert('Error saat menyimpan temuan.');
            }
        });

        // Reset modal on close
        document.getElementById('addTemuanModal').addEventListener('hidden.bs.modal', function() {
            goToStep(1);
            selectedNikPenemu = '';
            selectedNamaPenemu = '';
            editedImageData = null;
            document.getElementById('inputNikPenemu').value = '';
            document.getElementById('nikSearchResults').innerHTML = '';
            document.getElementById('addFotoTemuan').value = '';
            document.getElementById('addDescTemuan').value = '';
            document.getElementById('previewAddFotoSection').style.display = 'none';
        });

        // ============ View Modal ============
        viewModal.addEventListener("show.bs.modal", function(event) {
            const button = event.relatedTarget;
            if (!button) return;
            currentIndex = temuanButtons.indexOf(button);
            loadTemuanData(button);
        });

        // Status switch
        statusSwitchInput.addEventListener("change", () => {
            const formData = new FormData(statusForm);
            fetch(statusForm.action, {
                    method: "POST",
                    body: formData,
                    headers: {
                        "X-Requested-With": "XMLHttpRequest"
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        const idTemuan = formData.get('Id_Temuan');
                        const rowEl = document.querySelector(`#example button[data-id="${idTemuan}"]`).closest("tr");
                        const viewBtn = rowEl.querySelector('button.view-temuan');
                        viewBtn.dataset.status = (statusSwitchInput.checked ? 'Done' : 'Pending');
                        if (statusSwitchInput.checked) {
                            rowEl.classList.add('done-row');
                        } else {
                            rowEl.classList.remove('done-row');
                        }
                        const table = $('#example').DataTable();
                        table.row(rowEl).invalidate().draw(false);
                        alert("Status berhasil diperbarui!");
                    } else {
                        alert("Gagal update status");
                    }
                })
                .catch(err => {
                    console.error(err);
                    alert("Error saat update status");
                });
        });

        // Next / Prev
        document.getElementById("nextTemuan").addEventListener("click", () => {
            if (currentIndex < temuanButtons.length - 1) {
                currentIndex++;
                loadTemuanData(temuanButtons[currentIndex]);
            }
        });
        document.getElementById("prevTemuan").addEventListener("click", () => {
            if (currentIndex > 0) {
                currentIndex--;
                loadTemuanData(temuanButtons[currentIndex]);
            }
        });

        function loadTemuanData(btn) {
            const id = btn.dataset.id;
            const groupListEl = document.getElementById('groupTemuanList');
            const singleLeftEl = document.getElementById('singleTemuanLeft');
            const singlePenemuWrap = document.getElementById('singlePenemuWrap');
            const singleDescTemuanWrap = document.getElementById('singleDescTemuanWrap');
            if (groupListEl) {
                let groupItems = [];
                try {
                    groupItems = JSON.parse(btn.dataset.groupItems || '[]');
                } catch (e) {}
                if (groupItems.length > 1) {
                    groupListEl.innerHTML = groupItems.map(item => `
                        <div class="border rounded p-2 mb-3 bg-white shadow-sm">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge bg-primary me-2">${item.number}</span>
                                <span class="fw-bold text-primary small">${item.penemu}</span>
                            </div>
                            ${item.foto ? `<img src="${item.foto}" class="img-fluid rounded mb-2" style="max-height: 250px; width: 100%; object-fit: contain;">` : ''}
                            <div class="small text-dark">${item.desc || '-'}</div>
                        </div>
                    `).join('');
                    groupListEl.classList.remove('d-none');
                    if (singleLeftEl) singleLeftEl.classList.add('d-none');
                    if (singlePenemuWrap) singlePenemuWrap.classList.add('invisible');
                    if (singleDescTemuanWrap) singleDescTemuanWrap.classList.add('invisible');
                } else {
                    groupListEl.innerHTML = '';
                    groupListEl.classList.add('d-none');
                    if (singleLeftEl) singleLeftEl.classList.remove('d-none');
                    if (singlePenemuWrap) singlePenemuWrap.classList.remove('invisible');
                    if (singleDescTemuanWrap) singleDescTemuanWrap.classList.remove('invisible');
                }
            }
            if (typeof window.applyRotationFromState === 'function') {
                window.applyRotationFromState(id);
            }
            statusTemuanId.value = id;
            document.getElementById("modalNamaPenemu").textContent = btn.dataset.namaPenemu || "-";
            document.getElementById("modalDescTemuan").textContent = btn.dataset.descTemuan || "-";
            document.getElementById("modalDescUpdate").textContent = btn.dataset.descUpdate || "-";

            document.getElementById("modalFotoTemuan").src = btn.dataset.fotoTemuan ?
                `../uploads/${btn.dataset.fotoTemuan}` : "../storage/no-img.jpeg";
            document.getElementById("modalFotoUpdate").src = btn.dataset.fotoUpdate ?
                `../uploads/${btn.dataset.fotoUpdate}` : "../storage/no-img.jpeg";

            statusSwitchInput.checked = (btn.dataset.status === "Done");
            updateTemuanForm.action = `../temuan/${id}`;
            statusForm.action = `../temuan/${id}/status`;

            // PIC Proses
            const picNik = btn.dataset.picProsesNik || '';
            const picName = btn.dataset.picProsesName || '';

            // Fill Update Form
            document.getElementById('pic_proses_nik_input').value = picNik;
            document.getElementById('pic_proses_search').value = '';
            const picManualInput = document.getElementById('picManualInput');
            if (picManualInput) picManualInput.value = '';
            document.getElementById('selectedPicProses').classList.add('d-none');

            // Determine Type
            let type = 'member';
            if (picNik) {
                // If numeric, assume Member (default)
                if (/^\d+$/.test(picNik)) {
                    type = 'member';
                    document.getElementById('selectedPicProsesText').textContent = `${picName} (${picNik})`;
                    document.getElementById('selectedPicProses').classList.remove('d-none');
                } else if (picNik === 'Leader') {
                    type = 'leader';
                } else if (picNik === 'Team') {
                    type = 'team';
                } else {
                    type = 'other';
                    if (picManualInput) picManualInput.value = picNik;
                }
            }

            // Set Radio
            const radio = document.querySelector(`input[name="pic_type"][value="${type}"]`);
            if (radio) radio.checked = true;

            // Trigger UI Update
            if (typeof togglePicInput === 'function') {
                togglePicInput();
            }

            // Display PIC Proses in View
            const picDisplayEl = document.getElementById('modalPicProsesName');
            if (picDisplayEl) {
                picDisplayEl.textContent = picNik ? (picName || picNik) : '-';
            }

            // Sequence Number
            const seqEl = document.getElementById('modalTemuanNo');
            if (seqEl) {
                seqEl.textContent = '#' + (btn.dataset.iteration || '');
                seqEl.className = 'badge bg-secondary ms-2 fs-5'; // Badge style
            }

            // Init Rotation State from DB
            rotationState[`temuan_${id}`] = parseInt(btn.dataset.rotateTemuan || 0);
            rotationState[`perbaikan_${id}`] = parseInt(btn.dataset.rotateUpdate || 0);
            if (typeof window.applyRotationFromState === 'function') {
                window.applyRotationFromState(id);
            }

            // Auto-fill form inputs with existing data (prevent data loss)
            const descUpdateInput = document.getElementById('Desc_Update_Temuan');
            if (descUpdateInput) {
                descUpdateInput.value = btn.dataset.descUpdate || '';
            }

            // Clear file input (user must explicitly upload new photo)
            const fileInput = document.getElementById('Path_Update_Temuan');
            if (fileInput) {
                fileInput.value = '';
                // Show info about existing photo
                const existingInfo = fileInput.parentElement.querySelector('.existing-foto-info');
                if (existingInfo) existingInfo.remove();
                if (btn.dataset.fotoUpdate) {
                    const info = document.createElement('small');
                    info.className = 'form-text text-muted existing-foto-info';
                    info.textContent = 'Foto saat ini tetap tersimpan. Upload baru hanya jika ingin mengganti.';
                    fileInput.parentElement.appendChild(info);
                }
            }
        }

        // ============ PIC Proses Search ============
        let picSearchTimeout;
        document.getElementById('pic_proses_search').addEventListener('input', function() {
            clearTimeout(picSearchTimeout);
            const q = this.value.trim();
            if (q.length < 1) {
                document.getElementById('picProsesResults').style.display = 'none';
                return;
            }
            picSearchTimeout = setTimeout(() => {
                fetch(`{{ route('admin.employee.search') }}?q=${encodeURIComponent(q)}`)
                    .then(r => r.json())
                    .then(data => {
                        const container = document.getElementById('picProsesResults');
                        container.innerHTML = '';
                        if (data.length === 0) {
                            container.innerHTML = '<div class="list-group-item text-muted">Tidak ditemukan</div>';
                        } else {
                            data.forEach(emp => {
                                const item = document.createElement('a');
                                item.href = '#';
                                item.className = 'list-group-item list-group-item-action';
                                item.textContent = `${emp.nama} (${emp.nik})`;
                                item.addEventListener('click', function(e) {
                                    e.preventDefault();
                                    document.getElementById('pic_proses_nik_input').value = emp.nik;
                                    document.getElementById('pic_proses_search').value = '';
                                    document.getElementById('selectedPicProsesText').textContent = `${emp.nama} (${emp.nik})`;
                                    document.getElementById('selectedPicProses').classList.remove('d-none');
                                    container.style.display = 'none';
                                });
                                container.appendChild(item);
                            });
                        }
                        container.style.display = 'block';
                    });
            }, 300);
        });

        document.getElementById('clearPicProses').addEventListener('click', function() {
            document.getElementById('pic_proses_nik_input').value = '';
            document.getElementById('selectedPicProses').classList.add('d-none');
        });

        // ============ Multi-Type PIC Logic ============
        const picRadios = document.getElementsByName('pic_type');
        picRadios.forEach(radio => {
            radio.addEventListener('change', togglePicInput);
        });

        const picManualInput = document.getElementById('picManualInput');
        if (picManualInput) {
            picManualInput.addEventListener('input', function() {
                document.getElementById('pic_proses_nik_input').value = this.value;
            });
        }

        function togglePicInput() {
            const checkedRadio = document.querySelector('input[name="pic_type"]:checked');
            if (!checkedRadio) return;
            const type = checkedRadio.value;

            const searchContainer = document.getElementById('picSearchContainer');
            const manualContainer = document.getElementById('picManualContainer');
            const hiddenInput = document.getElementById('pic_proses_nik_input');

            // Hide all
            if (searchContainer) searchContainer.classList.add('d-none');
            if (manualContainer) manualContainer.classList.add('d-none');

            // Show based on type
            if (type === 'member') {
                if (searchContainer) searchContainer.classList.remove('d-none');
            } else if (type === 'leader') {
                hiddenInput.value = 'Leader';
            } else if (type === 'team') {
                hiddenInput.value = 'Team';
            } else {
                // Lain-lain
                if (manualContainer) manualContainer.classList.remove('d-none');
                if (picManualInput) hiddenInput.value = picManualInput.value;
            }
        }

        // Validate Update Form (PIC Proses Required) AND AJAX Submit
        const updateTemuanFormElement = document.getElementById('updateTemuanForm');
        if (updateTemuanFormElement) {
            updateTemuanFormElement.addEventListener('submit', function(e) {
                e.preventDefault();

                const picNik = document.getElementById('pic_proses_nik_input').value;
                if (!picNik) {
                    alert('Mohon pilih PIC Proses terlebih dahulu.');
                    return;
                }

                const formData = new FormData(this);
                const actionUrl = this.action;
                const submitBtn = this.querySelector('button[type="submit"]');
                submitBtn.disabled = true;
                const originalText = submitBtn.innerHTML;
                submitBtn.textContent = "Menyimpan...";

                fetch(actionUrl, {
                        method: "POST",
                        body: formData,
                        headers: {
                            "X-Requested-With": "XMLHttpRequest"
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            alert(data.message);

                            // Update modal foto & desc
                            if (data.full_path_update) {
                                const modalImg = document.getElementById("modalFotoUpdate");
                                if (modalImg) modalImg.src = data.full_path_update;
                            }
                            const modalDesc = document.getElementById("modalDescUpdate");
                            if (modalDesc) modalDesc.textContent = data.desc_update || "-";

                            // Update btn data attributes
                            const statusTemuanIdVal = document.getElementById("statusTemuanId").value;
                            const btn = document.querySelector(`button.view-temuan[data-id="${statusTemuanIdVal}"]`);
                            if (btn) {
                                btn.dataset.fotoUpdate = data.path_update || "";
                                btn.dataset.descUpdate = data.desc_update || "";
                                btn.dataset.picProsesNik = data.pic_nik || "";
                                btn.dataset.picProsesName = data.pic_name || "";

                                // Update table cells (0:No, 1:Penemu, 2:FotoTem, 3:DescTem, 4:FotoUpd, 5:DescUpd, 6:PIC, 7:Act)
                                const row = btn.closest("tr");
                                if (row) {
                                    const cells = row.querySelectorAll("td");

                                    // Cell 4: Foto Perbaikan
                                    if (data.full_path_update && cells[4]) {
                                        cells[4].innerHTML = `<img src="${data.full_path_update}" style="max-height:100px;">`;
                                    }

                                    // Cell 5: Hasil Perbaikan
                                    if (cells[5]) {
                                        cells[5].textContent = data.desc_update || "";
                                    }

                                    // Cell 6: PIC
                                    if (cells[6]) {
                                        let picDisplay = data.pic_name || data.pic_nik || "-";
                                        cells[6].innerHTML = `<div style="max-height: 100px; overflow-y: auto;">
                                        <span class="badge bg-info text-white">${picDisplay}</span>
                                    </div>`;

                                        // Make sure modal span is updated too
                                        const modalPicProsesName = document.getElementById('modalPicProsesName');
                                        if (modalPicProsesName) {
                                            modalPicProsesName.textContent = picDisplay;
                                        }
                                    }
                                }
                            }

                            // Reset file input
                            const fileInput = this.querySelector('input[type="file"]');
                            if (fileInput) fileInput.value = "";

                            // Also hide existing foto info text if uploaded
                            if (data.path_update) {
                                const existingInfo = fileInput.parentElement ? fileInput.parentElement.querySelector('.existing-foto-info') : null;
                                if (existingInfo) existingInfo.remove();
                            }

                        } else {
                            alert("Gagal update perbaikan: " + (data.message || ''));
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        alert("Error saat update perbaikan");
                    })
                    .finally(() => {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalText;
                    });
            });
        }
    });
</script>

<script>
    $(document).ready(function() {
        var table;
        if ($.fn.DataTable.isDataTable('#example')) {
            table = $('#example').DataTable();
            table.order([]).page.len(100).draw();
        } else {
            table = $('#example').DataTable({
                order: [],
                pageLength: 100,
                lengthMenu: [
                    [10, 25, 50, 100, -1],
                    [10, 25, 50, 100, "All"]
                ]
            });
        }

        function applyRowHighlight() {
            $('#example tbody tr').each(function() {
                const btn = this.querySelector('button.view-temuan');
                if (!btn) return;
                if ((btn.dataset.status || '').toLowerCase() === 'done') {
                    this.classList.add('done-row');
                } else {
                    this.classList.remove('done-row');
                }
            });
        }
        applyRowHighlight();
        table.on('draw', applyRowHighlight);
    });
</script>

<script>
    // Store rotation per ID (Session only)
    let rotationState = {};

    function applyRotationFromState(id) {
        const tKey = `temuan_${id}`;
        const pKey = `perbaikan_${id}`;

        const tDeg = rotationState[tKey] || 0;
        const pDeg = rotationState[pKey] || 0;

        const imgTemuan = document.getElementById('modalFotoTemuan');
        const imgPerbaikan = document.getElementById('modalFotoUpdate');

        if (imgTemuan) {
            const tIsVertical = (tDeg === 90 || tDeg === 270);
            const tScale = tIsVertical ? 0.7 : 1;
            imgTemuan.style.transform = `rotate(${tDeg}deg) scale(${tScale})`;
        }
        if (imgPerbaikan) {
            const pIsVertical = (pDeg === 90 || pDeg === 270);
            const pScale = pIsVertical ? 0.7 : 1;
            imgPerbaikan.style.transform = `rotate(${pDeg}deg) scale(${pScale})`;
        }
    }

    // Expose globally
    window.applyRotationFromState = applyRotationFromState;

    function rotateImage(imgId, degrees) {
        const id = document.getElementById('statusTemuanId').value;
        if (!id) return;

        const img = document.getElementById(imgId);
        if (!img) return;

        // Determine type based on ID
        const type = imgId === 'modalFotoTemuan' ? 'temuan' : 'perbaikan';
        const key = `${type}_${id}`;

        // Update rotation state
        let current = rotationState[key] || 0;
        current = ((current + degrees) % 360 + 360) % 360;
        rotationState[key] = current;

        // Apply transform with scaling if needed (90 or 270 degrees)
        const isVertical = (current === 90 || current === 270);
        const scale = isVertical ? 0.7 : 1;
        img.style.transform = `rotate(${current}deg) scale(${scale})`;

        // Save to DB
        fetch(`../temuan/${id}/rotate`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    type: type,
                    angle: current
                })
            }).then(res => res.json())
            .then(data => {
                if (data.success) {
                    // Update local button data attribute
                    const btn = document.querySelector(`button.view-temuan[data-id="${id}"]`);
                    if (btn) {
                        if (type === 'temuan') btn.dataset.rotateTemuan = current;
                        if (type === 'perbaikan') btn.dataset.rotateUpdate = current;
                    }
                }
            })
            .catch(err => console.error("Rotation save failed", err));
    }

    // Modal show listener not needed to reset, as loadTemuanData handles it.
    // We keep an empty listener or remove it to avoid errors if something expects it.
    document.getElementById('viewTemuanModal').addEventListener('show.bs.modal', function(event) {
        // Handled by loadTemuanData
    });

    // === Pengelompokan Temuan ===
    (function() {
        const bar = document.createElement('div');
        bar.id = 'groupActionBar';
        bar.className = 'position-fixed bottom-0 start-50 translate-middle-x mb-3 px-4 py-2 bg-dark text-white rounded-pill shadow-lg d-none align-items-center gap-3';
        bar.style.zIndex = '1060';
        bar.innerHTML = `
            <span id="selectedCountText" class="small fw-bold">0 temuan dipilih</span>
            <button type="button" id="btnGroupSelected" class="btn btn-sm btn-primary rounded-pill">
                <i class="fas fa-object-group me-1"></i> Gabungkan Kelompok
            </button>
            <button type="button" id="btnCancelGroup" class="btn btn-sm btn-outline-light rounded-pill">Batal</button>
        `;
        document.body.appendChild(bar);

        // Pastikan semua checkbox tidak tercentang saat halaman dimuat
        document.querySelectorAll('.temuan-checkbox').forEach(cb => {
            cb.checked = false;
            cb.closest('tr')?.classList.remove('table-warning');
        });

        function updateBar() {
            const checked = document.querySelectorAll('.temuan-checkbox:checked');
            if (checked.length >= 2) {
                document.getElementById('selectedCountText').textContent = checked.length + ' temuan dipilih';
                bar.classList.remove('d-none');
                bar.classList.add('d-flex');
            } else {
                bar.classList.add('d-none');
                bar.classList.remove('d-flex');
            }
        }

        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('temuan-checkbox')) {
                e.target.closest('tr').classList.toggle('table-warning', e.target.checked);
                updateBar();
            }
            if (e.target.id === 'selectAllTemuan') {
                document.querySelectorAll('.temuan-checkbox').forEach(cb => {
                    cb.checked = e.target.checked;
                    cb.closest('tr').classList.toggle('table-warning', cb.checked);
                });
                updateBar();
            }
        });

        document.getElementById('btnCancelGroup').addEventListener('click', function() {
            document.querySelectorAll('.temuan-checkbox').forEach(cb => {
                cb.checked = false;
                cb.closest('tr').classList.remove('table-warning');
            });
            const selectAll = document.getElementById('selectAllTemuan');
            if (selectAll) selectAll.checked = false;
            updateBar();
        });

        document.getElementById('btnGroupSelected').addEventListener('click', function() {
            const ids = Array.from(document.querySelectorAll('.temuan-checkbox:checked')).map(cb => cb.value);
            if (ids.length < 2) return;

            fetch(`{{ route('temuan.group', $patrol->Id_Patrol) }}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ temuan_ids: ids })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    document.querySelectorAll('.temuan-checkbox').forEach(cb => cb.checked = false);
                    location.reload();
                } else {
                    alert(data.message || 'Gagal mengelompokkan temuan.');
                }
            });
        });

        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.ungroup-btn');
            if (!btn) return;
            const id = btn.dataset.id;
            if (!confirm('Pisahkan temuan ini dari kelompoknya?')) return;

            fetch(`{{ url('temuan') }}/${id}/ungroup`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    document.querySelectorAll('.temuan-checkbox').forEach(cb => cb.checked = false);
                    location.reload();
                } else {
                    alert(data.message || 'Gagal memisahkan temuan.');
                }
            });
        });
    })();
</script>
@endsection