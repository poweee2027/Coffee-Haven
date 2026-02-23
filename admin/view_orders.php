<?php
include('../database/connection.php');

// Check if the "Remove" button has been pressed
if (isset($_GET['deliver_id'])) {
    $deliver_id = (int)$_GET['deliver_id']; // Get the order_id to be deleted

    // SQL query to delete the order
    $delete_query = "DELETE FROM orders WHERE order_id = $deliver_id";

    // Execute the query to delete the record
    if ($conn->query($delete_query) === TRUE) {
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}

$records_per_page = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $records_per_page;

// Search query setup
$search_query = '';
if (isset($_GET['search'])) {
    $search_query = $_GET['search'];
}

// Modify SQL Query based on the search input
if (!empty($search_query)) {
    $sql_count = "SELECT COUNT(*) AS total_records
                  FROM orders
                  WHERE username LIKE '%$search_query%'
                     OR order_list LIKE '%$search_query%'
                     OR quantity LIKE '%$search_query%'
                     OR total_price LIKE '%$search_query%'
                     OR order_date LIKE '%$search_query%'
                     OR status LIKE '%$search_query%'";

    // Query to fetch the actual records with search query
    $sql = "SELECT order_id, username, order_list, quantity, total_price, order_date, status,
    FROM orders
    WHERE username LIKE '%$search_query%'
       OR order_list LIKE '%$search_query%'
       OR quantity LIKE '%$search_query%'
       OR total_price LIKE '%$search_query%'
       OR order_date LIKE '%$search_query%'
       OR status LIKE '%$search_query%'
    LIMIT $offset, $records_per_page";
} else {
    // Query to count total records without search query
    $sql_count = "SELECT COUNT(*) AS total_records FROM orders";

    // Query to get the actual records without search query
    $sql = "SELECT order_id, username, order_list, quantity, total_price, order_date,  status
            FROM orders
            LIMIT $offset, $records_per_page";
}

// Fetch total number of records
$result_count = $conn->query($sql_count);
$total_records = $result_count->fetch_assoc()['total_records'];
$total_pages = ceil($total_records / $records_per_page);

// Execute SQL query to fetch the records
$result = $conn->query($sql);

// Update a fixed number (between 1 and 5) of "pending" orders to "completed" or "cancelled"
$update_status_query = "SELECT order_id FROM orders WHERE status = 'pending'";
$pending_orders_result = $conn->query($update_status_query);

if ($pending_orders_result->num_rows > 0) {
    $pending_orders = [];
    while ($row = $pending_orders_result->fetch_assoc()) {
        $pending_orders[] = $row['order_id'];
    }

    // Randomly decide how many "pending" orders to update (between 0 and 3)
    $num_to_change = rand(0, 1);

    // Ensure we don't exceed the number of available "pending" orders
    $num_to_change = min($num_to_change, count($pending_orders));

    if ($num_to_change > 0) {
        $orders_to_change = array_rand($pending_orders, $num_to_change);

        if (!is_array($orders_to_change)) {
            $orders_to_change = [$orders_to_change];
        }

        foreach ($orders_to_change as $order_id) {
            // Adjust probability: 75% for "completed", 25% for "cancelled"
            $new_status = 'completed';
            $update_query = "UPDATE orders SET status = '$new_status' WHERE order_id = " . $pending_orders[$order_id];
            $conn->query($update_query);
                    }
    }
}
?>

<div class="container">
    <!-- Search Form -->
    <form action="index.php" method="get">
        <input type="hidden" name="view_orders" value="1">
        <input class="search" type="text" name="search" placeholder="Search" value="<?php echo $search_query; ?>">
        <input type="submit" value="Search">
    </form>

    <table border="1" style="width: 70%;">
        <tr class="field">
            <td>#</td>
            <td>Username</td>
            <td>Order List</td>
            <td>Quantity</td>
            <td>Total Price</td>
            <td>Order Date</td>
            <td>Status</td>
            <td>Action</td>
        </tr>

        <?php
        $count = $offset + 1;

        // Inside the loop where you display the rows:
        while ($row = $result->fetch_assoc()) {
            // Determine the status color
            $status_color = '';
            if ($row['status'] == 'pending') {
                $status_color = 'style="color: orange;"';
            } elseif ($row['status'] == 'cancelled') {
                $status_color = 'style="color: red;"';
            } elseif ($row['status'] == 'completed') {
                $status_color = 'style="color: green;"';
            }

            echo "<tr>";
            echo "<td>$count</td>";
            echo "<td>" . $row['username'] . "</td>";
            echo "<td class='name'>" . $row['order_list'] . "</td>";
            echo "<td class='name'>" . $row['quantity'] . "</td>";
            echo "<td class='name'>" . $row['total_price'] . "</td>";
            echo "<td class='name'>" . $row['order_date'] . "</td>";
            echo "<td class='name' $status_color>" . $row['status'] . "</td>";
            echo "<td>";
            echo "<a class='actionn' href='index.php?view_orders=1&deliver_id=" . $row['order_id'] . "' onclick='return confirm(\"Are you sure?\");'>Remove</a>";
            echo "</td>";
            echo "</tr>";
            $count++;
        }
        ?>
    </table>

    <!-- Pagination Links -->
    <div class="pagination" style="margin-top: 20px;">
        <?php
        for ($i = 1; $i <= $total_pages; $i++) {
            echo "<a href='index.php?view_orders=1&page=$i&search=$search_query' style='margin: 0 5px;'>" . ($i == $page ? "<strong>$i</strong>" : $i) . "</a>";
        }
        ?>
    </div>
</div>

