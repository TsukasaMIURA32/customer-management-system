<?php
function createSortLink($column, $label) {
    $currentSort  = $_GET['sort']  ?? 'id';
    $currentOrder = $_GET['order'] ?? 'asc';

    if ($currentSort === $column) {
        $newOrder = ($currentOrder === 'asc') ? 'desc' : 'asc';
    } else {
        $newOrder = 'asc';
    }

    $params = $_GET;
    unset($params['sort'], $params['order']);

    $params['sort']  = $column;
    $params['order'] = $newOrder;
    $params['page']  = 1;

    echo $label . '<a href="search.php?' .
        http_build_query($params) .
        '#table-container"><i class="fas fa-sort"></i></a>';
}