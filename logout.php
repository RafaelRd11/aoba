<?php
/**
 * LOGOUT - Encerrar sessão administrativa
 */

require_once '../includes/auth.php';

realizarLogout();

$_SESSION['sucesso_logout'] = 'Você saiu do sistema com sucesso.';
header('Location: login.php');
exit;
