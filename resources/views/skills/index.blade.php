@extends('layouts.app')

@section('title', 'Skill Saya')

@section('content')
<style>
    body {
        background-color: #f5e6d3;
    }

    .skill-card {
        background: #fffaf3;
        border-radius: 24px;
        box-shadow: 0 15px 40px rgba(111, 78, 55, 0.25);
        padding: 40px;
        max-width: 900px;
        margin: auto;
        animation: fadeUp 0.8s ease;
    }

    @keyframes fadeUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .skill-title {
        text-align: center;
        font-weight: 700;
        color: #6f4e37;
        letter-spacing: 1px;
    }

    .divider {
        width: 80px;
        height: 4px;
        background: #a97c50;
        margin: 15px auto 35px;
        border-radius: 50px;
    }

    .form-control {
        border-radius: 14px;
        border: 1px solid #d8b892;
    }

    .form-control:focus {
        box-shadow: none;
        border-color: #a97c50;
    }

    .btn-brown {
        background-color: #6f4e37;
        color: #fffaf3;
        border: none;
        border-radius: 14px;
        padding: 8px 20px;
    }

    .btn-brown:hover {
        background-color: #5a3d2b;
        color: #fffaf3;
    }

    table {
        background: #fffaf3;
        border-radius: 18px;
        overflow: hidden;
    }

    table th {
        background-color: #a97c50 !important;
        color: #fffaf3;
        text-align: center;
    }

    table td {
        text-align: center;
        color: #6f4e37;
    }

    .table-bordered th,
    .table-bordered td {
        border-color: #e5c7a3;
    }

    .btn-soft {
        background-color: #c19a6b;
        color: #fffaf3;
        border-radius: 12px;
        border: none;
        padding: 6px 14px;
    }

    .btn-soft:hover {
        background-color: #a97c50;
    }

    .back-btn {
        margin-top: 25px;
        text-align: center;
    }

    .back-btn a {
        background-color: #c19a6b;
        color: #fffaf3;
        border-radius: 14px;
        padding: 8px 25px;
        text-decoration: none;
    }

    .back-btn a:hover {
        background-color: #a97c50;
        color: #fffaf3;
    }

    @media (max-width: 768px) {
        .skill-card {
            padding: 25px 20px;
        }
    }
</style>

<div class="skill-card">

    <h3 class="skill-title">Daftar Skill</h3>
    <div class="divider"></div>

    
    <form action="{{ route('skills.store') }}" method="POST" class="mb-4">
        @csrf
        <div class="input-group">
            <input
                type="text"
                name="name"
                class="form-control"
                placeholder="Contoh: HTML, CSS, Laravel"
                required
            >
            <button class="btn btn-brown ms-2">
                Tambah
            </button>
        </div>
    </form>

   
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th style="width:70px">No</th>
                    <th>Nama Skill</th>
                    <th style="width:120px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($skills as $skill)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $skill->name }}</td>
                    <td>
                        <form action="{{ route('skills.destroy', $skill->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Hapus skill ini?')" class="btn-soft">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" style="color:#a97c50">
                        Belum ada skill
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    
    <div class="back-btn">
        <a href="/">⬅ Kembali ke Profil</a>
    </div>

</div>
@endsection
