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

    
</body>

</html>