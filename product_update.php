<?php include('db.php'); ?>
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
    if(isset($_GET['id'])){
        $id= $_GET['id'];
    }
    $products=$conn->query("SELECT * FROM products WHERE id=$id");
    $product = $products->fetch_assoc();
    ?>
    <?php $media='uploads/';
    if(!is_dir($media))mkdir($media);
    if(isset($_POST['submit'])){
        $id = $_POST['id'];
        $title = $_POST['title'];
        $price= $_POST['price'];
        $image=$_POST['old_image'];
        if(isset($_FILES['image']) && $_FILES['
        image']['name'] !=''){
        $image = time(). "_".basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $media.$image);
        }
        $conn->query("UPDATE products SET title='$title',price='$price',image='$image' WHERE id=$id");
        header("location:product_list.php");
    
    }
    ?>

    <div class="container mt-5">
        <form method="post" style="max-width: 500px;" class="mx-auto"enctype="multipart/form-data">
            <input type="hidden"name="id"value="<?php echo $product['id']?>">
            <input type="hidden"name="old_image" value="<?php echo $product['image']?>">
            <div class="mb-2">
                <label class="form-label">Product title</label>
                <input class="form-control" type="text" name="title" value="<?php echo $product['title']?>">
            </div>
            <div class="mb-2">
                <label class="form-label">Product price</label>
                <input class="form-control" type="number"name="price" value="<?php echo $product['price']?>">
            </div>
            <div class="mb-2">
                <label class="form-label">Product image</label>
                <input class="form-control" type="file"name="image">
            </div>
            <button class="btn btn-outline-success" type="submit"name="submit">Save</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>