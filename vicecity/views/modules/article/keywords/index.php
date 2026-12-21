<?php

/** @var \Ilch\View $this */

/** @var array|null $keywords  Schlagwort => Anzahl */
$keywords = $this->get('keywords');
$maxCount = !empty($keywords) ? max($keywords) : 1;
?>
<div class="vc-articles">
    <div class="vc-page-head">
        <span class="vc-badge">HASHTAGS</span>
        <h1 class="vc-page-title"><?=$this->getTrans('menuKeywords') ?></h1>
    </div>

    <?php if (!empty($keywords)) : ?>
        <div class="vc-tag-cloud">
            <?php foreach ($keywords as $keyword => $count) : ?>
                <?php $weight = $maxCount > 1 ? 1 + round(($count - 1) / ($maxCount - 1) * 4) : 1; ?>
                <a class="vc-chip vc-chip--w<?=$weight ?>" href="<?=$this->getUrl(['controller' => 'keywords', 'action' => 'show', 'keyword' => urlencode($keyword)]) ?>">
                    #<?=$this->escape($keyword) ?> <span class="vc-chip-count"><?=(int)$count ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    <?php else : ?>
        <div class="vc-empty"><?=$this->getTrans('noKeywords') ?></div>
    <?php endif; ?>
</div>
