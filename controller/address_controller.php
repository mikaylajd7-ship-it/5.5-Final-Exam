<?php

require_once "../model/address_model.php";

// Establish variables
$addressNo = -1;
$first = "";
$last = "";
$street = "";
$city = "";
$state = "";
$zip = "";

$edit = false;

// Determine which operation was selected
if (isset($_POST['address_no'])) {

    $addressNo = $_POST['address_no'];

    $add = isset($_POST['add']);
    $edit = isset($_POST['edit']);
    $update = isset($_POST['update']);
    $delete = isset($_POST['delete']);

    // ADD
    if ($add) {

        $first = $_POST['first'];
        $last = $_POST['last'];
        $street = $_POST['street'];
        $city = $_POST['city'];
        $state = $_POST['state'];
        $zip = $_POST['zip'];

        add_address($first, $last, $street, $city, $state, $zip);

        $addressNo = -1;
        $first = "";
        $last = "";
        $street = "";
        $city = "";
        $state = "";
        $zip = "";
    }

    // EDIT
    else if ($edit) {

        $addressInfo = get_address($addressNo);

        if ($addressInfo) {
            $first = $addressInfo['First'];
            $last = $addressInfo['Last'];
            $street = $addressInfo['Street'];
            $city = $addressInfo['City'];
            $state = $addressInfo['State'];
            $zip = $addressInfo['Zip'];
        }
    }

    // UPDATE
    else if ($update) {

        $first = $_POST['first'];
        $last = $_POST['last'];
        $street = $_POST['street'];
        $city = $_POST['city'];
        $state = $_POST['state'];
        $zip = $_POST['zip'];

        update_address(
            $addressNo,
            $first,
            $last,
            $street,
            $city,
            $state,
            $zip
        );

        $addressNo = -1;
        $first = "";
        $last = "";
        $street = "";
        $city = "";
        $state = "";
        $zip = "";
    }

    // DELETE
    else if ($delete) {

        delete_address($addressNo);

        $addressNo = -1;
    }
}

// Get all addresses for the View
$addresses = get_all_addresses();

// Load the View
require_once "../view/addresses.php";

?>