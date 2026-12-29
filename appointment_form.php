<?php
require 'bootstrap.php';
$plan = $_GET['plan'] ?? 'basic';
if (!isset(PLANS[$plan])) $plan = 'basic';
requireRole('user','appointment_form.php?plan='.$plan);
require 'bookings.php';
page('Book pet care');
bookingForm(['service_tier'=>$plan]);
