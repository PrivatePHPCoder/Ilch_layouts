<?php

/** @var \Ilch\View $this */

/** @var \Modules\Article\Models\Article[]|null $articles */
$articles = $this->get('articles');
/** @var \Modules\Article\Mappers\Category $categoryMapper */
$categoryMapper = $this->get('categoryMapper');
/** @var \Modules\Comment\Mappers\Comment $commentMapper */
$commentMapper = $this->get('commentMapper');
/** @var \Ilch\Pagination $pagination */
$pagination = $this->get('pagination');
/** @var \Ilch\Date|null $date */
$date = $this->get('date') ?: null;
$voteParams = ['from' => 'show', 'year' => $this->getRequest()->getParam('year'), 'month' => $this->getRequest()->getParam('month')];
?>
<div class="vc-articles">
    <div class="vc-page-head">
        <span class="vc-badge">ARCHIVE</span>
        <h1 class="vc-page-title"><?=$this->getTrans('monthArchives') ?><?php if ($date) : ?>: <span class="vc-accent"><?=$this->getTrans($date->format('F', true)) . $date->format(' Y', true) ?></span><?php endif; ?></h1>
    </div>

    <?php if (!empty($articles)) : ?>
        <div class="vc-article-list">
            <?php foreach ($articles as $article) : ?>
                <?php include __DIR__ . '/../_partials/card.php'; ?>
            <?php endforeach; ?>
        </div>
        <?=$pagination ? $pagination->getHtml($this, ['action' => 'show', 'year' => $this->getRequest()->getParam('year'), 'month' => $this->getRequest()->getParam('month')]) : "" ?>
    <?php else : ?>
        <div class="vc-empty"><?=$this->getTrans('noArticles') ?></div>
    <?php endif; ?>
</div>
