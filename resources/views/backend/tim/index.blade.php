@extends('layouts.backend.main')

@section('content')
    <div class="card">
        <div class="card-header">
            {{-- <h4 class="card-title mb-0">{{ $title }}</h4> --}}
        </div>
        <!-- end card header -->

        <div class="card-body">
            <div id="customerList">
                <div class="row g-4 mb-3">

                    
                    <div class="col-sm">
                        <div class="d-flex justify-content-sm-end">
                            <div class="search-box ms-2">
                                <input type="text" class="form-control search" placeholder="Search...">
                                <i class="ri-search-line search-icon"></i>
                            </div>
                        </div>
                    </div>
                </div>


                {{-- TABEL DATA TIM --}}
                <div class="table-responsive table-card mt-3 mb-1">
                    <table class="table align-middle table-nowrap table-hover" id="customerTable">
                        <thead class="table-light">
                            <tr>
                                <th class="sort" data-sort="no">No</th>
                                <th class="sort" data-sort="nama">Nama</th>
                                <th class="sort" data-sort="logo">Logo</th>
                                <th class="sort" data-sort="action">Action</th>
                            </tr>
                        </thead>
                        <tbody class="list form-check-all">
                            @foreach ($tim as $t)
                                <tr>
                                    <td class="no">{{ $loop->iteration }}</td>
                                    <td class="nama">{{ $t->nama_tim }}</td>
                                    <td class="logo">
                                        @if ($t->logo == 'default.png')
                                            <span>Belum Upload Foto</span>
                                        @elseif (filter_var($t->logo, FILTER_VALIDATE_URL))
                                            <img src="{{ $t->logo }}" alt="Logo tim" style="width: 50px; height: 50px; object-fit: cover;">
                                        @else
                                            <img src="{{ asset('storage/' . $t->logo) }}" alt="Logo tim" style="width: 50px; height: 50px; object-fit: cover;">
                                        @endif
                                    </td>
                                    <td class="action">
                                        <div class="d-flex gap-2">
                                            <div class="detail">
                                                <a class="btn btn-sm btn-primary edit-item-btn" href="{{ route('tim.show', ['tim' => $t->id]) }}">Detail</a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>


                    <div class="noresult" style="display: none">
                        <div class="text-center">
                            <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop"
                                colors="primary:#121331,secondary:#08a88a" style="width:75px;height:75px">
                            </lord-icon>
                            <h5 class="mt-2">Sorry! No Result Found</h5>
                            {{-- <p class="text-muted mb-0">We've searched more than 150+ Orders We did not find any
                                            orders for you search.</p> --}}
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end">
                    <div class="pagination-wrap hstack gap-2">
                        <a class="page-item pagination-prev disabled" href="#">
                            Previous
                        </a>
                        <ul class="pagination listjs-pagination mb-0"></ul>
                        <a class="page-item pagination-next" href="#">
                            Next
                        </a>
                    </div>
                </div>
            </div>
        </div><!-- end card -->
    </div>
@endsection
