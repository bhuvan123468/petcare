<?php
require 'bootstrap.php';
if ($role !== 'staff') {
    $kind = 'staff';
    require 'account.php';
    exit;
}
require 'bookings.php';
page('Assigned appointments');
listBookings();
