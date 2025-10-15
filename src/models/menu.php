<?php
declare(strict_types=1);

class MenuBuilder
{
    public function build(): array
    {
        $menu = [
            [
                'label' => 'Dashboard',
                'icon'  => 'fa fa-home',
                'href'  => 'index.php',
                'classes' => 'start', 
            ],
            [
                'label' => 'Cadastro',
                'icon'  => 'fa fa-file-text',
                'children' => [
                    ['label' => 'Cliente',          'href' => '#'],
                    ['label' => 'Fornecedor',       'href' => '#'],
                    ['label' => 'Usuário',          'href' => '#'],
                    ['label' => 'Perfil de acesso', 'href' => '#'],
                    ['label' => 'Produtos',         'href' => '#'],
                ],
            ],
            [
                'label' => 'Relatório',
                'icon'  => 'fa fa-bar-chart-o',
                'children' => [
                    ['label' => 'Cliente',     'href' => '#'],
                    ['label' => 'Faturamento', 'href' => '#'],
                    ['label' => 'Produtos',    'href' => '#'],
                ],
            ],
        ];

        $this->sortChildren($menu);

        return $menu;
    }

    private function sortChildren(array &$menu): void
    {
        $collator = class_exists(\Collator::class) ? new \Collator('pt_BR') : null;
        if (!$collator) {
            setlocale(LC_COLLATE, 'pt_BR.UTF-8', 'pt_BR', 'pt_BR.utf8', 'pt_BR.utf-8', 'Portuguese_Brazil.1252');
        }
        foreach ($menu as &$item) {
            if (!empty($item['children']) && is_array($item['children'])) {
                usort($item['children'], function ($a, $b) use ($collator) {
                    $la = $a['label'] ?? '';
                    $lb = $b['label'] ?? '';
                    if ($collator) {
                        return $collator->compare($la, $lb);
                    }
                    $cmp = strcoll($la, $lb);
                    if ($cmp === 0) {
                        $cmp = strcasecmp($la, $lb);
                    }
                    return $cmp;
                });
            }
        }
        unset($item);
    }
}
