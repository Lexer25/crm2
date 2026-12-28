<ul class="nav">
<?php foreach ($menu->get_visible_items() as $item): ?>
    <li class="<?= $item->get_classes() ?>">
        <?php if ($item->has_siblings()): ?>
            <a href="#">
                <?= HTML::image('images/'.$item->icon, ['alt' => $item->title]) ?>
                <?= __($item->title) ?>
            </a>
            <ul>
                <?php foreach ($item->siblings as $sub): ?>
                    <?php if ($sub->visible): ?>
                        <li><?= HTML::anchor($sub->url, __($sub->title), ['title' => $sub->tooltip]) ?></li>
                    <?php endif ?>
                <?php endforeach ?>
            </ul>
        <?php else: ?>
            <?= HTML::anchor($item->url, HTML::image('images/'.$item->icon) . __($item->title), ['title' => $item->tooltip]) ?>
        <?php endif ?>
    </li>
<?php endforeach ?>
</ul>