<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;

final class NormalItemUpdater implements ItemUpdater
{
    public function supports(Item $item): bool
    {
        return true;
    }

    public function update(Item $item): void
    {
        Quality::decrease($item);
        $item->sellIn--;

        if ($item->sellIn < 0) {
            Quality::decrease($item);
        }
    }
}
