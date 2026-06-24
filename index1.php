<?php
include_once "Student.php";
// $data = Student::show();
// print_r($data)




?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students List</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">

        <div class="card">
            <div class="card-header">
                <h3 class="mb-0">Student List <a href="create.php" class="btn btn-primary  float-end">Create Student</a></h3>

            </div>

            <div class="card-body">

                <table class="table table-bordered table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Image</th>
                            <th width="180">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $students = Student::show();
                        foreach ($students as $student) {
                            echo "
                                    <tr>
                                        <td>$student->id</td>
                                        <td>$student->name</td>
                                        <td>$student->email</td>
                                        <td>$student->phone</td>
                                        <td>
                                            <img src='$student->image'  width='60'  height='60'  class='rounded'>
                                        </td>

                                        <td>
                                            <a href='update.php?id=$student->id' class='btn btn-sm btn-primary'>  Edit  </a>
                                            <a href='delete.php?id=$student->id' class='btn btn-sm btn-danger'>Delete</a>
                                        </td>
                                    </tr>
                                    
                                    ";
                        }

                        ?>
                    </tbody>
                </table>

            </div>
        </div>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>