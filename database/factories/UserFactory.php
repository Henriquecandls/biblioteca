<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Factory que define os dados usados para criar utilizadores.
 *
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * Hash da palavra-passe reutilizado pelos utilizadores criados nesta execução.
     */
    protected static ?string $password;

    /**
     * Define os atributos por omissão de um utilizador.
     *
     * Devolve os dados que a factory usa para criar o modelo; este método, por si
     * só, não guarda o utilizador na base de dados.
     *
     * @return array<string, mixed> Atributos do utilizador a criar.
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            // Calcula o hash uma vez e reutiliza-o nas restantes instâncias.
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Devolve uma factory configurada para criar um utilizador sem email verificado.
     *
     * O retorno continua a ser uma factory, permitindo encadear chamadas como
     * `User::factory()->unverified()->create()`.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
