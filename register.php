
<pre>
    <?php 
        include('database.php');
        print_r ($_POST);
        $fname=$_POST['fname'];
        $lname=$_POST['lname'];
        $email=$_POST['email'];
        $username=$_POST['username'];
        $password = $_POST['password'];
        $password=password_hash($password , PASSWORD_DEFAULT);

        echo "$fname <br>";
        echo "$lname <br>";
        echo "$email <br>";
        echo "$username <br>";
        echo "$password <br>";

        $sql = "INSERT INTO user (fname , lname , email , username , password)
                    VALUES('$fname' , '$lname' , '$email' , '$username' , '$password')";

        if($connection->query($sql) === TRUE){
            echo "Registration Successful...";
            header("Location: login.html");
        }            

        $connection->close();
    ?>
   
</pre>