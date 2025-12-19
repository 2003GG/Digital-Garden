<?php 
include "config/database.php";
session_start();
if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST)) {
    if (mysqli_connect_errno()) {
        printf("Connect failed: %s\n", mysqli_connect_error());
        exit();
    }

    $first_name = $_POST["first_name"];
    $last_name = $_POST["last_name"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $id = "SELECT id FROM users WHERE first_name = '$first_name' AND last_name= '$last_name' ";

    $phone = $_POST["phone"];
    $email = $_POST["email"];

    $checkEmail = "SELECT email FROM users WHERE email='$email'";
    $sqlemail = mysqli_query($connection, $checkEmail);

    $checkName = "SELECT first_name,last_name FROM users WHERE first_name='$first_name' AND last_name='$last_name' ";
    $sqlname = mysqli_query($connection, $checkName);

    if (mysqli_num_rows($sqlname) ==0 && mysqli_num_rows($sqlemail) == 0) {
        $quary = "INSERT INTO users(first_name,last_name,email,phone_number,pass_word,date_inscri) VALUES('$first_name','$last_name','$email','$phone','$password',CURRENT_TIME())";
        $valeus = mysqli_query($connection, $quary);
       
        header("location: http://localhost:8080/dashbord.php");

        $_SESSION["first_name"] = $first_name;
        $_SESSION["last_name"] = $last_name;
        $_SESSION["email"] = $email;
        $_SESSION["id"] = $id;
    } else {
        echo '<script>alert("the account already exist")</script>';
        header("Location : http://localhost:8080/inscri.php");

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="public/inscri.js" defer></script>
    <link rel="stylesheet" href="public/input.css">
    <link rel="stylesheet" href="public/output.css">
</head>

<body>
    <section class="bg-white dark:bg-gray-900">
        <div class="flex justify-center min-h-screen">
            <div class="hidden bg-cover lg:block lg:w-2/5"
                style="background-image: url(https://i.pinimg.com/736x/0f/c0/cb/0fc0cb4da08f5e8e92f22231288326a7.jpg)">
            </div>

            <div class="flex items-center w-full max-w-3xl p-8 mx-auto lg:px-12 lg:w-3/5">
                <div class="w-full">
                    <h1 class="text-2xl font-semibold tracking-wider text-gray-800 capitalize dark:text-white">
                        Get your free account now.
                    </h1>

                    <p class="mt-4 text-gray-500 dark:text-gray-400">
                        Let’s get you all set up so you can verify your personal account and begin setting up your
                        profile.
                    </p>



                    <form class="grid grid-cols-1 gap-6 mt-8 md:grid-cols-2" id="form_info" method="POST"
                        action="inscri.php">
                        <div>
                            <label class="block mb-2 text-sm text-gray-600 dark:text-gray-200">First Name</label>
                            <input type="text" placeholder="John" id="firstName" name="first_name"
                                class="block w-full px-5 py-3 mt-2 text-gray-700 placeholder-gray-400 bg-white border border-gray-200 rounded-md dark:placeholder-gray-600 dark:bg-gray-900 dark:text-gray-300 dark:border-gray-700 focus:border-blue-400 dark:focus:border-blue-400 focus:ring-blue-400 focus:outline-none focus:ring focus:ring-opacity-40" />
                        </div>

                        <div>
                            <label class="block mb-2 text-sm text-gray-600 dark:text-gray-200">Last name</label>
                            <input type="text" placeholder="Snow" id="lastName" name="last_name"
                                class="block w-full px-5 py-3 mt-2 text-gray-700 placeholder-gray-400 bg-white border border-gray-200 rounded-md dark:placeholder-gray-600 dark:bg-gray-900 dark:text-gray-300 dark:border-gray-700 focus:border-blue-400 dark:focus:border-blue-400 focus:ring-blue-400 focus:outline-none focus:ring focus:ring-opacity-40" />
                        </div>

                        <div>
                            <label class="block mb-2 text-sm text-gray-600  dark:text-gray-200">Phone number</label>
                            <input type="text" placeholder="XXX-XX-XXXX-XXX" name="phone" id="phone"
                                class="block w-full px-5 py-3 mt-2 text-gray-700 placeholder-gray-400 bg-white border border-gray-200 rounded-md dark:placeholder-gray-600 dark:bg-gray-900 dark:text-gray-300 dark:border-gray-700 focus:border-blue-400 dark:focus:border-blue-400 focus:ring-blue-400 focus:outline-none focus:ring focus:ring-opacity-40" />
                        </div>

                        <div>
                            <label class="block mb-2 text-sm text-gray-600 dark:text-gray-200">Email address</label>
                            <input type="email" placeholder="johnsnow@example.com" name="email" id="email"
                                class="block w-full px-5 py-3 mt-2 text-gray-700 placeholder-gray-400 bg-white border border-gray-200 rounded-md dark:placeholder-gray-600 dark:bg-gray-900 dark:text-gray-300 dark:border-gray-700 focus:border-blue-400 dark:focus:border-blue-400 focus:ring-blue-400 focus:outline-none focus:ring focus:ring-opacity-40" />
                        </div>

                        <div>
                            <label class="block mb-2 text-sm text-gray-600  dark:text-gray-200">Password</label>
                            <input type="password" placeholder="Enter your password" name="password" id="password"
                                class="block w-full px-5 py-3 mt-2 text-gray-700 placeholder-gray-400 bg-white border border-gray-200 rounded-md dark:placeholder-gray-600 dark:bg-gray-900 dark:text-gray-300 dark:border-gray-700 focus:border-blue-400 dark:focus:border-blue-400 focus:ring-blue-400 focus:outline-none focus:ring focus:ring-opacity-40" />
                        </div>

                        <div>
                            <label class="block mb-2 text-sm text-gray-600 dark:text-gray-200">Confirm password</label>
                            <input type="password" placeholder="Enter your password" name="confirm_password"
                                id="confirmePassword"
                                class="block w-full px-5 py-3 mt-2 text-gray-700 placeholder-gray-400 bg-white border border-gray-200 rounded-md dark:placeholder-gray-600 dark:bg-gray-900 dark:text-gray-300 dark:border-gray-700 focus:border-blue-400 dark:focus:border-blue-400 focus:ring-blue-400 focus:outline-none focus:ring focus:ring-opacity-40" />
                        </div>

                        <input value="Sing Up" type="submit" id="sing_Btn"
                            class="flex items-center justify-between w-full px-6 py-3 text-sm tracking-wide text-white capitalize transition-colors duration-300 transform bg-green-300 rounded-md hover:bg-green-500 focus:outline-none  cursor-pointer">
                           
              

                    </form>
                                  <p class="text-base text-body-color dark:text-dark-6">
              <a href="connect.php" class="text-primary hover:underline">
                Sign In
              </a>
            </p>
                </div>
            </div>
        </div>

    </section>

</body>

</html>