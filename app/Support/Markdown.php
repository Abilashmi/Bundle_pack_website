<?php
declare(strict_types=1);

namespace App\Support;

/**
 * Small Markdown-to-HTML converter for importing existing case studies.
 * Handles headings, paragraphs, bold, italics, lists and pipe tables.
 * Output is escaped first, so it is safe to store and render.
 */
final class Markdown
{
    public static function inline(string $text): string
    {
        $text = str_replace(['\\.', '\\-', '\\*', '\\#'], ['.', '-', '*', '#'], $text);
        $text = htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $text = preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', $text);
        $text = preg_replace('/(?<![\w*])\*(?!\s)(.+?)(?<!\s)\*(?![\w*])/s', '<em>$1</em>', $text);
        $text = preg_replace('/(?<![\w])_(?!\s)(.+?)(?<!\s)_(?![\w])/s', '<em>$1</em>', $text);
        return trim($text);
    }

    /** Strip bold markers and escapes from a heading. */
    public static function plain(string $text): string
    {
        $text = str_replace(['\\.', '\\-'], ['.', '-'], $text);
        return trim(preg_replace('/\*\*|__/', '', $text));
    }

    /** Parse a pipe table into rows of cells (header row first). */
    public static function table(array $lines): array
    {
        $rows = [];
        foreach ($lines as $line) {
            $line = trim($line, " \t|");
            if (preg_match('/^[\s:|-]+$/', $line)) {
                continue;
            }
            $rows[] = array_map(static fn($c) => self::plain(trim($c)), explode('|', $line));
        }
        return $rows;
    }

    public static function toHtml(string $md): string
    {
        $lines = preg_split('/\R/', $md);
        $html = [];
        $para = [];
        $list = null;
        $items = [];
        $table = [];

        $flushPara = static function () use (&$para, &$html) {
            if ($para) {
                $html[] = '<p>' . self::inline(implode(' ', $para)) . '</p>';
                $para = [];
            }
        };
        $flushList = static function () use (&$list, &$items, &$html) {
            if ($list) {
                $html[] = "<$list>" . implode('', array_map(static fn($i) => '<li>' . self::inline($i) . '</li>', $items)) . "</$list>";
                $list = null;
                $items = [];
            }
        };
        $flushTable = static function () use (&$table, &$html) {
            if ($table) {
                $rows = self::table($table);
                $head = array_shift($rows);
                $out = '<div class="table-wrap"><table><thead><tr>';
                foreach ($head as $c) {
                    $out .= '<th scope="col">' . htmlspecialchars($c) . '</th>';
                }
                $out .= '</tr></thead><tbody>';
                foreach ($rows as $r) {
                    $out .= '<tr>' . implode('', array_map(static fn($c) => '<td>' . htmlspecialchars($c) . '</td>', $r)) . '</tr>';
                }
                $html[] = $out . '</tbody></table></div>';
                $table = [];
            }
        };

        foreach ($lines as $raw) {
            $line = rtrim($raw);
            $trim = trim($line);

            if ($trim === '') {
                $flushPara(); $flushList(); $flushTable();
                continue;
            }
            if ($trim[0] === '|') {
                $flushPara(); $flushList();
                $table[] = $trim;
                continue;
            }
            $flushTable();

            if (preg_match('/^(#{1,6})\s+(.*)$/', $trim, $m)) {
                $flushPara(); $flushList();
                $level = min(6, max(2, strlen($m[1]) + 1)); // # -> h2, ## -> h3, ### -> h4 inside a section
                $html[] = "<h$level>" . htmlspecialchars(self::plain($m[2])) . "</h$level>";
                continue;
            }
            if (preg_match('/^[-*•]\s+(.*)$/', $trim, $m)) {
                $flushPara();
                if ($list !== 'ul') { $flushList(); $list = 'ul'; }
                $items[] = $m[1];
                continue;
            }
            if (preg_match('/^\d+\\\\?[.)]\s+(.*)$/', $trim, $m)) {
                $flushPara();
                if ($list !== 'ol') { $flushList(); $list = 'ol'; }
                $items[] = $m[1];
                continue;
            }
            // A line of only bold text acts as a small heading.
            if (preg_match('/^\*\*([^*]+)\*\*$/', $trim, $m)) {
                $flushPara(); $flushList();
                $html[] = '<h4>' . htmlspecialchars(self::plain($m[1])) . '</h4>';
                continue;
            }
            $flushList();
            $para[] = $trim;
        }
        $flushPara(); $flushList(); $flushTable();

        return implode("\n", $html);
    }
}
