@extends('layouts.dashboard.template')

@section('content')
    <div class="card">
        <div class="card-header">
            <h5>Form Edit Akreditasi</h5>
        </div>
        <div class="card-block">
            <form id="form-akreditasi" action="{{ route('akreditasi.update', $akreditasi) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('pages.akreditasi._form')
            </form>
        </div>
    </div>
@endsection
