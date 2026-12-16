<?php
require __DIR__ . '/includes/bootstrap.php';
logout_session();
set_login_notice('bye');
header('Location: login.php');
