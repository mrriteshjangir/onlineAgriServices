<?php
    require_once("../../config.php");
    
    $i = $_GET['i'];
    
    $sql = "SELECT * FROM subcategory WHERE catId='".$i."'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) 
    {
        while($row = $result->fetch_assoc()) 
        {
            echo'<option value="'.$row['scatId'].'">'.$row['scatTitle'].'</option>';
        }
    }  
    
?>