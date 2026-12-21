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
?>
<div class="vc-articles">
    <div class="vc-page-head">
        <span class="vc-badge">ARCHIVE</span>
        <h1 class="vc-page-title"><?=$this->getTrans('menuArchives') ?></h1>
    </div>

    <?php if (!empty($articles)) : ?>
        <ul class="vc-article-rows">
            <?php foreach ($articles as $article) : ?>
                <?php
                $date = new \Ilch\Date($article->getDateCreated());
                $showUrl = $this->getUrl(['controller' => 'index', 'action' => 'show', 'id' => $article->getId()]);
                $commentsCount = $commentMapper->getCountComments(sprintf(\Modules\Article\Config\Config::COMMENT_KEY_TPL, $article->getId()));
                $categoryNames = [];
                foreach (array_filter(explode(',', (string)$article->getCatId())) as $catId) {
                    $category = $categoryMapper->getCategoryById($catId);
                    if ($category) {
                        $categoryNames[] = '<a href="' . $this->getUrl(['controller' => 'cats', 'action' => 'show', 'id' => $catId]) . '">' . $this->escape($category->getName()) . '</a>';
                    }
                }
                ?>
                <li class="vc-article-row">
                    <a class="vc-article-date" href="<?=$this->getUrl(['action' => 'show', 'year' => $date->format('Y', true), 'month' => $date->format('m', true)]) ?>">
                        <strong><?=$date->format('d', true) ?></strong>
                        <span><?=$date->format('m.Y', true) ?></span>
                    </a>
                    <div class="vc-article-row-main">
                        <a class="vc-article-row-title" href="<?=$showUrl ?>"><?=$this->escape($article->getTitle()) ?></a>
                        <ul class="vc-article-meta">
                            <?php if ($article->getAuthorId() != '' && $article->getAuthorName() != '') : ?>
                                <li><i class="fa-solid fa-user"></i> <a href="<?=$this->getUrl(['module' => 'user', 'controller' => 'profil', 'action' => 'index', 'user' => $article->getAuthorId()]) ?>"><?=$this->escape($article->getAuthorName()) ?></a></li>
                            <?php endif; ?>
                            <?php if (!empty($categoryNames)) : ?>
                                <li><i class="fa-regular fa-folder-open"></i> <?=implode(', ', $categoryNames) ?></li>
                            <?php endif; ?>
                            <li><i class="fa-regular fa-comment"></i> <a href="<?=$showUrl ?>#comment"><?=(int)$commentsCount ?></a></li>
                            <li><i class="fa-regular fa-eye"></i> <?=(int)$article->getVisits() ?></li>
                        </ul>
                    </div>
                    <a class="vc-icon-btn" href="<?=$showUrl ?>" title="<?=$this->escape($article->getTitle()) ?>"><i class="fa-solid fa-arrow-right"></i></a>
                </li>
            <?php endforeach; ?>
        </ul>
        <?=$pagination ? $pagination->getHtml($this, ['action' => 'index']) : '' ?>
    <?php else : ?>
        <div class="vc-empty"><?=$this->getTrans('noArticles') ?></div>
    <?php endif; ?>
</div>
