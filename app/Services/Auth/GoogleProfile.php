<?php

namespace App\Services\Auth;

/**
 * Bagian akun Google yang dibutuhkan, dibaca dari data pengguna yang dikembalikan Supabase Auth.
 */
final readonly class GoogleProfile
{
    public function __construct(
        public string $googleId,
        public ?string $email,
        public ?string $name,
        public bool $emailVerified,
    ) {}

    /**
     * @param  array{email?: string|null, user_metadata?: array<string, mixed>}  $user
     */
    public static function fromSupabaseUser(array $user): self
    {
        $metadata = $user['user_metadata'] ?? [];

        return new self(
            googleId: (string) ($metadata['provider_id'] ?? $metadata['sub'] ?? ''),
            email: $user['email'] ?? null,
            name: $metadata['full_name'] ?? $metadata['name'] ?? null,
            emailVerified: filter_var($metadata['email_verified'] ?? false, FILTER_VALIDATE_BOOLEAN),
        );
    }
}
