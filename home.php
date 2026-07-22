<?php
session_start();
include "db.php";

if($_SERVER['REQUEST_METHOD']==="POST"){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $age=$_POST['age'];
    $balance=$_POST['balance'];

    $sql=$conn->prepare("insert into users(name,email,age,balance) values(?,?,?,?)");
    $sql->bind_param("ssii",$name,$email,$age,$balance);

    $sql->execute();
}

$result=$conn->query("select * from users");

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
            <nav
                class="navbar navbar-expand-sm navbar-light bg-light"
            >
                <div class="container">
                    <h3>Welcome <?php echo $_SESSION['name']?></h3>

                    <button
                                class="btn btn-outline-success my-2 my-sm-0  m-5"
                                type="submit"
                            >
                               <a href="csv.php">Download Excel</a>
                            </button>

                            <button
                                class="btn btn-outline-success my-2 my-sm-0  m-5"
                                type="submit"
                            >
                              <a href="pdf.php">Download PDF</a>
                            </button>
                    
                    
                    <a class="navbar-brand" href="#"></a>
                    <button
                        class="navbar-toggler d-lg-none"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapsibleNavId"
                        aria-controls="collapsibleNavId"
                        aria-expanded="false"
                        aria-label="Toggle navigation"
                    >
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="collapsibleNavId">
                        <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                            
                        </ul>
                        <form class="d-flex my-2 my-lg-0">
                           
                            <button
                                class="btn btn-outline-success my-2 my-sm-0"
                                type="submit"
                            >
                               <a href="logout.php">Logout</a>
                            </button>
                        </form>
                    </div>
                </div>
            </nav>
            
            
        </header>
        <main class="container justify-content-center align-item-center col-4 mt-5">
            <div class="shadow box p-4 ">
                <h3 class="text-center">Insert data</h3>
                <form action="" method="POST">

                    <div class="mb-3">
                        <label for="" class="form-label">Name</label>
                        <input
                            type="text"
                            class="form-control"
                            name="name"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        
                        <div class="mb-3">
                        <label for="" class="form-label">Email</label>
                        <input
                            type="email"
                            class="form-control"
                            name="email"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />

                        <div class="mb-3">
                        <label for="" class="form-label">age</label>
                        <input
                            type="numbers"
                            class="form-control"
                            name="age"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />


                        <div class="mb-3">
                        <label for="" class="form-label">Balance</label>
                        <input
                            type="numbers"
                            class="form-control"
                            name="balance"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />

                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            Submit
                        </button>




                        <div
                            class="table-responsive"
                        >
                            <table
                                class="table table-primary"
                            >
                                <thead>
                                    <tr>
                                        <th scope="col">ID</th>
                                        <th scope="col">Name</th>
                                        <th scope="col">Age</th>
                                        <th scope="col">Balance</th>
                                        <th scope="col">Action</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>

                                <?php while($row=$result->fetch_assoc()){?>
                                    
                                    <tr class="">
                                        <td scope="row"><?php echo $row['id']?></td>
                                        <td scope="row"><?php echo $row['name']?></td>
                                        <td scope="row"><?php echo $row['age']?></td>
                                        <td scope="row"><?php echo $row['balance']?></td>

                                       <td><a href="edit.php?id=<?php echo $row['id']?>">Edit</a></td>
                                       <td><a href="delete.php?id=<?php echo $row['id']?>">Delete</a></td>
                                        
                                    </tr>

                                    <?php }?>
                                </tbody>
                            </table>
                        </div>
                        
                        
                        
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