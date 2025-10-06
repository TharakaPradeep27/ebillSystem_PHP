<?php 
    print_r($_POST);
    $units = $_POST['unit'];

    $cost = 0 ;

    if($units <= 50){
        $cost = $units * 3.50 ;
    }else if($units <=150){
        $cost = 50 * 3.5 + ($units - 50) * 4.0;
    }else if($units <=250){
        $cost = 50 * 3.5 + 100 * 4 + ($units - 150) * 5.20;
    }else{
        $cost = 50 * 3.5 + 100 * 4 + 100 * 5.20 + ($units - 250) * 6.5;
    }
    
        echo "The Ebill cost : $cost";
    
?>
