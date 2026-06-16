<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <link rel="icon" type="image/png" href="/assets/img/eggsheld_logo.png">
        <title>Forums - EggSheld</title>
        <link rel="stylesheet" href="/assets/css/main.css">
        <link rel="stylesheet" href="/assets/css/forums.css">
        <link href="https://fonts.googleapis.com/css2?family=Luckiest+Guy&family=Montserrat:wght@700&display=swap"
            rel="stylesheet">
    </head>

    <body>
        <?= $this->include('components/navbar') ?>

        <?php if (session()->get('moderation_warning')): ?>
            <div
                style="background: #f7d060; border: 4px solid #000; padding: 15px; margin: 20px auto; width: 90%; max-width: 1200px; box-shadow: 4px 4px 0px #000; color: #000; font-weight: bold; font-family: 'Montserrat', sans-serif;">
                <span style="font-family: 'Luckiest Guy'; font-size: 1.4rem; letter-spacing: 1px; color: #D83A3A;">⚠️
                    OFFICIAL SYSTEM MODERATION WARNING:</span>
                <p style="margin: 8px 0 0 0; font-size: 1.05rem; line-height: 1.4;">
                    <?= esc(session()->get('moderation_warning')) ?>
                </p>
            </div>
        <?php endif; ?>

        <div class="forums-container">
            <div class="forums-left">
                <form action="/forums/post" method="post" class="add-post-form">
                    <div class="form-title">Add Post!</div>
                    <label for="topic">Topic</label>
                    <input type="text" name="topic" id="topic" placeholder="Enter topic here..." required>
                    <label for="message">What do you want to tell us?</label>
                    <textarea name="message" id="message" placeholder="Type your message here..." required></textarea>
                    <button type="submit" class="send-btn">Send!</button>
                </form>
            </div>

            <div class="forums-right">
                <form class="forums-searchbar" method="get" action="/forums">
                    <input type="text" name="q" placeholder="Search post..." value="<?= esc($searchQuery ?? '') ?>">
                    <button type="submit" class="search-btn" title="Search">
                        <svg width="24" height="24" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8" stroke="#222" stroke-width="2" fill="none" />
                            <line x1="21" y1="21" x2="16.65" y2="16.65" stroke="#222" stroke-width="2" />
                        </svg>
                    </button>
                </form>
                <div class="forums-posts">
                    <?php if (!empty($posts)): ?>
                        <?php foreach ($posts as $post): ?>
                            <div class="forum-post<?= $post->user_id == $currentUserId ? ' own-post' : '' ?>">
                                <div class="post-profile">
                                    <img class="profile-pic"
                                        src="<?= $post->profile_picture ? esc($post->profile_picture) : '/assets/img/Eggatha EggSheld New No BG.png' ?>"
                                        alt="Profile">
                                    <div class="username"><?= esc($post->username) ?></div>
                                </div>
                                <div class="post-content">
                                    <div class="post-header">
                                        <div class="post-topic"><?= esc($post->topic) ?></div>
                                        <button class="post-menu-btn" onclick="showMenu(this)">&#8942;</button>
                                        <div class="post-menu">
                                            <?php if ($post->user_id == $currentUserId): ?>
                                                <a href="#" class="delete-btn" onclick="deletePost(<?= $post->id ?>)">Delete</a>
                                                <a href="#" class="report-btn" onclick="reportPost(<?= $post->id ?>)">Report</a>
                                            <?php else: ?>
                                                <a href="#" class="report-btn" onclick="reportPost(<?= $post->id ?>)">Report</a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="post-message"><?= nl2br(esc($post->message)) ?></div>
                                    <div class="post-footer">
                                        <span class="post-date">Posted on
                                            <?= date('F j, Y', strtotime($post->created_at)) ?></span>
                                        <div class="post-actions">
                                            <button class="reply-btn" onclick="toggleReplyForm(this)">+ Reply</button>

                                            <button class="like-btn" onclick="toggleLike(<?= $post->id ?>, this)">
                                                👍 <span class="like-count"><?= $post->likes_count ?? 0 ?></span>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="reply-form-container" style="display: none; margin-top: 1.5rem;">
                                        <form action="/forums/reply" method="post" class="inline-reply-form">
                                            <input type="hidden" name="parent_topic" value="<?= esc($post->topic) ?>">
                                            <textarea name="message" placeholder="Type your reply here..." required></textarea>
                                            <div style="text-align: right;">
                                                <button type="submit" class="inline-send-btn">Send!</button>
                                            </div>
                                        </form>
                                    </div>

                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div style="color:#fff; font-size:1.2rem; margin-top:2rem; text-align: center;">No posts yet. Be the
                            first to post!
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div id="custom-report-modal" class="modal-overlay hidden">
            <div class="modal-window-box themed-modal">
                <h3 id="custom-modal-title-text" class="modal-title">REPORT FORUM POST?</h3>
                <p id="custom-modal-body-msg" class="modal-warning-body">Are you sure you want to report this forum post
                    to administration panel? Doing so will anonymize the post and transfer it over to management review.
                </p>
                <div class="modal-action-row">
                    <button type="button" id="modal-cancel-btn" class="modal-btn cancel-btn">Cancel</button>
                    <button type="button" id="modal-confirm-btn"
                        class="modal-btn confirm-btn confirm-destruction-btn themed-report">Yes, Report</button>
                </div>
            </div>
        </div>

        <div id="custom-delete-modal" class="modal-overlay hidden">
            <div class="modal-window-box themed-modal delete-border">
                <h3 class="modal-title delete-title-color">DELETE FORUM POST?</h3>
                <p class="modal-warning-body">Are you sure you want to permanently delete this content? This action is
                    absolute and cannot be undone.</p>
                <div class="modal-action-row">
                    <button type="button" id="delete-modal-cancel-btn" class="modal-btn cancel-btn">Cancel</button>
                    <button type="button" id="delete-modal-confirm-btn"
                        class="modal-btn confirm-destruction-btn themed-delete">Yes, Delete</button>
                </div>
            </div>
        </div>

        <?= $this->include('components/footer') ?>
        <script src="/assets/js/forums.js"></script>
    </body>

</html>