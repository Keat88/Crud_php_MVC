<?php
ob_start();
include_once '../handle/Modal.php';
include '../controller/ProductController.php';
include_once __DIR__ . "/../handle/Message.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD MVC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</head>

<body>
    <div class="container-fluid">
        <div class="container">


            <div class="mt-3 d-flex justify-content-between">
                <h3>CRUD MVC</h3>
                <a href="add_product.php" class="btn btn-primary">Add</a>
            </div>
            <div class="mt-3">
                <?php
                $obj = new ProductController();
                $products = $obj->index('');
                ModelDelete();
                ?>
                <?php if (isset($_SESSION['succes'])): ?>
                    <div class="alert alert-success" role="alert">
                        <?= $_SESSION['succes']; ?>
                    </div>
                    <?php unset($_SESSION['succes']); ?>
                <?php endif; ?>
                <div class="d-flex mb-3 justify-content-between align-items-center">
                    <a href="main.php" class="btn btn-danger">Reset</a>
                    <form method="GET">
                        <input type="text" name="search" class="form-control shadow-none" placeholder="Search here...">
                    </form>
                    <?php
                    if (isset($_GET['search'])) {
                        $search = $_GET['search'];
                        $products =  $obj->index($search);
                    }
                    ?>
                </div>
                <table class="table table-bordered text-center align-middle justify-content-center">
                    <thead>
                        <tr class="table-dark text-white fw-bold">
                            <th>
                                ID
                            </th>
                            <th>
                                Title
                            </th>
                            <th>
                                Image
                            </th>
                            <th>
                                Price
                            </th>
                            <th>
                                QTY
                            </th>
                            <th>
                                Action
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php


                        foreach ($products as $product):
                        ?>

                            <tr>
                                <td><?php echo $product['product_id'] ?></td>
                                <td><?php echo $product['product_title'] ?></td>
                                <td>
                                    <img src="../public//images/<?php echo $product['product_image'] ?>" style="width: 100px;" class="rounded-2  h-50" alt="">
                                </td>
                                <td><?php echo $product['product_price'] ?></td>
                                <td><?php echo $product['product_qty'] ?></td>
                                <td>
                                    <a href="edit.php?id=<?php echo $product['product_id']  ?>" class=" btn btn-secondary">Edit</a>
                                    <a type="button" href="#" class="btn btn-danger delete-btn" data-bs-toggle="modal" data-id="<?php echo $product['product_id'] ?>" data-bs-target="#ModalDelete">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach;
                        if (isset($_POST['Yes_delete'])) {
                            $id = $_POST['delete_id'];
                            $obj->delete($id);
                            message("succes", "Delect Product succes ");
                        }

                        ?>
                    </tbody>


                </table>
            </div>
        </div>
        <?php include __DIR__ . "/components/footer.php"; ?>