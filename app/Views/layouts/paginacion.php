<nav aria-label="Paginación">
    <ul class="pagination">
        <li class="page-item <?= $pager->hasPreviousPage() ? '' : 'disabled' ?>">
            <a class="page-link" href="<?= $pager->getPreviousPage() ?? '#' ?>">Anterior</a>
        </li>
        <li class="page-item disabled">
            <span class="page-link">Página <?= $pager->getCurrentPageNumber() ?> de <?= $pager->getPageCount() ?> (Total: <?= $pager->getTotal() ?>)</span>
        </li>
        <li class="page-item <?= $pager->hasNextPage() ? '' : 'disabled' ?>">
            <a class="page-link" href="<?= $pager->getNextPage() ?? '#' ?>">Siguiente</a>
        </li>
    </ul>
</nav>