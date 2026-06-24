<?php
include_once "Student.php";

if (isset($_POST["submit"])) {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $image = $_FILES["image"];
    $stmt =  new Student($name, $email, $phone, $image);
    $data = $stmt->save();
    if ($data) {
        echo "Data Save Successfully";
    }
}


if (isset($_GET["id"])) {
    $id = $_GET["id"];

    $data = Student::find($id);
    //    print_r($data);

}





?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Student</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">

        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow">
                    <div class="card-header">
                        <h3>Update Student</h3>
                    </div>

                    <div class="card-body">

                        <form action="" method="post" enctype="multipart/form-data">

                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input
                                    type="text"
                                    name="name"
                                    class="form-control" value="<?php echo $data->name; ?> "
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="<?php echo $data->email; ?> " required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Phone</label>
                                <input
                                    type="text"
                                    name="phone"
                                    class="form-control" value="<?php echo $data->phone; ?> "
                                    required>
                            </div>

                            <div class="mb-3">
                                
                                <img src="<?php echo $data->image; ?>" style="width:50px" alt=""> <br>
                                <label class="form-label">Image</label>
                                <input type="file" name="image" class="form-control">
                            </div>

                            <button type="submit" name="submit" class="btn btn-primary"> Save Student </button>

                            <a href="index.php" class="btn btn-secondary">
                                Back
                            </a>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>