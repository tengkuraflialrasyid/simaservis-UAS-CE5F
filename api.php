<?php
require 'app/bootstrap.php';
(new ApiController)->handle(trim($_GET['r'] ?? '', '/'));
