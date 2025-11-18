<?php include('dbcon.php'); ?>
<?php  

    if(isset($_GET['id'])){
        $id = $_GET['id'];

    }

    
    $query = "DELETE FROM students WHERE id = $id";
    $result = mysqli_query($connection,$query);
    if(!$result){
        die("Querry Failed".mysqli_error());
    }
    else{
        header('location:index.php?delete_msg=you have deleted the record');
       
    }


?>