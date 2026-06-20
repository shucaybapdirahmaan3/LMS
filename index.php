<!-- login page in php  -->


<?php 



session_start();
include("connection.php");


// if(isset($_POST['Login'])){

// //   echo "Login button clicked";

// $username = $_POST['username'];
// $password = $_POST['password'];


// echo $username;
// echo $password;

// echo "Login button clicked error in login.php";
// }





if(isset($_POST['Login'])) {
    // $username = $_POST['username'];
    // $password = $_POST['password'];
    // echo $username;
    // echo $password;


      $username = $_POST['username'];
    $password = $_POST['password'];
  
    $sql=mysqli_query($conn,"SELECT full_name, email,id ,password FROM `users` WHERE email='$username'");
    

    if(mysqli_num_rows($sql)>0){


    //  $user=mysqli_fetch_row($sql);
    
    
      $user = mysqli_fetch_assoc($sql);


      echo $user['password'];
      echo $password;

      if($user['password']==$password){
        echo " passwrod waa sax ";
        // header("Location ")
      }
      else {
        echo " password waa qalad !";
      }
       
    }
    else
        {
            echo " user ma jiro ";
        }
    // $sql=""


    // echo "Login button clicked error in login.php";

}
else {

// echo " cilda baa jirta ";
  
}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&display=swap" rel="stylesheet">

</head>
<body style="font-family: 'Ubuntu', sans-serif; text-black; background-color: #f0f0f0;">
 <!-- get , post , put , delete method in php -->
<div class="login-from w-full border border-gray-300 h-screen flex items-center justify-center">




    <form action="index.php" method="POST" class="bg-blue-700 text-white p-6 rounded-lg shadow-md w-96" >

    <div class="log">
    <h1 class="text-3xl font-bold mb-6 text-center">Login</h1>
    <img src="./images/ibu.png" alt="Ibu Logo" class="w-24 h-24 mx-auto mb-6">
</div>
    <div class="form-group mb-4 ">
       <!-- <input type="text" name="username">

        <input type="password" name="password">

      <input type="submit" name="Login"> -->



        <input type="text" name="username" id="username" class="w-full p-2 mb-4 rounded border border-gray-300 text-black">
        <label for="password" class="block mb-2">Password</label>
        <input type="password" name="password" id="password" class="w-full p-2 mb-4 rounded border border-gray-300 text-black">

        <input type="submit" name="Login" class="w-full bg-green-500 hover:bg-green-600 text-white p-2 rounded" value="Login">



    </div>
        
    </form>
</div>
    
</body>
</html>



 <!-- <label for="username" class="block mb-2">Username</label>
        <input type="text" name="username" id="username" class="w-full p-2 mb-4 rounded border border-gray-300 text-black">
        <label for="password" class="block mb-2">Password</label>
        <input type="password" name="password" id="password" class="w-full p-2 mb-4 rounded border border-gray-300 text-black">

        <input type="submit" name="Login" class="w-full bg-green-500 hover:bg-green-600 text-white p-2 rounded" value="Login">

        <button type="submit" name="login" class="w-full bg-green-500 hover:bg-green-600 text-white p-2 rounded">Login</button>  -->
