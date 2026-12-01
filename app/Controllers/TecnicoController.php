<?php
declare(strict_types=1);

namespace App\Controllers;

class TecnicoController
{
    public function index(): void
    {
        $tecnicos = [
            ['id' => 7, 'nome' => 'Ana Souza', 'especialidade' => 'Redes'],
            ['id' => 12, 'nome' => 'Bruno Lima', 'especialidade' => 'Computadores'],
            ['id' => 23, 'nome' => 'Carla Santos', 'especialidade' => 'Sistemas'],
        ];

        echo '<h1>Técnicos de suporte</h1><ul>';
        foreach ($tecnicos as $tecnico) {
            $id = htmlspecialchars((string) $tecnico['id'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            $nome = htmlspecialchars($tecnico['nome'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            $especialidade = htmlspecialchars($tecnico['especialidade'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

            echo "<li><a href=\"/tecnico/perfil/{$id}\">{$nome}</a> — {$especialidade}</li>";
        }
        echo '</ul>';
    }

    public function perfil(string $id): void
    {
        $codigo = htmlspecialchars($id, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        echo "<h1>Perfil do técnico</h1><p>Código consultado: {$codigo}</p>";
    }
}
