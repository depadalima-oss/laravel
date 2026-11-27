
@extends('templates.layout')

@push('style')
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/css/tabulator_bootstrap5.min.css"
        crossorigin="anonymous" />
@endpush

@section('content')

    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Products</h1>
                </div>

                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item">
                                <a href="#">Home</a>
                            </li>
                            <li class="breadcrumb-item active">
                                Products
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">

                    <div class="card">

                        <!-- HEADER -->
                        <div class="card-header">

                            <button type="button"
                                class="btn btn-primary"
                                data-bs-toggle="modal"
                                data-bs-target="#createProductModal">

                                <i class="bi bi-plus-circle me-1"></i>
                                PRODUCT

                            </button>

                        </div>

                        <!-- BODY -->
                        <div class="card-body">

                            @if (session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif

                            @if (session('error'))
                                <div class="alert alert-danger">
                                    {{ session('error') }}
                                </div>
                            @endif

                            <!-- EXPORT BUTTON -->
                            <div class="d-flex gap-2 mb-3">

                                <button id="export-csv"
                                    type="button"
                                    class="btn btn-sm btn-outline-secondary">

                                    <i class="bi bi-filetype-csv me-1"></i>
                                    Export CSV

                                </button>

                                <button id="export-json"
                                    type="button"
                                    class="btn btn-sm btn-outline-secondary">

                                    <i class="bi bi-filetype-json me-1"></i>
                                    Export JSON

                                </button>

                                <button id="print-table"
                                    type="button"
                                    class="btn btn-sm btn-outline-secondary">

                                    <i class="bi bi-printer me-1"></i>
                                    Print

                                </button>

                            </div>

                            <!-- PRODUCT TABLE -->
                           <div id="product-table"
    aria-label="Products"
    data-validation-errors="{{ $errors->any() ? '1' : '0' }}">
</div>

                            <!-- PAGINATION -->
                            <div id="table-pagination"
                                class="d-flex flex-wrap gap-2 justify-content-end mt-2">
                            </div>

                        </div>

                        <!-- FOOTER -->
                        <div class="card-footer">
                            Copyright &copy; 2026
                            <strong>ZieMarket</strong>. All rights reserved.
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>

@endsection


<!-- MODAL TAMBAH PRODUCT -->
@section('modal')
    @include('products.modal')
@endsection


@push('script')

<script src="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/js/tabulator.min.js"
    crossorigin="anonymous"></script>

<script>

    document.addEventListener('DOMContentLoaded', () => {

        // PRODUCT TABLE
        const table = new Tabulator('#product-table', {

            ajaxURL: "{{ route('products.api') }}",

            layout: 'fitColumns',

            filterMode: 'local',

            pagination: 'local',

            paginationElement: document.getElementById('table-pagination'),

            paginationSize: 10,

            paginationSizeSelector: [10, 25, 50, 100],

            movableColumns: true,

            columns: [

                {
                    title: 'ID',
                    field: 'id',
                    width: 80,
                    headerSort: true,
                },

                {
                    title: 'Product Name',
                    field: 'name',
                },

                {
                    title: 'Price',
                    field: 'price',
                },

                {
                    title: 'Stock',
                    field: 'stock',
                    width: 120,
                },

                // EDIT DAN HAPUS
                {
                    title: 'Aksi',

                    field: 'id',

                    formatter: function (cell) {

                        const id = cell.getValue();

                        const editUrl =
                            "{{ url('products') }}/" + id + "/edit";

                        return `
                            <a href="${editUrl}"
                                class="btn btn-success btn-sm me-1">

                                <i class="bi bi-pencil-square"></i>
                                Edit

                            </a>

                            <button type="button"
                                onclick="deleteProduct(${id})"
                                class="btn btn-danger btn-sm">

                                <i class="bi bi-trash"></i>
                                Hapus

                            </button>
                        `;

                    },

                    headerSort: false,

                    width: 200,

                    hozAlign: 'center',

                },

            ],

        });


        // PAGINATION STYLE
        table.on('renderComplete', () => {

            document.querySelectorAll(
                '#table-pagination button'
            ).forEach((button) => {

                button.classList.add(
                    'btn',
                    'btn-sm',
                    'btn-outline-secondary'
                );

            });

        });


        // EXPORT CSV
        document.getElementById('export-csv')
            .addEventListener('click', () => {

                table.download('csv', 'products.csv');

            });


        // EXPORT JSON
        document.getElementById('export-json')
            .addEventListener('click', () => {

                table.download('json', 'products.json');

            });


        // PRINT
        document.getElementById('print-table')
            .addEventListener('click', () => {

                table.print(false, true);

            });


        // SHOW MODAL IF VALIDATION ERROR
const hasValidationErrors =
    document.getElementById('product-table')
        .dataset.validationErrors === '1';

if (hasValidationErrors) {

    const modalElement =
        document.getElementById('createProductModal');

    bootstrap.Modal.getOrCreateInstance(modalElement).show();

}

    });


    // DELETE PRODUCT
    function deleteProduct(id) {

        const confirmation = confirm(
            'Apakah kamu yakin ingin menghapus produk ini?'
        );

        if (!confirmation) {
            return;
        }

        // Membuat form DELETE
        const form = document.createElement('form');

        form.method = 'POST';

        form.action = "{{ url('products') }}/" + id;

        // CSRF TOKEN
        const csrf = document.createElement('input');

        csrf.type = 'hidden';

        csrf.name = '_token';

        csrf.value = "{{ csrf_token() }}";

        form.appendChild(csrf);

        // METHOD DELETE
        const method = document.createElement('input');

        method.type = 'hidden';

        method.name = '_method';

        method.value = 'DELETE';

        form.appendChild(method);

        document.body.appendChild(form);

        // Kirim form ke Laravel
        form.submit();

    }

</script>

@endpush
