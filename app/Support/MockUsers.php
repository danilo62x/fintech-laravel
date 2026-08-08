<?php

namespace App\Support;

/**
 * Mock authentication (mirrors fintech/react stores/auth.ts).
 *
 * Any non-empty email/password logs in. A suggested demo account
 * (cliente@banco.com / demo123) is shown on the login screen.
 */
class MockUsers
{
    public const DEMO_EMAIL = 'cliente@banco.com';
    public const DEMO_PASSWORD = 'demo123';

    /**
     * @return array{id:int,name:string,email:string,plan:string,document:string}|null
     */
    public function authenticate(string $email, string $password): ?array
    {
        if ($email === '' || $password === '') {
            return null;
        }

        $isDemo = $email === self::DEMO_EMAIL;
        $handle = explode('@', $email)[0] ?: 'Cliente';
        $raw = trim(preg_replace('/[._-]/', ' ', $handle)) ?: 'Cliente';
        $name = $isDemo ? 'Cliente Banco' : ucfirst($raw);

        return [
            'id' => 1,
            'name' => $name,
            'email' => $email,
            'plan' => 'Plus',
            'document' => '123.•••.•••-09',
        ];
    }

    /** @return array<string,mixed> */
    public function register(string $name, string $email): array
    {
        return [
            'id' => 1,
            'name' => $name,
            'email' => $email,
            'plan' => 'Free',
            'document' => '',
        ];
    }
}
