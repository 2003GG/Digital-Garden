<?php include "includes/header.php";
include "config/database.php";

session_start();

if (isset($_POST["creat"])) {
    $title = $_POST["title"];
    $description = $_POST["description"];
    $color = $_POST["color"];
    $userId = $_SESSION["id"];
    $sql = "INSERT INTO themes(title,color,desci_ption) VALUES('$title','$color','$description');";
    $result = mysqli_query($connection, $sql);
        header("Location:http://localhost:8080/dashbord.php");

}
if (isset($_POST["cancel"])) {
    header("location:Location:http://localhost:8080/dashbord.php");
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
            <div class="flex items-center w-full max-w-3xl p-8 mx-auto lg:px-12 lg:w-3/5">
                <div class="w-full">


                    <form class="grid grid-cols-1 gap-6 mt-8 md:grid-cols-2" method="post" action="themesAjoute.php">
                        <div>
                            <label class="block mb-2 text-sm text-gray-600 dark:text-gray-200">title</label>
                            <input type="text" placeholder="title" id="title" name="title"
                                class="block w-full px-5 py-3 mt-2 text-gray-700 placeholder-gray-400 bg-white border border-gray-200 rounded-md dark:placeholder-gray-600 dark:bg-gray-900 dark:text-gray-300 dark:border-gray-700 focus:border-blue-400 dark:focus:border-blue-400 focus:ring-blue-400 focus:outline-none focus:ring focus:ring-opacity-40" />
                        </div>

                        <div>
                            <label class="block mb-2 text-sm text-gray-600 dark:text-gray-200">favorite color</label>
                            <input type="color" id="color" name="color"
                                class="block w-full px-5 py-3 mt-2 text-gray-700 placeholder-gray-400 bg-white border border-gray-200 rounded-md dark:placeholder-gray-600 dark:bg-gray-900 dark:text-gray-300 dark:border-gray-700 focus:border-blue-400 dark:focus:border-blue-400 focus:ring-blue-400 focus:outline-none focus:ring focus:ring-opacity-40" />
                        </div>

                        <div>
                            <label for="default-textarea"
                                class="mb-2.5 block text-base font-medium text-dark dark:text-white">
                                description
                            </label>
                            <textarea rows="5" name="description" placeholder="description"
                                class="w-full rounded-lg border border-stroke bg-transparent p-5 text-dark placeholder-dark-6 outline-hidden focus:border-primary dark:border-dark-3 dark:text-white dark:placeholder-dark-5"></textarea>
                            <div class="flex justify-between">

                                <input value="creat" type="submit" id="creat" name="creat"
                                    class="flex items-center  w-full px-6 py-3 text-sm tracking-wide text-white capitalize transition-colors duration-300 transform bg-green-300 rounded-md hover:bg-green-500 focus:outline-none  cursor-pointer">

                                <button value="Cancel" type="submit" id="cancel"name="cancel"
                                    class="flex items-center  w-full px-6 py-3 text-sm tracking-wide text-white capitalize transition-colors duration-300 transform bg-green-300 rounded-md hover:bg-green-500 focus:outline-none  cursor-pointer">
                                cancel    
                                </button>
                            </div>

                        </div>



                    </form>
                </div>
            </div>
        </div>

    </section>

</body>

</html>