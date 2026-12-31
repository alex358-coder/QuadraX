<?php
require_once __DIR__ . '/../../config/bootstrap.php';

require_method(['GET', 'POST']);
$citizen = Auth::require_citizen();
ApiResponse::success($citizen);