Einsteinrätsel / LearningByDoing Application
====================

### Require

- javascript ECMAScript 2021


### How to install:

1.) Download this repo in your project-folder

2.) Open in Browser with localhost or filepath/filedir


### What you can do with it

You can do first Steps to developing Javascript with OOP and prototype,

see how easy it is to implement a little Quizgame  with Javascript.

### Current game behavior

The game board, item pool, and instruction panel are positioned inside the
`.container-game` element. Dragging an item uses mouse coordinates relative to
that container. Convert viewport coordinates with `getBoundingClientRect()` in
both the `mousedown` and `mousemove` handlers; `offsetTop` and `offsetLeft` use
the offset parent's coordinate system and must not be mixed with `clientX` or
`clientY`. The 20-pixel adjustment positions the 40-by-40-pixel drag icon around
the pointer.

Game instructions, game-aid text, and the privacy notice are provided by the
bilingual puzzle data in `backend/data/puzzle/PuzzleData.php`. Using the game
aid is recorded for the current attempt and prevents that attempt from being
entered in the Hall of Fame.



### See Demo

You can find a Demo here :

https://www.netcodev.de/einstein/



@ToDos :

- Implement Mailer
