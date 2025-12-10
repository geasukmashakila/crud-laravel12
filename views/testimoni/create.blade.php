<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Review</title>
    <link rel="stylesheet" href="/create.css"> 
    </head>
<body>

    <div class="container">
        <h1>More Review</h1>
        
        <form action="{{ route('testimoni.store') }}" method="POST" class="form">
            @csrf
            
            <div class="form-group">
                <label for="nama">Name:</label>
                <input type="text" id="nama" name="nama" required>
            </div>

            <div class="form-group">
                <label for="pekerjaan">Job:</label>
                <input type="text" id="pekerjaan" name="pekerjaan">
            </div>

            <div class="form-group">
                <label for="isi_testimoni">Review:</label>
                <textarea id="isi_testimoni" name="isi_testimoni" rows="5" required></textarea>
            </div>
            
            <div class="form-group">
                <label for="rating">Rating (1-5):</label>
                <input type="number" id="rating" name="rating" min="1" max="5" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn--primary">Add</button>
            </div>
        </form>
    </div>

</body>
</html>