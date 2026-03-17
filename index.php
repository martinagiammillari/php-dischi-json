<?php
require_once './functions.php';
$disks = getDisks();
?>

<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dischi Layout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        .card-img img {
            height: 300px;
            object-fit: cover;
        }
    </style>
</head>


<body class="bg-dark text-white">


    <div class="container py-5">

        <h1 class="mb-4">I miei Dischi</h1>

        <hr class="border-light">

       

        <div class="row row-cols-1 row-cols-md-3 g-4">

            <?php foreach ($disks as $disk) { ?>

                <div class="col">

                    <div class="card h-100 text-dark">

                        <div class="card-img">

                            <img src="<?php echo $disk['cover']; ?>" class="card-img-top" alt="<?php echo $disk['title']; ?>">

                        </div>

                        <div class="card-body text-center">

                            <h5 class="card-title"><?php echo $disk['title']; ?></h5>

                            <p class="card-text mb-1"><strong>Artista:</strong> <?php echo $disk['artist']; ?></p>

                            <p class="card-text"><small class="text-muted">Anno: <?php echo $disk['release']; ?></small></p>

                        </div>

                    </div>

                </div>

            <?php } ?>

        </div>

    </div>

   <section class="container my-5 text-dark">
    <div class="card p-4 shadow">
        <h2>Aggiungi un album</h2>
        <form action="server.php" method="POST" class="form d-flex flex-column w-100 mx-auto justify-content-center">

            <div class="form-floating mb-2">
                <input type="text" name="title" id="title" class="form-control" placeholder="Titolo" required>
                <label for="title">Titolo</label>
            </div>

            <div class="form-floating mb-2">
                <input type="text" name="artist" id="artist" class="form-control" placeholder="Artista" required>
                <label for="artist">Artista</label>
            </div>

            <div class="form-floating mb-2">
                <input type="text" name="release" id="release" class="form-control" placeholder="Anno di uscita" required>
                <label for="release">Anno di uscita</label>
            </div>

            <div class="form-floating mb-2">
                <input type="text" name="genre" id="genre" class="form-control" placeholder="Genere" required>
                <label for="genre">Genere musicale</label>
            </div>

            <div class="form-floating mb-2">
                <input type="url" name="cover" id="cover" class="form-control" placeholder="URL Copertina" required>
                <label for="cover">URL Immagine di copertina</label>
            </div>

            <button type="submit" class="btn btn-primary mt-3">Aggiungi Album</button>

        </form>
    </div>
</section>

    
</body>

</html>