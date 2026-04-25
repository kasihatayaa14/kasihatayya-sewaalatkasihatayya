@extends('layouts.appuser')

@section('content')

<div class="card">
    <div class="card-header bg-info">
        <h3 class="card-title text-white">Detail User</h3>
        <a href="{{ route('user.index') }}" class="btn btn-light btn-sm float-right">Kembali</a>
    </div>

    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th>Nama</th>
                <td>{{ $data->nama }}</td>
            </tr>
            <tr>
                <th>Username</th>
                <td>{{ $data->username }}</td>
            </tr>
            <tr>
                <th>Role</th>
                <td>
                    @if($data->role == 'admin')
                        <span class="badge badge-danger">Admin</span>
                    @else
                        <span class="badge badge-success">Petugas</span>
                    @endif
                </td>
            </tr>
        </table>
    </div>
</div>

@endsection