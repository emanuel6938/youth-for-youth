<?php
require_once __DIR__.'/../config/config.php'; require_once __DIR__.'/../config/database.php'; require_once __DIR__.'/../includes/functions.php'; require_admin(); verify_csrf();
$id=filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT); if($id) { $stmt=$pdo->prepare('DELETE FROM members WHERE id=?'); $stmt->execute([$id]); flash('success','Registration deleted.'); } else { flash('error','Invalid registration selected.'); } header('Location: dashboard.php'); exit;
