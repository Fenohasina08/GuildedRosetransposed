<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;

final class SulfurasUpdater implements ItemUpdater
{
    public function supports(Item $item): bool
    {
        return $item->name === 'Sulfuras, Hand of Ragnaros';
    }

    public function update(Item $item): void
    {
        // Sulfuras is legendary: neither its quality nor its sell-in date changes.
    }
}
