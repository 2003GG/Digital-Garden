
  <?php  include "includes/header.php";
  include "config/database.php";
  session_start();
  if(empty($_SESSION["id"])){
    header("Location: http://localhost:8080/connect.php");

  }
  else{
    $sql = "SELECT themes.name,themes.color,themes.description FROM themes INNER JOIN users ON themes.user_id = users.id;";
    $result = mysqli_query($connection,$sql); 
    $row=mysqli_fetch_all($result, MYSQLI_ASSOC);
  }
     
   
  ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="public/input.css">
    <link rel="stylesheet" href="public/output.css">

</head>
    <body class="bg-gray-100 min-h-screen">
 
  <div class="flex-grow text-gray-800">
    
    <main class="p-6 sm:p-10 space-y-6">
      <div class="flex flex-col space-y-6 md:space-y-0 md:flex-row justify-between">
        <div class="mr-6">
         
           <h1 class="text-4xl font-semibold mb-2">welcome in Dashboard <?= $_SESSION["first_name"] ?></h1>
                              



        </div>
        <div class="flex flex-col items-center justify-between -mb-3">
            
          <button type="button" class="inline-flex px-5 py-3 bg-green-300 rounded-md mb-3 cursor-pointer text-black hover:bg-green-600">
            <svg aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="flex-shrink-0 h-5 w-5 -ml-1 mt-0.5 mr-2">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
            </svg><a href="themeAjoute.php"> Cree theme</a>
          </button>
          

           <button class="duration-300 ease-out  inline-flex px-5 py-3  bg-green-300 cursor-pointer rounded-md mb-3 text-black hover:bg-green-600">
            <svg aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="flex-shrink-0 h-5 w-5 -ml-1 mt-0.5 mr-2">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
            </svg>
            Gérer mes Notes
          </button>

        
          <button class="inline-flex px-5 py-3 bg-red-600 hover:bg-red-600 transition-colors duration-300 rounded-md mb-3 text-black">
         <svg aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor"
             class="flex-shrink-0 h-5 w-5 -ml-1 mt-0.5 mr-2">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
               </svg>
               Déconnexion
               </button>
         


          <button class="inline-flex px-5 py-3 text-black bg-purple-600 hover:bg-purple-700 focus:bg-purple-700 rounded-md ml-6 mb-3">
            <svg aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="flex-shrink-0 h-6 w-6 text-black -ml-1 mr-2">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>
            Create Thèmes
          </button>
        </div>
      </div>
      <section class="grid md:grid-cols-2 xl:grid-cols-4 gap-6">
        <div class="flex items-center p-8  shadow rounded-lg" style="background-color :<?=$rw['color']?>">
        <?php foreach ($row as $rw): ?>
         <div>
            <span class="block text-2xl font-bold"><?=$rw['name']?></span>
            <span class="block text-gray-500"><?=$rw['description']?></span>
          </div>
        </div>
       <?php endforeach ?>
        
      </section>
     

</body>
</html>