<?php
// Assumes $con and $agent_id are available (included from profile_page.php)

// 1. Fetch Wallet Summary (Balance, Paid, Total)
// Using correct table name based on your previous files
$get_wallet = "SELECT * FROM delivery_agent_wallet WHERE agentID = $agent_id";
$result_wallet = mysqli_query($con, $get_wallet);
$row_wallet = mysqli_fetch_assoc($result_wallet);

$earning_balance = $row_wallet["earning_balance"];
$earning_paid = $row_wallet["earning_paid"];
$earning_total = $row_wallet["earning_total"];

// 2. Fetch Transaction Logs from the NEW Table
$get_tx = "SELECT * FROM agent_wallet_transactions 
           WHERE agent_id = $agent_id 
           ORDER BY created_at DESC";
$result_tx = mysqli_query($con, $get_tx);
?>

<div class="container mt-3">
    <h2 class="text-center mb-4">Wallet History</h2>

    <!-- Summary Cards -->
    <div class="row text-center mb-4">
        <div class="col-md-4">
            <div class="card bg-light shadow-sm">
                <div class="card-body">
                    <h5 class="card-title text-success">Current Balance</h5>
                    <p class="card-text fs-4 fw-bold">৳<?php echo number_format($earning_balance, 2); ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-light shadow-sm">
                <div class="card-body">
                    <h5 class="card-title text-danger">Total Withdrawn</h5>
                    <p class="card-text fs-4 fw-bold">৳<?php echo number_format($earning_paid, 2); ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-light shadow-sm">
                <div class="card-body">
                    <h5 class="card-title text-primary">Lifetime Earning</h5>
                    <p class="card-text fs-4 fw-bold">৳<?php echo number_format($earning_total, 2); ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Transaction Table -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-info text-center">
                <tr>
                    <th>Date</th>
                    <th style="width: 40%;">Transaction Detail</th> <!-- Wider column for details -->
                    <th>Type</th>
                    <th>Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody class="text-center align-middle">
                <?php
                if (mysqli_num_rows($result_tx) > 0) {
                    while ($row = mysqli_fetch_assoc($result_tx)) {
                        $date = date("d-m-Y h:i A", strtotime($row['created_at']));
                        $amount = number_format($row['amount'], 2);
                        $type = $row['type'];
                        $details = $row['details'];
                        $status = ucfirst($row['status']);
                        
                        // --- 1. GET TRANSACTION ID ---
                        $tx_id = htmlspecialchars($row['agent_tx_id']); 
                        
                        // --- 2. DETERMINE DISPLAY LOGIC ---
                        if ($type == 'commission' || $type == 'bonus') {
                            // EARNING (Green)
                            $amount_html = "<span class='text-success fw-bold'>+ ৳$amount <i class='fa-solid fa-arrow-up'></i></span>";
                            $type_badge = "<span class='badge bg-success'>Earning</span>";
                            
                            $detail_text = "<strong>Commission Earned</strong>";
                            if($row['order_id']) {
                                $detail_text .= "<br>Order ID: #" . $row['order_id'];
                            }
                        } else {
                            // WITHDRAWAL (Red)
                            $amount_html = "<span class='text-danger fw-bold'>- ৳$amount <i class='fa-solid fa-arrow-down'></i></span>";
                            $type_badge = "<span class='badge bg-danger'>Withdrawal</span>";
                            
                            $detail_text = "<strong>Withdrawal via " . $row['method'] . "</strong>";
                            if(!empty($details)) {
                                $detail_text .= "<br><small class='text-muted'>$details</small>";
                            }
                        }

                        // --- 3. APPEND TRANSACTION ID TO DETAILS ---
                        // This adds the grey transaction ID box under the details
                        $detail_text .= "<div class='mt-1'><span class='badge bg-light text-secondary border'>Tx ID: $tx_id</span></div>";

                        echo "<tr>
                            <td>$date</td>
                            <td class='text-start ps-4'>$detail_text</td>
                            <td>$type_badge</td>
                            <td>$amount_html</td>
                            <td>$status</td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' class='text-muted py-4'>No transactions found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>