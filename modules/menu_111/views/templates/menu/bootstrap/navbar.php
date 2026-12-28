<ul class="nav">
<?php foreach ($menu->get_visible_items() as $item): ?>
    <li><a href="<?= $item->url ?>"><?= $item->title ?></a></li>
<?php endforeach ?>
</ul>