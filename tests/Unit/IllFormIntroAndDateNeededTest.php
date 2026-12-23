<?php

namespace Dcplibrary\Requests\Tests\Unit;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * ILL first page carries the borrowing policy, and Date needed by is off the form.
 */
class IllFormIntroAndDateNeededTest extends TestCase
{
    #[Test]
    public function first_page_includes_the_borrowing_policy(): void
    {
        $view = file_get_contents(dirname(__DIR__, 2) . '/resources/views/livewire/ill-form.blade.php');

        $this->assertStringContainsString('The Library will borrow material we don’t own from other libraries.', $view);
        $this->assertStringContainsString('generally NOT available.', $view);
        $this->assertStringContainsString('Items may take up to 4 weeks or more to arrive.', $view);
        $this->assertStringContainsString('fees charged by the lending library are passed on to you.', $view);
        $this->assertStringContainsString('billed for replacement cost if the material is lost or damaged.', $view);
        $this->assertStringContainsString('text-sm text-gray-700', $view);
    }

    #[Test]
    public function date_needed_by_is_inactive_in_the_field_seeder(): void
    {
        $seeder = file_get_contents(dirname(__DIR__, 2) . '/database/seeders/FieldsAndOptionsSeeder.php');

        $this->assertMatchesRegularExpression(
            "/'key' => 'date_needed_by'.*'active' => false/",
            $seeder
        );
    }

    #[Test]
    public function migration_hides_date_needed_by_on_the_ill_form(): void
    {
        $migration = file_get_contents(dirname(__DIR__, 2) . '/database/migrations/2026_12_23_000001_hide_ill_date_needed_by_field.php');

        $this->assertStringContainsString("'date_needed_by'", $migration);
        $this->assertStringContainsString("'active' => false", $migration);
        $this->assertStringContainsString("'visible' => false", $migration);
    }
}
