<?php

require_once 'includes/auth.php';

logout();

redirect(baseUrl('login.php'));