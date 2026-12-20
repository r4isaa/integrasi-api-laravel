# T3 Integrasi API Eksternal dan Sinkronisasi Data CRUD

## Deskripsi Project
Project ini merupakan aplikasi berbasis Laravel 13 yang mengintegrasikan Open Library Search API untuk mengambil dan menyimpan data buku ke database lokal.

## Teknologi
- Laravel 13
- PHP
- MySQL
- Open Library API
- Postman
- Git

## Fitur
1. Menampilkan seluruh data buku.
2. Menambahkan data buku.
3. Menampilkan detail buku.
4. Memperbarui data buku.
5. Menghapus data buku.
6. Sinkronisasi data buku dari Open Library.
7. Mencatat riwayat sinkronisasi pada tabel sync_logs.
8. Menangani kegagalan API dan HTTP 429 dengan retry dan backoff.

## Endpoint API

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | /api/books | Menampilkan buku |
| POST | /api/books | Menambahkan buku |
| GET | /api/books/{book} | Detail buku |
| PUT/PATCH | /api/books/{book} | Memperbarui buku |
| DELETE | /api/books/{book} | Menghapus buku |
| POST | /api/books/sync | Sinkronisasi buku |

## Database
- books: menyimpan data buku.
- sync_logs: menyimpan riwayat proses sinkronisasi.

## Sumber API Eksternal
Open Library Search API:
https://openlibrary.org/search.json?q=laravel

## Pengujian
Pengujian endpoint dilakukan menggunakan Postman, meliputi CRUD buku, sinkronisasi data, sinkronisasi berulang, dan simulasi kegagalan koneksi API.

## Tujuan
Menerapkan integrasi API eksternal pada Laravel serta memastikan data dapat disinkronkan dan dikelola melalui operasi CRUD.