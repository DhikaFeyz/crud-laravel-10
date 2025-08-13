<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Data Posts</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <!-- Toastr CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
</head>

<body style="background: lightgray;">

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">

                <h2 class="text-center my-4">BERITA STEMRO</h2>
                <hr>

                <div class="card border-0 shadow-sm rounded">
                    <div class="card-body">
                        <a href="{{ route('posts.create') }}" class="btn btn-md btn-success mb-3">
                            TAMBAH POST
                        </a>

                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th scope="col">GAMBAR</th>
                                    <th scope="col">JUDUL</th>
                                    <th scope="col">CONTENT</th>
                                    <th scope="col">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($posts as $post)
                                    <tr>
                                        <!-- Gambar -->
                                        <td class="text-center">
                                            <img src="{{ asset('/storage/posts/' . $post->image) }}" 
                                                 class="rounded" 
                                                 style="width: 150px">
                                        </td>

                                        <!-- Judul -->
                                        <td>{{ $post->title }}</td>

                                        <!-- Konten -->
                                        <td>{!! $post->content !!}</td>

                                        <!-- Aksi -->
                                        <td class="text-center">
                                            <form onsubmit="return confirm('Apakah Anda Yakin ?');" 
                                                  action="{{ route('posts.destroy', $post->id) }}" 
                                                  method="POST">

                                                <!-- Tombol Show -->
                                                <a href="{{ route('posts.show', $post->id) }}" 
                                                   class="btn btn-sm btn-dark">
                                                    SHOW
                                                </a>

                                                <!-- Tombol Edit -->
                                                <a href="{{ route('posts.edit', $post->id) }}" 
                                                   class="btn btn-sm btn-primary">
                                                    EDIT
                                                </a>

                                                @csrf
                                                @method('DELETE')

                                                <!-- Tombol Hapus -->
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    HAPUS
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4">
                                            <div class="alert alert-danger">
                                                Data Post belum tersedia.
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <!-- Pagination -->
                        {{ $posts->links() }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <!-- Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script>
        // Message with Toastr
        @if(session()->has('success'))
            toastr.success('{{ session('success') }}', 'BERHASIL!');
        @elseif(session()->has('error'))
            toastr.error('{{ session('error') }}', 'GAGAL!');
        @endif
    </script>

</body>
</html>