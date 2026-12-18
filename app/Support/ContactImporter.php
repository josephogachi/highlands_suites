<?php

namespace App\Support;

use Illuminate\Support\Str;

// Reads contacts out of a CSV or PDF file. Each row is [name, email, phone, company].
class ContactImporter
{
    private const EMAIL = '/[A-Z0-9._%+\-]+@[A-Z0-9.\-]+\.[A-Z]{2,}/i';

    public static function read(string $path, string $extension): array
    {
        $rows = strtolower($extension) === 'pdf' ? self::fromPdf($path) : self::fromCsv($path);

        // Keep valid emails only, and one row per email.
        return collect($rows)
            ->map(fn ($r) => ['name' => self::clean($r['name'] ?? ''), 'email' => strtolower(trim($r['email'] ?? '')), 'phone' => trim($r['phone'] ?? ''), 'company' => trim($r['company'] ?? '')])
            ->filter(fn ($r) => filter_var($r['email'], FILTER_VALIDATE_EMAIL))
            ->unique('email')->values()->all();
    }

    private static function clean(string $name): string
    {
        $name = preg_replace('/[^\p{L}\p{M}\'\-\. ]+/u', ' ', $name);

        return Str::title(trim(preg_replace('/\s+/', ' ', $name)));
    }

    public static function fromCsv(string $path): array
    {
        $fh = fopen($path, 'r');
        if (! $fh) return [];

        $first = (string) fgets($fh);
        rewind($fh);
        $delim = substr_count($first, ';') > substr_count($first, ',') ? ';' : (substr_count($first, "\t") > substr_count($first, ',') ? "\t" : ',');

        $rows = [];
        $map = null;
        $n = 0;
        while (($cells = fgetcsv($fh, 0, $delim)) !== false) {
            $n++;
            if ($n === 1) $cells[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $cells[0]);
            if (! array_filter($cells, fn ($c) => trim((string) $c) !== '')) continue;

            $hasEmail = (bool) preg_grep(self::EMAIL, $cells);
            if ($n === 1 && ! $hasEmail) { $map = self::headerMap($cells); continue; }

            $row = ['name' => '', 'email' => '', 'phone' => '', 'company' => ''];
            if ($map && isset($map['email'])) {
                $row['email'] = $cells[$map['email']] ?? '';
                $row['name'] = isset($map['name']) ? ($cells[$map['name']] ?? '')
                    : trim(($cells[$map['first']] ?? '').' '.($cells[$map['last']] ?? ''));
                $row['phone'] = isset($map['phone']) ? ($cells[$map['phone']] ?? '') : '';
                $row['company'] = isset($map['company']) ? ($cells[$map['company']] ?? '') : '';
            } else {
                foreach ($cells as $c) {
                    if (! $row['email'] && preg_match(self::EMAIL, $c, $m)) { $row['email'] = $m[0]; continue; }
                    if (! $row['name'] && ! preg_match('/\d|@/', $c) && trim($c) !== '') $row['name'] = $c;
                }
            }
            $rows[] = $row;
        }
        fclose($fh);

        return $rows;
    }

    private static function headerMap(array $head): array
    {
        $map = [];
        foreach ($head as $i => $h) {
            $h = strtolower(trim((string) $h));
            if (preg_match('/e-?mail/', $h)) $map['email'] ??= $i;
            elseif (preg_match('/first/', $h)) $map['first'] ??= $i;
            elseif (preg_match('/last|surname|family/', $h)) $map['last'] ??= $i;
            elseif (preg_match('/phone|mobile|tel|cell/', $h)) $map['phone'] ??= $i;
            elseif (preg_match('/company|organi[sz]ation|business|employer/', $h)) $map['company'] ??= $i;
            elseif (preg_match('/name|contact/', $h)) $map['name'] ??= $i;
        }
        if (! isset($map['name']) && ! isset($map['first'])) $map['name'] = null;
        if (array_key_exists('name', $map) && $map['name'] === null) unset($map['name']);

        return $map;
    }

    // Needs the smalot/pdfparser package. The name is taken from the text next to each email address.
    public static function fromPdf(string $path): array
    {
        if (! class_exists(\Smalot\PdfParser\Parser::class)) {
            throw new \RuntimeException('PDF reading is not installed yet. Upload a CSV, or install the PDF reader.');
        }

        $text = (new \Smalot\PdfParser\Parser())->parseFile($path)->getText();
        $lines = array_values(array_filter(array_map('trim', preg_split('/\R/', $text)), fn ($l) => $l !== ''));

        $rows = [];
        foreach ($lines as $i => $line) {
            if (! preg_match_all(self::EMAIL, $line, $emails)) continue;

            $rest = trim(str_replace($emails[0], ' ', $line));
            $phone = preg_match('/\+?\d[\d\s\-]{8,}\d/', $rest, $p) ? trim($p[0]) : '';
            $name = trim(str_replace($phone, ' ', $rest));
            if ($name === '' || preg_match('/^[\d\W]+$/', $name)) {
                $prev = $lines[$i - 1] ?? '';
                $name = (strlen($prev) <= 40 && ! str_contains($prev, '@')) ? $prev : '';
            }
            foreach ($emails[0] as $email) {
                $rows[] = ['name' => $name, 'email' => $email, 'phone' => $phone, 'company' => ''];
            }
        }

        return $rows;
    }
}