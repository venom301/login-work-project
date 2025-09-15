<?php

try {
    require_once './include/db.inc.php';

    $stmt = $pdo->prepare("SELECT * FROM users");

    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./styles/show.css">
    <link rel="stylesheet" href="./css/bootstrap.css">
    <script src="./js/bootstrap.js"></script>
    <title>data display</title>
</head>

<body>

    <div
        class="table-responsive">
        <table
            class="table table-striped table-hover table-borderless table-primary align-middle">
            <thead class="table-bg-primary-subtle">
                <tr>
                    <th>users</th>
                    <th>email</th>
                    <th>password</th>
                    <th>created_at</th>
                </tr>
            </thead>
            <tbody class="table-group-divider">
                <tr
                    class="table-primary">
                    <td scope="row">Item</td>
                    <td>Item</td>
                    <td>Item</td>
                     <td>Item</td>
                </tr>
                <tr
                    class="table-primary">
                    <td scope="row">Item</td>
                    <td>Item</td>
                    <td>Item</td>
                     <td>Item</td>
                </tr>
            </tbody>
            <tfoot>

            </tfoot>
        </table>
    </div>



</body>

</html>