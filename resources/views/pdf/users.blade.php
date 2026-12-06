@extends('pdf.layout')

@section('title', 'Daftar Pengguna')

@section('content')
    <table>
        <thead>
            <tr>
                <th class="center">No</th>
                <th>Role</th>
                <th>Nama</th>
                <th>Username</th>
                <th>Email</th>
                <th>No Telp</th>
                <th>Alamat</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $user)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td><span class="badge {{ $user->isAdmin() ? 'badge-admin' : 'badge-kasir' }}">{{ $user->level }}</span></td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->username }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone }}</td>
                    <td>{{ $user->address }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="center muted">Belum ada pengguna.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
