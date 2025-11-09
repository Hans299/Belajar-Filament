<!DOCTYPE html>
<html>
<head>
    <title>{{ $berita->judul }}</title>
</head>
<body>
    <a href="{{ route('home') }}"><< Kembali ke Home</a>
    
    <h1>{{ $berita->judul }}</h1>
    <p>Oleh: {{ $berita->author->name }} | Kategori: {{ $berita->kategori->name }}</p>
    
    @if ($berita->gambar)
        <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}" width="400">
    @endif

    <div>
        {!! $berita->isi !!} 
    </div>
</body>
</html>