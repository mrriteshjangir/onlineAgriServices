<?php
include("../config.php");
$thisPage = 'Treaders';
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

                    <div class="card">
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="myTable" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Contact Details</th>
                                        <th>Status</th>
                                        <th>Joined At</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sr = 1;
                                    $fetch = "SELECT * FROM treader_data ORDER BY trdId";
                                    $result = $conn->query($fetch);
                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                                    ?>
                                            <tr>
                                                <th><?php echo $sr; ?></th>
                                                <td><?php echo $row['trdName']; ?></td>
                                                <td>
                                                    <?php echo '
                                                    <b>Mobile :</b> <a href="tel:91' . $row['trdMobile'] . '" target="_blank">' . $row['trdMobile'] . '</a>
                                                    <br>
                                                    <b> Email :</b> <a href="mailto:' . $row['trdEmail'] . '" target="_blank">' . $row['trdEmail'] . '</a>'; ?>
                                                </td>
                                                <td>
                                                    <?php echo ucfirst($row['acStatus']); ?>
                                                </td>
                                                <td>
                                                    <?php $ss = $row['createdAt'];
                                                    $dt = new DateTime($ss);

                                                    $date = $dt->format('d/m/y');
                                                    $time = $dt->format('h:i A');
					
					                               echo" <p><b>Date & Time : </b> " . $date, ' | ', $time . "</p>"; ?>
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