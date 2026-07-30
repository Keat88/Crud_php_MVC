<?php
include '../database/Database.php';
class Products extends Database
{
    public $id;
    public $name;
    public $title;
    public $price;
    public $image;
    public $qty;
    public function setId($id)
    {
        $this->id = $id;
    }
    public function save()
    {
        $sql = "INSERT INTO `crud_with_mvc` (product_title,product_price,product_qty,product_image) VALUES ('{$this->title}','{$this->price}','{$this->qty}','{$this->image}' ) ";
        mysqli_query($this->conn, $sql);
    }
    public function all($search)
    {
        $sql = "SELECT * FROM `crud_with_mvc` WHERE `product_title` LIKE '%$search%'";
        $resulte = mysqli_query($this->conn, $sql);
        $data = [];
        while ($row = mysqli_fetch_assoc($resulte)) {
            $data[] = [
                'product_id' => $row['product_id'],
                'product_title' => $row['product_title'],
                'product_price' => $row['product_price'],
                'product_qty' => $row['product_qty'],
                'product_image' => $row['product_image'],

            ];
        };
        return $data; //return data to contronler
    }
    public function selectByid($id)
    {
        $sql = "SELECT * FROM `crud_with_mvc` WHERE product_id=$id";
        $resulte =  mysqli_query($this->conn, $sql);
        $row = mysqli_fetch_assoc($resulte);
        return $row;
    }
    public function DesStroy()
    {
        $sql = "DELETE FROM `crud_with_mvc` WHERE product_id={$this->id}";
        mysqli_query($this->conn, $sql);
        return true;
    }
    public function update()
    {
        $sql = "UPDATE `crud_with_mvc` SET product_title='{$this->title}',product_price='{$this->price}',product_qty='{$this->qty}',product_image='{$this->image}' WHERE product_id='{$this->id}'";
        mysqli_query($this->conn, $sql);
    }
}
