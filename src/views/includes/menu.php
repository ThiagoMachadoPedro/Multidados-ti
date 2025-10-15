<?php
require_once __DIR__ . '/../../models/Menu.php';

$builder = new MenuBuilder();
$menu    = $builder->build();

$current = basename($_SERVER['PHP_SELF']); 

function renderMenu(array $menu, string $current): void
{
    foreach ($menu as $item) {
        $hasChildren = !empty($item['children']);
        $label = htmlspecialchars($item['label'] ?? '');
        $icon  = htmlspecialchars($item['icon']  ?? 'fa fa-circle');
        $href  = htmlspecialchars($item['href']  ?? 'javascript:;');

        $activeClass = (!empty($item['href']) && basename($item['href']) === $current) ? ' active' : '';
        $extraClasses = isset($item['models']) ? ' ' . $item['models'] : '';

        echo '<li class="' . trim($extraClasses . $activeClass) . '">';

        echo '<a href="' . ($hasChildren ? 'javascript:;' : $href) . '">';
        echo '<i class="' . $icon . '"></i>';
        echo '<span class="title">' . $label . '</span>';
        if ($hasChildren) {
            echo '<span class="arrow"></span>';
        } else if ($activeClass) {
            echo '<span class="selected"></span>';
        }
        echo '</a>';

        if ($hasChildren) {
            echo '<ul class="sub-menu">';
            foreach ($item['children'] as $child) {
                $clabel = htmlspecialchars($child['label'] ?? '');
                $chref  = htmlspecialchars($child['href']  ?? '#');
                echo '<li><a href="' . $chref . '">' . $clabel . '</a></li>';
            }
            echo '</ul>';
        }

        echo '</li>';
    }
}
?>

<div class="page-sidebar-wrapper">
  <div class="page-sidebar navbar-collapse collapse">
    <!-- BEGIN SIDEBAR MENU -->
    <ul class="page-sidebar-menu">
      <li class="sidebar-toggler-wrapper">
        <div class="sidebar-toggler hidden-phone"></div>
      </li>

      <li class="sidebar-search-wrapper">
        <form class="sidebar-search" action="extra_search.html" method="POST">
          <div class="form-container">
            <div class="input-box">
              <a href="javascript:;" class="remove"></a>
              <input type="text" placeholder="Search..."/>
              <input type="button" class="submit" value=" "/>
            </div>
          </div>
        </form>
      </li>

      <?php renderMenu($menu, $current); ?>

    </ul>
    <!-- END SIDEBAR MENU -->
  </div>
</div>
