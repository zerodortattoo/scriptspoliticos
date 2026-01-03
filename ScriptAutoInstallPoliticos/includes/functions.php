<?php
// includes/functions.php - Funções Globais

function formatar_data($data)
{
    return date('d/m/Y', strtotime($data));
}

function limpar_string($str)
{
    return htmlspecialchars(trim($str), ENT_QUOTES, 'UTF-8');
}

// Futuras funções de utilidade virão aqui
?>