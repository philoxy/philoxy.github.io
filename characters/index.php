<!DOCTYPE html>
<html lang="en">
  <meta name="viewport" content="max-width=device-width , initial-scale=1">

  <head>

    <title>My OCs</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="/global.css">
    <?php include '../topbar.php'; ?>
    <style>
      .card {
        border: 5px solid var(--bgcol2);
        border-radius: 5px;
        width: 50%;
        margin: auto;
        margin-bottom: 10px;
        margin-top: 10px;
        background-color: var(--btncol-brd)
      }

      .cardTop {
        display: flex;
        align-items: center;
        justify-content: flex-start;
      }

      .card p {
        text-align: left;
        margin-left: 20px;
      }

      .cardTop h1, .cardTop p {
        margin: 0;
      }

      .card li {
        width: 90%;
      }

      .profile {
        width: 110px;
        margin: 10px;
        border: none;
      }

      @media (max-width: 840px) {
        .cardTop {
          display: block;
        }

        .cardTop h1 {
          margin-right: 0px;
        }

        .cardTop p {
          text-align: center;
        }

        .card {
          width: 80%;
        }

      }

    </style>

  </head>

  <body>

    <div id="boxy">

      <h1>My OCs!!</h1>
      <h2>where you get to see all the characters i have</h2>

      <hr>

      <h2>Main Characters!!!</h2>
      <h3>the characters that i use most often</h3>

      <div class="card">
        <div class="cardTop">
          <img src="/assets/ocs/soday.png" alt="Soday" class="profile">
          <div>
            <h1>Soday</h1>
            <p>He/Him</p>
          </div>
        </div>

        <div>
          <h3>About Him</h3>
          <ul>
            <li>he is a soda cup. that is why he is called soday</li>
            <li>Silly</li>
            <li>never serious like ever</li>
            <li>his soda is Fanta because thats the only soda i like</li>
            <li>do not drink his soda or you will die</li>
            <li>friends with yellow pin</li>
          </ul>
        </div>
      </div>

      <div class="card">
        <div class="cardTop">
          <img src="/assets/ocs/pin.png" alt="Yellow Pin" class="profile">
          <div>
            <h1>Yellow Pin</h1>
            <p>They/Them</p>
          </div>
        </div>

        <div>
          <h3>About Them</h3>
          <ul>
            <li>small pin that is yellow (shocking)</li>
            <li>Also silly</li>
            <li>inspired by those <a href="https://battlefordreamisland.fandom.com/wiki/Variations_of_Pin#Yellow_Pin" target="_blank" rel="noopener noreferrer">bfdi rcs</a></li>
            <li>small, like half the height of soday</li>
            <li>doesnt talk much</li>
            <li>friends with soday</li>
          </ul>
        </div>
      </div>

      <div class="card">
        <div class="cardTop">
          <img src="/assets/ocs/squarey.png" alt="Squarey/MT2 Guy" class="profile">
          <div>
            <h1>Squarey/MT2 Guy</h1>
            <p>He/Him</p>
          </div>
        </div>

        <div>
          <h3>About Him</h3>
          <ul>
            <li>red square with limbs</li>
            <li>from <a href="/programmer/#mt2">MazeTest 2</a></li>
            <li>hes chill i gues</li>
          </ul>
        </div>
      </div>

      <div class="card">
        <div class="cardTop">
          <img src="/assets/ocs/evilsoday.png" alt="Evil Soday" class="profile">
          <div>
            <h1>Evil Soday</h1>
            <p>He/Him/EVIL</p>
          </div>
        </div>

        <div>
          <h3>About Him</h3>
          <ul>
            <li>soday but EVIL</li>
            <li>does he actually like. do anything evil</li>
            <li>generic trope where his plans always fail</li>
          </ul>
        </div>
      </div>

      <hr>

      <h2>Other Characters</h2>
      <h3>Characters that I don't use that often and kinda just exist</h3>

      <p>Not yet!</p>

    </div>

  </body>

</html>