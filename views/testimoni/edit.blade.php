<!DOCTYPE html>
<html>
<head>
    <title>Edit</title>
    <link rel="stylesheet" href="/edit.css" />
</head>
<body> 
    <div class="container">
        <h1>Edit Review</h1>
        
        <form action="{{ route('testimoni.update', $testimoni->id) }}" method="POST" class="form">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="nama">Name:</label>
                <input type="text" id="nama" name="nama" value="{{ $testimoni->nama }}" required>
            </div>

            <div class="form-group">
                <label for="pekerjaan">Job:</label>
                <input type="text" id="pekerjaan" name="pekerjaan" value="{{ $testimoni->pekerjaan }}">
            </div>

            <div class="form-group">
                <label for="isi_testimoni">Review:</label>
                <textarea id="isi_testimoni" name="isi_testimoni" rows="5" required>{{ $testimoni->isi_testimoni }}</textarea>
            </div>

            <div class="form-group">
                <label for="rating">Rating (1-5):</label>
                <input type="number" id="rating" name="rating" min="1" max="5" value="{{ $testimoni->rating }}" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn--primary">Update</button>
            </div>
        </form>
    </div>
</body>
</html>