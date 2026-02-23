<?php
include('../database/connection.php');

// Pagination setup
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
                  FROM coffees
                  WHERE coffee LIKE '%$search_query%'
                     OR category LIKE '%$search_query%'
                     OR price LIKE '%$search_query%'
                     OR quantity LIKE '%$search_query%'";
    $sql = "SELECT coffee_id, coffee, category, quantity, price
            FROM coffees
            WHERE coffee LIKE '%$search_query%'
               OR category LIKE '%$search_query%'
               OR price LIKE '%$search_query%'
               OR quantity LIKE '%$search_query%'
            LIMIT $offset, $records_per_page";
} else {
    $sql_count = "SELECT COUNT(*) AS total_records FROM coffees";
    $sql = "SELECT coffee_id, coffee, category, quantity, price
            FROM coffees
            LIMIT $offset, $records_per_page";
}

// get total number of records
$result_count = $conn->query($sql_count);
$total_records = $result_count->fetch_assoc()['total_records'];
$total_pages = ceil($total_records / $records_per_page);

// Execute SQL command
$result = $conn->query($sql);

?>

<!-- Search Form -->
<div class="container">
    <form action="index.php" method="get">
        <input type="hidden" name="view_products" value="1">
        <input class="search" type="text" name="search" placeholder="Search" value="<?php echo $search_query; ?>">
        <input type="submit" value="Search">
    </form>

    <table border="1" style="width: 100%;">
        <tr class="field">
            <td>#</td>
            <td>Coffee</td>
            <td>Category</td>
            <td>Price</td>
            <td>Action</td>
        </tr>
        <?php
        // Check if any records exist
        if ($result->num_rows > 0) {
            // Loop to display each record
            $count = $offset + 1;
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>$count</td>";
                echo "<td>" . $row['coffee'] . "</td>";
                echo "<td class='name'>" . $row['category'] . "</td>";
                echo "<td class='name'>" . $row['price'] . "</td>";
                echo "<td>";
                echo "<a class=actionn href='update_product.php?ID=" . $row['coffee_id'] . "'>Update</a> ";
                echo "<a class=actionn href='delete_product.php?coffee_id=" . $row['coffee_id'] . "' onclick='return confirm(\"Are you sure you want to delete this client?\");'>Delete</a>";
                echo "</td>";
                echo "</tr>";
                $count++;
            }
        } else {
            echo "<tr><td colspan='6'>No Records Found!</td></tr>";
        }
        ?>
    </table>

    <!-- Pagination Links -->
    <div class="pagination" style="margin-top: 20px;">
        <?php
        for ($i = 1; $i <= $total_pages; $i++) {
            echo "<a href='index.php?view_products=1&page=$i&search=$search_query' style='margin: 0 5px;'>" . ($i == $page ? "<strong>$i</strong>" : $i) . "</a>";
        }
        ?>
    </div>
</div>