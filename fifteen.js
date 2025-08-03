window.onload = function () {
    const puzzle = document.getElementById('puzzle');
    const shuffleButton = document.getElementById('shuffle');
    const movesDisplay = document.getElementById('moves');
    const timerDisplay = document.getElementById('timer');
    const endOverlay = document.getElementById('endGameOverlay');
    const resultText = document.getElementById('result');
    const bgSelect = document.getElementById('background');

    // ✅ Load sounds
    const moveSound = new Audio('move.mp3');
    const winSound = new Audio('win.mp3');

    let moves = 0;
    let timer = 0;
    let timerInterval;
    let emptyPos = { row: 3, col: 3 };
    let tiles = [];
    let isShuffling = false;

    function createTiles() {
        puzzle.innerHTML = '';
        tiles = [];

        for (let i = 0; i < 15; i++) {
            const tile = document.createElement('div');
            tile.classList.add('tile');
            tile.innerText = i + 1;
            tile.style.backgroundImage = `url(${bgSelect.value})`;
            tile.style.backgroundPosition = `-${(i % 4) * 100}px -${Math.floor(i / 4) * 100}px`;

            tile.dataset.row = Math.floor(i / 4);
            tile.dataset.col = i % 4;
            positionTile(tile);

            tile.addEventListener('click', () => moveTile(tile));
            tile.addEventListener('mouseover', () => highlight(tile));
            tile.addEventListener('mouseout', () => tile.classList.remove('movable'));
            puzzle.appendChild(tile);
            tiles.push(tile);
        }

        emptyPos = { row: 3, col: 3 };
        drawEmpty();
    }

    function positionTile(tile) {
        tile.style.gridRowStart = parseInt(tile.dataset.row) + 1;
        tile.style.gridColumnStart = parseInt(tile.dataset.col) + 1;
    }

    function drawEmpty() {
        const emptyDiv = document.createElement('div');
        emptyDiv.classList.add('tile', 'empty');
        emptyDiv.style.gridRowStart = emptyPos.row + 1;
        emptyDiv.style.gridColumnStart = emptyPos.col + 1;
        puzzle.appendChild(emptyDiv);
    }

    function highlight(tile) {
        if (isMovable(tile)) tile.classList.add('movable');
    }

    function isMovable(tile) {
        const row = parseInt(tile.dataset.row);
        const col = parseInt(tile.dataset.col);
        return (
            (row === emptyPos.row && Math.abs(col - emptyPos.col) === 1) ||
            (col === emptyPos.col && Math.abs(row - emptyPos.row) === 1)
        );
    }

    function moveTile(tile) {
        if (!isMovable(tile)) return;

        // ✅ Play move sound
        moveSound.play();

        const oldRow = parseInt(tile.dataset.row);
        const oldCol = parseInt(tile.dataset.col);

        tile.dataset.row = emptyPos.row;
        tile.dataset.col = emptyPos.col;
        positionTile(tile);

        emptyPos = { row: oldRow, col: oldCol };

        redraw();

        if (!isShuffling) {
            moves++;
            movesDisplay.textContent = `Moves: ${moves}`;
            checkWin();
        }
    }

    function redraw() {
        puzzle.innerHTML = '';
        tiles.forEach(positionTile);
        tiles.forEach(tile => puzzle.appendChild(tile));
        drawEmpty();
    }

    function shuffleTiles() {
        isShuffling = true;
        for (let i = 0; i < 300; i++) {
            const neighbors = tiles.filter(isMovable);
            const randomTile = neighbors[Math.floor(Math.random() * neighbors.length)];
            moveTile(randomTile);
        }
        isShuffling = false;

        moves = 0;
        movesDisplay.textContent = 'Moves: 0';
        clearInterval(timerInterval);
        timer = 0;
        timerDisplay.textContent = 'Time: 0s';
        timerInterval = setInterval(() => {
            timer++;
            timerDisplay.textContent = `Time: ${timer}s`;
        }, 1000);
    }

    function checkWin() {
        for (let i = 0; i < tiles.length; i++) {
            const correctRow = Math.floor(i / 4);
            const correctCol = i % 4;
            if (parseInt(tiles[i].dataset.row) !== correctRow || parseInt(tiles[i].dataset.col) !== correctCol) {
                return;
            }
        }

        clearInterval(timerInterval);

        // ✅ Play win sound
        winSound.play();

        // Save stats to DB
        fetch("save_stats.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: `moves=${moves}&time=${timer}`
        }).then(response => response.text())
          .then(data => console.log(data));

        resultText.textContent = `Solved in ${moves} moves and ${timer} seconds!`;
        endOverlay.classList.remove('hidden');
    }

    shuffleButton.addEventListener('click', shuffleTiles);
    bgSelect.addEventListener('change', createTiles);
    createTiles();
};
