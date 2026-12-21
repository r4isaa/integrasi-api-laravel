<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku - Integrasi API</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            color: #1f2937;
        }

        .container {
            max-width: 1150px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        h1 {
            color: #1d4ed8;
            margin-bottom: 8px;
        }

        h2 {
            color: #1d4ed8;
            font-size: 20px;
        }

        .subtitle {
            color: #6b7280;
        }

        .back {
            background: #4b5563;
            color: white;
            padding: 11px 18px;
            border-radius: 7px;
            text-decoration: none;
        }

        .form-box, .table-box {
            background: white;
            padding: 22px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        label {
            font-size: 14px;
            font-weight: bold;
        }

        input {
            padding: 11px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            font-size: 14px;
            width: 100%;
        }

        input:focus {
            outline: none;
            border-color: #2563eb;
        }

        .btn {
            display: inline-block;
            border: none;
            cursor: pointer;
            padding: 10px 15px;
            border-radius: 7px;
            font-size: 14px;
            text-decoration: none;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-warning {
            background: #f59e0b;
            color: white;
        }

        .btn-danger {
            background: #dc2626;
            color: white;
        }

        .btn-secondary {
            background: #6b7280;
            color: white;
        }

        .alert {
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .table-box {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }

        th {
            background: #eff6ff;
            color: #1d4ed8;
        }

        .actions {
            display: flex;
            gap: 7px;
        }

        .actions form {
            margin: 0;
        }

        .total {
            color: #6b7280;
            margin-top: 18px;
        }

        @media (max-width: 650px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .header {
                align-items: flex-start;
                gap: 15px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Katalog Buku</h1>
            <p class="subtitle">
                Pengelolaan data buku lokal dan integrasi Open Library API.
            </p>
        </div>

        <a href="/" class="back">Kembali</a>
    </div>

    @if (session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert error">
            <strong>Terjadi kesalahan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- FORM TAMBAH BUKU -->
    <div class="form-box">
        <h2>Tambah Buku</h2>

        <form action="{{ route('web.books.store') }}" method="POST">
            @csrf

            <div class="form-grid">

                <div class="form-group">
                    <label>ID Eksternal</label>
                    <input
                        type="text"
                        name="external_id"
                        value="{{ old('external_id') }}"
                        placeholder="/works/OL12345W"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Judul Buku</label>
                    <input
                        type="text"
                        name="title"
                        value="{{ old('title') }}"
                        placeholder="Masukkan judul buku"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Nama Penulis</label>
                    <input
                        type="text"
                        name="author_name"
                        value="{{ old('author_name') }}"
                        placeholder="Contoh: Penulis A, Penulis B"
                    >
                </div>

                <div class="form-group">
                    <label>Tahun Terbit</label>
                    <input
                        type="number"
                        name="first_publish_year"
                        value="{{ old('first_publish_year') }}"
                        placeholder="Contoh: 2024"
                    >
                </div>

            </div>

            <br>

            <button type="submit" class="btn btn-primary">
                + Tambah Buku
            </button>
        </form>
    </div>

    <!-- TABEL DATA BUKU -->
    <div class="table-box">
        <h2>Daftar Data Buku</h2>

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>ID Eksternal</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Tahun Terbit</th>
                    <th>Sinkronisasi Terakhir</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($books as $book)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $book->external_id }}</td>

                        <td>{{ $book->title }}</td>

                        <td>
                            {{ implode(', ', $book->author_name ?? []) ?: '-' }}
                        </td>

                        <td>{{ $book->first_publish_year ?? '-' }}</td>

                        <td>
                            {{ $book->synced_at?->format('d-m-Y H:i') ?? '-' }}
                        </td>

                        <td>
                            <div class="actions">

                                <button
                                    type="button"
                                    class="btn btn-warning edit-button"
                                    data-id="{{ $book->id }}"
                                    data-external-id="{{ $book->external_id }}"
                                    data-title="{{ $book->title }}"
                                    data-author="{{ implode(', ', $book->author_name ?? []) }}"
                                    data-year="{{ $book->first_publish_year }}"
                                >
                                    Edit
                                </button>

                                <form
                                    action="{{ route('web.books.destroy', $book->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus buku ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="7" style="text-align:center">
                            Belum ada data buku.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- FORM EDIT BUKU -->
    <div class="form-box" id="editForm" style="display:none;">

        <h2>Edit Data Buku</h2>

        <form id="updateForm" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">

                <div class="form-group">
                    <label>ID Eksternal</label>
                    <input
                        type="text"
                        name="external_id"
                        id="edit_external_id"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Judul Buku</label>
                    <input
                        type="text"
                        name="title"
                        id="edit_title"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Nama Penulis</label>
                    <input
                        type="text"
                        name="author_name"
                        id="edit_author_name"
                    >
                </div>

                <div class="form-group">
                    <label>Tahun Terbit</label>
                    <input
                        type="number"
                        name="first_publish_year"
                        id="edit_year"
                    >
                </div>

            </div>

            <br>

            <button type="submit" class="btn btn-primary">
                Simpan Perubahan
            </button>

            <button
                type="button"
                class="btn btn-secondary"
                onclick="closeEdit()"
            >
                Batal
            </button>
        </form>

    </div>

    <p class="total">
        Total buku: {{ $books->count() }}
    </p>

</div>

<script>
    const updateForm = document.getElementById('updateForm');

    document.querySelectorAll('.edit-button').forEach(button => {
        button.addEventListener('click', function () {

            const id = this.dataset.id;

            document.getElementById('editForm').style.display = 'block';

            updateForm.action = '/books/' + id;

            document.getElementById('edit_external_id').value =
                this.dataset.externalId;

            document.getElementById('edit_title').value =
                this.dataset.title;

            document.getElementById('edit_author_name').value =
                this.dataset.author;

            document.getElementById('edit_year').value =
                this.dataset.year || '';

            document.getElementById('editForm').scrollIntoView({
                behavior: 'smooth'
            });
        });
    });

    function closeEdit() {
        document.getElementById('editForm').style.display = 'none';
    }
</script>

</body>
</html>
