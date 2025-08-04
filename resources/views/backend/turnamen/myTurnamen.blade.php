@extends('layouts.backend.main')

@section('content')
    <div class="card">
        <div class="card-header">
            <h4 class="card-title mb-0">{{ $title }}</h4>
        </div><!-- end card header -->

        <div class="card-body">
            <div id="customerList">
                <div class="row g-4 mb-3">
                    <div class="col-sm-auto">
                        <div>
                            {{-- <button type="button" class="btn btn-success add-btn" data-bs-toggle="modal" id="create-btn"
                                data-bs-target="#showModal"><i class="ri-add-line align-bottom me-1"></i> Tambah</button>
                            <button class="btn btn-soft-danger" onClick="deleteMultiple()"><i
                                                class="ri-delete-bin-2-line"></i></button> --}}
                        </div>
                    </div>
                    <div class="col-sm">
                        <div class="d-flex justify-content-sm-end">
                            {{-- <div class="search-box ms-2">
                                            <input type="text" class="form-control search" placeholder="Search...">
                                            <i class="ri-search-line search-icon"></i>
                                        </div> --}}
                        </div>
                    </div>
                </div>

                <div class="table-responsive table-card">
                    <table class="table table-nowrap mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="" id="cardtableCheck">
                                        <label class="form-check-label" for="cardtableCheck"></label>
                                    </div>
                                </th>
                                <th scope="col">Id</th>
                                <th scope="col">Name</th>
                                <th scope="col">Date</th>
                                <th scope="col">Total</th>
                                <th scope="col">Status</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value=""
                                            id="cardtableCheck01">
                                        <label class="form-check-label" for="cardtableCheck01"></label>
                                    </div>
                                </td>
                                <td><a href="#" class="fw-semibold">#VL2110</a></td>
                                <td>William Elmore</td>
                                <td>07 Oct, 2021</td>
                                <td>$24.05</td>
                                <td><span class="badge bg-success">Paid</span></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-light">Details</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value=""
                                            id="cardtableCheck02">
                                        <label class="form-check-label" for="cardtableCheck02"></label>
                                    </div>
                                </td>
                                <td><a href="#" class="fw-semibold">#VL2109</a></td>
                                <td>Georgie Winters</td>
                                <td>07 Oct, 2021</td>
                                <td>$26.15</td>
                                <td><span class="badge bg-success">Paid</span></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-light">Details</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value=""
                                            id="cardtableCheck03">
                                        <label class="form-check-label" for="cardtableCheck03"></label>
                                    </div>
                                </td>
                                <td><a href="#" class="fw-semibold">#VL2108</a></td>
                                <td>Whitney Meier</td>
                                <td>06 Oct, 2021</td>
                                <td>$21.25</td>
                                <td><span class="badge bg-danger">Refund</span></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-light">Details</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value=""
                                            id="cardtableCheck04">
                                        <label class="form-check-label" for="cardtableCheck04"></label>
                                    </div>
                                </td>
                                <td><a href="#" class="fw-semibold">#VL2107</a></td>
                                <td>Justin Maier</td>
                                <td>05 Oct, 2021</td>
                                <td>$25.03</td>
                                <td><span class="badge bg-success">Paid</span></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-light">Details</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- <div class="d-flex justify-content-end">
                    <div class="pagination-wrap hstack gap-2">
                        <a class="page-item pagination-prev disabled" href="#">
                            Previous
                        </a>
                        <ul class="pagination listjs-pagination mb-0"></ul>
                        <a class="page-item pagination-next" href="#">
                            Next
                        </a>
                    </div>
                </div> --}}
            </div>
        </div><!-- end card -->
    </div>
@endsection
