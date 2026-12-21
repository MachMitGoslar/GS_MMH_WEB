<?php

use Mmh\Site\Editorial;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Rolle Redaktion: was die Rollenrechte nicht abdecken (src/Editorial.php).
 */
final class EditorialTest extends TestCase
{
    public static function allowed(): array
    {
        return [
            'Projekt bearbeiten' => ['update', 'project', false, ['text' => 'neu']],
            'Tagebuch veröffentlichen' => ['changeStatus', 'note', true, []],
            'Entwurf löschen' => ['delete', 'note', true, []],
            'Signage-Folie bearbeiten' => ['update', 'slide', false, ['text' => 'neu']],
            'Kanal anlegen' => ['create', 'channel', true, []],
            'Teammitglied: Beschäftigung' => ['update', 'member', false, ['role' => 'Projektleitung']],
        ];
    }

    #[DataProvider('allowed')]
    public function testTheEditorialRoleMayEditContent(string $action, string $template, bool $draft, array $changed): void
    {
        $this->assertNull(Editorial::denyReason($action, $template, $draft, $changed));
    }

    public static function denied(): array
    {
        return [
            'veröffentlichte Seite löschen' => ['delete', 'project', false, []],
            'Formular ändern' => ['update', 'form', false, ['title' => 'x']],
            'Bildschirm anlegen' => ['create', 'screen', true, []],
            'Signage-Wurzel ändern' => ['update', 'signage', false, ['x' => 'y']],
            'Team-Zuordnung ändern' => ['update', 'member', false, ['teams' => 'staff']],
        ];
    }

    #[DataProvider('denied')]
    public function testTheEditorialRoleIsStopped(string $action, string $template, bool $draft, array $changed): void
    {
        $this->assertIsString(Editorial::denyReason($action, $template, $draft, $changed));
    }
}
