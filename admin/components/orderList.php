<td class="text-center"><span class="badge badge-warning" style="font-size:50px"><?php echo "$b"; ?></span></td>
<td>
    <address>
        <h3><span class="badge badge-danger"># <?php echo $orders['invoiceNo']; ?></span></h3>
        <h3 class="p"><span class="badge badge-primary"><?php echo $orders['usrName']; ?></span></h3>
        <h4 class="p"> <span class="badge badge-info">(<?php echo $orders['usrMobile']; ?>)</span>
            <span class="badge badge-secondary" style="text-transform:capitalize;font-size:15px">Address :

                <?php
                echo $orders['aColony'] . ' , ' . $orders['aArea'] . ', ' . $orders['aCity'] . ' - ' . $orders['aPincode'] . ', ' . $orders['aState'];
                ?>

            </span>
            <span style="font-size:14px" class="badge <?php echo $batch; ?>">Order On : <?php echo substr($orders['createdAt'], 0, 10); ?> </span>
        </h4>
    </address>
    <table class="table table-bordered table-striped">
        <thead class="text-info">
            <th><b>Sr. No.</b></th>
            <th>Order Details</th>
            <th class="text-right">Price</th>
            <th class="text-right">Quantity</th>
            <th class="text-right">Total</th>
        </thead>
        <tfoot>
            <?php
            $m = 1;
            $total = 0;

            $fetch = " SELECT * FROM orders as o INNER JOIN products as p ON o.proId = p.proId WHERE o.invoiceNo = '" . $orders['invoiceNo'] . "'";
            $getLists = $conn->query($fetch);
            if ($getLists->num_rows > 0) {
                while ($iLists = $getLists->fetch_assoc()) {
            ?>
                    <tr>
                        <td><b><?php echo $m; ?></b></td>
                        <td><?php echo $iLists['proTitle']; ?></td>
                        <td class="text-right">₹<?php echo $iLists['amount'] / $iLists['qty']; ?></td>
                        <td class="text-right"><?php echo $iLists['qty']; ?></td>
                        <td class="text-right">₹<?php echo $iLists['amount']; ?></td>
                        <?php $m++;
                        $total = $total + $iLists['amount']; ?>

                    </tr>
            <?php
                }
            }

            ?>
        </tfoot>
    </table>
    <h3 style="float:right;padding:0;margin:0;">Total : <span class="badge badge-success">₹<?php echo $total; ?></span></h3>
</td>