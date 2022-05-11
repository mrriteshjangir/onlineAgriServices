<?php
include("../config.php");
$thisPage = 'Invoice History';
include("components/verifyUser.php");

if (isset($_GET["delete"])) {
    $delete = $_GET["delete"];

    $sql = "DELETE FROM orders WHERE invoiceNo='" . $delete . "'";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['note_type'] = "success";
        $_SESSION['note_text'] = "<strong>Done ! </strong> Invoice Deleted Successfully.";

        header('Location: history.php');
        exit();
    } else {
        $_SESSION['note_type'] = "danger";
        $_SESSION['note_text'] = "<strong>Wrong ! </strong> Something Went.Please check and try.";
        header('Location: history.php');
        exit();
    }
}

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

                    <div class="card">
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="myTable" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Invoice Number</th>
                                        <th>User Name</th>
                                        <th>Order Status</th>
                                        <th>Ordered At</th>
                                        <th class="text-center"><b>Print</b></th>
                                        <th class="text-center"><b>Delete</b></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sr = 1;
                                    $fetch = "SELECT * FROM orders as o INNER JOIN user_data as u ON o.usrId = u.usrId GROUP BY InvoiceNo";
                                    $result = $conn->query($fetch);
                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                                            if ($row['ordStatus'] == 'Placed') {
                                                $status = "<b class='text-warning'>Pending</b>";
                                            } elseif ($row['ordStatus'] == 'Confirmed') {
                                                $status = "<b class='text-success'>Confirmed</b>";
                                            } else {
                                                $status = "<b class='text-danger'>Cancelled</b>";
                                            }
                                    ?>
                                            <tr>
                                                <th><?php echo $sr; ?></th>
                                                <td><?php echo $row['invoiceNo']; ?></td>
                                                <td>
                                                    <?php echo $row['usrName']; ?>
                                                </td>
                                                <td>
                                                    <?php echo $status; ?>
                                                </td>
                                                <td>
                                                    <?php $ss = $row['createdAt'];
                                                    $dt = new DateTime($ss);

                                                    $date = $dt->format('d/m/y');
                                                    $time = $dt->format('h:i A');

                                                    echo " <p><b>Date & Time : </b> " . $date, ' | ', $time . "</p>"; ?>
                                                </td>
                                                <td>
                                                    <p class="text-center">
                                                        <a href="../invoice/?i=<?php echo $row['invoiceNo']; ?>&c=<?php echo $row['usrId']; ?>&s=<?php echo $row['ordStatus']; ?>" onclick="return confirm('Do you want to Print this Record?');">
                                                            <i class="fa fa-print fa-lg text-secondary" aria-hidden="true"></i>
                                                        </a>
                                                    </p>
                                                </td>
                                                <td>
                                                    <p class="text-center"><a href="?delete=<?php echo $row['invoiceNo']; ?>" onclick="return confirm('Do you want to Delete this Record?');">
                                                            <i class="fa fa-trash fa-lg text-danger" aria-hidden="true"></i></a></p>
                                                </td>

                                            </tr>
                                    <?php
                                            $sr++;
                                        }
                                    } else {
                                        echo '<tr>
                        <td class="text-center text-danger" colspan="5"> No Users Found</td>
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

    ?>
</body>

</html>