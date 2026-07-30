<?php
include '../model/Products.php';
include '../handle/Redirect.php';
include '../handle/Message.php';
class ProductController
{
    public function store($title, $price, $qty, $image)
    {
        $product = new Products();
        $product->title = $title;
        $product->price = $price;
        $product->qty = $qty;
        $product->image = $image;
        $product->save();
        return redirect("main.php");
    }
    public function index($search)
    {
        $products = new Products();
        $allData = $products->all($search);
        return $allData;
    }
    public function delete($id)
    {
        $obj = new Products();
        $obj->setId($id);
        $product = $obj->selectByid($id);
        $old_image = $product['product_image'];
        $old_dir = "../public/images/$old_image";
        if (file_exists($old_dir) && !empty($old_image)) {
            unlink($old_dir);
        }

        $obj->DesStroy();
        return redirect("main.php");
    }
    public function edit($id)
    {
        $obj = new Products();
        $data =  $obj->selectByid($id);
        return $data;
    }
    public function editStore($id, $title, $price, $qty, $image)
    {
        $product = new Products();
        $product->id = $id;
        $product->title = $title;
        $product->price = $price;
        $product->qty = $qty;
        $product->image = $image;

        // for delete image from folder 
        $products = $product->selectByid($id);
        $old_image = $products['product_image'];
        $old_dir = "../public/images/$old_image";
        if (file_exists($old_dir) && ($image !== $old_image)) {
            unlink($old_dir);
        }
        $product->update();
        return redirect("main.php");
    }
}
