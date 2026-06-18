<?php include('db.php'); ?>
<?php error_reporting(1); ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <?php include('navbar.php'); ?>

    <?php 
        $media = 'uploads/';
        if(!is_dir($media)) mkdir($media);

        if(isset($_POST['submit'])) {
            $title = $_POST['title'];
            $price = $_POST['price'];
            $image = null;
            if(!empty($_FILES['image']['name'])) {
                $image = time()."_".basename($_FILES['image']['name']);
                move_uploaded_file($_FILES['image']['tmp_name'], $media.$image);
            }

            $conn->query("INSERT INTO products(title, price, image)VALUES('$title', '$price', '$image')");
        }
    ?>

    <div class="container mt-5">
        <form style="max-width: 500px;" class="mx-auto" method="post" enctype="multipart/form-data">
            <div class="mb-2">
                <label class="form-label">Product title</label>
                <input class="form-control" type="text" name="title">
            </div>
            <div class="mb-2">
                <label class="form-label">Product price</label>
                <input class="form-control" type="number" name="price">
            </div>
            <div class="mb-2">
                <label class="form-label">Product image</label>
                <input class="form-control" type="file" name="image">
            </div>
            <button class="btn btn-outline-success" type="submit" name="submit">Save</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>