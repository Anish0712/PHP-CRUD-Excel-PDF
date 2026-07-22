<?php
session_start();
include "db.php";

if(isset($_GET['id'])){
    $id=$_GET['id'];

    $sql=$conn->prepare("select * from users where id=?");
    $sql->bind_param("i",$id);
    $sql->execute();


    $user=$sql->get_result()->fetch_assoc();


   

}

if($_SERVER['REQUEST_METHOD']==="POST"){
    $id=$_POST['id'];
    


       $sql=$conn->prepare("delete from users where id=?");
       $sql->bind_param("i",$id);

       if($sql->execute()){
        header("location:home.php");
       }


    
}
?>


<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <!-- place navbar here -->
        </header>
        <main class="container justify-content-center align-item-center col-4 mt-5">
            <div class="shadow box p-4 mt-4">
                <h3 class="text-center">Update data</h3>
                <form action="" method="POST">

                    <div class="mb-3">
                        <label for="" class="form-label">ID</label>
                        <input
                            type="numbers"
                            class="form-control"
                            name="id"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?php echo $user['id']?>"
                        />

                    

                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            Submit
                        </button>
                        
                        
                    </div>
                    
                </form>

            </div>


        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>