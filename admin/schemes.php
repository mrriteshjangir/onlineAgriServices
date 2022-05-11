<?php
include("../config.php");
$thisPage = 'Schemes';
include("components/verifyUser.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php
    include('includes/head.php');
    include('includes/style.php');
    ?>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <!-- Navbar -->
        <?php include('components/nav.php'); ?>
        <!-- End navbar -->

        <!-- Sidebar -->
        <?php include('components/sidebar.php'); ?>
        <!-- End Sidebar -->

        <!-- Main -->
        <div class="content-wrapper">
            <!-- Header -->
            <?php include('components/header.php'); ?>
            <!-- End Header -->

            <!-- Main content -->
            <section class="content">
                <div class="container-fluid">
                    <!-- Add brdegory Code started -->
                    <a class="btn btn-success mb-2" href="addScheme.php">
                        <i class="nav-icon fas fa-plus mr-1"></i> New Scheme
                    </a>

                    <div class="card">
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="myTable" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Scheme Title</th>
                                        <th>Banner</th>
                                        <th>Details</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sr = 1;
                                    $fetch = "SELECT * FROM schemes ORDER BY createdAt DESC";
                                    $result = $conn->query($fetch);
                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                                    ?>
                                            <tr>
                                                <th><?php echo $sr; ?></th>
                                                <td><?php echo $row['schTitle']; ?></td>
                                                <td>
                                                    <img class="rounded" style="height:20vh" src="<?php echo $row['schImage']; ?>" alt="<?php echo $row['schTitle']; ?>" />
                                                </td>
                                                <td>
                                                    <button type="button"  data-toggle="modal" data-target="#<?php echo $row['schNo']; ?>" class="btn btn-info">
                                                        <span class="fa fa-eye" aria-hidden="true"></span> Details
                                                    </button>
                                                    
                                                    <div class="modal fade" id="<?php echo $row['schNo']; ?>" tabindex="-1" role="dialog">
                                                        <div class="modal-dialog model-xl">
                                                            <!-- Modal content-->
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h4 class="modal-title">Scheme Details</h4>
                                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <?php echo $row['schDetails']; ?>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <button onclick='alertEditBrd(<?php echo json_encode($row["schNo"]); ?>,<?php echo json_encode($row["schImage"]); ?>)' class="btn btn-primary btn-sm">
                                                        <i class="fa fa-edit" aria-hidden="true"></i>
                                                    </button>
                                                    <button onclick='alertDeleteBrd(<?php echo json_encode($row["schNo"]); ?>,<?php echo json_encode($row["schImage"]); ?>)' class="btn btn-danger btn-sm">
                                                        <i class="fa fa-trash" aria-hidden="true"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                    <?php
                                            $sr++;
                                        }
                                    } else {
                                        echo '<tr>
                        <td class="text-center text-danger" colspan="5"> No Schemes Found</td>
                        </tr>';
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>
        </div>
        <!-- End Main -->

        <!-- Footer -->
        <?php include('components/footer.php'); ?>
        <!-- End Footer -->
    </div>

    <!-- Main JS Script Files -->
    <?php include('includes/script.php'); ?>

    <script>
        function alertEditBrd(q, f) {
            Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to edit this scheme ?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, edit it!'
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "editScheme.php?q=" + q + "&f=" + f;
                    }
                })
        }

        function alertDeleteBrd(q, f) {
            Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to delete this scheme ?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "pages/deleteScheme.php?q=" + q + "&f=" + f;
                    }
                })
        }
    </script>

    ?>
</body>

</html>