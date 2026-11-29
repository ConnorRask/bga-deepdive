import { Game } from "../Game";

/**
 * We create one State class per declared state on the PHP side, to handle all state specific code here.
 * onEnteringState, onLeavingState and onPlayerActivationChange are predefined names that will be called by the framework.
 * When executing code in this state, you can access the args using this.args
 */
export class PlayerTurn {
    constructor(private game: Game, private bga: Bga<DeepDivePlayer, DeepDiveGamedatas>) {
    }

    /**
     * This method is called each time we are entering the game state. You can use this method to perform some user interface changes at this moment.
     */
    onEnteringState(args: PlayerTurnArgs, isCurrentPlayerActive: boolean) {
        if (isCurrentPlayerActive) {
            console.log(args);
            if (args.prevTile && args.prevTile.type != "bubbles") {
                this.game.tileManager.getCardStock(args.prevTile).setSelectionMode("single", [args.prevTile]);
            }

            args.depthOptions.forEach(depth => {
                this.game.depthStocks[depth].setSelectionMode("single");

                let allowed = this.game.revealedStocks[depth].getCards().filter(tile => tile.type != "bubbles" && tile.type != "predator");
                this.game.revealedStocks[depth].setSelectionMode("single", allowed);
            })

            this.bga.statusBar.addActionButton(_('Confirm'), () => {this.bga.actions.performAction("actDoAction", {
                tileId: Array.from([0, 1, 2, 3, 4], (x) => [
                    this.game.depthStocks[x].getSelection(),
                    this.game.revealedStocks[x].getSelection(),
                ]).flat().flat()[0].id,
                fromDeck: Array.from([0, 1, 2, 3, 4], (x) => this.game.depthStocks[x].getSelection().length).reduce((accumulator, curValue) => accumulator += curValue) > 0,
                depth: Array.from([0, 1, 2, 3, 4], (x) => this.game.depthStocks[x].getSelection().length > 0 || this.game.revealedStocks[x].getSelection().length > 0 ? x : 0).reduce((accumulator, curValue) => accumulator += curValue) + 1
            })}, {
                disabled: Array.from([0, 1, 2, 3, 4], (x) => [
                    this.game.depthStocks[x].getSelection().length,
                    this.game.revealedStocks[x].getSelection().length,
                ]).flat().reduce((accum, curVal) => accum += curVal) == 0,
                id: "confirm"
            })
        }
    }

    /**
     * This method is called each time we are leaving the game state. You can use this method to perform some user interface changes at this moment.
     */
    onLeavingState(args: PlayerTurnArgs, isCurrentPlayerActive: boolean) {
        [0,1,2,3,4].forEach(depth => {

        this.game.depthStocks[depth].setSelectionMode("none");
        this.game.revealedStocks[depth].setSelectionMode("none");
        })
        this.bga.statusBar.removeActionButtons();
    }
}
