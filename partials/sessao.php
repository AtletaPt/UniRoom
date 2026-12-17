<?php

// Inicia a sessão, se ainda não estiver iniciada.
// Incluir ANTES de qualquer HTML (linha 1 da página).

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}