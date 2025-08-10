<?php
session_start();


if($_SERVER["REQUEST_METHOD"]=="POST")
{
if(isset($_POST['ADD_TO_CART']))
{
    if(isset($_SESSION['cart']))
    {$my_item=array_column($_SESSION['cart'],'item_name');
    if(in_array($_POST['item_name'],$my_item))
    {
        echo"<script>
        alert('Item already added');
        wnidow.location.href='shop.php';
        </script>";
        print_r($_SESSION['cart']);
    }   
    else {
        $COUNT=count($_SESSION['cart']);
        $_SESSION['cart'][$COUNT]=array('item_name'=>$_POST['item_name'],'item_price'=>$_POST['item_price']);x
        echo"<script>
         alert('Item Added');
         wnidow.location.href ='shop.php';
         </script>";
         print_r($_SESSION['cart']);
    }
       
    }
    else
    {
$_SESSION['cart'][0]=array('item_name'=>$_POST['item_name'],'item_price'=>$_POST['item_price']);
echo"<script>
alert('Item Added');
wnidow.location.href='shop.php';
</script>";
print_r($_SESSION['cart']);
    }
}
}

?>