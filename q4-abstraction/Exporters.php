<?php
declare(strict_types=1);
// Name: Solomon Mawuli Otsyina | Student ID: 22454568 | Question 4 (Abstraction)

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on {$date}";
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date,
    ) {}

    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return sprintf('%d records. %s', $count, $this->stamp($this->date));
    }

    // Template method: the fixed algorithm. Subclasses can't change the order.
    final public function export(array $rows): string
    {
        if ($rows === []) {
            throw new InvalidArgumentException('Cannot export an empty list of rows.');
        }

        $lines = [];
        $lines[] = $this->formatHeader(array_keys($rows[0]));
        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }
        $lines[] = $this->formatFooter(count($rows));

        return implode("\n", $lines) . "\n";
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(',', array_map(fn($c) => $this->escape($c), $columns));
    }

    protected function formatRow(array $row): string
    {
        return implode(',', array_map(fn($v) => $this->escape($v), $row));
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }

    // Wrap in quotes if the value contains a comma, quote or newline
    private function escape(mixed $value): string
    {
        $text = (string) $value;
        if (preg_match('/[",\r\n]/', $text)) {
            return '"' . str_replace('"', '""', $text) . '"';
        }
        return $text;
    }
}

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $names = implode(' | ', $columns);
        $divider = implode(' | ', array_fill(0, count($columns), '---'));
        return "# {$this->title}\n\n| {$names} |\n| {$divider} |";
    }

    protected function formatRow(array $row): string
    {
        $cells = array_map(fn($v) => str_replace('|', '\|', (string) $v), $row);
        return '| ' . implode(' | ', $cells) . ' |';
    }

    // Blank line so the footer isn't treated as another table row
    protected function formatFooter(int $count): string
    {
        return "\n*" . parent::formatFooter($count) . '*';
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (!preg_match('/^[A-Za-z0-9_-]+\z/', $basename)) {
        throw new InvalidArgumentException('Basename may only contain letters, digits, _ and -.');
    }

    $dir = __DIR__ . '/output';
    if (!is_dir($dir) && !mkdir($dir, 0777, true) && !is_dir($dir)) {
        throw new RuntimeException("Could not create folder: $dir");
    }

    $relative = "output/{$basename}." . $e->getFileExtension();
    if (file_put_contents(__DIR__ . '/' . $relative, $e->export($rows)) === false) {
        throw new RuntimeException("Could not write file: $relative");
    }

    return $relative;
}