@php
    $ageGroups = ['senior', 'u23', 'u21', 'u18', 'u16', 'u14', 'u12', 'u10', 'u8'];
    $pemainByAgeGroup = [];
    foreach ($ageGroups as $ageGroup) {
        $pemainByAgeGroup[$ageGroup] = $tim->pemain->filter(function ($pemain) use ($ageGroup) {
            return $pemain->age_groups === $ageGroup;
        });
    }
@endphp

<div class="tab-pane fade" id="projects" role="tabpanel">
    @if ($tim->user->id == auth()->user()->id)
        <div class="d-flex my-2">
            <div class="flex-shrink-0">
                <a href="javascript:void(0);" class="btn btn-outline-success" data-bs-toggle="modal"
                    data-bs-target="#showModal"><i class="ri-add-fill align-bottom"></i> Tambah pemain</a>
            </div>
            @include('backend.pemain.component.add')
        </div>
    @endif
    <div class="card">
        <div class="card-body">
            <!-- Nav tabs -->

            <ul class="nav nav-pills nav-custom-outline nav-primary mb-3" role="tablist">
                <li class="nav-item waves-effect waves-light" role="presentation">
                    <a class="nav-link active" data-bs-toggle="tab" href="#border-nav-all-player" role="tab" aria-selected="false">All Player</a>
                </li>
                <li class="nav-item waves-effect waves-light" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" href="#border-nav-senior" role="tab" aria-selected="false">Senior</a>
                </li>
                <li class="nav-item waves-effect waves-light" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" href="#border-nav-u23" role="tab" aria-selected="true">U-23</a>
                </li>
                <li class="nav-item waves-effect waves-light" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" href="#border-nav-u21" role="tab" aria-selected="false">U-21</a>
                </li>
                <li class="nav-item waves-effect waves-light" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" href="#border-nav-u18" role="tab" aria-selected="false">U-18</a>
                </li>
                <li class="nav-item waves-effect waves-light" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" href="#border-nav-u16" role="tab" aria-selected="false">U-16</a>
                </li>
                <li class="nav-item waves-effect waves-light" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" href="#border-nav-u14" role="tab" aria-selected="false">U-14</a>
                </li>
                <li class="nav-item waves-effect waves-light" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" href="#border-nav-u12" role="tab" aria-selected="false">U-12</a>
                </li>
                <li class="nav-item waves-effect waves-light" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" href="#border-nav-u10" role="tab" aria-selected="false">U-10</a>
                </li>
                <li class="nav-item waves-effect waves-light" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" href="#border-nav-u8" role="tab" aria-selected="false">U-8</a>
                </li>
            </ul>
    
            <!-- Tab content -->
            <div class="tab-content text-muted">
                {{-- All Player --}}
                <div class="tab-pane active show" id="border-nav-all-player" role="tabpanel">
                    <div class="row">
                        @forelse ($tim->pemain as $p)
                            <div class="col-xxl-4 col-sm-6">
                                <div class="card profile-project-card profile-project-primary">
                                    <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#loginModals{{ $p->id }}">
                                        <div class="card-body p-4">
                                            <div class="d-flex">
                                                @if ($p->foto != null && Storage::disk('public')->exists($p->foto))
                                                    <img src="{{ asset('storage/' . $p->foto) }}" alt="{{ ucwords($p->nama_lengkap) }}" class="img-thumbnail rounded-circle me-4" style="width: 80px;">
                                                @elseif ($p->foto && filter_var($p->foto, FILTER_VALIDATE_URL))
                                                    <img src="{{ $p->foto }}" alt="{{ ucwords($p->nama_lengkap) }}" class="img-thumbnail rounded-circle me-4" style="width: 80px;">
                                                @else
                                                    <img src="{{ asset('assets/default.png') }}" alt="{{ ucwords($p->nama_lengkap) }}" class="img-thumbnail rounded-circle me-4" style="width: 80px;">
                                                @endif
                                                <div class="flex-grow-1 text-muted overflow-hidden">
                                                    <h5 class="fs-14 text-truncate">{{ ucwords($p->nama_lengkap) }}</h5>
                                                    <p class="text-muted text-truncate mb-0">Posisi : <span class="fw-semibold text-dark">{{ $p->posisi }}</span></p>
                                                    <p class="text-muted text-truncate mb-0">Join Date : <span class="fw-semibold text-dark">{{ date('d F Y', strtotime($p->created_at)) }}</span></p>
                                                </div>
                                                <div class="flex-shrink-0 ms-2">
                                                    <div class="badge badge-soft-primary fs-10">Pemain</div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                    @if ($tim->user->id == auth()->user()->id)
                                        <div class="d-flex justify-content-end p-3 p-3">
                                            <button type="button" class="btn rounded-pill btn-sm btn-warning waves-effect waves-light me-1" data-bs-toggle="modal" data-bs-target="#showModal{{ $p->id }}">
                                                <i class="ri-pencil-line"></i>
                                            </button>
                                            <form action="{{ route('pemain.destroy', $p->id) }}" method="post" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn rounded-pill btn-sm btn-danger waves-effect waves-light" onclick="return confirm('Ingin menghapus data?')">
                                                    <i class="ri-delete-bin-line"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="p-4">
                                <h1 class="text-muted text-center">No Data</h1>
                                <p class="text-muted text-center">Silahkan tambah pemain!</p>
                            </div>
                        @endforelse
                    </div>
                </div>
                {{-- Senior Player --}}
                <div class="tab-pane" id="border-nav-senior" role="tabpanel">
                    <div class="row">
                        @forelse ($pemainByAgeGroup['senior'] as $p)
                            <div class="col-xxl-4 col-sm-6">
                                <div class="card profile-project-card profile-project-primary">
                                    <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#loginModals{{ $p->id }}">
                                        <div class="card-body p-4">
                                            <div class="d-flex">
                                                @if ($p->foto != null && Storage::disk('public')->exists($p->foto))
                                                    <img src="{{ asset('storage/' . $p->foto) }}" alt="{{ ucwords($p->nama_lengkap) }}" class="img-thumbnail rounded-circle me-4" style="width: 80px;">
                                                @elseif ($p->foto && filter_var($p->foto, FILTER_VALIDATE_URL))
                                                    <img src="{{ $p->foto }}" alt="{{ ucwords($p->nama_lengkap) }}" class="img-thumbnail rounded-circle me-4" style="width: 80px;">
                                                @else
                                                    <img src="{{ asset('assets/default.png') }}" alt="{{ ucwords($p->nama_lengkap) }}" class="img-thumbnail rounded-circle me-4" style="width: 80px;">
                                                @endif
                                                <div class="flex-grow-1 text-muted overflow-hidden">
                                                    <h5 class="fs-14 text-truncate">{{ ucwords($p->nama_lengkap) }}</h5>
                                                    <p class="text-muted text-truncate mb-0">Posisi : <span class="fw-semibold text-dark">{{ $p->posisi }}</span></p>
                                                    <p class="text-muted text-truncate mb-0">Join Date : <span class="fw-semibold text-dark">{{ date('d F Y', strtotime($p->created_at)) }}</span></p>
                                                </div>
                                                <div class="flex-shrink-0 ms-2">
                                                    <div class="badge badge-soft-primary fs-10">Pemain</div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                    @if ($tim->user->id == auth()->user()->id)
                                        <div class="d-flex justify-content-end p-3">
                                            <button type="button" class="btn rounded-pill btn-sm btn-warning waves-effect waves-light me-1" data-bs-toggle="modal" data-bs-target="#showModal{{ $p->id }}">
                                                <i class="ri-pencil-line"></i>
                                            </button>
                                            <form action="{{ route('pemain.destroy', $p->id) }}" method="post" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn rounded-pill btn-sm btn-danger waves-effect waves-light" onclick="return confirm('Ingin menghapus data?')">
                                                    <i class="ri-delete-bin-line"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="p-4">
                                <h1 class="text-muted text-center">No Data</h1>
                                <p class="text-muted text-center">Silahkan tambah pemain!</p>
                            </div>
                        @endforelse
                    </div>
                </div>
                {{-- U23 Player --}}
                <div class="tab-pane" id="border-nav-u23" role="tabpanel">
                    <div class="row">
                        @forelse ($pemainByAgeGroup['u23'] as $p)
                            <div class="col-xxl-4 col-sm-6">
                                <div class="card profile-project-card profile-project-primary">
                                    <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#loginModals{{ $p->id }}">
                                        <div class="card-body p-4">
                                            <div class="d-flex">
                                                @if ($p->foto != null && Storage::disk('public')->exists($p->foto))
                                                    <img src="{{ asset('storage/' . $p->foto) }}" alt="{{ ucwords($p->nama_lengkap) }}" class="img-thumbnail rounded-circle me-4" style="width: 80px;">
                                                @elseif ($p->foto && filter_var($p->foto, FILTER_VALIDATE_URL))
                                                    <img src="{{ $p->foto }}" alt="{{ ucwords($p->nama_lengkap) }}" class="img-thumbnail rounded-circle me-4" style="width: 80px;">
                                                @else
                                                    <img src="{{ asset('assets/default.png') }}" alt="{{ ucwords($p->nama_lengkap) }}" class="img-thumbnail rounded-circle me-4" style="width: 80px;">
                                                @endif
                                                <div class="flex-grow-1 text-muted overflow-hidden">
                                                    <h5 class="fs-14 text-truncate">{{ ucwords($p->nama_lengkap) }}</h5>
                                                    <p class="text-muted text-truncate mb-0">Posisi : <span class="fw-semibold text-dark">{{ $p->posisi }}</span></p>
                                                    <p class="text-muted text-truncate mb-0">Join Date : <span class="fw-semibold text-dark">{{ date('d F Y', strtotime($p->created_at)) }}</span></p>
                                                </div>
                                                <div class="flex-shrink-0 ms-2">
                                                    <div class="badge badge-soft-primary fs-10">Pemain</div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                    @if ($tim->user->id == auth()->user()->id)
                                        <div class="d-flex justify-content-end p-3">
                                            <button type="button" class="btn rounded-pill btn-sm btn-warning waves-effect waves-light me-1" data-bs-toggle="modal" data-bs-target="#showModal{{ $p->id }}">
                                                <i class="ri-pencil-line"></i>
                                            </button>
                                            <form action="{{ route('pemain.destroy', $p->id) }}" method="post" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn rounded-pill btn-sm btn-danger waves-effect waves-light" onclick="return confirm('Ingin menghapus data?')">
                                                    <i class="ri-delete-bin-line"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="p-4">
                                <h1 class="text-muted text-center">No Data</h1>
                                <p class="text-muted text-center">Silahkan tambah pemain!</p>
                            </div>
                        @endforelse
                    </div>
                </div>
                {{-- U21 Player --}}
                <div class="tab-pane" id="border-nav-u21" role="tabpanel">
                    <div class="row">
                        @forelse ($pemainByAgeGroup['u21'] as $p)
                            <div class="col-xxl-4 col-sm-6">
                                <div class="card profile-project-card profile-project-primary">
                                    <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#loginModals{{ $p->id }}">
                                        <div class="card-body p-4">
                                            <div class="d-flex">
                                                @if ($p->foto != null && Storage::disk('public')->exists($p->foto))
                                                    <img src="{{ asset('storage/' . $p->foto) }}" alt="{{ ucwords($p->nama_lengkap) }}" class="img-thumbnail rounded-circle me-4" style="width: 80px;">
                                                @elseif ($p->foto && filter_var($p->foto, FILTER_VALIDATE_URL))
                                                    <img src="{{ $p->foto }}" alt="{{ ucwords($p->nama_lengkap) }}" class="img-thumbnail rounded-circle me-4" style="width: 80px;">
                                                @else
                                                    <img src="{{ asset('assets/default.png') }}" alt="{{ ucwords($p->nama_lengkap) }}" class="img-thumbnail rounded-circle me-4" style="width: 80px;">
                                                @endif
                                                <div class="flex-grow-1 text-muted overflow-hidden">
                                                    <h5 class="fs-14 text-truncate">{{ ucwords($p->nama_lengkap) }}</h5>
                                                    <p class="text-muted text-truncate mb-0">Posisi : <span class="fw-semibold text-dark">{{ $p->posisi }}</span></p>
                                                    <p class="text-muted text-truncate mb-0">Join Date : <span class="fw-semibold text-dark">{{ date('d F Y', strtotime($p->created_at)) }}</span></p>
                                                </div>
                                                <div class="flex-shrink-0 ms-2">
                                                    <div class="badge badge-soft-primary fs-10">Pemain</div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                    @if ($tim->user->id == auth()->user()->id)
                                        <div class="d-flex justify-content-end p-3">
                                            <button type="button" class="btn rounded-pill btn-sm btn-warning waves-effect waves-light me-1" data-bs-toggle="modal" data-bs-target="#showModal{{ $p->id }}">
                                                <i class="ri-pencil-line"></i>
                                            </button>
                                            <form action="{{ route('pemain.destroy', $p->id) }}" method="post" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn rounded-pill btn-sm btn-danger waves-effect waves-light" onclick="return confirm('Ingin menghapus data?')">
                                                    <i class="ri-delete-bin-line"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="p-4">
                                <h1 class="text-muted text-center">No Data</h1>
                                <p class="text-muted text-center">Silahkan tambah pemain!</p>
                            </div>
                        @endforelse
                    </div>
                </div>
                {{-- U18 Player --}}
                <div class="tab-pane" id="border-nav-u18" role="tabpanel">
                    <div class="row">
                        @forelse ($pemainByAgeGroup['u18'] as $p)
                            <div class="col-xxl-4 col-sm-6">
                                <div class="card profile-project-card profile-project-primary">
                                    <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#loginModals{{ $p->id }}">
                                        <div class="card-body p-4">
                                            <div class="d-flex">
                                                @if ($p->foto != null && Storage::disk('public')->exists($p->foto))
                                                    <img src="{{ asset('storage/' . $p->foto) }}" alt="{{ ucwords($p->nama_lengkap) }}" class="img-thumbnail rounded-circle me-4" style="width: 80px;">
                                                @elseif ($p->foto && filter_var($p->foto, FILTER_VALIDATE_URL))
                                                    <img src="{{ $p->foto }}" alt="{{ ucwords($p->nama_lengkap) }}" class="img-thumbnail rounded-circle me-4" style="width: 80px;">
                                                @else
                                                    <img src="{{ asset('assets/default.png') }}" alt="{{ ucwords($p->nama_lengkap) }}" class="img-thumbnail rounded-circle me-4" style="width: 80px;">
                                                @endif
                                                <div class="flex-grow-1 text-muted overflow-hidden">
                                                    <h5 class="fs-14 text-truncate">{{ ucwords($p->nama_lengkap) }}</h5>
                                                    <p class="text-muted text-truncate mb-0">Posisi : <span class="fw-semibold text-dark">{{ $p->posisi }}</span></p>
                                                    <p class="text-muted text-truncate mb-0">Join Date : <span class="fw-semibold text-dark">{{ date('d F Y', strtotime($p->created_at)) }}</span></p>
                                                </div>
                                                <div class="flex-shrink-0 ms-2">
                                                    <div class="badge badge-soft-primary fs-10">Pemain</div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                    @if ($tim->user->id == auth()->user()->id)
                                        <div class="d-flex justify-content-end p-3">
                                            <button type="button" class="btn rounded-pill btn-sm btn-warning waves-effect waves-light me-1" data-bs-toggle="modal" data-bs-target="#showModal{{ $p->id }}">
                                                <i class="ri-pencil-line"></i>
                                            </button>
                                            <form action="{{ route('pemain.destroy', $p->id) }}" method="post" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn rounded-pill btn-sm btn-danger waves-effect waves-light" onclick="return confirm('Ingin menghapus data?')">
                                                    <i class="ri-delete-bin-line"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="p-4">
                                <h1 class="text-muted text-center">No Data</h1>
                                <p class="text-muted text-center">Silahkan tambah pemain!</p>
                            </div>
                        @endforelse
                    </div>
                </div>
                {{-- U16 Player --}}
                <div class="tab-pane" id="border-nav-u16" role="tabpanel">
                    <div class="row">
                        @forelse ($pemainByAgeGroup['u16'] as $p)
                            <div class="col-xxl-4 col-sm-6">
                                <div class="card profile-project-card profile-project-primary">
                                    <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#loginModals{{ $p->id }}">
                                        <div class="card-body p-4">
                                            <div class="d-flex">
                                                @if ($p->foto != null && Storage::disk('public')->exists($p->foto))
                                                    <img src="{{ asset('storage/' . $p->foto) }}" alt="{{ ucwords($p->nama_lengkap) }}" class="img-thumbnail rounded-circle me-4" style="width: 80px;">
                                                @elseif ($p->foto && filter_var($p->foto, FILTER_VALIDATE_URL))
                                                    <img src="{{ $p->foto }}" alt="{{ ucwords($p->nama_lengkap) }}" class="img-thumbnail rounded-circle me-4" style="width: 80px;">
                                                @else
                                                    <img src="{{ asset('assets/default.png') }}" alt="{{ ucwords($p->nama_lengkap) }}" class="img-thumbnail rounded-circle me-4" style="width: 80px;">
                                                @endif
                                                <div class="flex-grow-1 text-muted overflow-hidden">
                                                    <h5 class="fs-14 text-truncate">{{ ucwords($p->nama_lengkap) }}</h5>
                                                    <p class="text-muted text-truncate mb-0">Posisi : <span class="fw-semibold text-dark">{{ $p->posisi }}</span></p>
                                                    <p class="text-muted text-truncate mb-0">Join Date : <span class="fw-semibold text-dark">{{ date('d F Y', strtotime($p->created_at)) }}</span></p>
                                                </div>
                                                <div class="flex-shrink-0 ms-2">
                                                    <div class="badge badge-soft-primary fs-10">Pemain</div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                    @if ($tim->user->id == auth()->user()->id)
                                        <div class="d-flex justify-content-end p-3">
                                            <button type="button" class="btn rounded-pill btn-sm btn-warning waves-effect waves-light me-1" data-bs-toggle="modal" data-bs-target="#showModal{{ $p->id }}">
                                                <i class="ri-pencil-line"></i>
                                            </button>
                                            <form action="{{ route('pemain.destroy', $p->id) }}" method="post" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn rounded-pill btn-sm btn-danger waves-effect waves-light" onclick="return confirm('Ingin menghapus data?')">
                                                    <i class="ri-delete-bin-line"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="p-4">
                                <h1 class="text-muted text-center">No Data</h1>
                                <p class="text-muted text-center">Silahkan tambah pemain!</p>
                            </div>
                        @endforelse
                    </div>
                </div>
                {{-- U14 Player --}}
                <div class="tab-pane" id="border-nav-u14" role="tabpanel">
                    <div class="row">
                        @forelse ($pemainByAgeGroup['u14'] as $p)
                            <div class="col-xxl-4 col-sm-6">
                                <div class="card profile-project-card profile-project-primary">
                                    <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#loginModals{{ $p->id }}">
                                        <div class="card-body p-4">
                                            <div class="d-flex">
                                                @if ($p->foto != null && Storage::disk('public')->exists($p->foto))
                                                    <img src="{{ asset('storage/' . $p->foto) }}" alt="{{ ucwords($p->nama_lengkap) }}" class="img-thumbnail rounded-circle me-4" style="width: 80px;">
                                                @elseif ($p->foto && filter_var($p->foto, FILTER_VALIDATE_URL))
                                                    <img src="{{ $p->foto }}" alt="{{ ucwords($p->nama_lengkap) }}" class="img-thumbnail rounded-circle me-4" style="width: 80px;">
                                                @else
                                                    <img src="{{ asset('assets/default.png') }}" alt="{{ ucwords($p->nama_lengkap) }}" class="img-thumbnail rounded-circle me-4" style="width: 80px;">
                                                @endif
                                                <div class="flex-grow-1 text-muted overflow-hidden">
                                                    <h5 class="fs-14 text-truncate">{{ ucwords($p->nama_lengkap) }}</h5>
                                                    <p class="text-muted text-truncate mb-0">Posisi : <span class="fw-semibold text-dark">{{ $p->posisi }}</span></p>
                                                    <p class="text-muted text-truncate mb-0">Join Date : <span class="fw-semibold text-dark">{{ date('d F Y', strtotime($p->created_at)) }}</span></p>
                                                </div>
                                                <div class="flex-shrink-0 ms-2">
                                                    <div class="badge badge-soft-primary fs-10">Pemain</div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                    @if ($tim->user->id == auth()->user()->id)
                                        <div class="d-flex justify-content-end p-3">
                                            <button type="button" class="btn rounded-pill btn-sm btn-warning waves-effect waves-light me-1" data-bs-toggle="modal" data-bs-target="#showModal{{ $p->id }}">
                                                <i class="ri-pencil-line"></i>
                                            </button>
                                            <form action="{{ route('pemain.destroy', $p->id) }}" method="post" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn rounded-pill btn-sm btn-danger waves-effect waves-light" onclick="return confirm('Ingin menghapus data?')">
                                                    <i class="ri-delete-bin-line"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="p-4">
                                <h1 class="text-muted text-center">No Data</h1>
                                <p class="text-muted text-center">Silahkan tambah pemain!</p>
                            </div>
                        @endforelse
                    </div>
                </div>
                {{-- U12 Player --}}
                <div class="tab-pane" id="border-nav-u12" role="tabpanel">
                    <div class="row">
                        @forelse ($pemainByAgeGroup['u12'] as $p)
                            <div class="col-xxl-4 col-sm-6">
                                <div class="card profile-project-card profile-project-primary">
                                    <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#loginModals{{ $p->id }}">
                                        <div class="card-body p-4">
                                            <div class="d-flex">
                                                @if ($p->foto != null && Storage::disk('public')->exists($p->foto))
                                                    <img src="{{ asset('storage/' . $p->foto) }}" alt="{{ ucwords($p->nama_lengkap) }}" class="img-thumbnail rounded-circle me-4" style="width: 80px;">
                                                @elseif ($p->foto && filter_var($p->foto, FILTER_VALIDATE_URL))
                                                    <img src="{{ $p->foto }}" alt="{{ ucwords($p->nama_lengkap) }}" class="img-thumbnail rounded-circle me-4" style="width: 80px;">
                                                @else
                                                    <img src="{{ asset('assets/default.png') }}" alt="{{ ucwords($p->nama_lengkap) }}" class="img-thumbnail rounded-circle me-4" style="width: 80px;">
                                                @endif
                                                <div class="flex-grow-1 text-muted overflow-hidden">
                                                    <h5 class="fs-14 text-truncate">{{ ucwords($p->nama_lengkap) }}</h5>
                                                    <p class="text-muted text-truncate mb-0">Posisi : <span class="fw-semibold text-dark">{{ $p->posisi }}</span></p>
                                                    <p class="text-muted text-truncate mb-0">Join Date : <span class="fw-semibold text-dark">{{ date('d F Y', strtotime($p->created_at)) }}</span></p>
                                                </div>
                                                <div class="flex-shrink-0 ms-2">
                                                    <div class="badge badge-soft-primary fs-10">Pemain</div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                    @if ($tim->user->id == auth()->user()->id)
                                        <div class="d-flex justify-content-end p-3">
                                            <button type="button" class="btn rounded-pill btn-sm btn-warning waves-effect waves-light me-1" data-bs-toggle="modal" data-bs-target="#showModal{{ $p->id }}">
                                                <i class="ri-pencil-line"></i>
                                            </button>
                                            <form action="{{ route('pemain.destroy', $p->id) }}" method="post" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn rounded-pill btn-sm btn-danger waves-effect waves-light" onclick="return confirm('Ingin menghapus data?')">
                                                    <i class="ri-delete-bin-line"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="p-4">
                                <h1 class="text-muted text-center">No Data</h1>
                                <p class="text-muted text-center">Silahkan tambah pemain!</p>
                            </div>
                        @endforelse
                    </div>
                </div>
                {{-- U10 Player --}}
                <div class="tab-pane" id="border-nav-u10" role="tabpanel">
                    <div class="row">
                        @forelse ($pemainByAgeGroup['u10'] as $p)
                            <div class="col-xxl-4 col-sm-6">
                                <div class="card profile-project-card profile-project-primary">
                                    <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#loginModals{{ $p->id }}">
                                        <div class="card-body p-4">
                                            <div class="d-flex">
                                                @if ($p->foto != null && Storage::disk('public')->exists($p->foto))
                                                    <img src="{{ asset('storage/' . $p->foto) }}" alt="{{ ucwords($p->nama_lengkap) }}" class="img-thumbnail rounded-circle me-4" style="width: 80px;">
                                                @elseif ($p->foto && filter_var($p->foto, FILTER_VALIDATE_URL))
                                                    <img src="{{ $p->foto }}" alt="{{ ucwords($p->nama_lengkap) }}" class="img-thumbnail rounded-circle me-4" style="width: 80px;">
                                                @else
                                                    <img src="{{ asset('assets/default.png') }}" alt="{{ ucwords($p->nama_lengkap) }}" class="img-thumbnail rounded-circle me-4" style="width: 80px;">
                                                @endif
                                                <div class="flex-grow-1 text-muted overflow-hidden">
                                                    <h5 class="fs-14 text-truncate">{{ ucwords($p->nama_lengkap) }}</h5>
                                                    <p class="text-muted text-truncate mb-0">Posisi : <span class="fw-semibold text-dark">{{ $p->posisi }}</span></p>
                                                    <p class="text-muted text-truncate mb-0">Join Date : <span class="fw-semibold text-dark">{{ date('d F Y', strtotime($p->created_at)) }}</span></p>
                                                </div>
                                                <div class="flex-shrink-0 ms-2">
                                                    <div class="badge badge-soft-primary fs-10">Pemain</div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                    @if ($tim->user->id == auth()->user()->id)
                                        <div class="d-flex justify-content-end p-3">
                                            <button type="button" class="btn rounded-pill btn-sm btn-warning waves-effect waves-light me-1" data-bs-toggle="modal" data-bs-target="#showModal{{ $p->id }}">
                                                <i class="ri-pencil-line"></i>
                                            </button>
                                            <form action="{{ route('pemain.destroy', $p->id) }}" method="post" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn rounded-pill btn-sm btn-danger waves-effect waves-light" onclick="return confirm('Ingin menghapus data?')">
                                                    <i class="ri-delete-bin-line"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="p-4">
                                <h1 class="text-muted text-center">No Data</h1>
                                <p class="text-muted text-center">Silahkan tambah pemain!</p>
                            </div>
                        @endforelse
                    </div>
                </div>
                {{-- U8 Player --}}
                <div class="tab-pane" id="border-nav-u8" role="tabpanel">
                    <div class="row">
                        @forelse ($pemainByAgeGroup['u8'] as $p)
                            <div class="col-xxl-4 col-sm-6">
                                <div class="card profile-project-card profile-project-primary">
                                    <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#loginModals{{ $p->id }}">
                                        <div class="card-body p-4">
                                            <div class="d-flex">
                                                @if ($p->foto != null && Storage::disk('public')->exists($p->foto))
                                                    <img src="{{ asset('storage/' . $p->foto) }}" alt="{{ ucwords($p->nama_lengkap) }}" class="img-thumbnail rounded-circle me-4" style="width: 80px;">
                                                @elseif ($p->foto && filter_var($p->foto, FILTER_VALIDATE_URL))
                                                    <img src="{{ $p->foto }}" alt="{{ ucwords($p->nama_lengkap) }}" class="img-thumbnail rounded-circle me-4" style="width: 80px;">
                                                @else
                                                    <img src="{{ asset('assets/default.png') }}" alt="{{ ucwords($p->nama_lengkap) }}" class="img-thumbnail rounded-circle me-4" style="width: 80px;">
                                                @endif
                                                <div class="flex-grow-1 text-muted overflow-hidden">
                                                    <h5 class="fs-14 text-truncate">{{ ucwords($p->nama_lengkap) }}</h5>
                                                    <p class="text-muted text-truncate mb-0">Posisi : <span class="fw-semibold text-dark">{{ $p->posisi }}</span></p>
                                                    <p class="text-muted text-truncate mb-0">Join Date : <span class="fw-semibold text-dark">{{ date('d F Y', strtotime($p->created_at)) }}</span></p>
                                                </div>
                                                <div class="flex-shrink-0 ms-2">
                                                    <div class="badge badge-soft-primary fs-10">Pemain</div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                    @if ($tim->user->id == auth()->user()->id)
                                        <div class="d-flex justify-content-end p-3">
                                            <button type="button" class="btn rounded-pill btn-sm btn-warning waves-effect waves-light me-1" data-bs-toggle="modal" data-bs-target="#showModal{{ $p->id }}">
                                                <i class="ri-pencil-line"></i>
                                            </button>
                                            <form action="{{ route('pemain.destroy', $p->id) }}" method="post" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn rounded-pill btn-sm btn-danger waves-effect waves-light" onclick="return confirm('Ingin menghapus data?')">
                                                    <i class="ri-delete-bin-line"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="p-4">
                                <h1 class="text-muted text-center">No Data</h1>
                                <p class="text-muted text-center">Silahkan tambah pemain!</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('backend.tim.component.modal_squad')
        @if ($tim->user->id == auth()->user()->id)
            @foreach ($tim->pemain as $p)
                <div class="modal fade" id="showModal{{ $p->id }}" tabindex="-1"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-header bg-light p-3">
                                <h5 class="modal-title" id="exampleModalLabel">Edit Data</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                                    id="close-modal"></button>
                            </div>


                            {{-- FORM EDIT --}}
                            @include('backend.pemain.component.edit')
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    <!--end card-body-->
</div>
<!--end card-->
</div>
