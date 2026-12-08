<!DOCTYPE html>

<!-- this has got to be the most inconsistently formatted page ever -->
<html lang="en">
  <meta name="viewport" content="max-width=device-width , initial-scale=1">

  <head>

    <title>My Projects</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="/global.css">
    <?php include '../topbar.php'; ?>
    
  </head>

  <body>

    <div id="boxy">

      <div>

        <h1>My Projects</h1>
        <h2>This is a page showing all the things I've coded!!<br>Have fun playing!</h2>
        <h2>Check the installation guide section for how to install them.</h2>

      </div>

      <h1>Sections</h1>

      <div>

      <h2><ol>
        <li><a href="#github-links">Github Links</a></li>
        <li><a href="#installation-guides">Installation Guides</a></li>
        <li><a href="#game-collections">Game Collections</a></li>
        <li><a href="#python-projects">Python Projects</a></li>
        <li><a href="#ti-83-games">TI-83 Games</a></li>
        <li><a href="#ti-84-ce-games">TI-84+ CE Games</a></li>
        <li><a href="#ev3-games">EV3 Games</a></li>
        <li><a href="#jcw-levels">JCW Levels</a></li>
      </ol></h2>

      </div>

      <hr>

      <hr class="goto" id="github-links">
      <a href="#github-links"><h1>Github Links</h1></a>
      <h3>Here are the links for all of my projects that are on GitHub (not including my python projects, they are listed <a href="/programmer/#python-projects">here</a>)!</h3>

      <h2><a href="https://github.com/philoxy/serverchecker" target="_blank" rel="noopener noreferrer">Server Status Checker</a></h2>
      <h3>Simple Python script that I made because I didn't want to open the Minecraft client to check if anyone's online</h3>

      <h2><a href="https://github.com/philoxy/philoxy.github.io" target="blank" rel="noopener noreferrer">philoxy.github.io (philooxy.net)</a></h2>
      <h3>This website's repo</h3>

      <h2><a href="https://github.com/philoxy/games-sourcecode" target="_blank" rel="noopener noreferrer">Game Source Code</a></h2>
      <h3>Source code for all of my TI-83, TI-84+CE, and EV3 games</h3>

      <h2><a href="https://github.com/philoxy/lua" target="_blank" rel="noopener noreferrer">Lua</a></h2>
      <h3>Repo meant to contain my small lua projects</h3>

      <hr>

      <hr class="goto" id="installation-guides">
      <a href="#installation-guides"><h1>Installation Guides</h1></a>
      <h5>get ready its reading time</h5>

      <h3>note that these may not be fully accurate!! i mean you can just like. go search up a tutorial if you want</h3>
      <h3>also, these guides only cover running them on real hardware, not emulators!! (they should be easy enough anyways)</h3>

      <hr>

      <div>

        <h2>TI-83</h2>
        <details>
          <summary>
            <h4>Click to Show</h4>
          </summary>
          <div>
          <ul>
            <li>Requirements
              <ul>
                <li>TI-83 Calculator</li>
                <li>TI Silverlink Cable</li>
                <li><a href="https://education.ti.com/en/products/computer-software/ti-connect-sw">TI-Connect Software</a>
                  <ul>
                    <li>Only for Windows and Mac. If you're on linux, then you should use <a href="http://lpg.ticalc.org/prj_tilp/">TiLP</a> (i wont cover that because i couldnt get it to work)</li>
                  </ul>
                </li>
              </ul>
            </li>
            <li>Installation
              <ul>
                <li>Download the game you want to play</li>
                <li>Open TI-Connect, and connect your calculator to your computer with the Silverlink cable
                  <ul>
                    <li>Make sure that the calculator is on!</li>
                  </ul>
                </li>
                <li>Send the file to your calculator
                  <ul>
                    <li>On Windows
                      <ul>
                        <li>Ensure your device is connected by opening "Device Explorer" and selecting your calculator in the popup</li>
                        <li>Click "Send to TI Device" on the home screen</li>
                        <li>Click "Browse" at the top, and find the file you want to send</li>
                        <li>Click "Select Device" at the top, and find your device</li>
                        <li>Once you have done that, click "Send to Device" at the bottom</li>
                      </ul>
                    </li>
                    <li>On Mac
                      <ul>
                        <li>Open "Device Explorer"</li>
                        <li>Drag and drop the file onto the window, and the program will be transferred</li>
                      </ul>
                    </li>
                    <li>After the transfer finishes, you can close the program and unplug your calculator</li>
                  </ul>
                </li>
                <li>Run the program
                  <ul>
                    <li>On your calculator, press the PRGM button</li>
                    <li>Scroll down with the arrow buttons until you find the program you want</li>
                    <li>Press ENTER at the bottom right of your calculator, then press it again to run the program</li>
                    <li>The program should now run! Congrats</li>
                  </ul>
                </li>
              </ul>
            </li>
          </ul>
        </div>
        </details>

        <hr>

        <h2>TI-84+ CE</h2>
        <details>
          <summary>
            <h4>Click to Show</h4>
          </summary>
          <ul>
            <li>Requirements
              <ul>
                <li>TI-84+CE (expensiveee)</li>
                <li>Mini USB Type B cable (included with calculator)</li>
                <li><a href="https://education.ti.com/en/products/computer-software/ti-connect-ce-sw">TI-Connect CE</a>
                  <ul>
                    <li>Only for Windows and Mac. If you're on linux, then you should use <a href="http://lpg.ticalc.org/prj_tilp/">TiLP</a> (i wont cover that because i couldnt get it to work)</li>
                  </ul>
                </li>
              </ul>
            </li>
            <li>Installation
              <ul>
                <li>Download the game you want to play</li>
                <li>Open TI-Connect CE, and connect your calculator to your computer with the cable
                  <ul>
                    <li>Make sure that the calculator is on!</li>
                  </ul>
                </li>
                <li>Send the file to your calculator
                  <ul>
                    <li>Find the calculator in the calculator list</li>
                    <li>Drag and drop the file onto the calculator</li>
                    <li>A dialog box will appear. Make sure the program location is set to RAM, or you won't be able to run it!</li>
                    <li>Click "SEND", and the program will be transferred</li>
                    <li>After the transfer finishes, you can close the program and unplug your calculator</li>
                  </ul>
                </li>
                <li>Run the program
                  <ul>
                    <li>On your calculator, press the "prgm" button</li>
                    <li>Scroll down with the arrow buttons until you find the program you want</li>
                    <li>Press ENTER at the bottom right of your calculator, then press it again to run the program</li>
                    <li>The program should now run! Congrats</li>
                  </ul>
                </li>
              </ul>
            </li>
          </ul>
        </details>

        <hr>

        <h2>EV3</h2>
        <details>
          <summary>
            <h4>Click to Show</h4>
          </summary>
          <p>To get these games on the EV3, I used something called EV3 Basic (sadly windows only), which you can get <a href="https://github.com/c0pperdragon/EV3Basic" target="_blank" rel="noopener noreferrer">here.</a> You then connect your EV3 through a Mini USB-B cable, open the EV3 Explorer app which should be installed with EV3 Basic, and transfer the file. Now you can play EV3 games!</p>
          <p>This guide will be updated later, when I have the time</p>
        </details>

        <hr>

        <h2>JCW</h2>
        <details>
          <summary>
            <h4>Click to Show</h4>
          </summary>
          <ul>
            <li>Requirements
              <ul><a href="https://store.steampowered.com/app/1740930/JellyCar_Worlds/" target="_blank" rel="noopener noreferrer">JellyCar Worlds on Steam</a></ul>
            </li>
            <li>Installation
              <ul>
                <li>Find the location of the game
                  <ul>
                    <li>On Windows: <code>C:\<wbr>Users\<wbr>&lt;username&gt;\<wbr>AppData\<wbr>LocalLow\<wbr>Walaber\<wbr>JellyCar Worlds\<wbr>&lt;your steam id&gt;\<wbr>CustomLevels\</code></li>
                    <li>On Linux: ill find out later</li>
                    <li>On Mac: yeah i dont know this either i dont have a mac to test it on, mines too old</li>
                  </ul>
                </li>
                <li>Put the .jcwlvl files inside the folder</li>
                <li>Run the game, and they should appear in the custom levels menu! Congrats</li>
              </ul>
            </li>
          </ul>
        </details>
        <hr>

        <h2>Python Programs</h2>
        <details>
          <summary>
            <h4>Click to Show</h4>
          </summary>
          <ul>
            <li>Requirements
              <ul>
                <li><a href="https://www.python.org/">Python</a></li>
                <li><a href="https://pyga.me/">pygame-ce</a>
                  <ul>
                    <li>After you have Python installed, type <code>pip install pygame-ce</code> into your terminal
                      <ul>
                        <li>Powershell on Windows</li>
                        <li>Terminal on Mac and Linux</li>
                      </ul>
                    </li>
                  </ul>
                </li>
                <li>Get the Game Files
                  <ul>
                    <li>Using <code>git clone</code>
                      <ul>
                        <li>On Mac or Linux, you can simply type <code>git clone</code>, followed by the link to the github repository into the terminal</li>
                        <li>On Windows, you have to install <a href="https://git-scm.com/install/windows">Git for Windows</a> first</li>
                      </ul>
                    </li>
                  </ul>
                </li>
                <li>Running the Game
                  <ul>
                    <li>In your terminal, type <code>cd</code>, followed by the name of the github repository
                      <ul>
                        <li>For example, the name of the repository <code>https://github.com/philoxy/Attempt2</code> would be <code>Attempt2</code></li>
                      </ul>
                    </li>
                    <li>Then, you can run the game! Congrats
                      <ul>
                        <li>On Windows, the command is <code>py main.py</code>, while on Mac or Linux, the command is <code>python3 main.py</code>
                          <ul>The name for files can vary across different programs, but all of my programs use <code>main.py</code> as the file name</ul>
                        </li>
                      </ul>
                    </li>
                  </ul>
                </li>
              </ul>
            </li>
          </ul>
        </details>
        </h3>

      </div>


      <hr>

      <hr class="goto" id="game-collections">
      <a href="#game-collections"><h1>Game Collections</h1></a>
      <h5>download the games packed together</h5>

      <hr>

      <div>

        <a href="/games/games_full.zip"><button><h4>All Games</h4></button></a>
        <a href="/games/83_games/83_games.zip"><button><h4>All TI-83 Games</h4></button></a>

        <br>

        <a href="/games/84_games/83_games.zip"><button><h4>All TI-84 Games</h4></button></a>
        <a href="/games/ev3_games/ev3_games.zip"><button><h4>All EV3 Games</h4></button></a>

        <br>

        <a href="/games/matrix_a.8Xm"><button><h4>Matrix A (needed for maze games on TI calculators)</h4></button></a>
        <a href="/games/jcw/PhilooxysJCWLevels_newest.zip"><button><h4>Most recent JCW level bundle</h4></button></a>

      </div>

      <hr>

      <hr class="goto" id="python-projects">
      <a href="#python-projects"><h1>Python Games</h1></a>
      <h5>Finally something you can actually play</h5>

      <hr>

      <div class="paragraph">

        <hr class="goto" id="mt2">
        <a href="#mt2"><h2>MazeTest2</h2></a>
        <h3>added ladders to hate list</h3>

        <hr>

        <h3>This is my first ever python game (again for a school project)
        <br>yet another maze game!! This is a sequel to mazetest which is a sequel to thvi so technically this is thvi 3 as well
        <br>this is also an abandoned project that i come back to rarely, so dont expect any updates
        <br>anyways have fun playing my first python game!!
        </h3>

        <hr>

        <h3>Screenshots</h3>

        <img src="/assets/screenshots/mt2/mt2_1.png" alt="MazeTest2 Title Screen">
        <img src="/assets/screenshots/mt2/mt2_2.png" alt="MazeTest2 Level 1">
        <img src="/assets/screenshots/mt2/mt2_3.png" alt="MazeTest2 Level 2">

        <hr>

        <h3>Links</h3>

        <a href="https://github.com/philoxy/MazeTest2/" target="_blank" rel="noopener noreferrer"><button><h4>GitHub Repo</h4></button></a>

        <a href="https://github.com/philoxy/MazeTest2/releases" target="_blank" rel="noopener noreferrer"><button><h4>Compiled Binaries</h4></button></a>

        <hr>

      </div>

      <div class="paragraph">

        <hr class="goto" id="phph">
        <a href="#phph"><h2>Philooxy's Phishing</h2></a>

        <h3>No its not actually phishing</h3>

        <hr>

        <h3>my SECOND python game oh boy
        <br>I made this only becasue my friend liked fishing in minecrap
        <br>it has significantly less bugs, and is just better in general
        <br>theres even a 2 player mode!!!
        <br>also the first game to feature soday and evil soday!!
        </h3>

        <hr>

        <h3>Screenshots</h3>

        <img src="/assets/screenshots/phph/php_1.png" alt="PHPH Title Screen">
        <img src="/assets/screenshots/phph/php_2.png" alt="PHPH Singleplayer">
        <img src="/assets/screenshots/phph/php_3.png" alt="PHPH 2 Player">

        <hr>

        <h3>Links</h3>

        <a href="https://github.com/philoxy/PhilooxysPhishing/" target="_blank" rel="noopener noreferrer"><button><h4>GitHub Repo</h4></button></a>

        <hr>

      </div>

      <div class="paragraph">

        <hr class="goto" id="cards">
        <a href="#cards"><h2>PhlashCards</h2></a>

        <h3>i sure do love using ph</h3>

        <hr>

        <h3>not a game this time, its a study tool
        <br>i made this because i had to quickly study for a test
        <br>so i used this as an excuse to not study
        <br>although, apparently my laptop is too old to support qt6, so its kinda useless now and i dont really use it
        <br>anyways have fun studying or wahtever
        <br>thanks to my friend for taking the screenshots!
        </h3>

        <hr>

        <h3>Screenshots</h3>

        <img src="/assets/screenshots/cards/cards_1.png" alt="PhlashCards Main Menu">
        <img src="/assets/screenshots/cards/cards_2.png" alt="PhlashCards Dictionary Menu">
        <img src="/assets/screenshots/cards/cards_3.png" alt="PhlashCards Gameplay">

        <hr>

        <h3>Links</h3>

        <a href="https://github.com/philoxy/Phlashcards/" target="_blank" rel="noopener noreferrer"><button><h4>GitHub Repo</h4></button></a>

        <hr>

      </div>

      <div class="paragraph">

        <hr class="goto" id="at2">
        <a href="#at2"><h2>Attempt 2</h2></a>
        <h3>I may suck at naming</h3>

        <hr>

        <h3>this is my <b>second attempt</b> at a platformer
        <br>mazetest2 was actually supposed to be one, but i gave up because i didnt know how to make one
        <br>This is currently my new project that im working on, so there will be more frequent updates (after i finish this website update)
        <br>anyways, have fun!!!
        </h3>

        <hr>

        <h3>Screenshots</h3>

        <img src="/assets/screenshots/at2/at2_1.png" alt="Attempt 2 Gameplay">
        <img src="/assets/screenshots/at2/at2_2.png" alt="Attempt 2 Gameplay 2">
        <img src="/assets/screenshots/at2/at2_3.png" alt="Attempt 2 2 Player Mode">

        <hr>

        <h3>Links</h3>

        <a href="https://github.com/philoxy/Attempt2/" target="_blank" rel="noopener noreferrer"><button><h4>GitHub Repo</h4></button></a>

      </div>

      <hr>
      <hr class="goto" id="ti-83-games">
      <a href="#ti-83-games"><h1>TI-83 Games</h1></a>
      <h5>i have 19 of these calculators</h5>

      <hr>

      <div class="paragraph">

        <hr class="goto" id="thvi">
        <a href="#thvi"><h2>THVI</h2></a>
        <h3>With all its original memory leaks!</h3>

        <hr>

        <h3>THVI is the first ever game I made for the TI-83!! It's a simple text-based maze game for a school project.
        <br>It also has memory leaks, so itll get slower the longer you play
        <br>(also the name means nothing its just random letters)
        </h3>

        <hr>

        <h3>Screenshots</h3>

        <div class="screenshot">

          <img src="/assets/screenshots/thvi/THVI_83_1.BMP" alt="THVI menu">

        </div>

        <div class="screenshot">

          <img src="/assets/screenshots/thvi/THVI_83_2.BMP" alt="Gameplay screenshot">

        </div>

        <br>

        <div class="screenshot">

          <img src="/assets/screenshots/thvi/THVI_83_3.BMP" alt="Gameplay screenshot 2">

        </div>

        <hr>

        <h3>Downloads</h3>

        <a href="/games/83_games/THVIv0.6.8xp"><button><h4>THVI 0.6</h4></button></a>
        <a href="/games/83_games/THVI.8xp"><button><h4>THVI 1.0</h4></button></a>

        <hr>

      </div>

      <div class="paragraph">

        <hr class="goto" id="thvi2">
        <a href="#thvi2"><h2>THVI 2</h2></a>
        <h3>Did You Mean: <a href="#mt">MAZETEST</a></h3>

        <hr>

        <h3>theres no gameplay in this one, probably because i didnt know what to add</h3>

        <hr>

        <h3>Screenshots</h3>

        <div class="screenshot">

          <img src="/assets/screenshots/thvi2/THVI2_83_1.BMP" alt="THVI 2 menu">

        </div>

        <div class="screenshot">

          <img src="/assets/screenshots/thvi2/THVI2_83_2.BMP" alt="THVI 2 prologue">

        </div>

        <hr>

        <h3>Downloads</h3>

        <a href="/games/83_games/THVI2.8xp"><button><h4>THVI 2 0.1</h4></button></a>

        <hr>

      </div>

      <div class="paragraph">

        <hr class="goto" id="strviewr">
        <a href="#strviewr"><h2>String Viewer (or StrViewer)</h2></a>
        <h3>dependency for thvi i think</h3>

        <hr>

        <h3>Simple program I used at the end of THVI to show the credits!! I think you can even read your own strings in some later versions too! (I haven't used these in a while)</h3>

        <hr>

        <h3>Screenshots</h3>

        <h3>no screenshots :(</h3>

        <hr>

        <h3>Downloads</h3>

        <a href="/games/83_games/SVv1.8xp"><button><h4>StrViewer 1.0</h4></button></a>
        <a href="/games/83_games/SVv1.2.8xp"><button><h4>StrViewer 1.2</h4></button></a>

        <br>

        <a href="/games/83_games/SVv1.3.8xp"><button><h4>StrViewer 1.3</h4></button></a>
        <a href="/games/83_games/STRVIEWR.8xp"><button><h4>StrViewer Latest Version</h4></button></a>

      </div>

      <hr>

      <hr class="goto" id="ti-84-ce-games">
      <a href="#ti-84-ce-games"><h1>TI-84+ CE Games</h1></a>
      <h5>COLOR!!!!!111</h5>

      <hr>

      <div class="paragraph">

        <hr class="goto" id="thvi84">
        <a href="#thvi84"><h2>THVI-84</h2></a>
        <h3>Still with all its original memory leaks!</h3>

        <hr>

        <h3>A remake of THVI for the TI-84+ CE! Due to high demand, we kept in the memory leaks.</h3>

        <hr>

        <h3>Screenshots</h3>

        <div class="screenshot">

          <img src="/assets/screenshots/thvi84/thvi_84_1.png" alt="THVI-84 menu">

        </div>

        <hr>

        <h3>Downloads</h3>

        <a href="/games/84_games/thvi/THVI_84.8xp"><button><h4>THVI-84 1.0</h4></button></a>

        <hr>

      </div>

      <div class="paragraph">

        <hr class="goto" id="mt">
        <a href="#mt"><h2>MAZETEST</h2></a>
        <h3>How did i even make this</h3>

        <hr>

        <h3>This is my biggest project for the TI-84+ CE!! (yes, another maze game) It has themes! 3D! Fake loading screens! EVEN A MAZE EDITOR!!! <br>check the code in the editor if the graphing looks messed up, there are instructions to fix it</h3>

        <hr>

        <div>

          <h3>Screenshots</h3>

          <div class="screenshot">

            <img src="/assets/screenshots/mt/mazetest_84_1.png" alt="MAZETEST theme selection">

          </div>

          <div class="screenshot">

            <img src="/assets/screenshots/mt/mazetest_84_2.png" alt="MAZETEST menu">

          </div>

          <br>

          <div class="screenshot">

            <img src="/assets/screenshots/mt/mazetest_84_3.png" alt="MAZETEST story (144p edition)">

          </div>

          <div class="screenshot">

            <img src="/assets/screenshots/mt/mazetest_84_4.png" alt="MAZETEST gameplay (144p edition)">

          </div>

          <br>

        </div>

        <div class="screenshot">

            <img src="/assets/screenshots/mt/mazetest_84_5.png" alt="MAZETEST win screen">

        </div>

        <hr>

        <h3>Downloads</h3>

        <a href="/games/84_games/MAZETEST.8xp"><button><h4>MAZETEST 1.0</h4></button></a>
        <a href="/games/84_games/mazetest_themes.zip"><button><h4>Default MAZETEST Themes</h4></button></a>

        <br>

        <a href="/games/84_games/MAZEEDIT.8xp"><button><h4>MAZETEST Maze Editor</h4></button></a>
        <a href="/games/84_games/MAZETESTv1.1.8xp"><button><h4>MAZETEST 1.1</h4></button></a>

      <hr>

      </div>

      <div class="paragraph">

        <hr class="goto" id="etg">
        <a href="#etg"><h2>ETG (epic timing game)</h2></a>
        <h3>"rhythm game"? whats a rhythm game?</h3>

        <hr>

        <h3>Rhythm game I made for my dad's birthday. (like fnf, but way worse) Couldn't take any screenshots while the game was running, so you're gonna have to go play the game yourself. Also comes with debug versions to help with debugging!</h3>

        <hr>

        <div>

          <h3>Screenshots</h3>

          <div class="screenshot">

            <img src="/assets/screenshots/etg/etg_84_1.png" alt="ETG main menu">

          </div>

          <div class="screenshot">

            <img src="/assets/screenshots/etg/etg_84_2.png" alt="ETG instructions">

          </div>

          <hr>

          <h3>Downloads</h3>

          <a href="/games/84_games/ETGv2.8xp"><button><h4>ETG 2.0</h4></button></a>
          <a href="/games/84_games/ETGDEBUGv2.8xp"><button><h4>ETG 2.0 (debug)</h4></button></a>

          <br>

          <a href="/games/84_games/ETGv3.8xp"><button><h4>ETG 3.0</h4></button></a>
          <a href="/games/84_games/ETGDEBUGv3.8xp"><button><h4>ETG 3.0 (debug)</h4></button></a>

          <br>

          <a href="/games/84_games/ETGv3_5.8xp"><button><h4>ETG 3.5</h4></button></a>
          <a href="/games/84_games/ETGDEBUGv3_5.8xp"><button><h4>ETG 3.5 (debug)</h4></button></a>

          <br>

          <a href="/games/84_games/ETGv3_5_r2.8xp"><button><h4>ETG 3.5.1</h4></button></a>
          <a href="/games/84_games/ETGDEBUGv3_5_r2.8xp"><button><h4>ETG 3.5.1 (debug)</h4></button></a>

        </div>

      </div>

      <hr>

      <hr class="goto" id="ev3-games">
      <a href="#ev3-games"><h1>EV3 Games</h1></a>
      <h5>hellowowrld.rbf</h5>

      <hr>

      <div class="paragraph">

        <hr class="goto" id="thv3">
        <a href="#thv3"><h2>THV3</h2></a>
        <h3>i just came up with that name</h3>

        <hr>

        <h3>Used some 20 year old software to make ev3 games in basic, and of course the first thing I make is thvi.</h3>

        <hr>

        <h3>Screenshots</h3>

        <h3>no screenshots :(</h3>

        <hr>

        <h3>Downloads</h3>

        <a href="/games/ev3_games/maze_test.rbf"><button><h4>THV3 Beta 1</h4></button></a>
        <a href="/games/83_games/thvi_blindmode.rbf"><button><h4>THV3 Beta 2</h4></button></a>

        <br>

        <a href="/games/83_games/THVI.rbf"><button><h4>THV3 Full Version</h4></button></a>

      </div>

      <hr>

      <hr class="goto" id="jcw-levels">
      <a href="#jcw-levels"><h1>JellyCar Worlds Levels</h1></a>
      <h5>finally, something modern</h5>

      <hr>

      <div class="paragraph">

        <h3>Made some levels for JellyCar Worlds because whenever there is a level editor, I make levels.</h3>

        <hr>

        <h3>Downloads</h3>
        <h3>the most recent packs have the most levels and why would you want to <s>listen to</s> download anything else /ref</h3>

        <a href="/games/jcw/PhilooxysJCWLevels_2026-04-02.zip"><button><h4>PJCWL (Apr 2nd 2026)</h4></button></a>
        <a href="/games/jcw/PhilooxysJCWLevels_2026-04-01.zip"><button><h4>PJCWL (Apr 1st 2026)</h4></button></a>

        <h3>(by the way it stands for Philooxy's JellyCar Worlds Levels)</h3>

      </div>

      <hr>

    </div>

  </body>

</html>
