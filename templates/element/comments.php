<?php
/**
 * @var \Cake\View\View $this
 * @var iterable<\Comments\Model\Entity\Comment> $commentsData
 */
?>
<ul>
    <?php foreach ($commentsData as $comment): ?>
        <li>
            <?= nl2br(h($comment->content)) ?>
            <?php if (!empty($comment->children)): ?>
                <?= $this->element('Comments.comments', ['commentsData' => $comment->children]) ?>
            <?php endif; ?>
        </li>
    <?php endforeach; ?>
</ul>
