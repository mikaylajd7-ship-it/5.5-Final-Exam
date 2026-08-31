<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">

    <title>Mikayla Dickerson Midterm</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<h2>Mikayla Dickerson Midterm</h2>

<table>

    <tr style="font-size: large;">

        <th>Address #</th>
        <th>First Name</th>
        <th>Last Name</th>
        <th>Street Address</th>
        <th>City</th>
        <th>State</th>
        <th>Zip Code</th>
        <th></th>
        <th></th>

    </tr>

    <?php while ($row = mysqli_fetch_assoc($addresses)): ?>

        <tr>

            <td>
                <?php echo htmlspecialchars($row["AddressNo"]); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row["First"]); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row["Last"]); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row["Street"]); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row["City"]); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row["State"]); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row["Zip"]); ?>
            </td>

            <td>

                <form method="POST" action="../controller/address_controller.php">

                    <input type="submit"
                           value="Edit"
                           name="edit">

                    <input type="hidden"
                           value="<?php echo $row["AddressNo"]; ?>"
                           name="address_no">

                </form>

            </td>

            <td>

                <form method="POST" action="../controller/address_controller.php">

                    <input type="submit"
                           value="Delete"
                           name="delete">

                    <input type="hidden"
                           value="<?php echo $row["AddressNo"]; ?>"
                           name="address_no">

                </form>

            </td>

        </tr>

    <?php endwhile; ?>

</table>

<br>

<form method="POST" action="../controller/address_controller.php">

    <input type="hidden"
           value="<?php echo $addressNo; ?>"
           name="address_no">

    <h3>
        Enter your first name:

        <input type="text"
               name="first"
               value="<?php echo htmlspecialchars($first); ?>">
    </h3>

    <h3>
        Enter your last name:

        <input type="text"
               name="last"
               value="<?php echo htmlspecialchars($last); ?>">
    </h3>

    <h3>
        Enter your street address:

        <input type="text"
               name="street"
               value="<?php echo htmlspecialchars($street); ?>">
    </h3>

    <h3>
        Enter your city:

        <input type="text"
               name="city"
               value="<?php echo htmlspecialchars($city); ?>">
    </h3>

    <h3>
        Enter your state:

        <input type="text"
               name="state"
               maxlength="2"
               value="<?php echo htmlspecialchars($state); ?>">
    </h3>

    <h3>
        Enter your zip code:

        <input type="text"
               name="zip"
               value="<?php echo htmlspecialchars($zip); ?>">
    </h3>

    <?php if (!$edit): ?>

        <input type="submit"
               value="Add User"
               name="add">

    <?php else: ?>

        <input type="submit"
               value="Update User"
               name="update">

    <?php endif; ?>

</form>

</body>
</html>