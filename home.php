<?php
include "db.php";
$result=$conn->query("select * from employees");
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $name=$_POST["name"];
    $email=$_POST["email"];
    $mobile=$_POST["mobile"];
    $designation=$_POST["designation"];
    $department=$_POST["department"];
    $salary=$_POST["salary"];
    $joining_date=$_POST["joining_date"];
    
    $sql=$conn->prepare("insert into employees(name,email,mobile,designation,department,salary,joining_date) values (?,?,?,?,?,?,?)");
    $sql->bind_param("ssissdi",$name,$email,$mobile,$designation,$department,$salary,$joining_date);
    if($sql->execute()){
        header("Location:home.php");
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
           <nav
            class="navbar navbar-expand-sm navbar-light bg-light"
           >
            <div class="container">
                <a class="navbar-brand" href="#">USER MANAGEMENT MODULE </a>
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
                        <li class="nav-item">
                            <a class="nav-link active" href="#" aria-current="page"
                                ><h3>Hello  <?= $_SESSION["name"] ?> !!!</h3>
                                <span class="visually-hidden">(current)</span></a
                            >
                        </li>   
                    </ul>
                    <form class="d-flex my-2 my-lg-0" action="logout.php">

                        <button
                            class="btn btn-outline-success my-2 my-sm-0"
                            type="submit"
                        >
                           Logout
                        </button>
                    </form>
                </div>
            </div>
           </nav>
           
        </header>
        <main>
           <h3 class="text-center my-5">Insert Data</h3>
            <div
                class="container col-5 my-5 py-5 border rounded shadow"
            >
                <form method="POST">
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
                    
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Email</label>
                        <input
                            type="text"
                            class="form-control"
                            name="email"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                       
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Mobile</label>
                        <input
                            type="text"
                            class="form-control"
                            name="mobile"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                      
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Designation</label>
                        <input
                            type="text"
                            class="form-control"
                            name="designation"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                      
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Department</label>
                        <input
                            type="text"
                            class="form-control"
                            name="department"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                       
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Salary</label>
                        <input
                            type="text"
                            class="form-control"
                            name="salary"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Joining Date</label>
                        <input
                            type="date"
                            class="form-control"
                            name="joining_date"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Submit
                    </button>
                    
                </form>
            </div>
            <h3 class="text-center my-5">Employee Dashboard</h3>
            <div
                class="container my-5  py-4 border shadow rounded"
            >
               <div
                class="table-responsive"
               >
                <table
                    class="table table-primary"
                >
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Employee Name</th>
                            <th scope="col">Employee Email</th>
                            <th scope="col">Employee Mobile</th>
                            <th scope="col">Employee Designation</th>
                            <th scope="col">Employee Department</th>
                            <th scope="col">Employee Salary</th>
                            <th scope="col">Employee Joining Date</th>
                            <th scope="col">Action</th>
                             <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row=$result->fetch_assoc()){?>
                        <tr class="">
                            <td><?= $row["id"] ?></td>
                            <td><?= $row["name"] ?></td>
                            <td><?= $row["email"] ?></td>
                             <td><?= $row["mobile"] ?></td>
                            <td><?= $row["designation"] ?></td>
                            <td><?= $row["department"] ?></td>
                             <td><?= $row["salary"] ?></td>
                              <td><?= $row["joining_date"] ?></td>
                            <td><a
                                name=""
                                id=""
                                class="btn btn-primary"
                                href="edit.php?id=<?= $row["id"] ?>"
                                role="button"
                                >Edit</a
                            >
                            </td>
                            <td>
                            <a
                                name=""
                                id=""
                                class="btn btn-primary"
                                href="delete.php?id=<?= $row["id"] ?>"
                                role="button"
                                >Delete</a
                            >
                          </td>
                        </tr>
                       <?php } ?>
                    </tbody>
                </table>
               </div>
               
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

