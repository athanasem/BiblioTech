<?php
require_once 'includes/auth.php';
require_once 'includes/functions.php';

// IMPORTANT : On définit le message flash AVANT de détruire la session
setFlash("Vous êtes déconnecté avec succès.", "success");

// Ensuite on appelle la déconnexion
logout();
