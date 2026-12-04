<?php
declare(strict_types=1);

namespace Bga\Games\DeepDive\States;

use Bga\GameFramework\GameResult\Player;
use Bga\GameFramework\StateType;
use Bga\GameFramework\States\GameState;
use Bga\GameFramework\States\PossibleAction;
use Bga\GameFramework\UserException;
use Bga\Games\DeepDive\Game;

class PlayerTurn extends GameState
{
    function __construct(
        protected Game $game,
    ) {
        parent::__construct($game,
            id: 10,
            type: StateType::ACTIVE_PLAYER,

            // optional
            description: clienttranslate('${actplayer} must pick a tile'),
            descriptionMyTurn: clienttranslate('${you} must pick a tile'),
            updateGameProgression: true
        );
    }

    public function getArgs(int $activePlayerId): array
    {
        // the data sent to the front when entering the state
        $depth = $this->game->getDepthBackend($activePlayerId) - 1;
        $prevTile = $this->game->tileManager->getTemporaryTileOfPlayer($activePlayerId);

        $depthOptions = [];

        do {
            $depth++;
            $depthOptions[] = $depth;
        } while ($depth < 4 && ($this->game->tileManager->isPlayerOnPredator($activePlayerId, $depth) || $this->game->tileManager->isDeckEmpty($depth + 1)));

        if ($this->game->tileManager->doesPlayerHaveRock($activePlayerId) && $this->game->tileManager->getTemporaryTileOfPlayer($activePlayerId) == null) $depthOptions = [0, 1, 2, 3, 4];

        return [
            "depthOptions" => $depthOptions,
            "prevTile" => $prevTile
        ];
    } 

    function onEnteringState(int $activePlayerId) {
        // the code to run when entering the state
        for ($depth = 1; $depth <= 5; $depth++) {
            if ($this->game->tileManager->isDeckEmpty($depth) && $this->globals->get("phase") == "normal") $this->globals->set("phase", "notFirst");
        }

        if ($activePlayerId == $this->globals->get("firstPlayer")) {
            if ($this->globals->get("phase") == "waitForLast") {
                $this->globals->set("phase", "last");
                $this->notify->all("lastDive", clienttranslate('One turn left!'));
            } else if ($this->globals->get("phase") == "endAtFirst") {
                // TODO tie breaker
                return 99;
            }
        } else {
            if ($this->globals->get("phase") == "notFirst") {
                $this->globals->set("phase", "waitForLast");
            } else if ($this->globals->get("phase") == "last") {
                $this->globals->set("phase", "endAtFirst");
            }
        }

        $this->game->giveExtraTime($activePlayerId);
    }   

    #[PossibleAction]
    public function actDoAction(int $activePlayerId, int $tileId, bool $fromDeck, int $depth) {
        $i = $this->game->getDepthBackend($activePlayerId) - 1;
        $depthOptions = [$i];
        $rockOptions = [];

        do {
            $i++;
            $depthOptions[] = $i;
        } while ($i < 4 && ($this->game->tileManager->isPlayerOnPredator($activePlayerId, $i) || $this->game->tileManager->isDeckEmpty($i + 1)));

        if ($this->game->tileManager->doesPlayerHaveRock($activePlayerId) && $this->game->tileManager->getTemporaryTileOfPlayer($activePlayerId) == null) $rockOptions = [0, 1, 2, 3, 4];

        if (in_array($depth - 1, $depthOptions) || in_array($depth - 1, $rockOptions)) {
            if (!in_array($depth - 1, $depthOptions)) {
                $this->notify->all("useRock", clienttranslate('${player_name} used a rock'), [
                    "player_id" => $activePlayerId,
                    "player_name" => $this->game->getPlayerNameById($activePlayerId),
                    "tile" => $this->game->tileManager->removeRockFromPlayer($activePlayerId)
                ]);
            }

            if ($fromDeck) {
                if (!$this->game->tileManager->isDeckEmpty($depth)) {
                    $newTile = $this->game->tileManager->pickItemFromDeck($depth);
                    $prevTile = null;
                    if ($depth > 1) {
                        $prevTile = $this->game->tileManager->getTemporaryTileOfPlayer($activePlayerId);
                    }
                    
                    $this->notify->all("tileFlipped", clienttranslate('${player_name} reveals') . '<div class="notif_tile" style="background-position: -${x}00% -${y}00%"></div>', [
                        "player_name" => $this->game->getPlayerNameById($activePlayerId),
                        "player_id" => $activePlayerId,
                        "realDepth" => $depth,
                        "tile" => $newTile,
                        "prevTile" => $prevTile,
                        "x" => $newTile->coords["x"],
                        "y" => $newTile->coords["y"]
                    ]);

                    $this->game->DbQuery("UPDATE `player` SET `depth` = $depth WHERE `player_id` = $activePlayerId");

                    $this->game->tileManager->setPlayerOn($activePlayerId, $newTile);
                    if ($prevTile != null) {
                        $this->game->tileManager->setPlayerOn(-1, $prevTile);
                    }

                    if ($newTile->type == "predator") {
                        $this->game->DbQuery("UPDATE `player` SET `depth` = 0 WHERE `player_id` = $activePlayerId");
                        if (sizeof($this->game->tileManager->getTilesWithPlayer($activePlayerId)) == 3) {
                            $total = 0;
                            foreach($this->game->tileManager->getTilesWithPlayer($activePlayerId) as $tile) {
                                $total += $this->game->tileManager->countSelectableAtDepth($tile->depth);
                            }

                            if ($total > 0) {
                                return PredatorTurn::class;
                            } else {

                                $meepletiles = $this->game->tileManager->getTilesWithPlayer($activePlayerId);
                                foreach($meepletiles as $tile) {
                                    $this->game->tileManager->setPlayerOn(-1, $tile);
                                }

                                $this->notify->all("clearMeeples", clienttranslate('${player_name} returns their meeples to the supply'), [
                                    "player_name" => $this->game->getPlayerNameById($activePlayerId),
                                    "player_id" => $activePlayerId,
                                    "tiles" => $meepletiles
                                ]);
                            }
                        }

                        $this->game->activeNextPlayer();
                    } else if ($newTile->depth == 5) {
                        $this->game->tileManager->addTileToGrid($newTile, $activePlayerId, $depth);

                        $this->notify->all("tileAdded", clienttranslate('${player_name} collects') . '<div class="notif_tile" style="background-position: -${x}00% -${y}00%"></div>', [
                            "player_name" => $this->game->getPlayerNameById($activePlayerId),
                            "player_id" => $activePlayerId,
                            "tile" => $newTile,
                            "x" => $newTile->coords["x"],
                            "y" => $newTile->coords["y"]
                        ]);

                        $this->game->DbQuery("UPDATE `player` SET `depth` = 0 WHERE `player_id` = $activePlayerId");

                        $this->game->activeNextPlayer();
                    }

                    return PlayerTurn::class;
                } else {
                    throw new UserException(clienttranslate("Deck is empty."));
                }
            } else {
                $tile = $this->game->tileManager->getTileWithId($tileId);

                if ($tile->type == "predator" || $tile->type == "bubbles" || $tile->location != "revealed") {
                    throw new \Bga\GameFramework\UserException(clienttranslate("Not a valid selection"));
                } else {
                    $tempTile = $this->game->tileManager->getTemporaryTileOfPlayer($activePlayerId);

                    $this->game->tileManager->addTileToGrid($tile, $activePlayerId, $depth);

                    $this->notify->all("tileAdded", clienttranslate('${player_name} collects') . '<div class="notif_tile" style="background-position: -${x}00% -${y}00%"></div>', [
                        "player_name" => $this->game->getPlayerNameById($activePlayerId),
                        "player_id" => $activePlayerId,
                        "tile" => $tile,
                        "prevTile" => $tempTile,
                        "x" => $tile->coords["x"],
                        "y" => $tile->coords["y"]
                    ]);

                    $this->game->DbQuery("UPDATE `player` SET `depth` = 0 WHERE `player_id` = $activePlayerId");

                    $this->game->activeNextPlayer();
                    return PlayerTurn::class;
                }
            }
        } else {
            throw new UserException(clienttranslate("Not a valid tile. Please reload and try again."));
        }
    }

    function zombie(int $playerId) {
        // the code to run when the player is a Zombie
        $args = $this->getArgs($playerId);
        $depths = $args["depthOptions"];
        return $this->actDoAction($playerId, 200, true, $depths[count($depths) - 1] + 1);
    }
}