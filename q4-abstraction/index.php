<?php
// Name: Agogah Sheba Sena
// Student ID: 22470878
// Question 4: Abstraction

declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: $count" . PHP_EOL . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $lines = [$this->formatHeader(array_keys($rows[0] ?? []))];

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        $lines[] = "";
        $lines[] = $this->formatFooter(count($rows));

        return implode(PHP_EOL, $lines) . PHP_EOL;
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(",", $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(",", $row);
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return "# {$this->title}" . PHP_EOL . PHP_EOL
            . "| " . implode(" | ", $columns) . " |" . PHP_EOL
            . "|" . str_repeat(" --- |", count($columns));
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", $row) . " |";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $folder = __DIR__ . "/output";

    if (!is_dir($folder)) {
        mkdir($folder);
    }

    $path = "$folder/$basename." . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));

    return $path;
}

$rows = [
    ["Student ID" => "10000001", "Name" => "Ama Mensah", "Score" => 85],
    ["Student ID" => "10000002", "Name" => "Kofi Boateng", "Score" => 72],
    ["Student ID" => "10000003", "Name" => "Efua Owusu", "Score" => 64],
];

$date = date("Y-m-d");
$exporters = [
    new CsvExporter("Lab Scores", $date),
    new MarkdownExporter("Lab Scores", $date),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . PHP_EOL;
    echo "Saved: " . saveReport($exporter, $rows, "lab-scores") . PHP_EOL . PHP_EOL;
}

try {
    new ReportExporter("Test", $date);
} catch (Error $e) {
    echo $e->getMessage() . PHP_EOL;
}