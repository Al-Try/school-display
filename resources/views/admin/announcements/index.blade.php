@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h3>Manajemen Informasi Display</h3>

    <form action="{{ route('announcements.store') }}" method="POST" enctype="multipart/form-data" class="mt-3">
        @csrf
        <div class="row">
            <div class="col-md-6">
                <label>Judul</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label>Jenis Media</label>
                <select name="media_type" class="form-select">
                    <option value="text">Text</option>
                    <option value="image">Image</option>
                    <option value="video">Video</option>
                </select>
            </div>
        </div>
        <div class="mt-3">
            <label>Isi Informasi</label>
            <textarea name="content" class="form-control"></textarea>
        </div>
        <div class="mt-3">
            <label>Upload Media</label>
            <input type="file" name="media_path" class="form-control">
        </div>
        <button class="btn btn-primary mt-3">Simpan</button>
    </form>

    <hr>

    <h5>Daftar Informasi</h5>
    <table class="table mt-3">
        <thead>
            <tr><th>Judul</th><th>Media</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @foreach ($announcements as $item)
                <tr>
                    <td>{{ $item->title }}</td>
                    <td>{{ $item->media_type }}</td>
                    <td>
                        <form action="{{ route('announcements.destroy', $item) }}" method="POST">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
