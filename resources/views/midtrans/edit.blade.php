@extends('layout.app')

@section('content')
<div class="container">
    <h3>Setting Midtrans</h3>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('midtrans.update') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Server Key</label>
            <input type="text" name="server_key" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Client Key</label>
            <input type="text" name="client_key" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>
                <input type="checkbox" name="is_production" value="1">
                Mode Production
            </label>
        </div>

        <button class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
