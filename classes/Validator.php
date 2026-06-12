<?php
/**
 * Validator Class - Handles Server-Side Input Validation
 */
class Validator {
    private $errors = [];

    /**
     * Checks if a field value is not empty.
     * @param string $field The field name/key.
     * @param mixed $value The input value.
     * @param string|null $message Custom error message.
     * @return bool
     */
    public function required($field, $value, $message = null) {
        if ($value === null || trim((string)$value) === '') {
            $this->errors[$field] = $message ?? "Este campo es obligatorio.";
            return false;
        }
        return true;
    }

    /**
     * Checks if the value is a valid email address.
     * @param string $field The field name/key.
     * @param string $value The email value.
     * @param string|null $message Custom error message.
     * @return bool
     */
    public function email($field, $value, $message = null) {
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = $message ?? "El correo electrónico no tiene un formato válido.";
            return false;
        }
        return true;
    }

    /**
     * Checks if the value satisfies a minimum character length.
     * @param string $field The field name/key.
     * @param string $value The text value.
     * @param int $min The minimum length.
     * @param string|null $message Custom error message.
     * @return bool
     */
    public function minLength($field, $value, $min, $message = null) {
        if (mb_strlen((string)$value) < $min) {
            $this->errors[$field] = $message ?? "Debe tener al menos {$min} caracteres.";
            return false;
        }
        return true;
    }

    /**
     * Checks if two values match.
     * @param string $field The field name/key.
     * @param mixed $value1 First value.
     * @param mixed $value2 Second value.
     * @param string|null $message Custom error message.
     * @return bool
     */
    public function matches($field, $value1, $value2, $message = null) {
        if ($value1 !== $value2) {
            $this->errors[$field] = $message ?? "Los campos no coinciden.";
            return false;
        }
        return true;
    }

    /**
     * Checks if the email is already registered in the database.
     * @param string $field The field name/key.
     * @param string $email The email value.
     * @param PDO $db The PDO connection instance.
     * @param string|null $message Custom error message.
     * @return bool
     */
    public function uniqueEmail($field, $email, $db, $message = null) {
        $sql = "SELECT id FROM users WHERE email = :email LIMIT 1";
        $stmt = $db->prepare($sql);
        $stmt->execute([':email' => $email]);
        if ($stmt->fetch()) {
            $this->errors[$field] = $message ?? "Este correo electrónico ya está registrado.";
            return false;
        }
        return true;
    }

    /**
     * Checks if any validation errors have occurred.
     * @return bool
     */
    public function hasErrors() {
        return !empty($this->errors);
    }

    /**
     * Returns the array of all errors.
     * @return array
     */
    public function getErrors() {
        return $this->errors;
    }

    /**
     * Returns a specific error message for a field, if it exists.
     * @param string $field The field name.
     * @return string|null
     */
    public function getError($field) {
        return $this->errors[$field] ?? null;
    }
}
