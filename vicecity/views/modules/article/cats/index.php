<?php

/** @var \Ilch\View $this */

/** @var \Modules\Article\Mappers\Article $articleMapper */
$articleMapper = $this->get('articleMapper');
/** @var \Modules\Article\Models\Category[]|null $cats */
$cats = $this->get('cats');

$visibleCats = [];
foreach ($cats ?: [] as $cat) {
    $count = $articleMapper->getCountArticlesByCatIdAccess($cat->getId(), $this->get('readAccess'));
    if ($count > 0) {
        $visibleCats[] = [$cat, $count];
    }
}
?>
<div class="vc-articles">
    <div class="vc-page-head">
        <span class="vc-badge">CATEGORIES</span>
        <h1 class="vc-page-title"><?=$this->getTrans('menuCats') ?></h1>
    </div>

    <?php if (!empty($visibleCats)) : ?>
        <div class="vc-tile-grid">
            <?php foreach ($visibleCats as [$cat, $count]) : ?>
                <a class="vc-tile" href="<?=$this->getUrl(['controller' => 'cats', 'action' => 'show', 'id' => $cat->getId()]) ?>">
                    <span class="vc-tile-icon"><i class="fa-regular fa-folder-open"></i></span>
                    <span class="vc-tile-title"><?=$this->escape($cat->getName()) ?></span>
                    <span class="vc-tile-count"><?=(int)$count ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    <?php else : ?>
        <div class="vc-empty"><?=$this->getTrans('noCats') ?></div>
    <?php endif; ?>
</div>
