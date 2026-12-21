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
$currentKeyword = (string)$this->getRequest()->getParam('keyword');
$voteParams = ['from' => 'show', 'keyword' => urlencode($currentKeyword)];
?>
<div class="vc-articles">
    <div class="vc-page-head">
        <span class="vc-badge">HASHTAG</span>
        <h1 class="vc-page-title"><?=$this->getTrans('keyword') ?>: <span class="vc-accent">#<?=$this->escape($currentKeyword) ?></span></h1>
    </div>

    <?php if (!empty($articles)) : ?>
        <div class="vc-article-list">
            <?php foreach ($articles as $article) : ?>
                <?php include __DIR__ . '/../_partials/card.php'; ?>
            <?php endforeach; ?>
        </div>
        <?=$pagination ? $pagination->getHtml($this, ['action' => 'show', 'keyword' => urlencode($currentKeyword)]) : "" ?>
    <?php else : ?>
        <div class="vc-empty"><?=$this->getTrans('noArticles') ?></div>
    <?php endif; ?>
</div>
