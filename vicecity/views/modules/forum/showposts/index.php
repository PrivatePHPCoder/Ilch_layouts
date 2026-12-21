<?php

/** @var \Ilch\View $this */

use Ilch\Date;

/** @var \Modules\Forum\Mappers\Rank $rankMapper */
$rankMapper = $this->get('rankMapper');
/** @var \Modules\Forum\Models\ForumPost[] $posts */
$posts = $this->get('posts') ?? [];
/** @var \Modules\Forum\Models\ForumItem $cat */
$cat = $this->get('cat');
/** @var \Modules\Forum\Models\ForumTopic|null $topicpost */
$topicpost = $this->get('post');
/** @var \Modules\Forum\Models\ForumItem $forum */
$forum = $this->get('forum');
$prefix = (string)$this->get('prefix');
$reportedPostsIds = $this->get('reportedPostsIds') ?? [];
$rememberedPostIds = $this->get('rememberedPostIds') ?? [];
$user = $this->getUser();
$adminAccess = $user && $user->isAdmin();
$topicId = $this->getRequest()->getParam('topicid');
/** @var \Ilch\Pagination $pagination */
$pagination = $this->get('pagination');

if (!$forum || !$topicpost || !($adminAccess || $forum->getReadAccess())) {
    header('location: ' . $this->getUrl(['controller' => 'index', 'action' => 'index', 'access' => 'noaccess']));
    exit;
}

$canReply = $topicpost->getStatus() == 0 && $user && ($adminAccess || $forum->getReplyAccess());
$paginationHtml = $pagination->getHtml($this, ['action' => 'index', 'topicid' => $topicId]);

// Aktionsleiste (oben und unten identisch)
$renderTopicActions = function () use ($topicpost, $user, $canReply, $topicId) {
    if ($topicpost->getStatus() != 0) : ?>
        <span class="vc-btn vc-btn-ghost is-static"><i class="fa-solid fa-lock"></i> <?=$this->getTrans('lockPost') ?></span>
    <?php elseif (!$user) : ?>
        <?php $_SESSION['redirect'] = $this->getRouter()->getQuery(); ?>
        <a class="vc-btn vc-btn-cyan" href="<?=$this->getUrl(['module' => 'user', 'controller' => 'login', 'action' => 'index']) ?>">
            <i class="fa-solid fa-user"></i> <?=$this->getTrans('loginPost') ?>
        </a>
    <?php elseif ($canReply) : ?>
        <a class="vc-btn vc-btn-pink" href="<?=$this->getUrl(['controller' => 'newpost', 'action' => 'index', 'topicid' => $topicId]) ?>">
            <i class="fa-solid fa-plus"></i> <?=$this->getTrans('createNewPost') ?>
        </a>
        <?php if ($this->get('topicSubscription')) : ?>
            <a class="vc-btn vc-btn-ghost" href="<?=$this->getUrl(['action' => 'subscribe', 'topicid' => $topicId]) ?>">
                <?php if ($this->get('isSubscribed')) : ?>
                    <i class="fa-solid fa-bell-slash"></i> <?=$this->getTrans('unsubscribe') ?>
                <?php else : ?>
                    <i class="fa-solid fa-bell"></i> <?=$this->getTrans('subscribe') ?>
                <?php endif; ?>
            </a>
        <?php endif; ?>
    <?php endif;
};
?>
<div class="vc-forum">
    <nav class="vc-forum-trail" aria-label="Forum">
        <a href="<?=$this->getUrl(['controller' => 'index', 'action' => 'index']) ?>"><?=$this->getTrans('forum') ?></a>
        <i class="fa-solid fa-chevron-right"></i>
        <a href="<?=$this->getUrl(['controller' => 'showcat', 'action' => 'index', 'id' => $cat->getId()]) ?>"><?=$this->escape($cat->getTitle()) ?></a>
        <i class="fa-solid fa-chevron-right"></i>
        <a href="<?=$this->getUrl(['controller' => 'showtopics', 'action' => 'index', 'forumid' => $forum->getId()]) ?>"><?=$this->escape($forum->getTitle()) ?></a>
    </nav>

    <div class="vc-forum-head">
        <div>
            <span class="vc-badge">ACTIVE THREAD</span>
            <h1 class="vc-forum-title"><?=$this->escape($prefix . $topicpost->getTopicTitle()) ?></h1>
        </div>
        <div class="vc-forum-actions">
            <?php $renderTopicActions(); ?>
        </div>
    </div>

    <?=$paginationHtml ?>

    <div class="vc-forum-posts">
        <?php foreach ($posts as $post) : ?>
            <?php
            $author = $post->getAutor();
            $date = new Date($post->getDateCreated());
            $reported = in_array($post->getId(), $reportedPostsIds);
            $remembered = in_array($post->getId(), $rememberedPostIds);
            $profileUrl = $this->getUrl(['module' => 'user', 'controller' => 'profil', 'action' => 'index', 'user' => $author->getId()]);
            $rank = $rankMapper->getRankByPosts($post->getAutorAllPost() ?? 0);
            $canEdit = $user && ($user->isAdmin() || $user->hasAccess('module_forum') || $user->getId() == $author->getId());
            ?>
            <article id="<?=$post->getId() ?>" class="vc-post-card<?=$reported ? ' vc-post-card--reported' : '' ?>">
                <aside class="vc-post-author">
                    <a class="vc-post-avatar" href="<?=$profileUrl ?>">
                        <img src="<?=$this->getBaseUrl($author->getAvatar()) ?>" alt="<?=$this->escape($author->getName()) ?>" width="96" height="96">
                    </a>
                    <a class="vc-post-author-name" href="<?=$profileUrl ?>"><?=$this->escape($author->getName()) ?></a>
                    <?php if ($rank) : ?>
                        <div class="vc-post-rank"><?=$this->escape($rank->getTitle()) ?></div>
                    <?php endif; ?>
                    <div class="vc-post-groups">
                        <?php foreach ($author->getGroups() as $group) : ?>
                            <span class="forum appearance<?=$group->getId() ?>"><?=$this->escape($group->getName()) ?></span>
                        <?php endforeach; ?>
                    </div>
                    <dl class="vc-post-meta">
                        <dt><?=$this->getTrans('posts') ?></dt>
                        <dd><?=(int)$post->getAutorAllPost() ?></dd>
                        <dt><?=$this->getTrans('joined') ?></dt>
                        <dd><?=$this->escape($author->getDateCreated()) ?></dd>
                    </dl>
                </aside>

                <div class="vc-post-main">
                    <header class="vc-post-header">
                        <a class="vc-post-permalink" href="#<?=$post->getId() ?>">
                            <i class="fa-regular fa-clock"></i> <?=$date->format('d.m.Y H:i', true) ?>
                        </a>
                        <div class="vc-post-tools">
                            <?php if ($canEdit) : ?>
                                <a class="vc-icon-btn" href="<?=$this->getUrl(['controller' => 'showposts', 'action' => 'edit', 'id' => $post->getId(), 'topicid' => $topicId]) ?>" title="<?=$this->getTrans('edit') ?>">
                                    <i class="fa-solid fa-pencil"></i><span class="visually-hidden"><?=$this->getTrans('edit') ?></span>
                                </a>
                            <?php endif; ?>
                            <?php if ($adminAccess) : ?>
                                <a class="vc-icon-btn vc-icon-btn--danger js-delete-post" href="<?=$this->getUrl(['controller' => 'showposts', 'action' => 'delete', 'id' => $post->getId(), 'topicid' => $topicId, 'forumid' => $forum->getId()], null, true) ?>" title="<?=$this->getTrans('delete') ?>">
                                    <i class="fa-regular fa-trash-can"></i><span class="visually-hidden"><?=$this->getTrans('delete') ?></span>
                                </a>
                            <?php endif; ?>
                        </div>
                    </header>

                    <div class="vc-post-body ck-content">
                        <?=$this->alwaysPurify($post->getText()) ?>
                    </div>

                    <?php if ($author->getSignature()) : ?>
                        <div class="vc-post-signature ck-content">
                            <?=$this->alwaysPurify($author->getSignature()) ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($user || $this->get('postVoting')) : ?>
                        <footer class="vc-post-footer">
                            <?php if ($this->get('postVoting')) : ?>
                                <?php if ($user && !$post->isUserHasVoted()) : ?>
                                    <a class="vc-vote" href="<?=$this->getUrl(['id' => $post->getId(), 'action' => 'vote', 'topicid' => $topicId]) ?>" title="<?=$this->getTrans('iLike') ?>">
                                        <i class="fa-solid fa-thumbs-up"></i> <?=$post->getCountOfVotes() ?>
                                    </a>
                                <?php else : ?>
                                    <span class="vc-vote<?=($user && $post->isUserHasVoted()) ? ' is-voted' : '' ?>">
                                        <i class="fa-solid fa-thumbs-up"></i> <?=$post->getCountOfVotes() ?>
                                    </span>
                                <?php endif; ?>
                            <?php endif; ?>

                            <?php if ($user) : ?>
                                <div class="vc-post-footer-actions">
                                    <?php if ($adminAccess || $forum->getReplyAccess()) : ?>
                                        <a class="vc-btn vc-btn-sm vc-btn-ghost" href="<?=$this->getUrl(['controller' => 'newpost', 'action' => 'index', 'topicid' => $topicId, 'quote' => $post->getId()]) ?>">
                                            <i class="fa-solid fa-quote-left"></i> <?=$this->getTrans('quote') ?>
                                        </a>
                                    <?php endif; ?>
                                    <?php if (!$reported && $this->get('reportingPosts')) : ?>
                                        <a class="vc-btn vc-btn-sm vc-btn-ghost" href="<?=$this->getUrl(['action' => 'report', 'topicid' => $topicId, 'postid' => $post->getId()]) ?>">
                                            <i class="fa-solid fa-flag"></i> <?=$this->getTrans('report') ?>
                                        </a>
                                    <?php endif; ?>
                                    <?php if (!$remembered) : ?>
                                        <button type="button" class="vc-btn vc-btn-sm vc-btn-ghost" data-bs-toggle="modal" data-bs-target="#rememberDialog" data-post-id="<?=$post->getId() ?>">
                                            <i class="fa-solid fa-bookmark"></i> <?=$this->getTrans('remember') ?>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </footer>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <?=$paginationHtml ?>

    <div class="vc-forum-toolbar">
        <div class="vc-forum-actions">
            <?php $renderTopicActions(); ?>
        </div>
    </div>
</div>

<?php if ($user) : ?>
    <form id="rememberDialog_form" method="POST" action="<?=$this->getUrl(['controller' => 'rememberedposts', 'action' => 'remember']) ?>">
        <?=$this->getTokenField() ?>
        <div class="modal fade" id="rememberDialog" tabindex="-1" aria-labelledby="rememberDialogTitle" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="rememberDialogTitle"><?=$this->getTrans('rememberDialogTitle') ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?=$this->getTrans('close') ?>"></button>
                    </div>
                    <div class="modal-body">
                        <a href="<?=$this->getUrl(['controller' => 'rememberedposts', 'action' => 'index']) ?>"><?=$this->getTrans('viewRememberedPosts') ?></a>
                        <hr>
                        <label for="note" class="form-label"><?=$this->getTrans('noteRememberedPost') ?>:</label>
                        <input type="text" class="form-control" id="note" name="note" maxlength="255">
                        <input type="hidden" id="postId" name="postId" value="">
                    </div>
                    <div class="modal-footer">
                        <div id="rememberPostStatus"></div>
                        <button type="submit" class="vc-btn vc-btn-sm vc-btn-pink" id="submitRememberDialog"><?=$this->getTrans('rememberPost') ?></button>
                        <button type="button" class="vc-btn vc-btn-sm vc-btn-ghost" data-bs-dismiss="modal"><?=$this->getTrans('close') ?></button>
                    </div>
                </div>
            </div>
        </div>
    </form>
<?php endif; ?>

<script>
$(function () {
    const $dialog = $('#rememberDialog');
    const $status = $('#rememberPostStatus');

    $dialog.on('show.bs.modal', function (e) {
        $dialog.find('input[name="postId"]').val($(e.relatedTarget).data('post-id'));
    });

    $('#rememberDialog_form').on('submit', function (e) {
        e.preventDefault();

        $status.empty().removeAttr('class');
        $.post($(this).attr('action'), $(this).serialize())
            .done(function () {
                $status.text(<?=json_encode($this->getTrans('rememberPostSuccess')) ?>).addClass('alert alert-success');
                setTimeout(function () { bootstrap.Modal.getOrCreateInstance($dialog[0]).hide(); }, 1200);
            })
            .fail(function () {
                $status.text(<?=json_encode($this->getTrans('rememberPostFail')) ?>).addClass('alert alert-danger');
            });
    });

    $dialog.on('hidden.bs.modal', function () {
        $status.empty().removeAttr('class');
        $('#note').val('');
    });

    $('.js-delete-post').on('click', function () {
        return confirm(<?=json_encode($this->getTrans('confirmDeletePost')) ?>);
    });
});
</script>
