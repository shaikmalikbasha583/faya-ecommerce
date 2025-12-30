 <?php
 include("connection.php");
 if(isset($_POST["action"]))
 {
    if($_POST["action"]=="fetch")
    {
        $id = $_POST["id"];
        $output = "";
        $sql = "";
        if($id==0)
        {
            $output .='<option id="" class="disabled form-control" style="height:35px;">Please Select Above category</option>';
        }
        else
        {
            $sql = "SELECT DISTINCT(Sub_Cat_Name) FROM `sub_categories` WHERE main_cat_id = '$id' ";
            $statement=$conn->prepare($sql);
            if($statement->execute())
            {
                if($statement->rowCount() > 0)
                {
                    $result = $statement->fetchAll();
                    foreach($result as $row)
                    {
                       $output .='<option id="" class="form-control" style="height:35px;">'.$row["Sub_Cat_Name"].'</option>';
                    }                                               
                }
                else
                {
                    echo'<option class="disabled form-control" style="height:35px;">Sorry</option>';
                }
            }
        }
        echo $output;
    }
}

    
?>