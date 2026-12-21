<?php

/** @var \Ilch\View $this */

use Ilch\Date;
use Modules\Forum\Models\ForumItem;

/** @var ForumItem[]|null $forumItems */
$forumItems = $this->get('forumItems') ?? [];
/** @var \Modules\Forum\Mappers\Forum $forumMapper */
$forumMapper = $this->get('forumMapper');
/** @var \Modules\User\Models\User[] $usersOnlineList */
$usersOnlineList = $this->get('usersOnlineList') ?? [];
/** @var \Modules\User\Models\User[] $usersWhoWasOnline */
$usersWhoWasOnline = $this->get('usersWhoWasOnline') ?? [];
$usersOnline = (int)$this->get('usersOnline');
$guestOnline = (int)$this->get('guestOnline');
/** @var \Modules\Forum\Models\ForumStatistics $forumStatistics */
$forumStatistics = $this->get('forumStatics');
$onlineUsersHighestRankedGroup = $this->get('onlineUsersHighestRankedGroup') ?? [];
/** @var \Modules\User\Models\User|null $registNewUser */
$registNewUser = $this->get('registNewUser');
$containsUnreadTopics = $this->get('containsUnreadTopics') ?? [];
$DESCPostorder = $this->get('DESCPostorder');
$postsPerPage = max(1, (int)$this->get('postsPerPage'));
$adminAccess = $this->getUser() && $this->getUser()->isAdmin();

/**
 * Rendert eine einzelne Forum-Zeile (nur Foren, keine Kategorien).
 */
$renderForumRow = function (ForumItem $item) use ($forumMapper, $containsUnreadTopics, $DESCPostorder, $postsPerPage, $adminAccess) {
    if (!$adminAccess && !$item->getReadAccess()) {
        return;
    }

    $lastPost = $item->getLastPost();
    $unread = $this->getUser() && in_array($item->getId(), $containsUnreadTopics);
    ?>
    <div class="vc-forum-row<?=$unread ? ' vc-forum-row--unread' : '' ?>">
        <div class="vc-forum-main">
            <span class="vc-forum-icon" aria-hidden="true"><i class="fa-solid fa-comments"></i></span>
            <div>
                <a class="vc-forum-link" href="<?=$this->getUrl(['controller' => 'showtopics', 'action' => 'index', 'forumid' => $item->getId()]) ?>">
                    <?=$this->escape($item->getTitle()) ?>
                </a>
                <?php if ($item->getDesc() != '') : ?>
                    <p class="vc-forum-desc"><?=$this->escape($item->getDesc()) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <div class="vc-forum-stats">
            <span><strong><?=(int)$item->getTopics() ?></strong> <?=$this->getTrans('topics') ?></span>
            <span><strong><?=(int)$item->getPosts() ?></strong> <?=$this->getTrans('posts') ?></span>
        </div>

        <div class="vc-forum-last">
            <?php if ($lastPost) : ?>
                <?php
                $author = $lastPost->getAutor();
                $countPosts = $forumMapper->getCountPostsByTopicId($lastPost->getTopicId());
                $date = new Date($lastPost->getDateCreated());
                ?>
                <a class="vc-avatar" href="<?=$this->getUrl(['module' => 'user', 'controller' => 'profil', 'action' => 'index', 'user' => $author->getId()]) ?>" title="<?=$this->escape($author->getName()) ?>">
                    <img src="<?=$this->getBaseUrl($author->getAvatar()) ?>" alt="<?=$this->escape($author->getName()) ?>">
                </a>
                <div class="vc-forum-last-text">
                    <a href="<?=$this->getUrl(['controller' => 'showposts', 'action' => 'index', 'topicid' => $lastPost->getTopicId(), 'page' => ($DESCPostorder ? 1 : ceil($countPosts / $postsPerPage))]) ?>#<?=$lastPost->getId() ?>" title="<?=$this->getTrans('viewLastPost') ?>">
                        <?=$this->escape($lastPost->getTopicTitle()) ?>
                    </a>
                    <small class="vc-muted">
                        <?=$this->getTrans('by') ?>
                        <a href="<?=$this->getUrl(['module' => 'user', 'controller' => 'profil', 'action' => 'index', 'user' => $author->getId()]) ?>"><?=$this->escape($author->getName()) ?></a>
                        &middot; <?=$date->format('d.m.y - H:i', true) ?>
                    </small>
                </div>
            <?php else : ?>
                <small class="vc-muted">&ndash;</small>
            <?php endif; ?>
        </div>
    </div>
    <?php
};
?>
<div class="vc-forum">
    <div class="vc-forum-head">
        <div>
            <span class="vc-badge">LEONIDA BOARDS</span>
            <h1 class="vc-forum-title"><?=$this->getTrans('forum') ?></h1>
        </div>
        <div class="vc-forum-actions">
            <a class="vc-btn vc-btn-sm vc-btn-ghost" href="<?=$this->getUrl(['controller' => 'showactivetopics', 'action' => 'index']) ?>"><?=$this->getTrans('showActiveTopics') ?></a>
            <a class="vc-btn vc-btn-sm vc-btn-ghost" href="<?=$this->getUrl(['controller' => 'showunansweredtopics', 'action' => 'index']) ?>"><?=$this->getTrans('showUnansweredTopics') ?></a>
            <?php if ($this->getUser()) : ?>
                <a class="vc-btn vc-btn-sm vc-btn-ghost" href="<?=$this->getUrl(['controller' => 'shownewposts', 'action' => 'index']) ?>"><?=$this->getTrans('showNewPosts') ?></a>
                <a class="vc-btn vc-btn-sm vc-btn-ghost" href="<?=$this->getUrl(['controller' => 'rememberedposts', 'action' => 'index']) ?>"><?=$this->getTrans('showRememberedPosts') ?></a>
            <?php endif; ?>
        </div>
    </div>

    <?php $renderedSections = 0; ?>
    <?php foreach ($forumItems as $item) : ?>
        <?php if ($item->getType() === 0) : ?>
            <?php
            // Kategorie: nur anzeigen, wenn mindestens ein lesbares Unterforum existiert.
            $visibleForums = array_filter($item->getSubItems() ?? [], function (ForumItem $subItem) use ($adminAccess) {
                return $subItem->getType() !== 0 && ($adminAccess || $subItem->getReadAccess());
            });
            ?>
            <?php if (!empty($visibleForums)) : ?>
                <?php $renderedSections++; ?>
                <section class="vc-forum-cat">
                    <div class="vc-forum-cat-header">
                        <h3>
                            <a href="<?=$this->getUrl(['controller' => 'showcat', 'action' => 'index', 'id' => $item->getId()]) ?>">
                                <?=$this->escape($item->getTitle()) ?>
                            </a>
                        </h3>
                        <?php if ($item->getDesc() != '') : ?>
                            <p class="vc-forum-desc"><?=$this->escape($item->getDesc()) ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="vc-forum-rows">
                        <?php foreach ($visibleForums as $subItem) : ?>
                            <?php $renderForumRow($subItem); ?>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>
        <?php elseif ($adminAccess || $item->getReadAccess()) : ?>
            <?php $renderedSections++; ?>
            <section class="vc-forum-cat">
                <div class="vc-forum-rows">
                    <?php $renderForumRow($item); ?>
                </div>
            </section>
        <?php endif; ?>
    <?php endforeach; ?>

    <?php if ($renderedSections === 0) : ?>
        <section class="vc-forum-cat">
            <div class="vc-forum-empty vc-muted">
                <?php if ($this->getUser()) : ?>
                    &ndash;
                <?php else : ?>
                    <p><?=$this->getTrans('noAccessForum') ?></p>
                    <a class="vc-btn vc-btn-sm vc-btn-cyan" href="<?=$this->getUrl(['module' => 'user', 'controller' => 'login', 'action' => 'index']) ?>"><i class="fa-solid fa-user"></i> Login</a>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($this->getUser()) : ?>
        <div class="vc-forum-toolbar">
            <a class="vc-link-small" href="<?=$this->getUrl(['controller' => 'index', 'action' => 'markallasread'], null, true) ?>">
                <i class="fa-solid fa-check-double"></i> <?=$this->getTrans('markAllAsRead') ?>
            </a>
        </div>
    <?php endif; ?>

    <section class="vc-forum-cat vc-forum-info">
        <div class="vc-forum-cat-header">
            <h3><?=$this->getTrans('currentInfo') ?></h3>
        </div>
        <div class="vc-forum-info-grid">
            <div class="vc-forum-info-block">
                <h4><i class="fa-solid fa-user"></i> <?=$this->getTrans('activeUser') ?></h4>
                <p>
                    <a href="<?=$this->getUrl(['module' => 'statistic', 'controller' => 'index', 'action' => 'online']) ?>"><?=$usersOnline + $guestOnline ?> <?=$this->getTrans('usersOnline') ?></a>.
                    <?=$this->getTrans('registeredUsers') ?>: <?=$usersOnline ?>, <?=$this->getTrans('guests') ?>: <?=$guestOnline ?>
                </p>
                <?php if (!empty($usersOnlineList)) : ?>
                    <ul class="vc-chip-list">
                        <?php foreach ($usersOnlineList as $user) : ?>
                            <li>
                                <a href="<?=$this->getUrl(['module' => 'user', 'controller' => 'profil', 'action' => 'index', 'user' => $user->getId()]) ?>">
                                    <?php if (!empty($onlineUsersHighestRankedGroup[$user->getId()])) : ?>
                                        <span class="forum appearance<?=$onlineUsersHighestRankedGroup[$user->getId()] ?>"><?=$this->escape($user->getName()) ?></span>
                                    <?php else : ?>
                                        <?=$this->escape($user->getName()) ?>
                                    <?php endif; ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
                <ul class="vc-chip-list vc-chip-list--legend">
                    <li class="vc-muted"><i class="fa-solid fa-bars"></i> <?=$this->getTrans('legend') ?>:</li>
                    <?php foreach ($this->get('listGroups') ?? [] as $group) : ?>
                        <?php if ($group->getName() !== 'Guest') : ?>
                            <li><span class="forum appearance<?=$group->getId() ?>"><?=$this->escape($group->getName()) ?></span></li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="vc-forum-info-block">
                <h4><i class="fa-solid fa-users"></i> <?=$this->getTrans('whoWasHere') ?></h4>
                <?php if (!empty($usersWhoWasOnline)) : ?>
                    <ul class="vc-chip-list">
                        <?php foreach ($usersWhoWasOnline as $user) : ?>
                            <li><a href="<?=$this->getUrl(['module' => 'user', 'controller' => 'profil', 'action' => 'index', 'user' => $user->getId()]) ?>"><?=$this->escape($user->getName()) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                <?php else : ?>
                    <p class="vc-muted">&ndash;</p>
                <?php endif; ?>
            </div>

            <?php if ($forumStatistics) : ?>
                <div class="vc-forum-info-block">
                    <h4><i class="fa-solid fa-chart-pie"></i> <?=$this->getTrans('statistics') ?></h4>
                    <ul class="vc-stat-list">
                        <li><span><?=$this->getTrans('totalPosts') ?></span><strong><?=$forumStatistics->getCountPosts() ?></strong></li>
                        <li><span><?=$this->getTrans('totalTopics') ?></span><strong><?=$forumStatistics->getCountTopics() ?></strong></li>
                        <li><span><?=$this->getTrans('totalMembers') ?></span><strong><?=$forumStatistics->getCountUsers() ?></strong></li>
                        <?php if ($registNewUser) : ?>
                            <li>
                                <span><?=$this->getTrans('newMember') ?></span>
                                <a href="<?=$this->getUrl(['module' => 'user', 'controller' => 'profil', 'action' => 'index', 'user' => $registNewUser->getId()]) ?>"><?=$this->escape($registNewUser->getName()) ?></a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
    </section>
</div>
