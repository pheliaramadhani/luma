<?php

namespace App\Console\Commands;

use App\Enums\AccountStatus;
use App\Enums\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

class CreateAdminCommand extends Command
{
    /**
     * @var string
     */
    protected $signature = 'luma:create-admin
                            {--name= : Name administrator}
                            {--email= : Alamat email administrator}';

    /**
     * @var string
     */
    protected $description = 'Create a LUMA administrator account safely with a hidden password.';

    public function handle(): int
    {
        $interactive = $this->input->isInteractive();

        $name = $this->resolveValue(
            option: 'name',
            label: 'Name administrator',
            placeholder: 'E.g. John Doe',
            interactive: $interactive,
        );

        if ($name === null) {
            return self::FAILURE;
        }

        $email = $this->resolveValue(
            option: 'email',
            label: 'Email administrator',
            placeholder: 'admin@luma.local',
            interactive: $interactive,
        );

        if ($email === null) {
            return self::FAILURE;
        }

        $email = Str::lower(trim($email));

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
        ], [
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $this->error($message);
            }

            return self::FAILURE;
        }

        if (! $interactive) {
            $this->error('This command requires interactive mode to enter the hidden password.');

            return self::FAILURE;
        }

        $secret = password(
            label: 'Password administrator',
            required: true,
            validate: fn (string $value): ?string => $this->passwordIssue($value),
        );

        $confirmation = password(
            label: 'Repeat password administrator',
            required: true,
        );

        if (! hash_equals($secret, $confirmation)) {
            $this->error('Password confirmation does not match. Administrator account was not created.');

            return self::FAILURE;
        }

        try {
            $admin = new User();
            $admin->name = trim($name);
            $admin->email = $email;
            $admin->password = $secret;
            $admin->role = Role::Admin;
            $admin->status = AccountStatus::Active;
            $admin->email_verified_at = now();
            $admin->save();
        } catch (QueryException) {
            $this->error('That email is already registered. Use another email for the administrator.');

            return self::FAILURE;
        }

        $this->newLine();
        $this->info('LUMA administrator account created successfully.');
        $this->table(
            ['Name', 'Email', 'Role', 'Status'],
            [[$admin->name, $admin->email, $admin->role->label(), $admin->status->label()]],
        );
        $this->warn('Save the password in a safe place. The password is not shown and cannot be recovered from this command.');

        return self::SUCCESS;
    }

    /**
     * Ambil nilai dari opsi atau prompt interaktif.
     */
    private function resolveValue(string $option, string $label, string $placeholder, bool $interactive): ?string
    {
        $value = $this->option($option);

        if (is_string($value) && trim($value) !== '') {
            return trim($value);
        }

        if (! $interactive) {
            $this->error("Option --{$option} is required when running the command non-interactively.");

            return null;
        }

        return text(
            label: $label,
            placeholder: $placeholder,
            required: true,
        );
    }

    /**
     * Aturan kata sandi administrator.
     */
    private function passwordIssue(string $value): ?string
    {
        if (mb_strlen($value) < 10) {
            return 'Password must be at least 10 characters.';
        }

        if (mb_strlen($value) > 72) {
            return 'Password must be at most 72 characters.';
        }

        if (! preg_match('/[A-Za-z]/', $value) || ! preg_match('/[0-9]/', $value)) {
            return 'Password must contain letters and numbers.';
        }

        return null;
    }
}
