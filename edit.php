<?php
include "db.php";

if(isset($_GET["id"])){
    $id=$_GET["id"];

    $sql=$conn->prepare("select * from employees where id=?");
    $sql->bind_param("i",$id);
    $sql->execute();
    $user=$sql->get_result()->fetch_assoc();
}

if($_SERVER["REQUEST_METHOD"]==="POST"){

    $id=$_GET["id"];
    $name=$_POST["name"];
    $email=$_POST["email"];
    $mobile=$_POST["mobile"];
    $designation=$_POST["designation"];
    $department=$_POST["department"];
    $salary=$_POST["salary"];
    $joining_date=$_POST["joining_date"];

    $sql=$conn->prepare("update employees set name=?,email=?,mobile=?,designation=?,department=?,salary=?,joining_date=? where id=?");

    $sql->bind_param("ssissdsi",$name,$email,$mobile,$designation,$department,$salary,$joining_date,$id);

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
            <!-- place navbar here -->
        </header>
        <main>
            <h3 class="text-center my-5">Edit Data</h3>
            <div
                class="container col-5 my-4 border rounded shadow"
            >
                <form method="POST">
                    <div class="mb-3">
                        <label for="" class="form-label">Employee Name</label>
                        <input
                            type="text"
                            class="form-control"
                            name="name"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?= $user["name"] ?>"
                        />
                    
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Employee Email</label>
                        <input
                            type="text"
                            class="form-control"
                            name="email"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                              value="<?= $user["email"] ?>"
                        />
                       
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Employee Mobile</label>
                        <input
                            type="text"
                            class="form-control"
                            name="mobile"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                              value="<?= $user["mobile"] ?>"
                        />
                        
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Employee Designation</label>
                        <input
                            type="text"
                            class="form-control"
                            name="designation"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?= $user["designation"] ?>"
                        />
                      
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Employee Department</label>
                        <input
                            type="text"
                            class="form-control"
                            name="department"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?= $user["department"] ?>"
                        />
                       
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Employee Salary</label>
                        <input
                            type="text"
                            class="form-control"
                            name="salary"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?= $user["salary"] ?>"
                        />
                       
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Joining_Date</label>
                        <input
                            type="date"
                            class="form-control"
                            name="joining_date"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?= $user["joining_date"] ?>"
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
