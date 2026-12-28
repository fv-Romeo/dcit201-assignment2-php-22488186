<?php
declare(strict_types=1);

// Fafanyo Romeo Vuvla 22488186 q4-abstraction
interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
