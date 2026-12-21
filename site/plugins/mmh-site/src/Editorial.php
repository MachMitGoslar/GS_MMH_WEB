<?php

declare(strict_types=1);

namespace Mmh\Site;

use Kirby\Cms\App;
use Kirby\Cms\Page;
use Kirby\Exception\PermissionException;

/**
 * Rolle „Redaktion“ (site/blueprints/users/redaktion.yml): pflegt Inhalte,
 * Struktur, Benutzer und Technik bleiben bei Admin. Was Kirby nicht über die
 * Rechte der Rolle regeln kann, prüfen diese Regeln in den Hooks:
 *
 * - löschen nur Entwürfe
 * - Formulare, Bildschirme (Signage), Fehlerseite nur Admin
 * - Team-Zuordnung (Hauptamt, Ehrenamt …) eines Teammitglieds nur Admin
 * - Newsletter an alle verschicken nur Admin
 */
final class Editorial
{
    public const ROLE = 'redaktion';

    /** Vorlagen, die nur Admin anlegen, ändern oder löschen darf */
    public const ADMIN_TEMPLATES = ['form', 'forms', 'screen', 'screens', 'signage', 'error'];

    public static function isEditor(?App $kirby = null): bool
    {
        $user = ($kirby ?? App::instance())->user();

        return $user !== null && $user->role()->name() === self::ROLE;
    }

    /**
     * Grund, warum die Redaktion diese Aktion nicht darf, oder null.
     *
     * @param string $action create, update, delete, changeStatus, changeTitle
     * @param array<string, mixed> $changed geänderte Felder (nur bei update)
     */
    public static function denyReason(string $action, string $template, bool $isDraft, array $changed = []): ?string
    {
        if (in_array($template, self::ADMIN_TEMPLATES, true)) {
            return 'Formulare, Bildschirme und Systemseiten ändert nur Admin.';
        }

        if ($action === 'delete' && $isDraft === false) {
            return 'Die Redaktion kann nur Entwürfe löschen. Veröffentlichte Seiten bitte auf Entwurf stellen oder Admin fragen.';
        }

        if ($action === 'update' && $template === 'member' && array_key_exists('teams', $changed)) {
            return 'Die Team-Zuordnung (Hauptamt, Ehrenamt, Partner …) ändert nur Admin.';
        }

        return null;
    }

    /** Wirft, wenn die angemeldete Person Redaktion ist und die Aktion nicht darf. */
    public static function guard(string $action, Page $page, array $changed = [], ?string $template = null): void
    {
        if (self::isEditor() === false) {
            return;
        }

        $reason = self::denyReason(
            $action,
            $template ?? $page->intendedTemplate()->name(),
            $page->isDraft(),
            self::changedFields($page, $changed),
        );

        if ($reason !== null) {
            throw new PermissionException($reason);
        }
    }

    /**
     * Nur Felder, deren Wert sich wirklich ändert (das Panel schickt beim
     * Speichern alle Felder mit).
     *
     * @param array<string, mixed> $values
     * @return array<string, mixed>
     */
    private static function changedFields(Page $page, array $values): array
    {
        $changed = [];
        foreach ($values as $key => $value) {
            $old = $page->content()->get($key)->value();
            $new = is_array($value) ? implode(', ', $value) : (string) $value;
            if (trim((string) $old) !== trim($new)) {
                $changed[$key] = $value;
            }
        }

        return $changed;
    }
}
