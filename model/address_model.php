<?php

require_once "database.php";

function get_all_addresses()
{
    global $conn;

    $query = "SELECT * FROM addresses";
    $result = mysqli_query($conn, $query);

    if (!$result) {
        die("Unable to retrieve addresses: " . mysqli_error($conn));
    }

    return $result;
}

function get_address($addressNo)
{
    global $conn;

    $query = "SELECT * FROM addresses
              WHERE AddressNo = $addressNo";

    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }

    return null;
}

function add_address($first, $last, $street, $city, $state, $zip)
{
    global $conn;

    $query = "INSERT INTO addresses
              (First, Last, Street, City, State, Zip)
              VALUES
              ('$first', '$last', '$street', '$city', '$state', '$zip')";

    return mysqli_query($conn, $query);
}

function update_address($addressNo, $first, $last, $street, $city, $state, $zip)
{
    global $conn;

    $query = "UPDATE addresses SET
              First = '$first',
              Last = '$last',
              Street = '$street',
              City = '$city',
              State = '$state',
              Zip = '$zip'
              WHERE AddressNo = $addressNo";

    return mysqli_query($conn, $query);
}

function delete_address($addressNo)
{
    global $conn;

    $query = "DELETE FROM addresses
              WHERE AddressNo = $addressNo";

    return mysqli_query($conn, $query);
}
?>