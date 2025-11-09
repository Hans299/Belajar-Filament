<!DOCTYPE html>
<html>
<head>
    <title>Portal Berita</title>
</head>
<body>
    <h1>Selamat Datang di Portal Berita</h1>

    @foreach ($beritas as $berita)
        <article>
            <h2>
                <a href="{{ route('berita.show', $berita->slug) }}">
                    {{ $berita->judul }}
                </a>
            </h2>
            <p>Kategori: {{ $berita->kategori->name }}</p>
            <p>Penulis: {{ $berita->author->name }}</p>
        </article>
        <hr>
    @endforeach

    {{ $beritas->links() }}

</body>
</html>