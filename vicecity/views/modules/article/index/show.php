<?php

/** @var \Ilch\View $this */

if (!$this->get('hasReadAccess')) : ?>
    <div class="vc-empty"><?=$this->getTrans('noArticles') ?></div>
    <?php return; ?>
<?php endif;

/** @var \Modules\Article\Models\Article $article */
$article = $this->get('article');
/** @var \Modules\Article\Mappers\Category $categoryMapper */
$categoryMapper = $this->get('categoryMapper');
/** @var \Modules\User\Mappers\User $userMapper */
$userMapper = $this->get('userMapper');
/** @var \Ilch\Config\Database $config */
$config = $this->get('config');
$preview = $this->getRequest()->getParam('preview');
$content = str_replace('[PREVIEWSTOP]', '', (string)$article->getContent());
$date = new \Ilch\Date($article->getDateCreated() ?? '');
$image = $article->getImage();

$categoryLinks = [];
foreach (array_filter(explode(',', (string)$article->getCatId())) as $catId) {
    $category = $categoryMapper->getCategoryById($catId);
    if ($category) {
        $categoryLinks[] = '<a class="vc-chip vc-chip--pink" href="' . $this->getUrl(['controller' => 'cats', 'action' => 'show', 'id' => $catId]) . '">' . $this->escape($category->getName()) . '</a>';
    }
}

$author = ($article->getAuthorId() != '') ? $userMapper->getUserById($article->getAuthorId()) : null;
$keywords = $article->getKeywords() != '' ? explode(', ', $article->getKeywords()) : [];
?>
<?php if ($preview) : ?>
    <div class="article_preview"></div>
<?php endif; ?>

<article class="vc-article-single">
    <header class="vc-article-hero<?=empty($image) ? ' vc-article-media--fallback' : '' ?>"
        <?php if (!empty($image)) : ?>style="background-image: url('<?=$this->escape($this->getBaseUrl($image)) ?>');"<?php endif; ?>>
        <div class="vc-article-hero-inner">
            <div class="vc-article-cats">
                <?php if ($article->getTopArticle()) : ?>
                    <span class="vc-article-flag is-inline"><i class="fa-solid fa-star"></i> <?=$this->getTrans('topArticle') ?></span>
                <?php endif; ?>
                <?=implode(' ', $categoryLinks) ?>
            </div>
            <?php if ($article->getTeaser()) : ?>
                <p class="vc-article-teaser"><?=$this->escape($article->getTeaser()) ?></p>
            <?php endif; ?>
            <h1 class="vc-article-title"><?=$this->escape($article->getTitle()) ?></h1>
        </div>
        <?php if (!empty($image) && $article->getImageSource()) : ?>
            <span class="vc-article-credit"><?=$this->getTrans('imageSource') ?>: <?=$this->escape($article->getImageSource()) ?></span>
        <?php endif; ?>
    </header>

    <ul class="vc-article-meta vc-article-meta--bar">
        <?php if ($author) : ?>
            <li title="<?=$this->getTrans('author') ?>">
                <img class="vc-article-author-avatar" src="<?=$this->getBaseUrl($author->getAvatar()) ?>" alt="">
                <a href="<?=$this->getUrl(['module' => 'user', 'controller' => 'profil', 'action' => 'index', 'user' => $author->getId()]) ?>"><?=$this->escape($author->getName()) ?></a>
            </li>
        <?php endif; ?>
        <li title="<?=$this->getTrans('date') ?>">
            <i class="fa-solid fa-calendar"></i>
            <a href="<?=$this->getUrl(['controller' => 'archive', 'action' => 'show', 'year' => $date->format('Y', true), 'month' => $date->format('m', true)]) ?>"><?=$date->format('d.', true) ?> <?=$this->getTrans($date->format('F', true)) ?> <?=$date->format('Y', true) ?></a>
        </li>
        <li title="<?=$this->getTrans('time') ?>"><i class="fa-regular fa-clock"></i> <?=$date->format('H:i', true) ?></li>
        <li title="<?=$this->getTrans('comments') ?>"><i class="fa-regular fa-comment"></i> <a href="#comment"><?=(int)$this->get('commentsCount') ?></a></li>
        <li title="<?=$this->getTrans('hits') ?>"><i class="fa-regular fa-eye"></i> <?=(int)$article->getVisits() ?></li>
    </ul>

    <div class="vc-article-content ck-content"><?=$this->purify($content) ?></div>

    <footer class="vc-article-footer">
        <div class="vc-article-tags">
            <?php foreach ($keywords as $keyword) : ?>
                <a class="vc-chip" href="<?=$this->getUrl(['controller' => 'keywords', 'action' => 'show', 'keyword' => urlencode($keyword)]) ?>">#<?=$this->escape($keyword) ?></a>
            <?php endforeach; ?>
        </div>
        <?php if ($config && $config->get('article_articleRating')) : ?>
            <?php
            $votes = explode(',', (string)$article->getVotes());
            $countOfVotes = count($votes) - 1;
            ?>
            <div class="vc-article-actions">
                <?php if ($this->getUser() && !in_array($this->getUser()->getId(), $votes)) : ?>
                    <a class="vc-vote" href="<?=$this->getUrl(['id' => $article->getId(), 'action' => 'vote', 'from' => 'show']) ?>" title="<?=$this->getTrans('iLike') ?>">
                        <i class="fa-solid fa-thumbs-up"></i> <?=$countOfVotes ?>
                    </a>
                <?php else : ?>
                    <span class="vc-vote<?=$this->getUser() ? ' is-voted' : '' ?>"><i class="fa-solid fa-thumbs-up"></i> <?=$countOfVotes ?></span>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </footer>
</article>

<?php if (empty($preview) && !$article->getCommentsDisabled()) : ?>
    <section class="vc-comments">
        <?php
        $commentsClass = new \Ilch\Comments();
        echo $commentsClass->getComments(sprintf(\Modules\Article\Config\Config::COMMENT_KEY_TPL, $article->getId()), $article, $this);
        ?>
    </section>
<?php endif; ?>
