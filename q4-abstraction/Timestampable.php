<?php
declare(strict_types=1);

// Fafanyo Romeo Vuvla 22488186 q4-abstraction

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}
