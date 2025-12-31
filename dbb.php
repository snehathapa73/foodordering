<php

$conn=mysqli_connect
  'localhost',
   'root','food_ordering'
);
if($conn){
    echo "successful";
}else{
    echo "Not connected";
} 

?>