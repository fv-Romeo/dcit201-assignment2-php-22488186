<?php
declare(strict_types=1);

// Fafanyo Romeo Vuvla 22488186 q4-abstraction

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = "| " . implode(" | ", $columns) . " |";

        $separator = "| " . implode(
            " | ",
            array_fill(0, count($columns), "---")
        ) . " |";

        return "# " . $this->title . "\n\n"
            . $header . "\n"
            . $separator;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(
            " | ",
            array_values($row)
        ) . " |";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}
