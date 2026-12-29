<?php
require 'bootstrap.php';
requireRole('user','appointments.php');
require 'bookings.php';
page('My appointments');
echo '<a href="index.php#pricing">Book another appointment</a>';
listBookings();
