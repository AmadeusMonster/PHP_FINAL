<?php
declare(strict_types=1);

/**
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 * Guía 06: Programación Orientada a Objetos en PHP 8.x - Ejercicio 1 (Abstracción y Encapsulamiento)
 */
class Usuario
{
    // Propiedades privadas (Ocultación y Encapsulamiento)
    private string $nombre;
    private string $email;

    public function __construct(string $nombre, string $email)
    {
        $this->nombre = $nombre;
        $this->setEmail($email);
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Formato de email inválido.');
        }
        $this->email = $email;
    }
}

// Instanciación del objeto
$usuario = new Usuario('Carlos Gómez', 'carlos.gomez@sena.edu.co');
echo 'Usuario registrado: ' . $usuario->getNombre() . ' (' . $usuario->getEmail() . ')';
