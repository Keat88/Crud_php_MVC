<?php
include "components/header.php";
include_once __DIR__ . "/../handle/Message.php";
?>
<div class="shadow mt-3 p-2">

    <div class="mt-3 d-flex justify-content-between">
        <h1>Add Product</h1>
        <a href="main.php" class="btn btn-danger">Back</a>
    </div>

    <form action="#" method="POST" enctype="multipart/form-data">
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger" role="alert">
                <?= $_SESSION['error']; ?>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <div class="form-group">
            <label class="form-label">Title</label>
            <input type="text" class="form-control" name="title">
        </div>
        <div class="form-group">
            <label class="form-label">Qty(in Stock)</label>
            <input type="text" class="form-control" name="quantity">
        </div>
        <div class="form-group">
            <label class="form-label">Price($)</label>
            <input type="text" class="form-control" name="price">
        </div>
        <div class="form-group">
            <label class="form-label">Image</label>
            <input type="file" class="form-control" name="image">
        </div>
        <div class="d-flex mt-2">
            <button type="submit" class="btn btn-success" name="save"> Add Prouduct</button>
            <a href="#" class="btn btn-danger">Cancel</a>
        </div>
    </form>
    <?php
    if (isset($_POST['save'])) {
        $title = $_POST['title'];
        $price = $_POST['price'];
        $qty = $_POST['quantity'];
        $image_name = $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];
        $image_dir = '../public/images/' . $image_name;

        if (empty($title) || empty($price) || empty($qty) || empty($_FILES['image']['name'])) {
            message('error', "Please input all product");
        } else {
            move_uploaded_file($image_tmp, $image_dir);
            message("succes", 'Add product succes');
            $obj->store($title, $price, $qty, $image_name);
        }
    }
    ?>
</div>

<?php include __DIR__ . "/components/footer.php"; ?>