<?php
include "components/header.php";
include_once __DIR__ . "/../handle/Message.php";
?>
<div class="shadow mt-3 p-2">

    <div class="mt-3 d-flex justify-content-between">
        <h1>Edit</h1>
        <a href="main.php" class="btn btn-danger">Back</a>
    </div>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger" role="alert">
            <?= $_SESSION['error']; ?>
        </div>
    <?php unset($_SESSION['error']);
    endif;
    if (isset($_GET['id']) == null || isset($_GET['id']) == "") {
        header("location:main.php");
    }
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $product =   $obj->edit($id);



    ?>
        <form action="#" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $product['product_id']  ?>">
            <input type="hidden" name="old_image" value="<?php echo $product['product_image'] ?>">
            <div class="form-group">
                <label class="form-label">Title</label>
                <input type="text" class="form-control" name="title" value="<?php echo ($product['product_title'] != "") ? $product['product_title'] : ""  ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Qty(in Stock)</label>
                <input type="text" class="form-control" name="quantity" value="<?php echo ($product['product_qty'] != "") ? $product['product_qty'] : ""  ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Price($)</label>
                <input type="text" class="form-control" name="price" value="<?php echo ($product['product_price'] != "") ? $product['product_price'] : ""  ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Image</label>
                <input type="file" class="form-control" name="image">
                <img src="../public//images/<?php echo $product['product_image'] ?>" class="h-50 mt-2 rounded-3 shadow-lg" style="width: 100px;">
            </div>
            <div class="d-flex mt-2">
                <button type="submit" class="btn btn-success" name="edit">Edit</button>
                <a href="main.php" class="btn btn-danger">Cancel</a>
            </div>
        </form>
    <?php
    }
    if (isset($_POST['edit'])) {
        $id = $_POST['id'];
        $title = $_POST['title'];
        $price = $_POST['price'];
        $qty = $_POST['quantity'];
        $image_new = $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];
        $new_dir = '../public/images/' . $image_new;
        move_uploaded_file($image_tmp, $new_dir);
        if (empty($title) || empty($price) || empty($qty)) {
            message('error', "Please input all product");
            header("location:edit.php?id=$id");
            exit();
        } else {
            message("succes", 'Update succes');
            if (empty($_FILES['image']['name'])) {
                $obj->editStore($id, $title, $price, $qty, $_POST['old_image']);
            } else {
                $obj->editStore($id, $title, $price, $qty, $image_new);
            }
        }
    }
    ?>
</div>

<?php include __DIR__ . "/components/footer.php"; ?>