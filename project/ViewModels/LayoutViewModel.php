<?php
/**
 * ViewModels/LayoutViewModel.php
 * Membungkus konten halaman ke dalam Views/layout.html
 * (judul, navigasi aktif, flash message).
 */
class LayoutViewModel
{
    private const MENU = ['kunjungan', 'hewan', 'pemilik', 'dokter'];

    public function render(string $title, string $content, string $active, ?array $flash = null): string
    {
        $tpl = file_get_contents(__DIR__ . '/../Views/layout.html');

        $search  = ['{{title}}'];
        $replace = [htmlspecialchars($title, ENT_QUOTES, 'UTF-8')];

        // tandai menu yang sedang aktif
        foreach (self::MENU as $menu) {
            $search[]  = '{{active_' . $menu . '}}';
            $replace[] = ($menu === $active) ? 'active' : '';
        }

        // flash message (sukses / error)
        $flashHtml = '';
        if ($flash) {
            $type = $flash['type'] === 'success' ? 'alert-success' : 'alert-error';
            $flashHtml = '<div class="alert ' . $type . '">'
                       . htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') . '</div>';
        }
        $search[]  = '{{flash}}';
        $replace[] = $flashHtml;

        // content paling akhir karena sudah berupa HTML jadi
        $search[]  = '{{content}}';
        $replace[] = $content;

        return str_replace($search, $replace, $tpl);
    }
}
