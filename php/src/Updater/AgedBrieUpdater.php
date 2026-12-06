<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;

final class AgedBrieUpdater implements ItemUpdater
{
    public function supports(Item $item): bool
    {
        return $item->name === 'Aged Brie';
    }

    public function update(Item $item): void
    {
        Quality::increase($item);
        $item->sellIn--;

        if ($item->sellIn < 0) {
            Quality::increase($item);
        }
    }
}
