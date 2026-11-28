<?php
declare(strict_types=1);

function render_page(string $source): string
{
    $process = proc_open([
        PHP_BINARY, '-d', 'display_errors=stderr', '-r',
        '$_SERVER["REQUEST_METHOD"] = "GET"; require $argv[1];', $source,
    ], [1 => ['pipe', 'w'], 2 => STDERR], $pipes);
    if (!is_resource($process)) {
        throw new RuntimeException("Unable to render $source");
    }
    $html = stream_get_contents($pipes[1]);
    fclose($pipes[1]);
    if (proc_close($process) !== 0 || $html === false || strpos($html, '<!DOCTYPE html>') !== 0) {
        throw new RuntimeException("Unable to render $source as HTML");
    }
    return $html;
}

function adapt_booking_form(string $html): string
{
    $changes = [
        ' action="contact.php#booking" novalidate' => ' action="/api/bookings"',
        '<input type="hidden" name="csrf" value="[^"\r\n]*">\r?\n' => '',
        ' min="\d{4}-\d{2}-\d{2}"' => '',
        '(</form>)' => '<div id="ok" role="status"><span id="booking-message"></span><span id="booking-handoff" hidden><br><a class="btn f wa" target="_blank" rel="noopener">Tap here to send on WhatsApp</a></span></div>$1<script defer src="/assets/js/netlify-booking.js"></script>',
    ];
    foreach ($changes as $pattern => $replacement) {
        $html = preg_replace('~' . $pattern . '~', $replacement, $html, 1, $count);
        if ($count !== 1 || $html === null) {
            throw new RuntimeException('The contact form no longer matches the Netlify booking adapter.');
        }
    }
    return $html;
}

function publish_site(): void
{
    $root = dirname(__DIR__);
    $output = $root . '/dist';
    require $root . '/includes/config.php';

    foreach (PAGES as $key => $page) {
        $source = $page['file'];
        $html = render_page($root . '/' . $source);
        if ($key === 'contact') {
            $html = adapt_booking_form($html);
        }
        write_output($output . '/' . pathinfo($source, PATHINFO_FILENAME) . '.html', $html);
    }

    $assets = $root . '/assets';
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($assets, FilesystemIterator::SKIP_DOTS));
    foreach ($files as $file) {
        if ($file->isFile()) {
            $contents = file_get_contents($file->getPathname());
            if ($contents === false) {
                throw new RuntimeException('Unable to read ' . $file->getPathname());
            }
            write_output($output . '/assets/' . substr($file->getPathname(), strlen($assets) + 1), $contents);
        }
    }

    write_output($output . '/assets/js/netlify-booking.js', file_get_contents(__DIR__ . '/booking.js'));
    write_output($root . '/netlify/server/booking-settings.generated.json', json_encode([
        'owner' => OWNER_NAME,
        'whatsapp' => WHATSAPP_NUM,
        'services' => BOOKING_SERVICES,
    ], JSON_THROW_ON_ERROR));
}

function write_output(string $path, string $contents): void
{
    $directory = dirname($path);
    if ((!is_dir($directory) && !mkdir($directory, 0777, true)) || file_put_contents($path, $contents) === false) {
        throw new RuntimeException("Unable to write $path");
    }
}

if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    publish_site();
}
