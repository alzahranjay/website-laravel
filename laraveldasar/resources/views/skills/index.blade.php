@extends('layouts.app')

@section('title', 'Skill Saya')

@section('content')
<div class="card shadow">
    <div class="card-body">

        <h4>📋 List Skill 📋 </h4>

        <form action="{{ route('skills.store') }}" method="POST" class="mb-3">
            @csrf
            <div class="input-group">
                <input type="text" name="name" class="form-control" placeholder="Contoh: programming" required>
                <button class="btn btn-primary"
                style="background:#dbeafe;color:#1e40af;border-radius:12px;">add</button>
            </div>
        </form>

        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Skill Name</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($skills as $skill)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $skill->name }}</td>
                    <td>
                        <form action="{{ route('skills.destroy', $skill->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Hapus skill?')" class="btn btn-danger btn-sm">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <a href="/" class="btn mt-3" 
        style="background:#e9d5ff;color:#5b21b6;border-radius:12px;">⬅ Back to profil</a>

    </div>
</div>
@endsection
