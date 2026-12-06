<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;

final class BackstagePassUpdater implements ItemUpdater
{
    public function supports(Item $item): bool
    {
        return $item->name === 'Backstage passes to a TAFKAL80ETC concert';
    }

    public function update(Item $item): void
    {
        Quality::increase($item);

        if ($item->sellIn < 11) {
            Quality::increase($item);
        }

        if ($item->sellIn < 6) {
            Quality::increase($item);
        }

        $item->sellIn--;

        if ($item->sellIn < 0) {
            $item->quality = 0;
        }
    }
}
