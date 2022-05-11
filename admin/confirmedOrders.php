<?php
include("../config.php");
$thisPage = 'Confirmed Orders';
include("components/verifyUser.php");
$total = 0;
$batch = '';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php
    include('includes/head.php');
    include('includes/style.php');
    ?>

<style>
        h3 {
            line-height: 15px;
        }

        .p {
            display: inline;
        }
    </style>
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
                        <div class="card-body">
                            <table id="myTable" class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th><b>Sr. No.</b></th>
                                        <th><b>Invoice Details</b></th>
                                        <th><b>Action<b></th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php
                                    $b = 1;

                                    $getOrderSQL = " SELECT * FROM orders as o 
                                    INNER JOIN adressbook as a ON o.aId = a.aId 
                                    INNER JOIN user_data as u ON o.usrId = u.usrId WHERE o.ordStatus = 'Confirmed' GROUP BY invoiceNo
                                    ORDER BY o.createdAt OR o.updatedAt DESC";

                                    $ordersList = $conn->query($getOrderSQL);


                                    if ($ordersList->num_rows > 0) {
                                    $batch = 'badge-warning';
                                    while ($orders = $ordersList->fetch_assoc()) {
                                ?>
                                <tr>
                                    <?php require('./components/orderList.php'); ?>

                                    <td class="text-center">
                                        <p><a href="../invoice/?i=<?php echo $orders['invoiceNo']; ?>&c=<?php echo $orders['usrId']; ?>&s=<?php echo $orders['ordStatus']; ?>"
                                                onclick="return confirm('Do you want to Print this Record?');"><i class="fa fa-print fa-3x text-danger"
                                                    aria-hidden="true"></i></a></p>
                                    </td>
                                    <?php $b++; ?>
                                </tr>
                                <?php
                                    }
                                } else {
                                    echo '<tr>
                                        <td class="text-danger text-center bolder" colspan="3"> No Orders Found</td>
                                    </tr>';}
                                    ?>
                                </tbody>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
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
   
        

</body>

</html>