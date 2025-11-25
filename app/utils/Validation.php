<?php
class Validation {
    
    public static function validateRegistration($data) {
        $errors = [];
        
        if (empty($data['email'])) {
            $errors['email'] = "L'email est requis";
        } elseif (!Helpers::validateEmail($data['email'])) {
            $errors['email'] = "Format d'email invalide";
        }
        
        if (empty($data['password'])) {
            $errors['password'] = "Le mot de passe est requis";
        } elseif (strlen($data['password']) < 6) {
            $errors['password'] = "Le mot de passe doit contenir au moins 6 caractères";
        }
        
        return $errors;
    }
}
?>