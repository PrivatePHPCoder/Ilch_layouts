<?php

/**
 * Vice City – Artikel-Karte für Listen (Startseite, Kategorie, Archiv, Schlagwort).
 *
 * Erwartet im aufrufenden View:
 * @var \Ilch\View $this
 * @var \Modules\Article\Models\Article $article
 * @var \Modules\Article\Mappers\Category $categoryMapper
 * @var \Modules\Comment\Mappers\Comment $commentMapper
 * @var array $voteParams  zusätzliche URL-Parameter für den Like-Link (z. B. ['from' => 'index'])
 */

$date = new \Ilch\Date($article->getDateCreated());
$showUrl = $this->getUrl(['module' => 'article', 'controller' => 'index', 'action' => 'show', 'id' => $article->getId()]);
$commentsCount = $commentMapper->getCountComments(sprintf(\Modules\Article\Config\Config::COMMENT_KEY_TPL, $article->getId()));
$image = $article->getImage();

$categoryLinks = [];
foreach (array_filter(explode(',', (string)$article->getCatId())) as $catId) {
    $category = $categoryMapper->getCategoryById($catId);
    if ($category) {
        $categoryLinks[] = '<a class="vc-chip vc-chip--pink" href="' . $this->getUrl(['module' => 'article', 'controller' => 'cats', 'action' => 'show', 'id' => $catId]) . '">' . $this->escape($category->getName()) . '</a>';
    }
}

$keywords = $article->getKeywords() != '' ? explode(', ', $article->getKeywords()) : [];

$content = (string)$article->getContent();
$hasPreviewStop = strpos($content, '[PREVIEWSTOP]') !== false;
if ($hasPreviewStop) {
    $content = explode('[PREVIEWSTOP]', $content)[0];
}
?>
<article class="vc-article-card<?=$article->getTopArticle() ? ' vc-article-card--top' : '' ?>">
    <a class="vc-article-media<?=empty($image) ? ' vc-article-media--fallback' : '' ?>" href="<?=$showUrl ?>" tabindex="-1" aria-hidden="true"
        <?php if (!empty($image)) : ?>style="background-image: url('<?=$this->escape($this->getBaseUrl($image)) ?>');"<?php endif; ?>>
        <?php if ($article->getTopArticle()) : ?>
            <span class="vc-article-flag"><i class="fa-solid fa-star"></i> <?=$this->getTrans('topArticle') ?></span>
        <?php endif; ?>
        <?php if (!empty($image) && $article->getImageSource()) : ?>
            <span class="vc-article-credit"><?=$this->getTrans('imageSource') ?>: <?=$this->escape($article->getImageSource()) ?></span>
        <?php endif; ?>
    </a>

    <div class="vc-article-body">
        <?php if (!empty($categoryLinks)) : ?>
            <div class="vc-article-cats"><?=implode(' ', $categoryLinks) ?></div>
        <?php endif; ?>

        <?php if ($article->getTeaser()) : ?>
            <p class="vc-article-teaser"><?=$this->escape($article->getTeaser()) ?></p>
        <?php endif; ?>

        <h2 class="vc-article-title"><a href="<?=$showUrl ?>"><?=$this->escape($article->getTitle()) ?></a></h2>

        <ul class="vc-article-meta">
            <?php if ($article->getAuthorId() != '' && $article->getAuthorName() != '') : ?>
                <li title="<?=$this->getTrans('author') ?>">
                    <i class="fa-solid fa-user"></i>
                    <a href="<?=$this->getUrl(['module' => 'user', 'controller' => 'profil', 'action' => 'index', 'user' => $article->getAuthorId()]) ?>"><?=$this->escape($article->getAuthorName()) ?></a>
                </li>
            <?php endif; ?>
            <li title="<?=$this->getTrans('date') ?>">
                <i class="fa-solid fa-calendar"></i>
                <a href="<?=$this->getUrl(['module' => 'article', 'controller' => 'archive', 'action' => 'show', 'year' => $date->format('Y', true), 'month' => $date->format('m', true)]) ?>"><?=$date->format('d.', true) ?> <?=$this->getTrans($date->format('F', true)) ?> <?=$date->format('Y', true) ?></a>
            </li>
            <li title="<?=$this->getTrans('time') ?>"><i class="fa-regular fa-clock"></i> <?=$date->format('H:i', true) ?></li>
            <li title="<?=$this->getTrans('comments') ?>"><i class="fa-regular fa-comment"></i> <a href="<?=$showUrl ?>#comment"><?=(int)$commentsCount ?></a></li>
            <li title="<?=$this->getTrans('hits') ?>"><i class="fa-regular fa-eye"></i> <?=(int)$article->getVisits() ?></li>
        </ul>

        <div class="vc-article-excerpt ck-content"><?=$this->purify($content) ?></div>

        <footer class="vc-article-footer">
            <div class="vc-article-tags">
                <?php foreach ($keywords as $keyword) : ?>
                    <a class="vc-chip" href="<?=$this->getUrl(['module' => 'article', 'controller' => 'keywords', 'action' => 'show', 'keyword' => urlencode($keyword)]) ?>">#<?=$this->escape($keyword) ?></a>
                <?php endforeach; ?>
            </div>

            <div class="vc-article-actions">
                <?php if ($this->get('article_articleRating')) : ?>
                    <?php
                    $votes = explode(',', (string)$article->getVotes());
                    $countOfVotes = count($votes) - 1;
                    ?>
                    <?php if ($this->getUser() && !in_array($this->getUser()->getId(), $votes)) : ?>
                        <a class="vc-vote" href="<?=$this->getUrl(array_merge(['id' => $article->getId(), 'action' => 'vote'], $voteParams)) ?>" title="<?=$this->getTrans('iLike') ?>">
                            <i class="fa-solid fa-thumbs-up"></i> <?=$countOfVotes ?>
                        </a>
                    <?php else : ?>
                        <span class="vc-vote<?=$this->getUser() ? ' is-voted' : '' ?>"><i class="fa-solid fa-thumbs-up"></i> <?=$countOfVotes ?></span>
                    <?php endif; ?>
                <?php endif; ?>
                <a class="vc-btn vc-btn-sm vc-btn-ghost" href="<?=$showUrl ?>">
                    <?=$hasPreviewStop ? $this->getTrans('readMore') : $this->getTrans('comments') ?> <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </footer>
    </div>
</article>
