<?php
// Garante sessão iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cria alias por referência (igual ao PHP antigo)
if (!isset($HTTP_SESSION_VARS)) {
    $HTTP_SESSION_VARS = &$_SESSION;
}