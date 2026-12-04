<?php

declare(strict_types=1);

namespace Bga\Games\DeepDive;

use Bga\GameFramework\Components\ItemManager\Item;
use Bga\GameFramework\Components\ItemManager\ItemLocation;
use Bga\GameFramework\Components\ItemManager\ItemManager;
use Bga\GameFramework\Helpers\Collection;
use Bga\GameFramework\UserException;
use Bga\Games\DeepDive\Game;
use Bga\Games\DeepDive\Tile;

class TileManager {
    private ItemManager $tiles;

    public function __construct(private Game $game) {
        $this->tiles = $game->bga->itemManagerFactory->createItemManager(
            Tile::class,
            locations: [
                new ItemLocation('deck', true),
                new ItemLocation('revealed'),
                new ItemLocation('hand'),
                new ItemLocation('removed')
            ]
        );

        $this->game = $game;
    }

    public function initDb() {
        $this->tiles->initDb();
    }

    public function setup() {
        $tiles = new Collection([
            ["location" => "deck", "depth" => 1, "type" => "green", "points" => 2, "coords" => ["x" => 0, "y" => 0], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 1, "type" => "green", "points" => 2, "coords" => ["x" => 0, "y" => 0], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 1, "type" => "green", "points" => 2, "coords" => ["x" => 0, "y" => 0], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 1, "type" => "yellow", "points" => 2, "coords" => ["x" => 1, "y" => 0], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 1, "type" => "yellow", "points" => 2, "coords" => ["x" => 1, "y" => 0], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 1, "type" => "yellow", "points" => 2, "coords" => ["x" => 1, "y" => 0], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 2, "type" => "yellow", "points" => 3, "coords" => ["x" => 2, "y" => 0], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 2, "type" => "yellow", "points" => 3, "coords" => ["x" => 2, "y" => 0], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 4, "type" => "green", "points" => 6, "coords" => ["x" => 3, "y" => 0], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 2, "type" => "predator", "points" => 0, "coords" => ["x" => 4, "y" => 0], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 2, "type" => "predator", "points" => 0, "coords" => ["x" => 4, "y" => 0], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 2, "type" => "predator", "points" => 0, "coords" => ["x" => 4, "y" => 0], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 2, "type" => "predator", "points" => 0, "coords" => ["x" => 4, "y" => 0], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 2, "type" => "predator", "points" => 0, "coords" => ["x" => 4, "y" => 0], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 2, "type" => "predator", "points" => 0, "coords" => ["x" => 4, "y" => 0], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 2, "type" => "rock", "points" => 0, "coords" => ["x" => 5, "y" => 0], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 2, "type" => "rock", "points" => 0, "coords" => ["x" => 5, "y" => 0], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 2, "type" => "rock", "points" => 0, "coords" => ["x" => 5, "y" => 0], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 2, "type" => "rock", "points" => 0, "coords" => ["x" => 5, "y" => 0], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 2, "type" => "rock", "points" => 0, "coords" => ["x" => 5, "y" => 0], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 2, "type" => "pink", "points" => 3, "coords" => ["x" => 6, "y" => 0], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 3, "type" => "predator", "points" => 0, "coords" => ["x" => 7, "y" => 0], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 3, "type" => "predator", "points" => 0, "coords" => ["x" => 7, "y" => 0], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 2, "type" => "green", "points" => 2, "coords" => ["x" => 8, "y" => 0], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 2, "type" => "green", "points" => 2, "coords" => ["x" => 8, "y" => 0], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 4, "type" => "green", "points" => 5, "coords" => ["x" => 9, "y" => 0], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 1, "type" => "pink", "points" => 2, "coords" => ["x" => 0, "y" => 1], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 1, "type" => "pink", "points" => 2, "coords" => ["x" => 0, "y" => 1], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 1, "type" => "pink", "points" => 2, "coords" => ["x" => 0, "y" => 1], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 2, "type" => "green", "points" => 3, "coords" => ["x" => 1, "y" => 1], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 2, "type" => "green", "points" => 3, "coords" => ["x" => 1, "y" => 1], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 2, "type" => "pink", "points" => 3, "coords" => ["x" => 2, "y" => 1], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 2, "type" => "pink", "points" => 3, "coords" => ["x" => 2, "y" => 1], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 4, "type" => "yellow", "points" => 6, "coords" => ["x" => 3, "y" => 1], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 3, "type" => "predator", "points" => 0, "coords" => ["x" => 4, "y" => 1], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 3, "type" => "predator", "points" => 0, "coords" => ["x" => 4, "y" => 1], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 3, "type" => "predator", "points" => 0, "coords" => ["x" => 4, "y" => 1], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 3, "type" => "predator", "points" => 0, "coords" => ["x" => 4, "y" => 1], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 3, "type" => "predator", "points" => 0, "coords" => ["x" => 4, "y" => 1], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 3, "type" => "predator", "points" => 0, "coords" => ["x" => 4, "y" => 1], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 3, "type" => "green", "points" => 3, "coords" => ["x" => 6, "y" => 1], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 4, "type" => "predator", "points" => 0, "coords" => ["x" => 7, "y" => 1], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 4, "type" => "predator", "points" => 0, "coords" => ["x" => 7, "y" => 1], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 2, "type" => "yellow", "points" => 2, "coords" => ["x" => 8, "y" => 1], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 2, "type" => "yellow", "points" => 2, "coords" => ["x" => 8, "y" => 1], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 4, "type" => "yellow", "points" => 5, "coords" => ["x" => 9, "y" => 1], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 3, "type" => "green", "points" => 4, "coords" => ["x" => 0, "y" => 2], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 3, "type" => "green", "points" => 4, "coords" => ["x" => 0, "y" => 2], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 3, "type" => "yellow", "points" => 4, "coords" => ["x" => 1, "y" => 2], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 3, "type" => "yellow", "points" => 4, "coords" => ["x" => 1, "y" => 2], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 3, "type" => "pink", "points" => 4, "coords" => ["x" => 2, "y" => 2], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 3, "type" => "pink", "points" => 4, "coords" => ["x" => 2, "y" => 2], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 4, "type" => "pink", "points" => 6, "coords" => ["x" => 3, "y" => 2], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 4, "type" => "predator", "points" => 0, "coords" => ["x" => 4, "y" => 2], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 4, "type" => "predator", "points" => 0, "coords" => ["x" => 4, "y" => 2], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 4, "type" => "predator", "points" => 0, "coords" => ["x" => 4, "y" => 2], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 4, "type" => "predator", "points" => 0, "coords" => ["x" => 4, "y" => 2], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 4, "type" => "predator", "points" => 0, "coords" => ["x" => 4, "y" => 2], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 4, "type" => "predator", "points" => 0, "coords" => ["x" => 4, "y" => 2], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 3, "type" => "yellow", "points" => 3, "coords" => ["x" => 6, "y" => 2], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 5, "type" => "predator", "points" => 0, "coords" => ["x" => 7, "y" => 2], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 5, "type" => "predator", "points" => 0, "coords" => ["x" => 7, "y" => 2], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 5, "type" => "predator", "points" => 0, "coords" => ["x" => 7, "y" => 2], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 2, "type" => "pink", "points" => 2, "coords" => ["x" => 8, "y" => 2], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 2, "type" => "pink", "points" => 2, "coords" => ["x" => 8, "y" => 2], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 4, "type" => "pink", "points" => 5, "coords" => ["x" => 9, "y" => 2], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 5, "type" => "green", "points" => 9, "coords" => ["x" => 0, "y" => 3], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 5, "type" => "yellow", "points" => 9, "coords" => ["x" => 1, "y" => 3], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 5, "type" => "pink", "points" => 9, "coords" => ["x" => 2, "y" => 3], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 1, "type" => "predator", "points" => 0, "coords" => ["x" => 3, "y" => 3], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 1, "type" => "predator", "points" => 0, "coords" => ["x" => 3, "y" => 3], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 1, "type" => "predator", "points" => 0, "coords" => ["x" => 3, "y" => 3], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 1, "type" => "predator", "points" => 0, "coords" => ["x" => 3, "y" => 3], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 1, "type" => "predator", "points" => 0, "coords" => ["x" => 3, "y" => 3], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 5, "type" => "predator", "points" => 0, "coords" => ["x" => 4, "y" => 3], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 5, "type" => "predator", "points" => 0, "coords" => ["x" => 4, "y" => 3], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 5, "type" => "predator", "points" => 0, "coords" => ["x" => 4, "y" => 3], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 5, "type" => "predator", "points" => 0, "coords" => ["x" => 4, "y" => 3], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 5, "type" => "predator", "points" => 0, "coords" => ["x" => 4, "y" => 3], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 5, "type" => "predator", "points" => 0, "coords" => ["x" => 4, "y" => 3], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 5, "type" => "predator", "points" => 0, "coords" => ["x" => 4, "y" => 3], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 5, "type" => "predator", "points" => 0, "coords" => ["x" => 4, "y" => 3], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 3, "type" => "pink", "points" => 3, "coords" => ["x" => 6, "y" => 3], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 1, "type" => "bubbles", "points" => 0, "coords" => ["x" => 7, "y" => 3], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 1, "type" => "bubbles", "points" => 0, "coords" => ["x" => 7, "y" => 3], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 2, "type" => "green", "points" => 4, "coords" => ["x" => 8, "y" => 3], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 4, "type" => "green", "points" => 7, "coords" => ["x" => 9, "y" => 3], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 1, "type" => "bubbles", "points" => 0, "coords" => ["x" => 0, "y" => 4], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 1, "type" => "bubbles", "points" => 0, "coords" => ["x" => 0, "y" => 4], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 1, "type" => "bubbles", "points" => 0, "coords" => ["x" => 0, "y" => 4], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 1, "type" => "bubbles", "points" => 0, "coords" => ["x" => 0, "y" => 4], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 2, "type" => "bubbles", "points" => 0, "coords" => ["x" => 1, "y" => 4], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 2, "type" => "bubbles", "points" => 0, "coords" => ["x" => 1, "y" => 4], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 2, "type" => "bubbles", "points" => 0, "coords" => ["x" => 1, "y" => 4], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 3, "type" => "bubbles", "points" => 0, "coords" => ["x" => 2, "y" => 4], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 3, "type" => "bubbles", "points" => 0, "coords" => ["x" => 2, "y" => 4], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 3, "type" => "bubbles", "points" => 0, "coords" => ["x" => 2, "y" => 4], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 3, "type" => "bubbles", "points" => 0, "coords" => ["x" => 2, "y" => 4], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 4, "type" => "bubbles", "points" => 0, "coords" => ["x" => 3, "y" => 4], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 4, "type" => "bubbles", "points" => 0, "coords" => ["x" => 3, "y" => 4], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 1, "type" => "rock", "points" => 0, "coords" => ["x" => 4, "y" => 4], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 1, "type" => "rock", "points" => 0, "coords" => ["x" => 4, "y" => 4], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 1, "type" => "rock", "points" => 0, "coords" => ["x" => 4, "y" => 4], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 1, "type" => "rock", "points" => 0, "coords" => ["x" => 4, "y" => 4], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 1, "type" => "rock", "points" => 0, "coords" => ["x" => 4, "y" => 4], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 1, "type" => "rock", "points" => 0, "coords" => ["x" => 4, "y" => 4], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 4, "type" => "green", "points" => 6, "coords" => ["x" => 6, "y" => 4], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 2, "type" => "bubbles", "points" => 0, "coords" => ["x" => 7, "y" => 4], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 2, "type" => "yellow", "points" => 4, "coords" => ["x" => 8, "y" => 4], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 4, "type" => "yellow", "points" => 7, "coords" => ["x" => 9, "y" => 4], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 1, "type" => "pink", "points" => 2, "coords" => ["x" => 1, "y" => 5], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 1, "type" => "green", "points" => 2, "coords" => ["x" => 2, "y" => 5], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 1, "type" => "yellow", "points" => 2, "coords" => ["x" => 3, "y" => 5], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 2, "type" => "green", "points" => 3, "coords" => ["x" => 4, "y" => 5], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 2, "type" => "yellow", "points" => 3, "coords" => ["x" => 5, "y" => 5], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 4, "type" => "yellow", "points" => 6, "coords" => ["x" => 6, "y" => 5], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 3, "type" => "bubbles", "points" => 0, "coords" => ["x" => 7, "y" => 5], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 3, "type" => "bubbles", "points" => 0, "coords" => ["x" => 7, "y" => 5], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 3, "type" => "bubbles", "points" => 0, "coords" => ["x" => 7, "y" => 5], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 2, "type" => "pink", "points" => 4, "coords" => ["x" => 8, "y" => 5], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 4, "type" => "pink", "points" => 7, "coords" => ["x" => 9, "y" => 5], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 4, "type" => "pink", "points" => 6, "coords" => ["x" => 0, "y" => 6], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 5, "type" => "green", "points" => 9, "coords" => ["x" => 1, "y" => 6], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 5, "type" => "yellow", "points" => 9, "coords" => ["x" => 2, "y" => 6], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 5, "type" => "pink", "points" => 9, "coords" => ["x" => 3, "y" => 6], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 1, "type" => "predator", "points" => 0, "coords" => ["x" => 5, "y" => 6], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 2, "type" => "predator", "points" => 0, "coords" => ["x" => 6, "y" => 6], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 2, "type" => "predator", "points" => 0, "coords" => ["x" => 6, "y" => 6], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 4, "type" => "bubbles", "points" => 0, "coords" => ["x" => 7, "y" => 6], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 2, "type" => "green", "points" => 4, "coords" => ["x" => 8, "y" => 6], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 5, "type" => "green", "points" => 8, "coords" => ["x" => 9, "y" => 6], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 1, "type" => "rock", "points" => 0, "coords" => ["x" => 0, "y" => 7], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 1, "type" => "rock", "points" => 0, "coords" => ["x" => 0, "y" => 7], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 2, "type" => "rock", "points" => 0, "coords" => ["x" => 1, "y" => 7], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 2, "type" => "rock", "points" => 0, "coords" => ["x" => 1, "y" => 7], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 1, "type" => "green", "points" => 1, "coords" => ["x" => 2, "y" => 7], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 1, "type" => "green", "points" => 1, "coords" => ["x" => 2, "y" => 7], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 1, "type" => "green", "points" => 1, "coords" => ["x" => 2, "y" => 7], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 1, "type" => "yellow", "points" => 1, "coords" => ["x" => 3, "y" => 7], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 1, "type" => "yellow", "points" => 1, "coords" => ["x" => 3, "y" => 7], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 1, "type" => "yellow", "points" => 1, "coords" => ["x" => 3, "y" => 7], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 1, "type" => "pink", "points" => 1, "coords" => ["x" => 4, "y" => 7], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 1, "type" => "pink", "points" => 1, "coords" => ["x" => 4, "y" => 7], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 1, "type" => "pink", "points" => 1, "coords" => ["x" => 4, "y" => 7], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 1, "type" => "green", "points" => 1, "coords" => ["x" => 5, "y" => 7], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 1, "type" => "yellow", "points" => 1, "coords" => ["x" => 6, "y" => 7], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 1, "type" => "pink", "points" => 1, "coords" => ["x" => 7, "y" => 7], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 2, "type" => "yellow", "points" => 4, "coords" => ["x" => 8, "y" => 7], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 5, "type" => "yellow", "points" => 8, "coords" => ["x" => 9, "y" => 7], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 2, "type" => "pink", "points" => 4, "coords" => ["x" => 0, "y" => 8], "highPlayerCount" => true],
            ["location" => "deck", "depth" => 3, "type" => "green", "points" => 3, "coords" => ["x" => 1, "y" => 8], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 3, "type" => "yellow", "points" => 3, "coords" => ["x" => 2, "y" => 8], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 3, "type" => "pink", "points" => 3, "coords" => ["x" => 3, "y" => 8], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 3, "type" => "green", "points" => 5, "coords" => ["x" => 4, "y" => 8], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 3, "type" => "yellow", "points" => 5, "coords" => ["x" => 5, "y" => 8], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 3, "type" => "pink", "points" => 5, "coords" => ["x" => 6, "y" => 8], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 5, "type" => "pink", "points" => 8, "coords" => ["x" => 9, "y" => 8], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 5, "type" => "green", "points" => 10, "coords" => ["x" => 0, "y" => 9], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 5, "type" => "yellow", "points" => 10, "coords" => ["x" => 1, "y" => 9], "highPlayerCount" => false],
            ["location" => "deck", "depth" => 5, "type" => "pink", "points" => 10, "coords" => ["x" => 2, "y" => 9], "highPlayerCount" => false],
        ]);
    
        if ($this->game->getPlayersNumber() <= 3) {
            $tiles = $tiles->filter(fn($tile) => !$tile["highPlayerCount"]);
        } 

        $this->tiles->createItems($tiles->values());

        $num = 0;
        switch ($this->game->getPlayersNumber()) {
            case 2:
                $num = 7;
                break;
            case 3:
                $num = 3;
                break;
            case 4:
                $num = 5;
                break;
            case 5:
                $num = 4;
                break;
            case 6:
                $num = 3;
                break;
        }
        for ($i = 1; $i <= 5; $i++) {
            $this->tiles->pickItems($num, ["deck", $i], "removed");
        }
    }

    public function getMaxSizes(): array {
        switch ($this->game->getPlayersNumber()) {
            case 2:
                return [26, 22, 15, 10, 10];
            case 3:
                return [30, 26, 19, 14, 14];
            case 4:
                return [39, 35, 25, 18, 18];
            case 5:
                return [38, 34, 24, 17, 17];
            case 6:
                return [37, 33, 23, 16, 16];
        }
        return [];
    }

    public function getDepthSize(int $depth): int {
        return $this->tiles->countItemsInLocation(["deck", $depth]);
    }

    public function isDeckEmpty(int $depth): bool {
        return $this->tiles->getItemsInLocation(["deck", $depth])->count() == 0;
    }

    public function pickItemFromDeck(int $depth): Tile {
        return $this->tiles->pickItem(["deck", $depth], ["revealed", $depth]);
    }

    public function getRevealed(int $depth): array {
        return $this->tiles->getItemsInLocation(["revealed", $depth])->values();
    }

    public function setPlayerOn(int $playerId, Tile $tile): void {
        if ($playerId > 0) {
            $tile->playerOn = $playerId;
            $this->tiles->updateItem($tile, "playerOn");
        } else {
            $tile->playerOn = null;
            $this->tiles->updateItem($tile, "playerOn");
        }
    }

    public function getTemporaryTileOfPlayer(int $playerId): Tile|null {
        $options = $this->tiles->getItemsByFieldName("playerOn", $playerId)->filter(fn($val, $key) => $val->type != "predator");
        if ($options->count() > 0) return $options->first();
        return null;
    }

    public function getTilesWithPlayer(int $playerId): array {
        return $this->tiles->getItemsByFieldName("playerOn", $playerId)->values();
    }

    public function getTileWithId(int $tileId): Tile {
        return $this->tiles->getItemById($tileId);
    }

    public function addTileToGrid(Tile $tile, int $playerId, int $depth): void {
        if ($tile->type == "bubbles" || $tile->type == "predator") {
            throw new \Bga\GameFramework\UserException(clienttranslate("Undefined error - please reload and/or raise a bug report"));
        } else if ($tile->depth == $depth || ($tile == $this->getTemporaryTileOfPlayer($playerId))) {
            $this->tiles->moveItem($tile, ["hand", $playerId]);
            if ($this->getTemporaryTileOfPlayer($playerId)) $this->setPlayerOn(-1, $this->getTemporaryTileOfPlayer($playerId));

            if ($tile->type != "rock") $this->game->bga->playerScore->inc($playerId, $this->game->tileManager->getScoreDelta($playerId, $tile));
        }
    }

    public function getHandofPlayer(int $playerId): array {
        return $this->tiles->getItemsInLocation(["hand", $playerId])->values();
    }

    public function countSelectableAtDepth(int $depth): int {
        return $this->tiles->getItemsInLocation(["revealed", $depth])->filter(fn($t) => $t->type != "predator" && $t->type != "bubbles")->count();
    }

    public function isPlayerOnPredator(int $playerId, int $depth): bool {
        return $this->tiles->getItemsByFieldName("playerOn", $playerId)
            ->filter(fn($tile, $x) => $tile->type == "predator")
            ->countWhere("depth", $depth + 1, true) == 1;
    }

    public function doesPlayerHaveRock(int $playerId): bool {
        return $this->tiles->getItemsInLocation(["hand", $playerId])->filter(fn($t) => $t->type == "rock")->count() > 0;
    }

    public function removeRockFromPlayer(int $playerId): Tile {
        $tile = $this->tiles->getItemsInLocation(["hand", $playerId])->filter(fn($t) => $t->type == "rock")->first();
        $this->tiles->moveItem($tile, "removed");

        return $tile;
    }

    private function getIndex(array $green, array $yellow, array $pink, Tile $tile) {
        for ($i = 0; $i < max(count($green), count($yellow), count($pink)); $i++) {
            if ($i < count($green) && $green[$i]->id == $tile->id) return $i;
            if ($i < count($yellow) && $yellow[$i]->id == $tile->id) return $i;
            if ($i < count($pink) && $pink[$i]->id == $tile->id) return $i;
        }
    }

    public function getScoreDelta(int $playerId, Tile $tile): int {
        if ($tile->type == "rock") return 0;

        $tiles = [];

        $green = $this->tiles->getItemsInLocation(["hand", $playerId])->filter(fn($t) => $t->type == "green")->sort(fn($t1, $t2) => $t1->order - $t2->order)->values();
        $yellow = $this->tiles->getItemsInLocation(["hand", $playerId])->filter(fn($t) => $t->type == "yellow")->sort(fn($t1, $t2) => $t1->order - $t2->order)->values();
        $pink = $this->tiles->getItemsInLocation(["hand", $playerId])->filter(fn($t) => $t->type == "pink")->sort(fn($t1, $t2) => $t1->order - $t2->order)->values();

        $index = $this->getIndex($green, $yellow, $pink, $tile);

        if ($index < count($green)) $tiles[] = $green[$index];
        if ($index < count($yellow)) $tiles[] = $yellow[$index];
        if ($index < count($pink)) $tiles[] = $pink[$index];

        $endScore = 0;
        $startScore = 0;
        foreach ($tiles as $t) {
            $endScore += $t->points;
            if ($t->type != $tile->type) $startScore += $t->points;
        }

        if (count($tiles) < 3) $endScore /= 2;
        else $this->game->playerScoreAux->inc($playerId, 1);
        $startScore /= 2;

        return (int)floor($endScore) - (int)floor($startScore);
    }

    public function getZombieTile(int $playerId): Tile {
        $possible = [];
        
        foreach ($this->getTilesWithPlayer($playerId) as $tile) {
            $possible[] = $this->tiles->getItemsInLocation(["revealed", $tile->depth])->sort(fn($a, $b) => $a->points - $b->points)->last();
        }

        usort($possible, fn($a, $b) => $b->points - $a->points);

        return $possible[0];
    }
}