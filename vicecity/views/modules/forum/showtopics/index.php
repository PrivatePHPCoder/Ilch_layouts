<?php

/** @var \Ilch\View $this */

use Ilch\Date;

/** @var \Modules\Forum\Models\ForumItem $forum */
$forum = $this->get('forum');
/** @var \Modules\Forum\Models\ForumItem $cat */
$cat = $this->get('cat');
/** @var bool $forumEdit */
$forumEdit = $this->get('forumEdit');
/** @var \Modules\Forum\Models\ForumTopic[]|null $topics */
$topics = $this->get('topics');
/** @var \Modules\Forum\Models\ForumPost[]|null $posts */
$posts = $this->get('posts');
/** @var array $postTopicRelation */
$postTopicRelation = $this->get('postTopicRelation');
$adminAccess = $this->getUser() && $this->getUser()->isAdmin();
$DESCPostorder = $this->get('DESCPostorder');
$postsPerPage = max(1, (int)$this->get('postsPerPage'));
/** @var \Ilch\Pagination $pagination */
$pagination = $this->get('pagination');
$forumPrefixIds = ($forum && $forum->getPrefixes() != '') ? explode(',', $forum->getPrefixes()) : [];

if (!$forum || !($adminAccess || $forum->getReadAccess())) {
    header('location: ' . $this->getUrl(['controller' => 'index', 'action' => 'index', 'access' => 'noaccess']));
    exit;
}

$paginationHtml = $pagination->getHtml($this, ['action' => 'index', 'forumid' => $this->getRequest()->getParam('forumid')]);
?>
<div class="vc-forum">
    <nav class="vc-forum-trail" aria-label="Forum">
        <a href="<?=$this->getUrl(['controller' => 'index', 'action' => 'index']) ?>"><?=$this->getTrans('forum') ?></a>
        <i class="fa-solid fa-chevron-right"></i>
        <a href="<?=$this->getUrl(['controller' => 'showcat', 'action' => 'index', 'id' => $cat->getId()]) ?>"><?=$this->escape($cat->getTitle()) ?></a>
    </nav>

    <div class="vc-forum-head">
        <div>
            <span class="vc-badge">THREAD LIST</span>
            <h1 class="vc-forum-title"><?=$this->escape($forum->getTitle()) ?></h1>
        </div>
        <div class="vc-forum-actions">
            <?php if ($this->getUser()) : ?>
                <a class="vc-btn vc-btn-pink" href="<?=$this->getUrl(['controller' => 'newtopic', 'action' => 'index', 'id' => $forum->getId()]) ?>">
                    <i class="fa-solid fa-plus"></i> <?=$this->getTrans('createNewTopic') ?>
                </a>
            <?php else : ?>
                <?php $_SESSION['redirect'] = $this->getRouter()->getQuery(); ?>
                <a class="vc-btn vc-btn-cyan" href="<?=$this->getUrl(['module' => 'user', 'controller' => 'login', 'action' => 'index']) ?>">
                    <i class="fa-solid fa-user"></i> <?=$this->getTrans('loginTopic') ?>
                </a>
            <?php endif; ?>
        </div>
    </div>

    <?=$paginationHtml ?>

    <?php if ($forumEdit) : ?>
        <form name="editForm" method="POST">
            <?=$this->getTokenField() ?>
    <?php endif; ?>

    <section class="vc-forum-cat">
        <div class="vc-forum-row vc-forum-row--header<?=$forumEdit ? ' vc-forum-row--edit' : '' ?>">
            <span><?=$this->getTrans('topics') ?></span>
            <span><?=$this->getTrans('replies') ?> / <?=$this->getTrans('views') ?></span>
            <span><?=$this->getTrans('lastPost') ?></span>
            <?php if ($forumEdit) : ?>
                <span><input type="checkbox" class="check_all" id="allTopics" data-childs="check_topics" aria-label="<?=$this->getTrans('topics') ?>"></span>
            <?php endif; ?>
        </div>

        <div class="vc-forum-rows">
            <?php if (!empty($topics)) : ?>
                <?php foreach ($topics as $topic) : ?>
                    <?php
                    $lastPostId = $postTopicRelation[$topic->getId()] ?? null;
                    $lastPost = ($lastPostId !== null) ? ($posts[$lastPostId] ?? null) : null;
                    $locked = $topic->getStatus() == 1;
                    $sticky = $topic->getType() == '1';
                    $unread = $this->getUser() && $lastPost && !$lastPost->getRead();
                    $prefix = $topic->getTopicPrefix();
                    $showPrefix = $prefix->getId() > 0 && in_array($prefix->getId(), $forumPrefixIds);
                    $topicDate = new Date($topic->getDateCreated());

                    $rowClasses = ['vc-forum-row'];
                    if ($forumEdit) {
                        $rowClasses[] = 'vc-forum-row--edit';
                    }
                    if ($unread) {
                        $rowClasses[] = 'vc-forum-row--unread';
                    }
                    if ($sticky) {
                        $rowClasses[] = 'vc-forum-row--sticky';
                    }
                    ?>
                    <div class="<?=implode(' ', $rowClasses) ?>">
                        <div class="vc-forum-main">
                            <span class="vc-forum-icon" aria-hidden="true">
                                <i class="fa-solid <?=$locked ? 'fa-lock' : ($sticky ? 'fa-thumbtack' : 'fa-message') ?>"></i>
                            </span>
                            <div>
                                <?php if ($showPrefix) : ?>
                                    <span class="vc-prefix"><?=$this->escape($prefix->getPrefix()) ?></span>
                                <?php endif; ?>
                                <a class="vc-forum-link" href="<?=$this->getUrl(['controller' => 'showposts', 'action' => 'index', 'topicid' => $topic->getId()]) ?>">
                                    <?=$this->escape($topic->getTopicTitle()) ?>
                                </a>
                                <p class="vc-forum-desc">
                                    <?=$this->getTrans('by') ?>
                                    <a href="<?=$this->getUrl(['module' => 'user', 'controller' => 'profil', 'action' => 'index', 'user' => $topic->getAuthor()->getId()]) ?>"><?=$this->escape($topic->getAuthor()->getName()) ?></a>
                                    &middot; <?=$topicDate->format('d.m.y - H:i', true) ?>
                                </p>
                            </div>
                        </div>

                        <div class="vc-forum-stats">
                            <span><strong><?=max(0, $topic->getCountPosts() - 1) ?></strong> <?=$this->getTrans('replies') ?></span>
                            <span><strong><?=(int)$topic->getVisits() ?></strong> <?=$this->getTrans('views') ?></span>
                        </div>

                        <div class="vc-forum-last">
                            <?php if ($lastPost) : ?>
                                <?php
                                $author = $lastPost->getAutor();
                                $lastDate = new Date($lastPost->getDateCreated());
                                ?>
                                <a class="vc-avatar" href="<?=$this->getUrl(['module' => 'user', 'controller' => 'profil', 'action' => 'index', 'user' => $author->getId()]) ?>" title="<?=$this->escape($author->getName()) ?>">
                                    <img src="<?=$this->getBaseUrl($author->getAvatar()) ?>" alt="<?=$this->escape($author->getName()) ?>">
                                </a>
                                <div class="vc-forum-last-text">
                                    <span>
                                        <?=$this->getTrans('by') ?>
                                        <a href="<?=$this->getUrl(['module' => 'user', 'controller' => 'profil', 'action' => 'index', 'user' => $author->getId()]) ?>"><?=$this->escape($author->getName()) ?></a>
                                        <a href="<?=$this->getUrl(['controller' => 'showposts', 'action' => 'index', 'topicid' => $topic->getId(), 'page' => ($DESCPostorder ? 1 : ceil($topic->getCountPosts() / $postsPerPage))]) ?>#<?=$lastPost->getId() ?>" title="<?=$this->getTrans('viewLastPost') ?>">
                                            <i class="fa-solid fa-arrow-right-to-bracket"></i>
                                        </a>
                                    </span>
                                    <small class="vc-muted"><?=$lastDate->format('d.m.y - H:i', true) ?></small>
                                </div>
                            <?php endif; ?>
                        </div>

                        <?php if ($forumEdit) : ?>
                            <div class="vc-forum-check">
                                <input type="checkbox" name="check_topics[]" value="<?=$topic->getId() ?>" aria-label="<?=$this->escape($topic->getTopicTitle()) ?>">
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <div class="vc-forum-empty vc-muted"><?=$this->getTrans('noThreads') ?></div>
            <?php endif; ?>
        </div>
    </section>

    <?=$paginationHtml ?>

    <div class="vc-forum-toolbar">
        <div class="vc-forum-actions">
            <?php if ($adminAccess || ($this->getUser() && $this->getUser()->hasAccess('module_forum'))) : ?>
                <?php if (!$forumEdit) : ?>
                    <form method="post">
                        <?=$this->getTokenField() ?>
                        <button class="vc-btn vc-btn-sm vc-btn-ghost" name="forumEdit" value="forumEdit"><i class="fa-solid fa-screwdriver-wrench"></i> <?=$this->getTrans('forumEdit') ?></button>
                    </form>
                <?php else : ?>
                    <button class="vc-btn vc-btn-sm vc-btn-ghost" name="topicDelete" value="topicDelete" id="topicDelete" data-action="<?=$this->getUrl(['controller' => 'showtopics', 'action' => 'delete', 'forumid' => $forum->getId()]) ?>" disabled><?=$this->getTrans('topicDelete') ?></button>
                    <button class="vc-btn vc-btn-sm vc-btn-ghost" name="topicMove" value="topicMove" id="topicMove" data-action="<?=$this->getUrl(['controller' => 'edittopic', 'action' => 'index', 'forumid' => $forum->getId()]) ?>" disabled><?=$this->getTrans('topicMove') ?></button>
                    <button class="vc-btn vc-btn-sm vc-btn-ghost" name="topicChangeStatus" value="topicChangeStatus" id="topicChangeStatus" data-action="<?=$this->getUrl(['controller' => 'edittopic', 'action' => 'status', 'forumid' => $forum->getId()]) ?>" disabled><?=$this->getTrans('topicChangeStatus') ?></button>
                    <button class="vc-btn vc-btn-sm vc-btn-ghost" name="topicChangeType" value="topicChangeType" id="topicChangeType" data-action="<?=$this->getUrl(['controller' => 'edittopic', 'action' => 'type', 'forumid' => $forum->getId()]) ?>" disabled><?=$this->getTrans('topicChangeType') ?></button>
                <?php endif; ?>
            <?php endif; ?>
        </div>
        <?php if ($this->getUser()) : ?>
            <a class="vc-link-small" href="<?=$this->getUrl(['controller' => 'showtopics', 'action' => 'marktopicsasread', 'forumid' => $this->getRequest()->getParam('forumid')], null, true) ?>">
                <i class="fa-solid fa-check-double"></i> <?=$this->getTrans('markTopicsAsRead') ?>
            </a>
        <?php endif; ?>
    </div>

    <?php if ($forumEdit) : ?>
        </form>
    <?php endif; ?>
</div>

<?php if ($forumEdit) : ?>
<script>
(function () {
    const form = document.forms['editForm'];
    if (!form) {
        return;
    }

    const actionButtons = form.querySelectorAll('button[data-action]');
    const topicBoxes = form.querySelectorAll('input[name="check_topics[]"]');
    const allBox = document.getElementById('allTopics');

    function refreshButtons() {
        const anyChecked = Array.prototype.some.call(topicBoxes, function (box) { return box.checked; });
        actionButtons.forEach(function (button) { button.disabled = !anyChecked; });
    }

    actionButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            form.action = button.dataset.action;
        });
    });

    if (allBox) {
        allBox.addEventListener('change', function () {
            topicBoxes.forEach(function (box) { box.checked = allBox.checked; });
            refreshButtons();
        });
    }

    topicBoxes.forEach(function (box) { box.addEventListener('change', refreshButtons); });
})();
</script>
<?php endif; ?>
