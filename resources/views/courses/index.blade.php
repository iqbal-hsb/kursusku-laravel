@extends('layouts.app')

@section('title', 'Daftar Kursus')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-1">Daftar Kursus</h1>
            <p class="text-muted mb-0">Data diambil dari MySQL melalui Eloquent.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="btn btn-primary fw-bold">
            + Tambah Kursus
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- FORM PENCARIAN & FILTER --}}
    <form method="GET" action="{{ route('courses.index') }}" class="row g-2 mb-4" id="filter-form">
        <div class="col-md-6">
            <input type="search" id="live-search" name="q" value="{{ $search ?? '' }}" class="form-control" placeholder="Cari kode atau nama kursus...">
        </div>
        <div class="col-md-3">
            <select id="status-filter" name="status" class="form-select">
                <option value="">Semua Status</option>
                <option value="open" @selected(($status ?? '') === 'open')>Open</option>
                <option value="closed" @selected(($status ?? '') === 'closed')>Closed</option>
                <option value="draft" @selected(($status ?? '') === 'draft')>Draft</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-primary" type="submit">Cari</button>
            <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            @include('courses._results')
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    $(document).ready(function() {
        let searchTimer;
        function loadCourses(url = '{{ route('courses.index') }}') {
            const q = $('#live-search').val();
            const status = $('#status-filter').val();
            $('#course-results').css('opacity', '0.5');
            $.get(url, { q: q, status: status, partial: 1 })
                .done(function (html) { $('#course-results').replaceWith(html); })
                .always(function() { $('#course-results').css('opacity', '1'); });
        }
        $('#live-search').on('input', function () {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(function () { loadCourses(); }, 300);
        });
        $('#status-filter').on('change', function () { loadCourses(); });
        $(document).on('click', '#course-results .pagination a', function (e) {
            e.preventDefault();
            loadCourses($(this).attr('href'));
        });
        $('#filter-form').on('submit', function(e) {
            e.preventDefault();
            loadCourses();
        });
    });
</script>
@endsection