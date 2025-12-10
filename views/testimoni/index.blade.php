<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Review</title>
    <link rel="stylesheet" href="index.css">
    </head>
<body>

    <header class="page-header">
        <h1 class= "page-title">Customer Review</h1>
        <div class="header-actions">
            <a href="{{ route('welcome') }}" class="link-home" >Home</a>
            <a href="{{ route('testimoni.create') }}" class="btn btn--primary">Tambah Testimoni</a>
        </div>
    </header>

    <div class="card-grid">
        @foreach($data as $t)
            <div class="card testimoni-card">
                <div class="card__header">
                    <h3 class="card__title">{{ $t->nama }}</h3>
                    <p class="card__subtitle">{{ $t->pekerjaan }}</p>
                </div>
                
                <p class="testimoni__content">
                    {{ $t->isi_testimoni }}
                </p>

                <div class="card__footer">
                    <p class="testimoni__rating">
                        Rating: <strong>{{ $t->rating }}/5</strong>
                    </p>
                    
                    <div class="card__actions">
                        <a href="{{ route('testimoni.edit', $t->id) }}" class="btn btn--secondary">Edit</a>
                        
                        <form action="{{ route('testimoni.destroy', $t->id) }}" method="POST" class="form--inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn--danger" onclick="return confirm('Hapus data?')">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

</body>
</html>