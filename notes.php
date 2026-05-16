<?php
// CONNECTING TO DATABASE
$insert = false;
$update = false;
$delete = false;
$servername = "localhost";
$username = "root";
$password = "";
$database = "notes_app";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Connection failed due to this error" . mysqli_connect_error());
}
if (isset($_GET['delete'])) {
    $sno = $_GET['delete'];
    $delete = true;
    $sql = "DELETE FROM `notes` WHERE `Sno.` = $sno";
    $result = mysqli_query($conn, $sql);
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['snoEdit'])) {
        $title = $_POST['title'];
        $sno = $_POST['snoEdit'];
        $detailed = $_POST['detail'];
        $sql = "UPDATE `notes` SET `Title` = '$title' , `Detailed_Notes` = '$detailed' WHERE `notes`.`Sno.` = $sno;";
        $output = mysqli_query($conn, $sql);
        if ($output) {
            $update = true;
        } else {
            echo "Sorry, cannot update at this time. Try again later!";
        }
    } else {


        $title = $_POST['title'];
        $detailed = $_POST['detail'];

        $sql = "INSERT INTO `notes` (`Title`, `Detailed_Notes`) VALUES ('$title', '$detailed');";

        $output = mysqli_query($conn, $sql);

        if ($output) {
            // echo "Record is inserted successfully...";
            $insert = true;
        } else {
            echo "The following error is the reason of that record is not inserted i.e. " . mysqli_error($conn);
        }
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous" />
    <link rel="stylesheet" href="//cdn.datatables.net/2.3.7/css/dataTables.dataTables.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="icon" type="image/x-icon" href="notes2.png">
    <title>My Notes - Store Your Way</title>

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f7f6;
            color: #333;
        }
        .navbar {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }
        .card-custom {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            border: none;
            padding: 2rem;
            margin-bottom: 2rem;
        }
        .form-control {
            border-radius: 8px;
            padding: 0.75rem 1rem;
            border: 1px solid #dee2e6;
            background-color: #f8f9fa;
            transition: all 0.2s ease-in-out;
        }
        .form-control:focus {
            background-color: #fff;
            border-color: #86b7fe;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
        }
        .btn-primary {
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.2s;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.2);
        }
        .table {
            vertical-align: middle;
        }
        .table thead th {
            border-bottom: 2px solid #e9ecef;
            font-weight: 600;
            color: #495057;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }
        .dataTables_wrapper .dataTables_filter input {
            border-radius: 20px;
            border: 1px solid #ced4da;
            padding: 0.4rem 1rem;
            outline: none;
        }
        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: #86b7fe;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
        }
        .dataTables_wrapper .dataTables_length select {
            border-radius: 8px;
            border: 1px solid #ced4da;
            padding: 0.3rem 1.5rem 0.3rem 0.8rem;
            outline: none;
        }
        
        /* Mobile specific fixes */
        @media (max-width: 768px) {
            .navbar-brand span {
                font-size: 1.2rem;
            }
            .card-custom {
                padding: 1.25rem;
                margin-bottom: 1rem;
            }
            .container {
                padding-left: 15px;
                padding-right: 15px;
            }
            
            /* DataTables mobile styling */
            .dataTables_wrapper {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: flex-start;
            }
            .dataTables_wrapper .dataTables_length {
                margin-bottom: 15px;
                margin-right: 15px;
                text-align: left !important;
                float: none !important;
                flex: 0 0 auto;
            }
            .dataTables_wrapper .dataTables_filter {
                margin-bottom: 15px;
                text-align: left !important;
                float: none !important;
                flex: 1 1 auto;
            }
            .dataTables_wrapper .dataTables_length label,
            .dataTables_wrapper .dataTables_filter label {
                margin: 0;
                font-size: 0 !important; /* Hides the text "Search:" and "entries per page" */
                display: flex;
                align-items: center;
            }
            .dataTables_wrapper .dataTables_length select,
            .dataTables_wrapper .dataTables_filter input {
                font-size: 1rem !important; /* Restores font size for the controls */
            }
            .dataTables_wrapper .dataTables_filter input {
                width: 100%;
                border-radius: 50px !important; /* Fully rounded */
            }
            .dataTables_wrapper .dataTables_info {
                width: 100%;
                text-align: center !important;
                margin-top: 15px;
                margin-bottom: 10px;
            }
            .dataTables_wrapper .dataTables_paginate {
                width: 100%;
                display: flex;
                justify-content: center;
                float: none !important;
            }
            table.dataTable {
                width: 100% !important;
            }
            .dataTables_wrapper .dataTables_paginate {
                display: flex;
                justify-content: center;
                margin-top: 15px;
            }
            
            /* Responsive Table as Cards */
            table.dataTable thead {
                display: none;
            }
            table.dataTable tbody tr {
                display: block;
                margin-bottom: 1rem;
                border: 1px solid #dee2e6;
                border-radius: 12px;
                padding: 10px;
                box-shadow: 0 4px 6px rgba(0,0,0,0.02);
            }
            table.dataTable tbody td, table.dataTable tbody th {
                display: flex;
                justify-content: space-between;
                align-items: center;
                border-bottom: 1px solid #f8f9fa;
                padding: 10px 5px;
                text-align: right;
            }
            table.dataTable tbody td:last-child {
                border-bottom: none;
                justify-content: flex-end;
                gap: 10px;
                padding-top: 15px;
            }
            table.dataTable tbody td::before, table.dataTable tbody th::before {
                content: attr(data-label);
                font-weight: 600;
                text-transform: uppercase;
                font-size: 0.8rem;
                color: #6c757d;
                text-align: left;
                margin-right: 15px;
            }
        }
    </style>
</head>

<body>


    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow" style="border-radius: 16px;">
                <div class="modal-header border-0 pb-0">
                    <h1 class="modal-title fs-5 fw-semibold" id="editModalLabel">Edit Note</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="/Notes_App/notes.php" method="post">
                        <input type="hidden" name="snoEdit" id="snoEdit">
                        <div class="mb-3">
                            <label for="titleEdit" class="form-label fw-medium">Note title</label>
                            <input type="text" class="form-control" id="titleEdit" name="title"
                                aria-describedby="emailHelp" required />
                        </div>
                        <div class="mb-3">
                            <label for="detailEdit" class="form-label fw-medium">Notes in detail</label>
                            <textarea class="form-control" id="detailEdit" name="detail" rows="4" required></textarea>
                        </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary rounded-3 px-4">Save changes</button>
                </div>
                </form>
            </div>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-light bg-white py-3 sticky-top">
        <div class="container-fluid container"> 
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-primary" href="#">
                <img src="myNotes.png" height="40px" style="border-radius: 8px;"> 
                <span class="text-dark">MyNotes</span>
            </a> 
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"> 
                <span class="navbar-toggler-icon"></span> 
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"> <a class="nav-link active fw-medium" aria-current="page" href="#">Home</a> </li>
                    <li class="nav-item"> <a class="nav-link fw-medium" href="#">About</a> </li>
                    <li class="nav-item"> <a class="nav-link fw-medium" href="#">Contact Us</a> </li>
                </ul>
                <form class="d-flex" role="search"> 
                    <input class="form-control me-2 rounded-pill bg-light border-0 px-4" type="search" placeholder="Search..." aria-label="Search" /> 
                    <button class="btn btn-primary rounded-pill px-4" type="submit">Search</button>
                </form>
            </div>
        </div>
    </nav>

    <?php
    if ($insert) {
        echo "<div class='container mt-3'><div class='alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3' role='alert'>
  <strong>Success!</strong> Your note has been inserted successfully.
  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
</div></div>";
    }
    ?>
    <?php
    if ($delete) {
        echo "<div class='container mt-3'><div class='alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3' role='alert'>
  <strong>Success!</strong> Your note has been deleted successfully.
  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
</div></div>";
    }
    ?>

    <?php
    if ($update) {
        echo "<div class='container mt-3'><div class='alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3' role='alert'>
  <strong>Success!</strong> Your note has been updated successfully.
  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
</div></div>";
    }
    ?>


    <div class="container my-5 pt-md-3 pt-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card-custom">
                    <h3 class="mb-4 fw-semibold text-dark text-center">Add a new note</h3>
                    <form action="/Notes_App/notes.php" method="post">
                        <div class="mb-4">
                            <label for="title" class="form-label fw-medium">Note title</label>
                            <input type="text" class="form-control" id="title" name="title" placeholder="Enter a descriptive title" required />
                        </div>
                        <div class="mb-4">
                            <label for="detail" class="form-label fw-medium">Notes in detail</label>
                            <textarea class="form-control" id="detail" name="detail" rows="4" placeholder="What's on your mind?" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2 fs-6">Add Note</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="container my-5">
        <div class="card-custom">
            <h4 class="mb-4 fw-semibold text-dark text-center">Your Saved Notes</h4>
            <table class="table table-hover table-borderless align-middle w-100" id="myTable">
                <thead class="table-light">
                    <tr>
                        <th scope="col" width="8%">S.No.</th>
                        <th scope="col" width="20%">Title</th>
                        <th scope="col" width="40%">Description</th>
                        <th scope="col" width="15%">Time created</th>
                        <th scope="col" width="17%">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM `notes`";
                    $result = mysqli_query($conn, $sql);
                    $no = 0;
                    while ($row = mysqli_fetch_assoc($result)) {
                        $no = $no + 1;
                        echo " <tr>
                    <th scope='row' class='text-muted' data-label='S.No.'>" . $no . "</th>
                    <td class='fw-medium text-dark text-break' data-label='Title'>" . $row['Title'] . "</td>
                    <td class='text-muted text-break' data-label='Description'>" . $row['Detailed_Notes'] . "</td>
                    <td class='text-muted small' data-label='Created'>" . $row['DateTS'] . "</td>
                    <td class='text-nowrap' data-label='Actions'>
                       <button class='edit btn btn-sm btn-outline-primary rounded-pill px-3' id='" . $row['Sno.'] . "'>Edit</button>
                       <button class='delete btn btn-sm btn-outline-danger rounded-pill px-3 ms-1' id='d" . $row['Sno.'] . "'>Delete</button>
                    </td>
                </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.7/js/dataTables.min.js"></script>

    <script>
        let table = new DataTable('#myTable', {
            language: {
                search: "",
                searchPlaceholder: "Search notes...",
                lengthMenu: "_MENU_"
            }
        });
    </script>

    <script>
        let edits = document.getElementsByClassName('edit');

        let titleEdit = document.getElementById('titleEdit');
        let detailEdit = document.getElementById('detailEdit');

        document.getElementById('myTable').addEventListener("click", function(e) {
            if (e.target.classList.contains('edit')) {
                console.log("edit");
                let tr = e.target.parentNode.parentNode;
                let title = tr.getElementsByTagName('td')[0].innerText;
                let description = tr.getElementsByTagName('td')[1].innerText;
                console.log(title, description);
                titleEdit.value = title;
                detailEdit.value = description;
                snoEdit.value = e.target.id;
                console.log(e.target.id);
                const modal = new bootstrap.Modal(document.getElementById('editModal'));
                modal.show();
            }
        });

        let deletes = document.getElementsByClassName('delete');
        document.getElementById('myTable').addEventListener("click", function(e) {
            if (e.target.classList.contains('delete')) {
                console.log("edit");
                sno = e.target.id.substr(1, );
                if (confirm("Are you sure you want to delete this note?")) {
                    console.log("Yes");
                    window.location = `notes.php?delete=${sno}`;
                } else {
                    console.log("No");
                }
            }
        });
    </script>

</body>

</html>